# Portfólio de Fotografia — pipeline

Página pública: `https://projetoame.org/fotografia` (`VPS/public_html/pages/fotografia.php`).

## Origem

- Pasta no Google Drive: **Turma SENAI-ProjetoAME-Fotografia-2026**
  (`https://drive.google.com/drive/folders/1FiITuDj-dQW9PrykG-hAMXck_X271ArW`).
- Quatro subpastas, uma por aluno: Carolina Kanashiro Silva (24), Gustavo Henrique
  Albuquerque Caiado (30), Lucas Andrade Antongiovanni (48) e Patrick Romano Gibim (41)
  — 143 arquivos no total (listagem de 17/12/2026).
- O Drive é **somente origem/arquivo**. O site publica cópias WebP próprias; nenhum link
  para o Drive é exibido ao visitante.

## O que está publicado

- **32 fotos** (seleção de 8 por aluno), em `img/portfolio/fotografia/2026/<slug>/`:
  `-NN.webp` (lado maior 1600 px) e `-NN-thumb.webp` (lado maior 700 px).
- Manifesto da página: `include/portfolio_fotografia.json` (nomes, alt, dimensões e o
  total da pasta de origem). Sem IDs internos (`candidato_id`) e sem o link do Drive.
- Imagens em sRGB, sem EXIF/GPS/ICC, geradas a partir dos originais baixados para
  `local/portfolio_fotografia/originais/` (fora do Git).

## Como refazer

Na raiz do projeto (`F:\01_Projetos\Ativos\PROJETO_AME`):

```powershell
node tools/fotografia/drive_manifest.mjs       # lista o Drive + miniaturas (local/)
python tools/fotografia/contact_sheet.py       # folhas de contato numeradas (local/)
# editar tools/fotografia/selecao.json: índices, fileIds e textos alt
node tools/fotografia/baixar_originais.mjs     # baixa os originais selecionados
python tools/fotografia/processar_publicacao.py # gera WebP, apaga EXIF e reescreve o JSON
```

- `selecao.json` é a fonte da curadoria: `indice` é a posição na pasta do Drive
  (1-based) e `fileId` o identificar do arquivo.
- `drive_manifest.mjs` e `baixar_originais.mjs` usam `fetch` do Node (o sandbox do
  harness bloqueia TLS/processos do PowerShell; por isso os scripts são em Node).
- Para uma nova turma: trocar as pastas em `drive_manifest.mjs`, ajustar `selecao.json`,
  o ano no caminho de `processar_publicacao.py` e `$img_base` em `pages/fotografia.php`.

## Onde a página é referenciada

- `pages/curriculo.php`: link "Ver portfólio da turma SENAI 2026" na certificação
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
  foto da pasta e (b) o consentimento de quem aparece nas imagens.
- A página publica um canal de remoção/correção de crédito (link para o contato).
- As imagens da pasta foram fotografadas nos espaços da Faculdade SENAI; a nota de
  contexto (curso, turma, instituição) está na página.
