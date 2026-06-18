/**
 * setup.js — renomeia o prefixo placeholder do tema base.
 * Uso: node setup.js <prefixo> "Nome do Tema" "owner/repo"
 *   ex.: node setup.js clinica "Clínica X" "Jonas-Bialoso/clinica-x-theme"
 * Substitui bsx -> <prefixo> e BSX -> <PREFIXO> em todos os .php/.js/.css/.md/.yml,
 * e atualiza Theme Name / GitHub Theme URI no style.css.
 */
const fs = require('fs');
const path = require('path');

const [prefix, themeName, repo] = process.argv.slice(2);
if (!prefix || !/^[a-z][a-z0-9]*$/.test(prefix)) {
  console.error('Prefixo inválido. Use só letras minúsculas/números, começando com letra.');
  console.error('Uso: node setup.js <prefixo> "Nome do Tema" "owner/repo"');
  process.exit(1);
}
const UP = prefix.toUpperCase();
const EXTS = ['.php', '.js', '.css', '.md', '.yml', '.yaml'];
const SKIP = new Set(['node_modules', '.git', 'setup.js']);

let changed = 0;
function walk(dir) {
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    if (SKIP.has(e.name)) continue;
    const p = path.join(dir, e.name);
    if (e.isDirectory()) { walk(p); continue; }
    if (!EXTS.includes(path.extname(e.name))) continue;
    let c = fs.readFileSync(p, 'utf8');
    const o = c;
    c = c.split('BSX').join(UP).split('bsx').join(prefix);
    if (c !== o) { fs.writeFileSync(p, c); changed++; }
  }
}
walk(__dirname);

// Cabeçalho do style.css
const stylePath = path.join(__dirname, 'style.css');
let s = fs.readFileSync(stylePath, 'utf8');
if (themeName) s = s.replace(/^Theme Name:.*$/m, 'Theme Name: ' + themeName);
if (repo) {
  s = s.replace(/^GitHub Theme URI:.*$/m, 'GitHub Theme URI: https://github.com/' + repo);
  s = s.replace(/^Theme URI:.*$/m, 'Theme URI: https://github.com/' + repo);
}
fs.writeFileSync(stylePath, s);

console.log('OK — prefixo "' + prefix + '"' + (themeName ? ', nome "' + themeName + '"' : '') + (repo ? ', repo ' + repo : '') + '. Arquivos alterados: ' + changed);
console.log('Próximo: instale o tema no WP, ative (seeder roda), configure em Tema → Configurações e cole o main.css do Figma.');
