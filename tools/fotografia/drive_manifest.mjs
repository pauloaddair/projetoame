// tools/fotografia/drive_manifest.mjs
// Le as pastas publicas do curso de Fotografia (Google Drive) via listagem HTML e
// salva um manifesto local + miniaturas para curadoria.
//
// Uso (na raiz do projeto):
//   node tools/fotografia/drive_manifest.mjs
//
// Saida (fora do Git, em local/):
//   local/portfolio_fotografia/drive_manifest.json
//   local/portfolio_fotografia/thumbs/<slug>/<fileId>.jpg
//
// Observacao: o Drive e apenas a ORIGEM. As fotos publicadas no site sao copias
// processadas (WebP, sem metadados) geradas a partir deste manifesto.

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const PROJECT_ROOT = path.resolve(__dirname, '..', '..');

const PASTAS = [
  { slug: 'carolina-kanashiro',    nome: 'Carolina Kanashiro Silva',        candidato_id: 104, folderId: '1_R9IZts9szwTAaXxBU6tOgFNFxfh-mwo' },
  { slug: 'gustavo-caiado',        nome: 'Gustavo Henrique Albuquerque Caiado', candidato_id: 71,  folderId: '1mDSbVrZxBtsoEOe-OR_AAeSJiwZ6WreT' },
  { slug: 'lucas-antongiovanni',   nome: 'Lucas Andrade Antongiovanni',     candidato_id: 231, folderId: '1cU5BqjvP8y63-uWWbR0Sh06Qo8s9914m' },
  { slug: 'patrick-gibim',         nome: 'Patrick Romano Gibim',            candidato_id: 234, folderId: '18xcXsFDG3Wk2YDL8yOgPDGqFyDXJc5LN' },
];

const PASTA_DRIVE = 'Turma SENAI-ProjetoAME-Fotografia-2026';
const OUT_DIR = path.join(PROJECT_ROOT, 'local', 'portfolio_fotografia');
const THUMBS_DIR = path.join(OUT_DIR, 'thumbs');
const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36';

function decodeEntities(s) {
  return s
    .replace(/&amp;/g, '&')
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .replace(/&nbsp;/g, ' ');
}

function parseListing(html) {
  const entries = [];
  const chunks = html.split('<div class="flip-entry"').slice(1);
  for (const chunk of chunks) {
    const idMatch = chunk.match(/id="entry-([A-Za-z0-9_-]+)"/);
    if (!idMatch) continue;
    const titleMatch = chunk.match(/flip-entry-title[^>]*>([^<]+)</);
    const thumbMatch = chunk.match(/<img src="([^"]+)"/);
    if (!titleMatch) continue;
    entries.push({
      fileId: idMatch[1],
      fileName: decodeEntities(titleMatch[1]).trim(),
      thumbUrl: thumbMatch ? thumbMatch[1].replace(/=s\d+$/, '=s400') : null,
    });
  }
  return entries;
}

async function fetchText(url) {
  for (let tentativa = 1; tentativa <= 3; tentativa++) {
    try {
      const r = await fetch(url, { headers: { 'User-Agent': USER_AGENT } });
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return await r.text();
    } catch (e) {
      if (tentativa === 3) throw e;
      await new Promise((res) => setTimeout(res, 1500 * tentativa));
    }
  }
}

async function download(url, dest) {
  if (fs.existsSync(dest) && fs.statSync(dest).size > 0) return 'existente';
  for (let tentativa = 1; tentativa <= 3; tentativa++) {
    try {
      const r = await fetch(url, { headers: { 'User-Agent': USER_AGENT } });
      if (!r.ok) throw new Error('HTTP ' + r.status);
      const buf = Buffer.from(await r.arrayBuffer());
      if (buf.length === 0) throw new Error('vazio');
      fs.writeFileSync(dest, buf);
      return 'baixado';
    } catch (e) {
      if (tentativa === 3) throw e;
      await new Promise((res) => setTimeout(res, 1500 * tentativa));
    }
  }
}

async function main() {
  fs.mkdirSync(THUMBS_DIR, { recursive: true });
  const manifest = { pastaDrive: PASTA_DRIVE, geradoEm: new Date().toISOString(), alunos: [] };

  for (const pasta of PASTAS) {
    console.log(`Listando ${pasta.nome}...`);
    const html = await fetchText(`https://drive.google.com/embeddedfolderview?id=${pasta.folderId}#list`);
    const entries = parseListing(html);
    const dir = path.join(THUMBS_DIR, pasta.slug);
    fs.mkdirSync(dir, { recursive: true });

    let feitos = 0;
    for (const e of entries) {
      if (e.thumbUrl) {
        await download(e.thumbUrl, path.join(dir, `${e.fileId}.jpg`));
        feitos++;
      }
    }
    console.log(`  ${entries.length} arquivo(s), ${feitos} miniatura(s).`);

    manifest.alunos.push({
      slug: pasta.slug,
      nome: pasta.nome,
      candidato_id: pasta.candidato_id,
      folderId: pasta.folderId,
      fotos: entries.map((e) => ({ ...e, thumbFile: `${pasta.slug}/${e.fileId}.jpg` })),
    });
  }

  const out = path.join(OUT_DIR, 'drive_manifest.json');
  fs.writeFileSync(out, JSON.stringify(manifest, null, 2), 'utf8');
  console.log('Manifesto salvo em', path.relative(PROJECT_ROOT, out));
}

main().catch((e) => {
  console.error('ERRO:', e.message);
  process.exit(1);
});
