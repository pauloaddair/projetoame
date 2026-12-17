# Portfólio de Fotografia — pipeline

Página pública: `https://projetoame.org/fotografia` (`VPS/public_html/pages/fotografia.php`),
organizada por turma (Turma 2 · 2026 e Turma 1 · 2025) e por galeria.

## Origens

- **Turma 2 (2026) — alunos:** pasta do Google Drive **Turma SENAI-ProjetoAME-Fotografia-2026**
  (`https://drive.google.com/drive/folders/1FiITuDj-dQW9PrykG-hAMXck_X271ArW`), com quatro
  subpastas: Carolina Kanashiro Silva (24), Gustavo Henrique Albuquerque Caiado (30), Lucas
  Andrade Antongiovanni (48) e Patrick Romano Gibim (41) — 143 arquivos (listagem de 17/12/2026).
- **Turma 2 (2026) — registros de aula/visita:** `04_Comunicacao_e_Marketing/Redes_sociais/2026-02-13 — FOTOGRAFIA SENAI`
  no OneDrive (arquivos de 20 e 24/02/2026) e `E:\06_Backup_Local\imagens\2026\02\IMG-20260227-WA0029.jpeg`.
- **Turma 1 (2025) — registros de aula/oficina:** `04_Comunicacao_e_Marketing/Redes_sociais/2025-10-03 - FOTOGRAFIA SENAI/Fotos`
  no OneDrive (227 imagens, incluindo 106 originais de câmera e imagens de WhatsApp) e uma
  foto de produto da oficina em `07_Eventos_por_Ano/2025-10-03 - FOTOGRAFIA SENAI/Fotos/IMG_0284.JPG`.
- **Turma 1 (2025) — pasta individual:** `07_Eventos_por_Ano/2025-08-08 — FOTOGRAFIA SENAI/Luiz Renato`
  no OneDrive (133 imagens, EXIF de 24/09/2025, única pasta individual da turma encontrada).
- O Drive e o OneDrive/acervo E: são **somente origem/arquivo**. O site publica cópias WebP
  próprias; nenhum link para o Drive é exibido ao visitante. A listagem de grupos de WhatsApp
  disponível localmente (`Conversa do WhatsApp...`) é de 2018/2019 e não contém o grupo de
  fotografia; as bases `msgstore.db.crypt14` do celular são criptografadas. O caminho para
  mídia de grupo é o acervo de imagens por data em `E:\06_Backup_Local\imagens` / OneDrive.

## O que está publicado

- **2 turmas, 7 galerias, 59 fotos selecionadas:**
  - **Turma 2 · 2026**: Aulas e visitas (7) + Carolina, Gustavo, Lucas e Patrick (8 cada).
  - **Turma 1 · 2025**: Aulas e oficinas (12) + Luiz Renato (8).
- Imagens em `img/portfolio/fotografia/<ano>/<slug>/`:
  `-NN.webp` (lado maior 1600 px) e `-NN-thumb.webp` (lado maior 700 px).
- Manifesto final da página: `include/portfolio_fotografia.json` (estrutura `turmas` →
  `galerias` → `fotos`), sem IDs internos (`candidato_id`), sem o link do Drive e sem
  metadados EXIF/GPS/ICC nas imagens.
- Os originais baixados do Drive ficam em `local/portfolio_fotografia/originais/` (fora do Git).

## Como refazer

Na raiz do projeto (`F:\01_Projetos\Ativos\PROJETO_AME`):

```powershell
# 1) Turma 2 — pastas individuais do Drive
node tools/fotografia/drive_manifest.mjs        # lista o Drive + miniaturas (local/)
python tools/fotografia/contact_sheet.py        # folhas de contato numeradas (local/)
# editar tools/fotografia/selecao.json: indices, fileIds e textos alt
node tools/fotografia/baixar_originais.mjs      # baixa os originais selecionados
python tools/fotografia/processar_publicacao.py # -> local/portfolio_fotografia/portfolio_turma2.json

# 2) Galerias coletivas e Turma 1 — OneDrive / acervo E:
# editar tools/fotografia/galerias.json (bases: onedrive, e_imagens)
python tools/fotografia/processar_galerias.py   # -> local/portfolio_fotografia/portfolio_galerias.json

# 3) Manifesto final da página
python tools/fotografia/montar_portfolio.py     # -> VPS/public_html/include/portfolio_fotografia.json
```

- `selecao.json` continua sendo a curadoria da Turma 2 (Drive): `indice` é a posição na
  pasta (1-based) e `fileId` o identificador do arquivo.
- `galerias.json` é a curadoria das galerias coletivas e da Turma 1; cada foto informa
  `base` (`onedrive` ou `e_imagens`), o caminho relativo em `origem` e o `alt`.
- `processar_publicacao.py` e `processar_galerias.py` geram WebP em sRGB, sem EXIF, e
  apagam os arquivos antigos das galerias reprocessadas.
- `montar_portfolio.py` fixa título/instituição e a ordem das turmas (2026 e depois 2025).
  Para uma nova turma, acrescentar a pasta em `drive_manifest.mjs` e em `selecao.json`;
  para novas galerias coletivas, acrescentar a entrada em `galerias.json` e a turma em
  `montar_portfolio.py`.
- `drive_manifest.mjs` e `baixar_originais.mjs` usam `fetch` do Node (o sandbox do harness
  bloqueia TLS/processos do PowerShell; por isso os scripts são em Node).

## Onde a página é referenciada

- `pages/curriculo.php`: link "Ver portfólio de Fotografia Inclusiva" na certificação
  `FOTOGRAFIA` de cada currículo (sentido currículo → portfólio). A página `/fotografia`
  **não** linka para `/curriculo/<id>`: decisão de 17/12/2026, pois currículo é recurso
  destinado a responsáveis logados (LGPD).
- `pages/eventopublico.php`: botão para o portfólio em eventos cujo nome contém
  "Fotografia" (atividades 29, 31 e 32).
- `pages/nossaatuacao.php`: cartão "Fotografia Inclusiva".
- O item de menu do site principal fica no WordPress (`/home`, banco), fora do Git.

## Direitos de imagem — pendências antes de ampliar a seleção

- Os termos de imagem existentes (`docs/`/tabela `documentos`, gerados por
  `pages/usodeimagem.php`) autorizam o uso da imagem do atendente em eventos e
  divulgação; **não** são um termo específico de autoria/portfólio. Antes de aumentar
  a seleção ou usar comercialmente, confirmar com a coordenação (a) a autoria de cada
  foto da pasta/registro e (b) o consentimento de quem aparece nas imagens.
- As galerias coletivas e a pasta de Luiz Renato (Turma 1) ampliaram o acervo com
  registros de aula, visitas e retratos de colegas; a validação de consentimento continua
  pendente.
- A página publica um canal de remoção/correção de crédito (link para o contato).
- As imagens da pasta foram fotografadas nos espaços da Faculdade SENAI; a nota de
  contexto (curso, turma, instituição) está na página.
