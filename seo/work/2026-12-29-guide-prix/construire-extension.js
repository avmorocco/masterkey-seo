// Refait theme/masterkey-guide-prix/articles.json depuis content/articles-2026-12-29-prix.js, puis le ZIP.
// node seo/work/2026-12-29-guide-prix/construire-extension.js <dossier du ZIP>
const fs = require('fs'), path = require('path'), { execFileSync } = require('child_process');
const root = path.join(__dirname, '../../..'), dir = path.join(root, 'theme/masterkey-guide-prix');
const source = require(path.join(root, 'content/articles-2026-12-29-prix.js'));
const out = {};
for (const a of source) out[a.lang] = { title: a.title, slug: a.slug, seo_title: a.seo_title, description: a.meta_description, alt: a.featured_alt, content: source.blocks(a.html) };
fs.writeFileSync(path.join(dir, 'articles.json'), JSON.stringify(out, null, 1) + '\n');
const zip = path.join(process.argv[2] || root, 'masterkey-guide-prix.zip');
fs.rmSync(zip, { force: true });
execFileSync('zip', ['-qrX', zip, 'masterkey-guide-prix'], { cwd: path.join(root, 'theme') });
console.log(Object.keys(out).join(' + '), '|', zip, Math.round(fs.statSync(zip).size / 1024) + ' Ko');
