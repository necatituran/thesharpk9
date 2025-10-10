#!/usr/bin/env node
/**
 * make-prune-plan.js
 * Usage: node tools/make-prune-plan.js [--report css-usage-report.md] [--safelist tools/safelist.json]
 * Generates prune-plan.json and prune-plan.md from css-usage-report.md.
 * Safe by design:
 *  - Respects tools/safelist.json (exact + prefix safelist)
 *  - Limits file mapping scope to assets/scss/**
 *  - Leaves unknown classes grouped under __unknown__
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
  console.log(`Usage: node tools/make-prune-plan.js [options]

Options:
  --report <file>   Path to css-usage-report.md (default: css-usage-report.md)
  --safelist <file> Path to safelist JSON (default: tools/safelist.json)
  --help            Show this help

Recommended flow:
  node tools/make-prune-plan.js --report css-usage-report.md --safelist tools/safelist.json
  node tools/apply-prune-plan.js --plan prune-plan.json --mode mark
  npx sass assets/scss/main.scss assets/css/main.css --no-source-map
  # verify css-usage-report.md
  node tools/apply-prune-plan.js --plan prune-plan.json --mode delete
  npx sass assets/scss/main.scss assets/css/main.css --no-source-map
`);
}

function loadSafelist(file) {
  try {
    const data = JSON.parse(fs.readFileSync(file, 'utf8'));
    return {
      exact: Array.isArray(data.exact) ? data.exact : [],
      prefixes: Array.isArray(data.prefixes) ? data.prefixes : []
    };
  } catch (err) {
    console.error(`Safelist could not be read: ${file}`);
    console.error(err.message);
    process.exit(1);
  }
}

function shouldSkip(cls, safelist) {
  if (safelist.exact.includes(cls)) return true;
  return safelist.prefixes.some(prefix => cls.startsWith(prefix));
}

function normalizeHeading(value) {
  return value
    .normalize('NFKD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/\u0131/g, 'i')
    .replace(/\u0130/g, 'I');
}

function parseReport(reportPath) {
  let raw;
  try {
    raw = fs.readFileSync(reportPath, 'utf8');
  } catch (err) {
    console.error(`Report could not be read: ${reportPath}`);
    console.error(err.message);
    process.exit(1);
  }
  raw = raw.replace(/^\uFEFF/, '');
  const lines = raw.split(/\r?\n/);

  const classToFile = new Map();
  let currentFile = null;

  // Table sections headed by "### `path`"
  for (const line of lines) {
    const fileMatch = line.match(/^###\s+`([^`]+)`/);
    if (fileMatch) {
      const candidate = fileMatch[1];
      // Only map files under assets/scss/**
      currentFile = candidate.startsWith(SCSS_ROOT + path.sep) ? candidate : null;
      continue;
    }
    if (!currentFile) continue;
    if (!line.startsWith('|')) continue;
    const cellMatch = line.match(/^\|\s*`([^`]+)`\s*\|/);
    if (!cellMatch) continue;
    const className = cellMatch[1];
    if (!classToFile.has(className)) classToFile.set(className, currentFile);
  }

  // "## Kullanılmayan Sınıflar" list
  const unusedClasses = [];
  let inUnused = false;
  for (const line of lines) {
    const normalized = normalizeHeading(line);
    if (normalized.startsWith('## Kullanilmayan Siniflar')) { inUnused = true; continue; }
    if (inUnused && normalized.startsWith('## ') && !normalized.startsWith('## Kullanilmayan Siniflar')) break;
    if (!inUnused) continue;
    const match = line.match(/-\s*`([^`]+)`/);
    if (match) {
      const cls = match[1].trim();
      if (cls) unusedClasses.push(cls);
    }
  }
  return { classToFile, unusedClasses };
}

function writeJson(filePath, data) {
  fs.writeFileSync(filePath, JSON.stringify(data, null, 2) + '\n', 'utf8');
}

function writeMarkdown(filePath, plan, timestamp) {
  const sections = [
    '# Prune Plan',
    '',
    `Generated: ${timestamp}`,
    `Scope: assets/scss/**`,
    ''
  ];
  const keys = Object.keys(plan).filter(key => plan[key].length);
  keys.sort((a, b) => {
    if (a === '__unknown__') return 1;
    if (b === '__unknown__') return -1;
    return a.localeCompare(b);
  });
  for (const key of keys) {
    sections.push(`## ${key}`);
    sections.push('');
    const entries = plan[key].slice().sort((a, b) => a.class.localeCompare(b.class));
    for (const entry of entries) sections.push(`- [ ] \`${entry.class}\` — ${entry.reason}`);
    sections.push('');
  }
  fs.writeFileSync(filePath, sections.join('\n'), 'utf8');
}

(function main() {
  const args = parseArgs(process.argv.slice(2));
  if (args.help) { printHelp(); return; }
  const reportPath = args.report || 'css-usage-report.md';
  const safelistPath = args.safelist || path.join('tools', 'safelist.json');
  const safelist = loadSafelist(safelistPath);
  const { classToFile, unusedClasses } = parseReport(reportPath);
  if (!unusedClasses.length) { console.log('No unused classes found.'); return; }

  const plan = {};
  const seenPerFile = new Map();
  let totalClasses = 0;

  for (const cls of unusedClasses) {
    if (shouldSkip(cls, safelist)) continue;
    const fileKey = classToFile.get(cls) || '__unknown__';
    if (!plan[fileKey]) plan[fileKey] = [];
    if (!seenPerFile.has(fileKey)) seenPerFile.set(fileKey, new Set());
    const set = seenPerFile.get(fileKey);
    if (set.has(cls)) continue;
    set.add(cls);
    plan[fileKey].push({ class: cls, reason: 'unused', safe: false });
    totalClasses++;
  }

  if (!totalClasses) { console.log('No classes left after safelist filters.'); return; }

  writeJson('prune-plan.json', plan);
  writeMarkdown('prune-plan.md', plan, new Date().toISOString());

  const fileCount = Object.keys(plan).filter(k => k !== '__unknown__' && plan[k].length).length;
  const unknownCount = (plan['__unknown__'] || []).length;
  console.log(`✓ prune-plan.json & prune-plan.md ready: ${totalClasses} classes, ${fileCount} files${unknownCount ? ", " + unknownCount + " unknown" : ''}.`);
})();
