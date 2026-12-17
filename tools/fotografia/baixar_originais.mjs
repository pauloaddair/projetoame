// tools/fotografia/baixar_originais.mjs
// Baixa do Google Drive os arquivos selecionados em selecao.json para
// local/portfolio_fotografia/originais/<slug>/ (fora do Git).
//
// Requer que drive_manifest.mjs ja tenha sido executado.
// Uso (na raiz do projeto):
//   node tools/fotografia/baixar_originais.mjs

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const PROJECT_ROOT = path.resolve(__dirname, '..', '..');
const BASE = path.join(PROJECT_ROOT, 'local', 'portfolio_fotografia');
const OUT = path.join(BASE, 'originais');
const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36';
const CONCORRENCIA = 3;

const manifest = JSON.parse(fs.readFileSync(path.join(BASE, 'drive_manifest.json'), 'utf8'));
const selecao = JSON.parse(fs.readFileSync(path.join(__dirname, 'selecao.json'), 'utf8'));
const alunosManifesto = new Map(manifest.alunos.map((a) => [a.slug, a]));

async function baixarArquivo(alunoSlug, foto, destino) {
  if (fs.existsSync(destino) && fs.statSync(destino).size > 1000) return 'existente';
  const url = `https://drive.usercontent.google.com/download?id=${foto.fileId}&export=download&confirm=t`;
  let ultimoErro;
  for (let tentativa = 1; tentativa <= 4; tentativa++) {
    try {
      const r = await fetch(url, { headers: { 'User-Agent': USER_AGENT } });
      if (!r.ok) throw new Error('HTTP ' + r.status);
      const tipo = r.headers.get('content-type') || '';
      if (!tipo.startsWith('image/')) throw new Error('resposta nao e imagem (' + tipo + ')');
      const buf = Buffer.from(await r.arrayBuffer());
      if (buf.length < 1000 || buf[0] !== 0xff || buf[1] !== 0xd8) throw new Error('arquivo invalido');
      fs.mkdirSync(path.dirname(destino), { recursive: true });
      fs.writeFileSync(destino, buf);
      return `baixado (${(buf.length / 1024 / 1024).toFixed(1)} MB)`;
    } catch (e) {
      ultimoErro = e;
      await new Promise((res) => setTimeout(res, 2000 * tentativa));
    }
  }
  throw new Error(`falha ao baixar ${alunoSlug}/${foto.arquivo}: ${ultimoErro.message}`);
}

async function main() {
  const tarefas = [];
  for (const aluno of selecao.alunos) {
    const m = alunosManifesto.get(aluno.slug);
    if (!m) throw new Error('aluno ausente no manifesto: ' + aluno.slug);
    for (const foto of aluno.fotos) {
      const noManifesto = m.fotos.find((f) => f.fileId === foto.fileId);
      if (!noManifesto) throw new Error(`fileId nao encontrado no manifesto: ${aluno.slug}/${foto.arquivo}`);
      const ext = path.extname(noManifesto.fileName) || '.jpg';
      const destino = path.join(OUT, aluno.slug, `${foto.fileId}${ext}`);
      tarefas.push({ aluno, foto, destino });
    }
  }

  console.log(`${tarefas.length} arquivo(s) a baixar...`);
  let pendente = 0;
  let concluido = 0;
  await new Promise((resolve, reject) => {
    let falhou = false;
    const prox = () => {
      if (falhou) return;
      if (pendente >= tarefas.length) {
        if (concluido === tarefas.length) resolve();
        return;
      }
      const t = tarefas[pendente++];
      baixarArquivo(t.aluno.slug, t.foto, t.destino)
        .then((status) => {
          concluido++;
          console.log(`[${concluido}/${tarefas.length}] ${t.aluno.slug}/${t.foto.arquivo} — ${status}`);
          prox();
        })
        .catch((e) => {
          falhou = true;
          reject(e);
        });
    };
    for (let i = 0; i < CONCORRENCIA; i++) prox();
  });
  console.log('Originais em', path.relative(PROJECT_ROOT, OUT));
}

main().catch((e) => {
  console.error('ERRO:', e.message);
  process.exit(1);
});
