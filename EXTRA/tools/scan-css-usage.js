#!/usr/bin/env node
const fs = require('fs');
const path = require('path');
const fg = require('fast-glob');
const postcss = require('postcss');
const scss = require('postcss-scss');
const selectorParser = require('postcss-selector-parser');

const PROJECT_ROOT = process.cwd();
const SCSS_DIR = path.join(PROJECT_ROOT, 'assets/scss');
const CONTENT_GLOBS = ['**/*.php','**/*.{jsx,tsx,js,ts}','**/*.html'];
const IGNORE = ['**/node_modules/**','**/vendor/**','**/dist/**','**/build/**','**/.next/**','**/.cache/**','**/wp-admin/**','**/wp-includes/**'];

const read = (p) => fs.readFileSync(p,'utf8');
const write = (p,s) => fs.writeFileSync(p,s);
const uniq = (arr) => Array.from(new Set(arr));

async function extractClassesFromScss(file){
  const src = read(file);
  const root = postcss().process(src,{syntax:scss,from:file}).root;
  const out = [];
  const seen = new Set();
  const push = (name,node)=>{
    if(!name || !name.startsWith('.')) return;
    const key = name.slice(1);
    if(seen.has(key)) return;
    seen.add(key);
    out.push({ name: key, file, line: node.source?.start?.line ?? null });
  };
  const transform = selectorParser(sel=>{
    sel.walkClasses(c=>push('.'+c.value,c));
  });
  root.walkRules(rule=>{
    try { transform.processSync(rule.selector); } catch {}
  });
  return out;
}

function parseLegacyExtends(aliasesFilePath){
  if(!fs.existsSync(aliasesFilePath)) return {forward:new Map(),reverse:new Map()};
  const txt=read(aliasesFilePath);
  const re=/(\.[A-Za-z0-9_-]+)\s*\{\s*@extend\s+(\.[A-Za-z0-9_-]+)\s*;\s*\}/g;
  const forward=new Map(), reverse=new Map();
  let m;
  while((m=re.exec(txt))){
    const oldC=m[1].slice(1), neu=m[2].slice(1);
    forward.set(oldC,neu);
    const arr=reverse.get(neu)||[]; arr.push(oldC); reverse.set(neu,arr);
  }
  return {forward,reverse};
}

function buildUsageIndex(contentFiles, classNames, aliasReverse){
  const usage=new Map(); classNames.forEach(c=>usage.set(c,{count:0,files:new Set()}));
  const attrRegex = /(class(?:Name)?\s*=\s*)(["'`])([^"'`]*?)\2/g;
  for(const file of contentFiles){
    let text; try{ text=read(file);}catch{ continue;}
    attrRegex.lastIndex = 0;
    const present=new Set();
    let match;
    while((match=attrRegex.exec(text))){
      match[3].split(/\\s+/).filter(Boolean).forEach(tok=>present.add(tok));
    }
    if(!present.size) continue;
    for(const cls of classNames){
      const aliases=uniq([cls, ...(aliasReverse.get(cls)||[])]);
      if(aliases.some(cand=>present.has(cand))){
        const entry=usage.get(cls);
        entry.count++;
        entry.files.add(file);
      }
    }
  }
  const out={};
  for(const [cls,{count,files}] of usage.entries()){
    out[cls]={count,files:[...files].sort()};
  }
  return out;
}

function renderReportMD({scssIndex,usageIndex,aliasForward,aliasReverse}){
  let md=`# CSS Class Usage Report

- Generated: ${new Date().toISOString()}
- SCSS root: \`assets/scss\`

> Not: \`components/_legacy-aliases.scss\` içindeki \`@extend\` eşleşmeleri dikkate alındı (eski sınıf kullanımı yeni sınıfa yansıtıldı).

`;
  const all=Object.values(scssIndex).flat().map(x=>x.name);
  const unique=uniq(all);
  const used=unique.filter(c=>(usageIndex[c]?.count||0)>0);
  const unused=unique.filter(c=>(usageIndex[c]?.count||0)===0);

  md+=`## Özet
- Toplam SCSS class: **${unique.length}**
- Kullanılan: **${used.length}**
- Kullanılmayan: **${unused.length}**

`;

  if(aliasForward.size>0){
    md+=`## Legacy Alias Eşleşmeleri (@extend)
\`\`\`
`;
    for(const [oldC,neu] of aliasForward.entries()){
      md+=`${oldC}  ==>  ${neu}\n`;
    }
    md+=`\`\`\`\n\n`;
  }

  md+=`## SCSS Dosyalarına Göre Sınıflar\n`;
  for(const [file,items] of Object.entries(scssIndex).sort()){
    md+=`\n### \`${path.relative(PROJECT_ROOT,file)}\`\n\n`;
    md+=`| Class | Line | Kullan�m | Dosyalar |\n|:--|--:|--:|:--|\n`;
    const seenClasses = new Set();
    const sorted = items
      .sort((a,b)=>a.name.localeCompare(b.name) || (a.line||0)-(b.line||0))
      .filter(it=>{
        if(seenClasses.has(it.name)) return false;
        seenClasses.add(it.name);
        return true;
      });
    for(const it of sorted){
      const u=usageIndex[it.name]||{count:0,files:[]};
      const files=u.files.map(f=>`\`${path.relative(PROJECT_ROOT,f)}\``).join('<br>');
      md+=`| \`${it.name}\` | ${it.line??''} | ${u.count} | ${files} |\n`;
    }
  }

  if(unused.length>0){
    md+=`\n## Kullanılmayan Sınıflar\n`;
    md+=unused.map(c=>`- \`${c}\``).join('\n')+'\n';
  }
  return md;
}

(async function main(){
  const scssFiles = await fg(['assets/scss/**/*.scss'], { ignore: IGNORE, dot: true });
  const aliasFile = scssFiles.find(f=>f.endsWith('components/_legacy-aliases.scss'));
  const {forward:aliasForward, reverse:aliasReverse} = parseLegacyExtends(aliasFile||'');

  const scssIndex={};
  for(const file of scssFiles){
    const classes=await extractClassesFromScss(file);
    if(classes.length) scssIndex[file]=classes;
  }

  const contentFiles = await fg(CONTENT_GLOBS, { ignore: IGNORE, dot: true });
  const classNames = uniq(Object.values(scssIndex).flat().map(x=>x.name));
  const usageIndex = buildUsageIndex(contentFiles, classNames, aliasReverse);

  const md = renderReportMD({ scssIndex, usageIndex, aliasForward, aliasReverse });
  const outPath = path.join(PROJECT_ROOT, 'css-usage-report.md');
  write(outPath, md);
  console.log(`✓ Rapor yazıldı: ${outPath}`);
})();
