#!/usr/bin/env node
/**
 * apply-prune-plan.js
 * Usage: node tools/apply-prune-plan.js --plan prune-plan.json [--mode mark|delete]
 * Modes:
 *   mark: Adds `/* UNUSED */` comments above simple selectors.
 *   delete: Removes simple .class { } blocks.
 * Safe by design:
 *  - Operates only under assets/scss/**
 *  - Skips Sass placeholders (%), @mixin/@include/@extend lines
 *  - Deletes only simple top-level ".class {" blocks with balanced braces
 *  - Creates a .bak file before modifying any file.
 */
const fs = require('fs');
const path = require('path');

const SCSS_ROOT = path.join('assets', 'scss');

function parseArgs(argv) {
  const result = { _: [] };
  for (let i = 0; i < argv.length; i++) {
    const token = argv[i];
    if (!token.startsWith('--')) { result._.push(token); continue; }
    const eq = token.indexOf('=');
    let key, value;
    if (eq !== -1) { key = token.slice(2, eq); value = token.slice(eq + 1); }
    else {
      key = token.slice(2);
      const next = argv[i + 1];
      if (next && !next.startsWith('--')) { value = next; i++; } else { value = true; }
    }
    result[key] = value;
  }
  return result;
}

function printHelp() {
  console.log(`Usage: node tools / apply - prune - plan.js[options]

Options:
--plan < file > Path to prune - plan.json(default: prune - plan.json)
--mode < mode > mark | delete (default: mark)
--help          Show this help

Recommended flow:
  node tools / make - prune - plan.js--report css - usage - report.md--safelist tools / safelist.json
  node tools / apply - prune - plan.js--plan prune - plan.json--mode mark
  npx sass assets / scss / main.scss assets / css / main.css--no - source - map
  # verify css - usage - report.md
  node tools / apply - prune - plan.js--plan prune - plan.json--mode delete
  npx sass assets / scss / main.scss assets / css / main.css--no - source - map
    `);
}

function escapeRegExp(input) {
  return input.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function loadPlan(file) {
  try {
    return JSON.parse(fs.readFileSync(file, 'utf8'));
  } catch (err) {
    console.error(`Plan could not be read: ${ file } `);
    console.error(err.message);
    process.exit(1);
  }
}

function underScssRoot(relPath) {
  return relPath.startsWith(SCSS_ROOT + path.sep);
}

function isScssMeta(line) {
  const t = line.trim();
  return t.startsWith('@mixin') || t.startsWith('@include') || t.startsWith('@extend') || t.startsWith('%');
}

function createBackup(filePath) {
  try {
    fs.copyFileSync(filePath, `${ filePath }.bak`);
    return true;
  } catch (err) {
    console.error(`Could not create backup for: ${ filePath } `);
    console.error(err.message);
    return false;
  }
}

function markFile(filePath, classes) {
  let content;
  try {
    content = fs.readFileSync(filePath, 'utf8').replace(/^\uFEFF/, '');
  } catch (err) {
    console.error(`File could not be read: ${ filePath } `);
    console.error(err.message);
    process.exit(1);
  }
  const lines = content.split(/\r?\n/);
  let added = 0;
  const notFound = [];
  const seen = new Set();

  for (const cls of classes) {
    if (seen.has(cls)) continue;
    seen.add(cls);

    const signature = `/* UNUSED */`;
    const selectorRegex = new RegExp('^\\s*\\.' + escapeRegExp(cls) + '(?:\\s*\\{|\\s*$)');
    let injected = false;

    for (let i = 0; i < lines.length; i++) {
      const line = lines[i];
      if (isScssMeta(line)) continue;
      if (!selectorRegex.test(line)) continue;

      const trimmed = line.trim();
      if (!trimmed.startsWith('.' + cls)) continue;

      const remainder = trimmed.slice(cls.length + 1);
      // Only simple ".class {" selectors
      if (!/^\s*\{/.test(remainder)) { notFound.push(cls); injected = true; break; }

      const prevLine = lines[i - 1] ? lines[i - 1].trim() : '';
      if (prevLine.startsWith(signature)) { injected = true; break; }

      const indentMatch = line.match(/^(\s*)/);
      const indent = indentMatch ? indentMatch[1] : '';
      const comment = `${ indent }${ signature } `;

      lines.splice(i, 0, comment);
      added++;
      injected = true;
      break;
    }

    if (!injected) notFound.push(cls);
  }

  if (added > 0) fs.writeFileSync(filePath, lines.join('\n'), 'utf8');
  return { added, notFound };
}

function deleteBlocks(filePath, classes) {
  let content;
  try {
    content = fs.readFileSync(filePath, 'utf8').replace(/^\uFEFF/, '');
  } catch (err) {
    console.error(`File could not be read: ${ filePath } `);
    console.error(err.message);
    process.exit(1);
  }
  const lines = content.split(/\r?\n/);
  let removed = 0;
  const skipped = [];
  const seen = new Set();

  for (const cls of classes) {
    if (seen.has(cls)) continue;
    seen.add(cls);

    const target = '.' + cls;
    let startIndex = -1;

    for (let i = 0; i < lines.length; i++) {
      const line = lines[i];
      if (isScssMeta(line)) continue;
      const trimmed = line.trim();
      if (!trimmed.startsWith(target)) continue;

      const after = trimmed.slice(target.length);
      // Only delete simple ".class {" block on the same line
      if (!/^\s*\{\s*$/.test(after)) { startIndex = -1; continue; }

      startIndex = i;
      break;
    }

    if (startIndex === -1) { skipped.push(cls); continue; }

    let depth = 0;
    let endIndex = -1;

    outer: for (let j = startIndex; j < lines.length; j++) {
      const line = lines[j];
      for (let k = 0; k < line.length; k++) {
        const ch = line[k];
        if (ch === '{') depth++;
        else if (ch === '}') {
          depth--;
          if (depth === 0) { endIndex = j; break outer; }
          if (depth < 0) { break outer; }
        }
      }
    }

    if (endIndex === -1 || depth !== 0) { skipped.push(cls); continue; }

    lines.splice(startIndex, endIndex - startIndex + 1);
    if (lines[startIndex] === '') lines.splice(startIndex, 1);

    removed++;
  }

  if (removed > 0) fs.writeFileSync(filePath, lines.join('\n'), 'utf8');
  return { removed, skipped };
}

(function main() {
  const args = parseArgs(process.argv.slice(2));
  if (args.help) { printHelp(); return; }

  const planPath = args.plan || 'prune-plan.json';
  const mode = (args.mode || 'mark').toLowerCase();
  if (!['mark', 'delete'].includes(mode)) {
    console.error(`Invalid mode: ${ mode } `);
    process.exit(1);
  }

  const plan = loadPlan(planPath);
  let total = 0;
  let fileTouched = 0;
  const backedUpFiles = new Set();

  const unknown = plan['__unknown__'] || [];
  if (unknown.length) console.warn(`Warning: ${ unknown.length } classes in __unknown__(not auto - applied).`);

  for (const [fileKey, entries] of Object.entries(plan)) {
    if (fileKey === '__unknown__') continue;
    if (!Array.isArray(entries) || !entries.length) continue;

    const unique = Array.from(new Set(entries.map(e => e.class)));
    const targetPath = path.normalize(fileKey);

    if (!underScssRoot(targetPath)) { console.warn(`Skipped(outside scope): ${ targetPath } `); continue; }
    if (!fs.existsSync(targetPath)) { console.warn(`Skipped(missing file): ${ targetPath } `); continue; }

    if (!backedUpFiles.has(targetPath)) {
      if (createBackup(targetPath)) {
        backedUpFiles.add(targetPath);
      } else {
        console.warn(`Skipping modifications for ${ targetPath } due to backup failure.`);
        continue;
      }
    }

    if (mode === 'mark') {
      const { added, notFound } = markFile(targetPath, unique);
      if (added > 0) fileTouched++;
      total += added;
      console.log(`[mark] ${ fileKey }: ${ added } comments added${ notFound.length ? `, ${notFound.length} selectors skipped` : '' } `);
    } else {
      const { removed, skipped } = deleteBlocks(targetPath, unique);
      if (removed > 0) fileTouched++;
      total += removed;
      console.log(`[delete] ${ fileKey }: ${ removed } blocks deleted${ skipped.length ? `, ${skipped.length} skipped` : '' } `);
    }
  }

  console.log(`✓ ${ mode } completed: ${ total } classes processed, ${ fileTouched } files touched.Scope: ${ SCSS_ROOT }/**`);
})();
