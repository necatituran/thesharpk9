#!/usr/bin/env node
const fs = require('fs');
const path = require('path');
const fg = require('fast-glob');

const args = process.argv.slice(2);
const DRY = args.includes('--dry');
const WRITE = args.includes('--write');
if (!DRY && !WRITE) {
  console.error('Usage: node tools/apply-class-renames.js --dry|--write');
  process.exit(1);
}

const MAP = {
  "hero": "c-hero",
  "hero-title": "c-hero__title",
  "hero-subtitle": "c-hero__subtitle",
  "hero-ctas": "c-hero__ctas",
  "hero--aurora": "c-hero--aurora",
  "hero__content": "c-hero__content",
  "hero__title": "c-hero__title",
  "hero__subtitle": "c-hero__subtitle",
  "hero__ctas": "c-hero__ctas",
  "hero__overlay": "c-hero__overlay",
  "headline-gradient": "c-hero__headline-gradient",
  "section--hero-services": "c-hero-services",
  "hero-bg": "c-hero-services__bg",
  "hero-dek": "c-hero-services__dek",
  "trust-flags": "c-hero-services__flags",
  "section--subhero": "c-subhero",
  "badge--trusted": "c-subhero__badge--trusted",
  "why-pills": "c-why-pills",
  "why-pill": "c-why-pills__item",
  "coverage": "c-coverage",
  "coverage-list": "c-coverage__list",
  "availability-badge": "c-coverage__badge",
  "coverage-map__leaflet": "c-coverage__map",
  "map-placeholder": "c-coverage__map-placeholder",
  "faq": "c-faq",
  "home-testimonials": "c-testimonials",
  "rating-row": "c-testimonials__rating-row",
  "t-grid": "c-testimonials__grid",
  "t-card": "c-testimonials__card",
  "contact": "c-contact",
  "contact-grid": "c-contact__grid",
  "team-section": "c-team",
  "team-card": "c-team__card",
  "value-props": "c-value-props",
  "features": "c-features",
  "feature-card": "c-feature-card",
  "section--cta-final": "c-cta-final",
  "social": "c-social",
  "social-grid": "c-social__grid",
  "s-card": "c-social__card"
};

const STEPPER_MAP = {
  'stepper--h': 'c-stepper',
  'step': 'c-stepper__step',
  'step-dot': 'c-stepper__dot',
  'step-name': 'c-stepper__label',
  'is-active': 'c-stepper__step--active'
};

const AMBIGUOUS = new Set(['is-active', 'admin-bar', 'js', 'carousel-active', 'leaflet-mounted', 'motion-okay', 'reveal']);
const STEP_KEYS = new Set(Object.keys(STEPPER_MAP));

const FILES = fg.sync(['**/*.php','**/*.{jsx,tsx,js,ts,html}'], {
  cwd: process.cwd(),
  ignore: ['**/node_modules/**','**/vendor/**','**/dist/**','**/build/**','**/.next/**','**/.cache/**','**/wp-admin/**','**/wp-includes/**'],
  dot: true
});

const attrRegex = /(class(?:Name)?\s*=\s*)(["'`])([^"'`]*?)(\2)/gms;
const perFileReports = [];
let changedCount = 0;

const renameTokens = (value, hasStepperHint) => {
  const tokens = value.split(/\s+/).filter(Boolean);
  if (!tokens.length) return { changed: false, output: value };
  const hasStepper = hasStepperHint || tokens.some(tok => tok === 'stepper--h' || tok === 'c-stepper');
  let changed = false;
  const mapped = tokens.map(tok => {
    let next = tok;
    if (hasStepper && STEP_KEYS.has(tok)) {
      const replacement = STEPPER_MAP[tok];
      if (replacement && replacement !== tok) {
        next = replacement;
      }
    } else if (MAP[tok] && !AMBIGUOUS.has(tok)) {
      next = MAP[tok];
    }
    if (next !== tok) changed = true;
    return next;
  });
  // If we converted stepper--h to c-stepper we should ensure duplicates trimmed but keep order
  return { changed, output: mapped.join(' ') };
};

FILES.forEach(file => {
  let src = fs.readFileSync(file, 'utf8');
  let fileChanged = false;
  const fileReport = [];
  const hasStepperHint = src.includes('stepper--h') || src.includes('c-stepper');
  const result = src.replace(attrRegex, (match, prefix, quote, classes) => {
    const { changed, output } = renameTokens(classes, hasStepperHint);
    if (changed) {
      fileChanged = true;
      fileReport.push(`- ${classes} -> ${output}`);
      return prefix + quote + output + quote;
    }
    return match;
  });
  if (fileChanged) {
    changedCount += 1;
    perFileReports.push(`### ${file}`);
    perFileReports.push(...fileReport);
    if (WRITE) {
      fs.writeFileSync(file, result);
    }
  }
});

if (DRY) {
  const reportPath = path.join(process.cwd(), 'class-rename-changes.md');
  const body = perFileReports.length ? perFileReports.join('\n') : 'No changes.';
  fs.writeFileSync(reportPath, `# Class Rename Dry Run\n\nAffected files: ${changedCount}\n\n${body}\n`);
  console.log(`✓ Dry run report written to ${reportPath}`);
} else if (WRITE) {
  console.log(`✓ Applied class renames in ${changedCount} files.`);
}


