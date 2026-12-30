---
tags:
  - "#projeto/ame"
  - "#modulo/crm"
  - "#modulo/portal-responsavel"
  - "#modulo/web-to-print"
  - "#infra/vps1"
  - "#infra/vps2"
  - "#infra/vps3"
  - "#tipo/historico"
relacionados:
  - "[[GEMINI]]"
  - "[[REGRAS_DE_NEGOCIO]]"
  - "[[PRINTADVISOR]]"
  - "[[AUTOMACAO]]"
---

# Histórico de Trabalho - Projeto AME

## rodada-[2026-12-30] Projeto Verão (Cartilha T21, PDF MS + Botão de Ajuda GPS em Eventos) | `AGY+Neon-medium`
- **Evolução editorial e de acessibilidade:** substituída a expressão alarmista "Calor Extremo" por **Projeto Verão** (rota principal `/projeto-verao`, mantendo aliases `/verao`, `/calor-extremo` e `/cartilha-calor`) para evitar gatilhos de pânico em pessoas com T21; capa ilustrada com a arte oficial solar **"Sorria, é contagiante!"** do `KIT-AlphaGraphics` (`tools/cartilha_verao/capa_sorria_verao.jpg` e OpenGraph em `VPS/public_html/img/projeto_verao_og.jpg`).
- **Entregáveis finais:**
  - **Cartilha Projeto Verão (12 páginas A4, múltiplo de 4 para impressão AlphaGraphics):** `VPS/public_html/docs/cartilha-projeto-verao-t21-projeto-ame.pdf` (2,89 MB; fonte editável em `tools/cartilha_verao/cartilha_projeto_verao_t21.html`), com Parte 1 em Linguagem Simples, Parte 2 clínica T21 (hidratação ativa, cardiopatias, vias aéreas/sono, hipotonia, otites de verão/praia/piscina/UV50+, pele/olhos/sensorial, tireoide/medicações, eventos, dengue/repelente, chuvas, 7 pilares MS e urgência 192/193/199) e contracapa com slot reservado para patrocinador gráfico.
  - **PDF oficial do Ministério da Saúde disponibilizado na íntegra:** `VPS/public_html/docs/cartilha-ministerio-saude-calor-extremo-2026.pdf` (687 KB).
  - **Página `/projeto-verao` + Botão de Ajuda Rápida com GPS em Eventos:** `VPS/public_html/pages/projeto_verao.php` + endpoint seguro `VPS/public_html/include/api_projeto_verao_sos.php` + modelo `VPS/public_html/data/projeto_verao_config.example.json` (zero credencial hardcoded no Git). Envia alerta via Evolution GO (`GONET1200`) com nome, situação em linguagem simples, referência opcional e link Google Maps da localização GPS, com CSRF, rate limit (45s), log local e fallback automático via `wa.me` + `tel:192`.
  - **Rascunho de post para WordPress (`projetoame.org/home`):** `apoio/artigo_projeto_verao_t21.md`.
- **Verificação:** `php -l` sem erros em `index.php`, `pages/projeto_verao.php` e `include/api_projeto_verao_sos.php`; inspeção visual da capa e páginas do PDF confirmando 12 páginas sem cortes.
- **Status:** Commitado em `staging` (aguardando revisão voluntária via Regina, eventual logo da AlphaGraphics e configuração do `projeto_verao_config.json` na VPS1 antes do deploy).

## rodada-[2026-12-30] Cartilha Calor Extremo & Verão (T21 + Responsáveis) | `AGY+Neon-medium`
- **Contexto:** Adaptação educativa da cartilha oficial *Série Saúde nas Emergências: Calor Extremo* (Ministério da Saúde / SUS, 1ª ed., dez/2026) voltada a pessoas com T21 (Síndrome de Down), famílias, responsáveis, educadores e equipes de eventos do Projeto A.M.E., incluindo dicas extras de verão no Brasil e espaço na contracapa para possível apoio gráfico (AlphaGraphics) no 2º Encontro (30/01/2027).
- **Entregáveis criados:**
  - **PDF diagramado (12 páginas A4, múltiplo de 4 para impressão gráfica):** `VPS/public_html/docs/cartilha-calor-extremo-t21-projeto-ame.pdf` (1,09 MB), gerado a partir do fonte editável `tools/cartilha_calor/cartilha_calor_extremo_t21.html` via Edge headless (`--print-to-pdf`). Contém Parte 1 em Linguagem Simples (págs. 3–4), Parte 2 para famílias/responsáveis/monitores (hidratação ativa, cardiopatias congênitas, vias aéreas/sono, hipotonia, otite de verão/praia/piscina, pele/olhos/sensibilidade sensorial, tireoide/medicações, rotina em feiras/eventos, dengue/repelente, chuvas, 7 pilares MS e protocolo de emergência 192/193/199) e contracapa com slot reservado para patrocinador gráfico.
  - **Página web dedicada (`/calor-extremo`):** `VPS/public_html/pages/calor_extremo.php` + meta tags OpenGraph e alias (`/cartilha-calor`) em `VPS/public_html/index.php`, com leitura acessível, botão de download do PDF e compartilhamento direto no WhatsApp.
  - **Rascunho de post para WordPress (`projetoame.org/home`):** `apoio/artigo_cartilha_calor_extremo_t21.md` (frontmatter completo + prompt de imagem).
- **Verificação:** `php -l` sem erros em `index.php` e `pages/calor_extremo.php`; inspeção visual das 12 páginas do PDF confirmando ausência de cortes/overflow.
- **Status:** Commitado na branch `staging` (aguardando revisão de profissional voluntária via Regina e eventual inserção de logo da AlphaGraphics antes do deploy em produção).

- **20/12/2026 (4) - Correção de warning de sessão em páginas públicas (`include/header.php`):**
    - **Problema:** `/nossaatuacao` e `/cadastro` exibiam no topo `Warning: Undefined array key "nome" in /home/projetoame/public_html/include/header.php on line 60`, causado pela leitura direta de `$_SESSION['nome']` sem verificar se a chave existe (sessão de visitante). Evidenciado por print do Paulo em 20/12/2026.
    - **Correção:** o teste `If ($_SESSION['nome']<>"")` foi trocado por `if (!empty($_SESSION['nome']))`, mantendo o fallback "Visitante" e o `isset` já existente para `profile`.
    - **Verificação:** `php -l` limpo; deploy via SCP na VPS1 com backup em `/home/projetoame/backups/header_warning_20261220/`, SHA-256 `022ab2c7a865799526abcc37a3bfd8d136ee3634b18d716d44e038bac2b12738` e conferência em produção: `https://projetoame.org/nossaatuacao` e `https://projetoame.org/cadastro` retornam HTTP 200, **0 warnings**, **0 "Undefined array key"**, "Visitante" preservado. Commit `e5bc70dd` no branch `staging` (push OK).
    - **Observação:** o PHP-FPM global está com `display_errors = On` em `/etc/php/8.3/fpm/php.ini`; por isso warnings de PHP aparecem no navegador. Não alterei essa configuração global nesta sessão; recomendo desligá-la em produção (registrando em log) em uma janela própria.

- **20/12/2026 (3) - Capa oficial do 2º Encontro aplicada na escala e na landing page:**
    - **Arte:** `Ativos/Encontro_Inclusao_Trabalho/Apoio/capas_propostas/proposta_2_congresso_institucional_esg.png` (1600×900, 367.836 bytes, SHA-256 `e03a82efed2994d339df4b3609ab22503bb61dcc918e9c71c4ab2fce02fb9745`) copiada para `VPS/public_html/img/encontro2027_capa.png` e versionada no repositório.
    - **Banco (VPS1):** nova linha em `imagens` — `imagem_id=103`, `url='img/encontro2027_capa.png'`; `eventos_marcados.id=79` atualizado de `imagem_id=1` para `103`. Snapshot do estado anterior em `/home/projetoame/backups/encontro_capa_20261220/db_estado_anterior.json`.
    - **Landing page:** `pages/encontro2027.php` busca a imagem do evento via `evento_marcados_id` da config e exibe a capa abaixo do hero; `index.php` passou a usar a imagem do evento no `og:image` do `/encontro2027` (fallback `img/ame2023.jpg`). `/escala?evento_id=79` e `/admin/escala` herdam a imagem por `eventos_marcados.imagem_id`.
    - **Verificação em produção:** `HTTP 200` em `/encontro2027`, `/escala?evento_id=79` e na imagem (`image/png`, 367.836 bytes); `og:image` aponta para `https://projetoame.org/img/encontro2027_capa.png` nas duas páginas; `php -l` e SHA-256 conferidos. Commit `8322d69c` no `staging` (push OK); backup dos arquivos em `/home/projetoame/backups/encontro_capa_20261220/`.

- **20/12/2026 (2) - Escala do 2º Encontro 2027: evento oficial em produção, filtro por especialidade e proteção do painel (`task_projetoame_02`):**
    - **Evento na escala (`eventos_marcados`/`horarios`):** corrigida a ação `criar_escala_oficial` de `include/api_encontro2027.php`, que falhava na VPS1 por colunas NOT NULL sem valor (`maps` em `eventos_marcados` e `empresa_id` em `horarios`) e por gravar `tipo='Evento Institucional'` (fora do ENUM `Trabalho/Curso/Treinamento`). Passou a usar `tipo='Trabalho'` e o link do Maps do UNISENAI já usado nos eventos do mesmo endereço. Em produção, a ação (idempotente) criou o evento **id=79** (`2º Encontro de Inclusão Através do Trabalho`, 30/01/2027, `escala_fechada=0`) e os **4 turnos** (205: Recepção QR e Atendimento, 08:00–17:30, 6 vagas; 206: Fotografia Inclusiva, 08:30–18:30, 4; 207: Baristas LOVE Coffee, 08:30–17:30, 2; 208: Happy Hour AME DJs, 16:30–18:30, 4), com `valor_diaria=0.00` e `empresa_id=0`, gravando `evento_marcados_id=79` em `data/encontro2027_config.json`. A segunda execução devolveu o mesmo id sem duplicar (1 evento, 4 turnos) e `/atendentes` passou a exibir o evento e os turnos.
    - **Filtro por especialidade (`/admin/escala` + `include/api_escala.php`):** a API passou a devolver `especialidades` por candidato e `especialidades_disponiveis`; a tela ganhou seletor de filtro client-side, badges e contador. Validado em produção no evento 79: 56 candidatos, 23 com especialidade, opções `AMEDJ`/`FOTOGRAFIA`, 4 turnos (no banco de produção há 25 tags `AMEDJ` e 13 `FOTOGRAFIA`).
    - **Proteção de acesso (LGPD):** `pages/adminescala.php` e `include/api_escala.php` estavam acessíveis sem sessão e o endpoint devolvia dados dos candidatos (inclusive CPF/PIX/telefone). Adicionada verificação de `$_SESSION['nivel'] >= 3` (a página exibe `restrito.php`; a API responde HTTP 403 JSON). Testado: sem sessão, página com "Área restrita" e API 403; com sessão nível 3 (sessão de teste temporária, removida), API 200 com os 56 candidatos e página 200 com o filtro.
    - **Deploy e verificações:** commits `93f52bc9`, `95ccf42a` e `8019acf5` no branch `staging` (push OK); deploy via SCP na VPS1 com backups em `/home/projetoame/backups/escala_especialidade_20261220/` e `/home/projetoame/backups/escala_auth_20261220/`; `php -l`, SHA-256 e resposta da API conferidos. `task_projetoame_02` concluída.

- **20/12/2026 - Blindagem LGPD da rota `/curriculo` e geração de PDF (`task_projetoame_12`):**
    - **Problema:** `pages/curriculo.php` não exigia sessão autenticada, expondo dados pessoais (nome, e-mail, telefone, nascimento, endereço, CEP, RG e CPF no PDF) e permitindo `POST salvar_detalhes` publicamente em `/curriculo/<id>` e `?gerar_pdf=1`.
    - **Implementação (`index.php`, `pages/curriculo.php`, `pages/login.php`):**
        - Adicionado `'curriculo'` em `$paginas_sem_template` no Front Controller (`index.php`) para garantir emissão de headers HTTP antes de qualquer saída HTML.
        - **Guarda 1 (Autenticação):** visitantes sem `$_SESSION['id']` recebem `HTTP 302` para `/login?next=<uri>` (com sanitização estrita de path relativo em `login.php`), bloqueando visualização, `POST` e geração de PDF.
        - **Guarda 2 (Autorização por Vínculo):** responsáveis (`nivel < 3`) acessam exclusivamente associados vinculados em `candidatos_usuarios` (tentativas para terceiros retornam `HTTP 403` tanto no HTML quanto no PDF; se houver 1 único associado vinculado, ele é pré-selecionado; botão de retorno aponta para `/meuperfil`). Coordenação (`nivel >= 3`) mantém acesso amplo e retorno para `/casting`.
        - **Guarda 3 (CSRF & Privacidade):** token `$_SESSION['csrf_curriculo']` + `hash_equals` obrigatório em `POST salvar_detalhes` e headers `X-Robots-Tag: noindex, nofollow, noarchive` + `Cache-Control: private, no-store, no-cache, must-revalidate`.
    - **Verificação:** suíte local com 6 cenários (anônimo 302 HTML/PDF/POST, IDOR 403 HTML/PDF, responsável 200 HTML/PDF, admin 200 + CSRF negativo 403). Deploy cirúrgico na VPS1 com backup em `/home/projetoame/backups/curriculo_lgpd_20261220/`, `php -l` limpo, SHA-256 conferido e `curl` ao vivo retornando `HTTP/2 302` nos 3 formatos de URL; rotas vizinhas (`/fotografia`, `/encontro2027`, `/home/`) preservadas em `HTTP 200`.
    - **Ação colateral na VPS1:** `/dev/sda1` estava 100% cheio (`Errcode: 28` no MariaDB) devido à falha de sync de backups com a VPS3 (18–20/12). Liberados `2,2 GB` de forma não-destrutiva (`journalctl --vacuum-size=100M`, `apt-get clean`, truncate de `/root/.pm2/logs/*.log`), restabelecendo o banco sem apagar backups.

- **17/12/2026 - Portfólio `/fotografia` separado por turmas e Turma 1 (2025) publicada:**
    - **Estrutura da página:** reorganizada em **Turma 2 · 2026** (5 galerias: Aulas e visitas + 4 alunos) e **Turma 1 · 2025** (2 galerias: Aulas e oficinas + Luiz Renato), com 7 galerias e **59 imagens**. Hero, estatísticas, "Sobre o curso", navegação por turma/galeria e meta tags atualizados para 2025–2026. Sem links para `/curriculo` (mantida a decisão de LGPD).
    - **Novas galerias e curadoria:** "Aulas e visitas" (Turma 2, 7 imagens: 3 de aula de 20/02, 3 da visita técnica de 24/02 e 1 de 27/02/2026); "Aulas e oficinas" (Turma 1, 12 imagens: estúdio, edição, oficina de conteúdo e visita ao Espaço Canon); "Luiz Renato Justo Daniel" (Turma 1, 8 de 133 imagens da pasta individual). Os portfólios de Carolina, Gustavo, Lucas e Patrick permanecem como estavam.
    - **Fontes e buscas por data:** OneDrive (`04_Comunicacao_e_Marketing/Redes_sociais/2025-10-03 - FOTOGRAFIA SENAI/Fotos` — 227 imagens da Turma 1; `07_Eventos_por_Ano/2025-08-08 — FOTOGRAFIA SENAI/Luiz Renato` — 133; `07_Eventos_por_Ano/2025-10-03 - FOTOGRAFIA SENAI/Fotos` — produto da oficina; `04_Comunicacao_e_Marketing/Redes_sociais/2026-02-13 — FOTOGRAFIA SENAI` — 15 imagens da Turma 2) e acervo `E:\06_Backup_Local\imagens` (1 imagem de 27/02/2026). A busca por data no acervo E:/WhatsApp Images e nos exports de WhatsApp encontrou predominantemente conteúdo alheio às aulas; os exports de grupo disponíveis não incluem o grupo de fotografia e as bases `msgstore.db.crypt14` do celular estão criptografadas. Não foram localizadas pastas individuais dos 4 formandos da Turma 2 sem material.
    - **Pipeline:** `tools/fotografia/galerias.json` + `processar_galerias.py` (OneDrive/E: → WebP + `local/portfolio_fotografia/portfolio_galerias.json`), `processar_publicacao.py` agora gera `local/portfolio_fotografia/portfolio_turma2.json` e `montar_portfolio.py` gera o manifesto final `include/portfolio_fotografia.json` (`turmas` → `galerias` → `fotos`). README atualizado. Sem `candidato_id` nem link do Drive no manifesto público.
    - **Deploy e homologação:** commit `1e2ab0af` no branch `staging` (push OK); deploy via SCP na VPS1 com backup em `/home/projetoame/backups/fotografia_turmas_20261217`; 57 arquivos com SHA-256 conferido (código, manifesto e 54 WebP novos); `php -l` remoto sem erros; ao vivo `HTTP 200`, 59 imagens, 2 turmas, 7 galerias, zero erros de console no Edge/Playwright, lightbox e navegação mobile validados. Textos dos links em `curriculo.php`, `eventopublico.php` e `nossaatuacao.php` atualizados para "Fotografia Inclusiva"/turmas 2025 e 2026, também validados por hash e `php -l`.
    - **Pendências:** confirmar autorização/autoria das galerias coletivas e da pasta de Luiz Renato; obter material individual dos 4 formandos da Turma 2 (Beatriz Vitória, Juliana Bessa, Pedro Cardeal e Rafaela Fiori — `task_projetoame_10`); as 8 imagens de `04_Comunicacao_e_Marketing\Redes_sociais\2025-08-08 — FOTOGRAFIA SENAI` (nomes com data 2026-02-13 e legenda da 1ª turma) ficaram de fora por ambiguidade de data; a rota `/curriculo` e a geração de PDF seguem públicas (`task_projetoame_12`).

- **17/12/2026 - Portfólio público de Fotografia Inclusiva (`/fotografia`) com a Turma SENAI 2026:**
    - **Acervo e curadoria:** a pasta do Google Drive *Turma SENAI-ProjetoAME-Fotografia-2026* reúne 143 imagens em quatro subpastas (Carolina Kanashiro 24, Gustavo Caiado 30, Lucas Antongiovanni 48, Patrick Gibim 41). Foram selecionadas 8 por aluno (32 no total), por curadoria visual sobre as miniaturas e registro do manifesto.
    - **Publicação:** nova página pública `https://projetoame.org/fotografia` (`pages/fotografia.php`) com hero do curso, galeria em colunas por aluno, lightbox nativo (`<dialog>`), meta tags OG/Twitter em `index.php` e imagem OG 1200×630.
    - **Imagens:** cópias WebP em sRGB, sem EXIF/GPS/ICC — `img/portfolio/fotografia/2026/<slug>/<slug>-NN.webp` (lado maior 1600 px) e `-NN-thumb.webp` (700 px), 64 arquivos + OG (~5,3 MB no servidor). O Drive ficou apenas como origem/arquivo; o link não é exposto no site e os originais baixados ficam em `local/portfolio_fotografia/originais/` (fora do Git).
    - **Descoberta:** item **Fotografia** no menu principal do WordPress (db_id `2083`, depois de "Administração"), link "Ver portfólio da turma SENAI 2026" na certificação `FOTOGRAFIA` de `curriculo.php`, botão condicional em `eventopublico.php` (eventos cujo nome contém "Fotografia") e cartão na página `/nossaatuacao`.
    - **Pipeline reproduzível:** `tools/fotografia/` com `drive_manifest.mjs`, `contact_sheet.py`, `baixar_originais.mjs`, `processar_publicacao.py`, `selecao.json` versionado e `README.md` com instruções e ressalvas de direito de imagem.
    - **Deploy e homologação:** commit `b766653d` no branch `staging` (push OK). Deploy via SCP na VPS1, com backup em `/home/projetoame/backups/fotografia_20261217`; 71 arquivos com SHA-256 conferido contra a cópia local, `php -l` remoto sem erros e menu WP atualizado via WP-CLI. Ao vivo: `HTTP 200` em `/fotografia`, 32 imagens carregadas, zero erros de console no Edge/Playwright, lightbox e links validados em navegador.
    - **Ressalva de direitos de imagem:** a autoria individual de cada foto por pasta e o consentimento de imagem de quem aparece nas fotos (alunos e colegas fotografados) **não foram formalmente confirmados** nesta sessão. A página inclui canal de remoção/correção de crédito. Antes de ampliar a seleção ou usar comercialmente, validar com a coordenação e o instrutor do SENAI.
    - **Defeito pré-existente detectado (fora do escopo):** as URLs públicas de detalhe de evento no formato `/ano/slug` (ex.: `/2026/curso-de-fotografia-senai`) caem na página de inexistente, porque o front controller só roteia o primeiro segmento; o botão de portfólio em `eventopublico.php` só se torna acessível quando essa rota for corrigida.
    - **Ajuste LGPD (17/12/2026, mesma sessão):** a pedido do Paulo, removidos os botões "Ver currículo" de `/fotografia` e o campo `candidato_id` do manifesto público; a página mantém apenas crédito por nome, sem link para `/curriculo`. Na checagem, confirmou-se que a rota `/curriculo/<id>` e a geração de PDF (`?gerar_pdf=1`) **continuam públicas** — `pages/curriculo.php` não tem verificação de sessão —, expondo dados pessoais (endereço, telefone, e-mail, CEP) do candidato. Registrada a `task_projetoame_12` para trancar o acesso (LGPD); não foi alterada nesta entrega.
    - **Levantamento das fotos da Turma 1 (2025):** localizado o acervo no OneDrive local do Projeto AME — `04_Comunicacao_e_Marketing\Redes_sociais\2025-10-03 - FOTOGRAFIA SENAI\Fotos` (227 imagens; 100 duplicam originais da pasta de evento), `07_Eventos_por_Ano\2025-10-03 - FOTOGRAFIA SENAI\Fotos` (124 originais 6000×4000, EXIF 01/10/2025) + `Vídeos` (52 vídeos, 1,8 GB), `07_Eventos_por_Ano\2025-08-08 — FOTOGRAFIA SENAI\Luiz Renato` (133 imagens, EXIF 24/09/2025 — única pasta individual da turma) e `04_Comunicacao_e_Marketing\Redes_sociais\2025-08-08 — FOTOGRAFIA SENAI` (8 imagens + legenda "1ª Turma" com visita ao Espaço Canon). O índice EXIF (`apoio/midia_exif_poco_padf.csv`) aponta 69 fotos na janela 07–09/09/2025 (evento #29); 59 dos 68 nomes seguem em `E:\06_Backup_Local\imagens\2025\09` (611 imagens no mês). São majoritariamente registros de aula/oficina, não portfólios por aluno. Não foram encontradas pastas individuais dos 4 formandos da Turma 2 sem material no Drive (Beatriz Vitória, Juliana Bessa, Pedro Cardeal e Rafaela Fiori); há 15 imagens de aula de fev/2026 em `04_Comunicacao_e_Marketing\Redes_sociais\2026-02-13 — FOTOGRAFIA SENAI`. Nada foi publicado. Relatório: [[2026-12-17 — Fotos da Turma 1 de Fotografia (2025) localizadas]].

- **08/12/2026 - Publicação na VPS1 do Ecossistema Próprio do 2º Encontro de Inclusão Através do Trabalho (`30/01/2027`):**
    - **Substituição do Sympla por Plataforma Própria:** Implementadas e implantadas na VPS1 (`projetoame.org`) a landing page pública `/encontro2027` (aliases `/encontro` e `/2encontro`) com limite de **90 vagas**, lista de espera automática, deduplicação por e-mail e geração instantânea de credencial QR (`ENC27-XXXXXX`), além do endpoint público `.ics` (`include/api_encontro2027.php?action=ics`).
    - **Cockpit Administrativo (`/admin/encontro2027`):** Gestão de inscritos com check-in por QR/leitor, conferência em lote dos formandos dos **Cursos de 2026** (para emissão e entrega de certificados no Bloco 4), geração idempotente da atividade e 4 turnos na escala oficial (`eventos_marcados`/`horarios`), exportação CSV/JSON (`ageNET`) e chaves individuais de autorização pública (`autorizado_publico` / `formalizado`) para palestrantes e apoiadores.
    - **Governança LGPD & Marcas + Segurança:** Enquanto as formalizações estão em andamento, a página pública exibe apenas descrições temáticas genéricas por bloco e omite logos de terceiros; `data/.htaccess` protege `data/encontro2027_config.json` com `HTTP 403` e `export_csv` exige sessão nível >= 3 (`HTTP 403` se não autenticado).
    - **Homologação em Produção (VPS1):** Validados `php -l` remoto, propriedade `projetoame:projetoame`, criação da tabela `encontro2027_inscricoes` no banco `projetoame` e respostas `HTTP 200`/`403` esperadas.

- **06/12/2026 - Agenda 2027: 2º Encontro de Inclusão Através do Trabalho confirmado para 30/01/2027:**
    - **Data e Local:** **30/01/2027** no **Auditório Marx Schrappe (UNISENAI)** — reserva confirmada, capacidade para **90 pessoas**.
    - **Confirmados:** **DOWNLANDIA**, **SMPED**, **AlphaGraphics**, **Armando Campos Mello** (RP da UBRAFE) e **DJ Pedro**.
    - **Aguardando confirmação:** **Guilherme Brito** (ALESP), **Cid Torquato** e demais convidados.
    - **Prospecções 2027 (CRM):** Digitalização planejada do caderno de contatos e cartões de visita coletados pela Regina para OCR via harness e importação no **iController CRM** (tenant Projeto AME).

- **29/11/2026 - Disparo institucional `net3778` confirmado (Silvia Grecco, Vivi Macedo e Bruna):**
    - **Execução:** Os disparos agendados na VPS2 para as **09h00 de 29/11** — último dia da 3ª EXPO TEA — foram **realizados com sucesso**, confirmado pelo Paulo. Mensagens de apresentação/referência do Projeto AME entregues a **Silvia Grecco** (SMPED), **Vivi Macedo** e **Bruna** (organização da EXPO TEA); os três recebimentos voltaram OK.
    - **Primeiro retorno:** **Vivi Macedo já respondeu**, abrindo a conversa sobre a participação do Projeto AME nas edições 2027 da EXPO TEA.
    - **Desdobramentos no painel:** `task_projetoame_06` fechada como concluída em 29/11. Seguem `task_projetoame_07` (reunião presencial de alinhamento com a SMPED a partir de **07/12**, levando o Dossiê Executivo 2027) e `task_projetoame_08` (agenda pós-evento com Bruna e Vivi, costurada com Marcos da Costa/SEDPcD-SP e Marco Pellegrini). Referência: [[ARTICULACAO_INSTITUCIONAL_2027]].

- **28/11/2026 - Articulação Institucional 2027 pós-Abertura da 3ª EXPO TEA (Guinness World Records) & Agendamento WhatsApp (`net3778`):**
    - **Contexto & Presença Institucional (27/11/2026):** Presença na abertura da **3ª Edição da EXPO TEA** (Centro de Eventos PRO MAGNO, Casa Verde — São Paulo/SP), recordista do **Guinness World Records** como o maior evento de autismo (TEA) e pessoas com deficiência (PcD) do mundo, a convite do **Sérgio Dojo** (escola de Parakaratê do Luiz Renato). O evento contou com o Prefeito Ricardo Nunes, primeira-dama, comitiva política e **Silvia Grecco** (Secretária Municipal da Pessoa com Deficiência — SMPED).
    - **Novas Frentes & Alavancagem 2027 (`ARTICULACAO_INSTITUCIONAL_2027.md`):**
        - **SMPED (Silvia Grecco):** Reconheceu Paulo Addair de agendas anteriores do Projeto AME e solicitou contato direto após **06/12/2026** para reunião de alinhamento de ações 2027 (`(11) 3913-4006` / `(11) 96231-3111`).
        - **EXPO TEA (Bruna e Vivi Macedo):** Interesse explícito em levar o Projeto AME (Atendentes assistidos, AME DJs, Fotografia Inclusiva SENAI e LOVE Coffee) para os próximos eventos em 2027 (`(11) 95949-9102` e `(11) 96220-7676`).
        - **Rede Estadual & Nacional:** Consolidação do plano integrado somando os contatos pré-existentes com **Marcos da Costa** (Secretário Estadual SEDPcD-SP) e **Marco Pellegrini** (ex-Secretário Estadual e Nacional PcD).
    - **Agendamento WhatsApp (`net3778` / VPS2):** Validada blindagem `BYPASS_SILENT` da Eda para contatos externos no `00_Evolution_Universal_Router` e agendado disparo autônomo na VPS2 para **domingo, 29/11/2026 às 09:00 (BRT)** — último dia da EXPO TEA — para Silvia Grecco, Bruna e Vivi Macedo.
    - **Lista Estratégica `VIP_PCDs` no ageNET (`netmailing.com.br`):** Criada lista `VIP_PCDs` sob o tenant Projeto AME (`user_id = 2`) com **13 lideranças de Inclusão, ESG e Poder Público** (Silvia Grecco, Bruna, Vivi Macedo, Marcos da Costa, Marco Pellegrini, Bruno Beraldin, Débora Goldzveig, Henri Zylberstajn, Cid Torquato e os 4 administradores do grupo *Fórum de Inclusão do Estado São Paulo* [239 membros]: Luciana Trindade [2 números], Rebeca Mota e admin DDD 12).
    - **Painel de Tarefas:** Registradas `task_projetoame_06`, `task_projetoame_07` e `task_projetoame_08` em `painel/DB_TAREFAS.json`.

- **22/11/2026 - Elaboração do Kit de E-mails & Comunicados Oficiais APS × Projeto A.M.E. (FESPA 2027):**
    - **Contexto & Acordo Institucional:** Em continuidade ao alinhamento de 19/11 com Alexandre Keese e antecipando a agenda de 24/11 com Sandra (Diretoria Executiva e Operacional da APS Eventos Corporativos), que já contratou 2 atendentes do Projeto A.M.E. para o credenciamento central da FESPA Digital Printing 2027 (Março/2027 no Expo Center Norte).
    - **Estruturação do Kit Turnkey (`KIT_EMAILS_APS_SANDRA_FESPA2027.md`):**
        - Elaborado documento canônico no padrão corporativo com mensagem de alinhamento executivo para Sandra, cronograma tático de 4 janelas de envio (Novembro a Fevereiro), fluxo integrado em diagrama Mermaid e 4 templates completos de e-mail com múltiplos assuntos de alta conversão:
            1. *Template 1 (Endosso Institucional Oficial):* Promotora lidera pelo exemplo e recomenda a contratação da equipe aos 156 expositores.
            2. *Template 2 (Diferencial ESG & Selo Estande Inclusivo):* Foco em diretores de Marketing e RH/D&I, destacando bottons, selo digital para catálogo e engajamento em redes.
            3. *Template 3 (Atrações Especiais):* AME DJs (show de 1h a R$ 1.200,00) e Baristas para estandes com coquetéis, happy hours e lançamentos.
            4. *Template 4 (Alerta Operacional):* Encerramento antecipado das escalas de trabalho assistido (1 monitor para cada 5 jovens) até 15 de fevereiro.
        - Inclusas *Pílulas de Transmissão Rápida para WhatsApp* para o time de atendimento da APS e *FAQ Operacional de Suporte* respondendo sobre diárias (R$ 350/6h), pagamentos, repasses diários e supervisão.
    - **Compilação Pandoc:** Gerada a versão executiva em Word em `apoio/2026-11-22 — Kit de E-mails e Comunicados APS — Projeto AME FESPA 2027.docx` (19.420 bytes) para entrega formal à Sandra da APS.
    - **Status da Tarefa:** Tarefa `task_projetoame_05` no painel atualizada para a reunião de alinhamento de 24/11.

- **10/11/2026 - Conclusão da Escala Morumbi Town (14/11) & Enriquecimento dos 150 Expositores da FESPA:**
    - **Escala de Atendentes Papai Noel (Morumbi Town):** Escala de 4 vagas concluída e registrada oficialmente no site com os atendentes *Isadora Brigo, João Paulo Moreira Rodrigues Leite, Luiz Renato Justo Daniel e Patrick Romano Gibim*. Tarefa `task_projetoame_01` concluída no painel.
    - **Base Integrada de Prospecção FESPA 2027:** Extraída a base qualificada de 150 empresas com estande físico e localização na FESPA (`vb_expositores.sql` no Expo Center Norte), gerando o arquivo pronto para prospecção em [`apoio/expositores_fespa_prospeccao_2027.csv`](file:///F:/01_Projetos/Ativos/PROJETO_AME/apoio/expositores_fespa_prospeccao_2027.csv).
    - **Atributos dos Leads:** Cada empresa conta com número de estande, localização de rua/avenida, domínio, cargo do tomador de decisão (Diretor Comercial / Marketing & Eventos) e script de WhatsApp hiper-personalizado com a oferta da APS, recepção inclusiva e apresentação dos AME DJs. Tarefa `task_projetoame_04` concluída no painel.

- **09/11/2026 - Planejamento da Campanha FESPA 2027, Landing Page Inclusiva & Orquestração AIANET/ageNET:**
    - **E-mail APS Expositores:** Análise do comunicado oficial da APS Eventos recomendando o Projeto A.M.E. para os expositores da FESPA Digital Printing 2027 (Março/2027 no Expo Center Norte).
    - **Landing Page Estande Inclusivo:** Desenvolvida a página [`pages/fespa2027.php`](file:///F:/01_Projetos/Ativos/PROJETO_AME/VPS/public_html/pages/fespa2027.php) com endosso oficial da APS, oferta de recepção (R$ 350,00/diária até 6h com monitor para cada 5 atendentes, repasse diário), apresentação AME DJs (R$ 1.200,00/show de 1h com 4 DJs especiais + monitor), Selo Digital "Estande Inclusivo" e bottons físicos.
    - **Plano de Campanha Turnkey:** Criado o documento [`PLANO_CAMPANHA_FESPA_2027.md`](file:///F:/01_Projetos/Ativos/PROJETO_AME/PLANO_CAMPANHA_FESPA_2027.md) integrando Squad AIANET (roteiros de copy da Helena, vídeo teaser dos DJs pelo Diego no Remotion) e esteira ageNET (disparos cadenciados via WhatsApp e triagem automática para Regina Justo e Paulo Addair).
    - **Mapeamento de Base de Expositores:** Localizada a base de 156 expositores de grandes formatos no Virtual Bag (`VIRTUAL_BAG/APOIO/expositores.sql`) para cruzamento e enriquecimento via agente Marcelo / AIsa.

- **07/11/2026 - Integração Dinâmica de Certificações Oficiais no Currículo Inclusivo (`pages/curriculo.php`):**
    - **Exibição Dinâmica de Especialidades (Web e PDF):**
        - Atualizada a página `pages/curriculo.php` para consultar a nova tabela `candidatos_especialidades`.
        - **Visualização Web (Preview):** Badges modernos de especialidade exibidos logo abaixo do nome do candidato (ex: badge escuro com ícone de fone para `AMEDJ`, badge azul com câmera para `Fotógrafo(a)`). Na seção de qualificações, os cursos concluídos com chancela oficial do Projeto AME / SENAI são renderizados em cards dedicados com ícones, turmas e instituições parceiras.
        - **Emissão em PDF (FPDF):** Bloco *"FORMAÇÃO TÉCNICA & QUALIFICAÇÕES"* enriquecido com as certificações oficiais (ex: *"Capacitação Técnica de DJ para Eventos (AMEDJ) - Projeto A.M.E. / DJ Pedro Vieira"* e *"Capacitação em Fotografia Profissional - Faculdade SENAI Theobaldo de Nigris / Projeto A.M.E."*), seguido dos cursos complementares informados pela família.
        - **Robustez no Tratamento de Fotos:** Implementada rotina de sanitização automática via GD (`imageinterlace($im, false)`) e proteção contra exceções em PNGs entrelaçados, prevenindo quebras fatais do FPDF na geração do PDF com fotos de perfil.
        - **Deploy & Teste:** Implantado na VPS1 e validado ao vivo (HTTP 200 e geração de PDF com 308 KB com fotos e certificações atestadas no stream).

- **07/11/2026 - Estruturação de Múltiplas Trilhas de Especialidades (`candidatos_especialidades`), Mapeamento de FOTOGRAFIA SENAI e Registro da ALESP:**
    - **Criação da Tabela Centralizadora de Especialidades (`candidatos_especialidades`):**
        - Criada a tabela tanto na VPS1 (produção) quanto no MySQL local, com campos `id`, `candidato_id`, `especialidade`, `data_capacitacao`, `turma`, `observacao`, `criado_em` e constraint única (`candidato_id`, `especialidade`).
    - **Povoamento das Especialidades Ativas:**
        - **Trilha AMEDJ (25 formandos vinculados):** Mapeados todos os DJs formados nas turmas 1, 2, 3 e participações oficiais em mesa de som (Caio Camargo, Caio Henrique, Daniel Chusyd, Danielle Carnavale, Felippe Vieira, Giovana Monden, Isabelle Maia, Isadora Brigo, João Paulo Marques, Juliana Bessa, Larissa Pelarin, Leandro Cunha, Leandro Palhares, Luiz Guilherme, Matheus Gabrielli, Paulo de Souza, Raphael Konno, Anna Gabriela, Henry Dal Zotto, João Paulo Moreira, Lucas Antongiovanni, Marcella Provenzano, Patrick Gibim, Carolina Kanashiro, Alessandra Chiocchetti).
        - **Trilha FOTOGRAFIA SENAI (13 formandos vinculados):**
            - *Turma 1 - SENAI (Set/Out 2025 - Evento #29):* Isadora Brigo (69), João Paulo Moreira Rodrigues Leite (221), Leandro Ferreira Palhares (204), Luiz Renato Justo Daniel (45), Marcella Provenzano Daniel (106).
            - *Turma 2 - SENAI (Fev/Mai 2026 - Eventos #31 e #32):* Beatriz vitória de Jesus Rocha (233), Carolina Kanashiro Silva (104), Gustavo Henrique Albuquerque Caiado (71), Juliana Bessa Adorno (14), Lucas Andrade Antongiovanni (231), Patrick Romano Gibim (234), Pedro Cardeal Salvadori (209), Rafaela Fiori Ramos (91).
            - *Exclusão por Não Conclusão:* Aluna Cibele Andaluz E Dias (26) não concluiu o curso por motivos de saúde e adaptação, não recebendo a habilitação técnica, conforme diretriz da coordenação.
    - **Registro Retroativo da Solenidade ALESP 20/03/2026 (`eventos_marcados` / `horarios`):**
        - Cadastrada a ALESP como parceiro institucional na tabela `empresas`.
        - Cadastrado o Evento #78 na VPS1 (e #69 no Local) *"Solenidade ALESP - Dia Internacional da Síndrome de Down"* com horário #204 (18:00 às 21:00, 7 vagas, valor R$ 0,00, voluntário, `status_evento = 'realizado'`, `rodizio_processado = 1`), preservando a imunidade de fila e documentando a apresentação histórica dos AMEDJs e discurso solene no Plenário 9 de Julho.

- **07/11/2026 - Cadastro de Novo Evento: Chegada do Papai Noel no Morumbi Town (AMEDJs) & Atualização da Downlândia:**
    - **Criação do Evento #77 (`eventos_marcados`):**
        - Cadastrado o evento *"Chegada do Papai Noel no Morumbi Town - AMEDJs"* (`id: 77`, slug: `chegada-papai-noel-morumbi-town-2026`) agendado para **14/11/2026 das 13:30 às 16:00** no Morumbi Town Shopping (Av. Giovanni Gronchi, 5930).
        - Apresentação de 30 minutos (14:30 às 15:00) com 1h de antecedência para montagem/passagem de som com o DJ Pedro Vieira e desmobilização.
        - Apresentação voluntária (sem remuneração, diária R$ 0,00).
        - Vinculada a imagem existente do shopping (`imagem_id: 98` - `img/morumbi_town.jpg`) e link do Google Maps.
    - **Criação do Turno de Disponibilidade (`horarios`):**
        - Criado o horário `id: 203` associado ao evento 77 e à empresa 350, configurado com **4 vagas** para *"apresentação AME DJ"* em status aberto (`preenchido = 0`), entrando no ar imediatamente em `https://projetoame.org/atendentes`.
    - **Atualização do Parceiro DOWNLANDIA (`empresas` e `contatos`):**
        - Empresa ID 350 atualizada com o contato principal da **Pâmela Galvão (Pâm)** — WhatsApp/Tel: `(11) 94792-4609`, cargo Coordenadora, marcando `is_parceiro = 1` e `is_contratante = 1`.
        - Na tabela `contatos`, foi preservado o histórico anterior (`LUIS HENRIQUE MENEGUELLI 08794832889`) e registrado o novo contato formal da Pâmela Galvão, suportando múltiplos contatos por contratante.
        - Sincronização executada na VPS1 (produção) e replicada na base local.

- **07/11/2026 - Auditoria de Envio de Formulário, Detecção de IP Real e Blindagem de Disponibilidade (`pages/atendentes.php`):**
    - **Diagnóstico do Incidente:** Usuário relatou o recebimento de 4 e-mails consecutivos da atendente Senielly Costa Silva (responsável Maria Cicera Alves Da Silva) com bloco de disponibilidade vazio e IP `191.101.235.83`. A responsável havia entrado em contato perguntando o motivo de ter recebido aquela mensagem.
    - **Causas Raiz Identificadas:**
        1. **Falso IP no Log de Auditoria:** O script utilizava `$_SERVER['SERVER_ADDR']`, imprimindo o IP do próprio servidor de hospedagem Hostinger da VPS1 (`srv775980.hstgr.cloud`), mascarando o visitante real (um celular Android via Google Chrome).
        2. **Disparo Quádruplo por Cliques Múltiplos:** O botão "Enviar" não possuía trava de duplo clique nem desabilitação no client-side; devido à latência da conexão SMTP autenticada TLS (2-3s), o usuário tocou repetidamente no botão.
        3. **Falta de Contexto no E-mail ao Responsável:** O formulário envia cópia automática para o e-mail cadastrado, porém sem aviso explícito de que se tratava de um comprovante automatizado gerado por ação no site, levando a mãe a acreditar que se tratava de um contato manual da coordenação.
        4. **Formulário Ativo sem Eventos:** O formulário permitia submissão mesmo quando nenhum evento futuro estava disponível na grade.
    - **Melhorias e Blindagens Implementadas:**
        - **Função Global de Resolução de IP (`include/funcoes.php`):** Criada `obter_ip_visitante()` com priorização de `HTTP_CF_CONNECTING_IP` (Cloudflare), `HTTP_X_FORWARDED_FOR` e `REMOTE_ADDR`. Propagada a correção também para `pages/atualizar_email.php` e `pages/legal.php`.
        - **Bloqueio de Formulário sem Eventos:** Caso não existam eventos ativos (`final >= CURDATE()`), a página exibe o aviso institucional *"Nenhum evento programado. Aguarde nova programação"* e oculta completamente o `<form>` e os campos de envio. No backend, requisições POST sem eventos ativos são sumariamente rejeitadas.
        - **Validação de Seleção Mínima de Horário:** Bloqueia submissão se nenhum horário for marcado, tanto no front-end (alerta JS) quanto no PHP, impedindo gravações vazias ou e-mails em branco.
        - **Trava Anti-Múltiplos Cliques:** Desabilitação imediata do botão ao enviar com indicador visual de progresso (*spinner* + "Enviando...").
        - **Clareza no E-mail de Confirmação:** Inclusão de banner no topo destacando *"Comprovante de envio pelo site — Recebemos através do site projetoame.org o registro de disponibilidade para o atendente..."* e assunto com prefixo explícito `[Projeto AME] Comprovante de Disponibilidade: {Nome}`.
    - **Deploy & Homologação:** Arquivos validados com `php -l`, implantados via SCP na VPS1 (`projetoame.org`), permissões ajustadas (`chown projetoame:projetoame`) e testados em produção com resposta HTTP 200 limpa e mensagem de agenda vazia ativa.

- **09/10/2026 - Envio de Proposta à FCEM e Correção/Modernização da Rota `/eventos`:**
    - **Articulação com a FCEM (FEBRATÊXTIL):** Concluído e enviado o e-mail institucional ao Sr. Ricardo (Gerente de Projetos Especiais da FCEM - `ricardo@fcem.com.br`), com cópia para Regina e Paulo Addair, formalizando o histórico de parceria na FEBRATÊXTIL e detalhando a proposta de capacitação dos jovens do Projeto AME em modelagem/desfiles de moda inclusiva.
    - **Diagnóstico e Correção da Rota `/eventos`:**
        - **Causa Raiz:** A página `pages/eventos.php` era um arquivo legado pré-2023 ("Converte telefones") que consultava uma tabela legada `eventos` com colunas obsoletas (`codigo`, `feira_completo`), bloqueava o acesso público redirecionando para `/restrito` (exigia `nivel >= 3`), gerava duplicação de cabeçalhos HTML (`html_head.php` do roteador + `head-table.php` interno) e quebrava o layout.
        - **Solução Implementada:** O arquivo `pages/eventos.php` foi completamente refatorado e modernizado:
            - **Visão Pública (Visitantes / Famílias / Contratantes):** Carrega nativamente a vitrine institucional completa de atividades (`pages/atividades.php`), exibindo indicadores de impacto, cards de feiras futuras confirmadas, histórico de eventos passados e CTAs de contratação e portal.
            - **Visão Administrativa (Coordenadores com nível >= 3):** Exibe a tabela operacional conectada à tabela oficial `eventos_marcados`, com contagem dinâmica de atendentes escalados via `disponibilidade` + `horarios`, status em tempo real, badges de tipo (Trabalho/Curso) e links diretos para a gestão de escalas (`/admin/escala?evento_id=X`) e visualização pública.
        - **Deploy & Homologação:** Validado via `php -l`, implantado na VPS1 em `/home/projetoame/public_html/pages/eventos.php` e testado com retorno HTTP 200 limpo e sem erros.

- **07/10/2026 - Convocação da AGO Híbrida 2026, Lançamento do AMEDJs e Dossiê de Patrocínio LOVE Coffee:**
    - **Edital de Convocação da AGO (Híbrida — 17/10/2026):**
        - Redigido e publicado o edital de convocação para a Assembleia Geral Ordinária e Extraordinária a ser realizada no dia 17/10/2026 no modelo híbrido (Auditório do SENAI Theobaldo de Nigris + ambiente virtual no Google Meet).
        - Ordem do dia contemplando: ratificação da AGO de 04/10/2024, prestação de contas do biênio 2024–2026, reforma estatutária global artigo por artigo (com inclusão dos Blocos VI de marcas/derivados e XI de gestão profissional CLT), aprovação do Regimento Interno/Livro de Associados, eleição e posse da Diretoria/Conselho Fiscal 2026–2028 e autorização expressa para operação dos projetos derivados AMEDJs e LOVE Coffee.
        - Artefatos gerados: `EDITAL_CONVOCACAO_AGO_17OUT2026.md`, versão compilada `.docx` via Pandoc e página web pública em `pages/edital_ago_2026.php` no ar em `https://projetoame.org/edital_ago_2026`.
    - **Lançamento do Projeto Derivado AMEDJs (`https://amedjs.ong.br`):**
        - Criado o repositório e landing page oficial para contratação B2B do coletivo de DJs com Síndrome de Down e neurodivergentes.
        - Destaque para as 3 turmas capacitadas com o instrutor DJ Pedro Vieira nas dependências do SENAI Theobaldo de Nigris.
        - Formulário B2B de solicitação de orçamentos, contraste dark com tipografia estilizada, botão "Fale com a nossa equipe" direcionando para a instância oficial do WhatsApp da AME (`5511961631200`) e CNPJ institucional `32.131.752/0001-88`. Deploy concluído no Virtualmin da VPS1 com HTTPS via Cloudflare.
    - **Dossiê Comercial de Patrocínio ESG do LOVE Coffee (`https://lovecoffee.ong.br`):**
        - Elaborada proposta institucional completa para captação de patrocínio junto a marcas de café, bebidas e tecnologia de barismo (`PROPOSTA_PATROCINIO_LOVE_COFFEE_2026.md` e `.docx`).
        - Estruturação em 4 cotas (Master Naming Rights, Equipamentos/Tecnologia, Insumos e Apoiador "Adote uma Turma de Baristas"), com regras de conformidade e segregação contábil.


- **30/09/2026 - Correção da Frequência no 3º Curso de DJ (#73) e Aprimoramento da Interface de Chamada por Aula/Turno (`pages/adminescala.php`, banco `presenca`):**
    - **Diagnóstico da Inconsistência:** No 3º Curso de DJ (evento #73), haviam ocorrido 3 aulas (15/09, 22/09 e 29/09), porém no banco de dados apenas a Aula 1 (horário 196) possuía registros inseridos na tabela `presenca`. No modal de presenças, ao navegar para as abas das aulas 2 e 3, o checkbox vinha pré-marcado visualmente por default (`isChecked = true`), dando a falsa impressão ao usuário de que já estavam gravadas no sistema, enquanto o badge de cálculo real marcava 1/4 aulas (25%). Além disso, a troca de abas no modal descartava alterações locais e exigia múltiplos reloads de página.
    - **Regularização de Dados no Banco (VPS1):**
        - Inseridos e confirmados os registros de presença dos 8 alunos nas Aulas 2 (horário 197 - 22/09) e 3 (horário 198 - 29/09) na tabela `presenca` com `presente = 1`, `valor_pago = 0.00` e `confirmadopor = 'coordenacao'`.
        - A frequência de todos os 8 alunos (Marcella, Caio, Isadora, Patrick, João Paulo, Lucas, Henry e Anna Gabriela) passou imediatamente para **3/4 aulas (75%)**, qualificando-os como **Aptos p/ Certificado Pleno** (linha de corte de 75%).
    - **Aprimoramento da Interface de Presenças (`pages/adminescala.php`):**
        - **Badges de Status nos Pills de Aulas/Turnos:** Cada botão de aula agora exibe seu status em tempo real: Salvo com contagem (`✔ 8`), Pendente para aulas passadas não gravadas (`clock Pendente`) ou Futura (`calendar Futura`).
        - **Banners Informativos por Horário:** Banner verde superior destacando presenças confirmadas no banco ou banner amarelo de alerta indicando que a aula ainda está pendente de confirmação.
        - **Persistência de Estado Local em Memória (`localPresencasMap`):** O usuário pode navegar entre aulas e alternar checkboxes sem perder seleções feitas em outras abas.
        - **Gravação Assíncrona via AJAX (sem recarga forçada):** O botão de salvar grava no banco, recalcula imediatamente os totais, porcentagens e badges de certificado na tela, atualiza os pills e exibe mensagem de sucesso sem fechar o modal. Ao fechar o modal, a tabela principal da escala é sincronizada.
        - **Rótulo Dinâmico no Botão de Ação:** O texto do botão reflete exatamente a aula selecionada (ex: *"Confirmar Presenças da Aula 2"* ou *"Confirmar Presenças (Todos os Horários)"*).
    - **Deploy & Homologação:** Código implantado na VPS1 (`projetoame.org`), validado com `php -l` e conferido no banco de dados e nos atestados.

- **30/09/2026 - Formalização Institucional e Jurídica em Atestados e Certificados (`pages/gerar_atestado.php`, `pages/atestados.php`):**
    - **Demanda:** Atestados de matrícula, certificados de conclusão e declarações parciais emitidos pelo sistema utilizavam apenas o nome fantasia *"PROJETO AME - Atendentes Muito Especiais"*, sem menção à Razão Social de registro em cartório nem ao CNPJ da entidade no timbrado e na assinatura.
    - **Reestruturação do Documento Oficial (`pages/gerar_atestado.php`):**
        - Criada a classe especializada `AtestadoPDF extends PDF` com layout de papel timbrado institucional formal:
            - **Cabeçalho Timbrado Oficial:** Logotipo colorido oficial do Projeto AME, Razão Social completa: **ASSOCIAÇÃO BRASILEIRA DE INCLUSÃO PELO TRABALHO**, nome fantasia: **ATENDENTES MUITO ESPECIAIS — PROJETO A.M.E.**, **CNPJ nº 32.131.752/0001-88**, qualificação de entidade civil sem fins lucrativos e canais oficiais de contato e transparência (`contato@projetoame.org`, `https://projetoame.org`).
            - **Faixa Divisória Dupla Estilizada:** Traço institucional com as cores oficiais (dourado/âmbar `#d97706` e azul `#1e3a8a`).
            - **Corpo Textual Formalizado:** O texto de todos os tipos de documentos (Confirmação de Matrícula, Certificado Pleno e Declaração de Horas Parciais) passou a qualificar formalmente a pessoa jurídica outorgante, seus fins estatutários e os dados completos do aluno/atendente (Nome e CPF).
            - **Bloco de Assinatura Centralizado:** Assinatura gráfica do Presidente sobreposta à linha de assinatura elegante, identificação nominal: **Paulo Addair Daniel Filho - Presidente**, Razão Social da entidade e CNPJ oficial.
            - **Rodapé Institucional:** Marcação oficial de emissão eletrônica pelo sistema e paginação contínua em todas as folhas.
    - **Interface de Gestão (`pages/atestados.php`):**
        - Atualizado o cabeçalho da página de gerenciamento de atestados com a Razão Social completa e o CNPJ nº 32.131.752/0001-88.
    - **Deploy & Validação:** Arquivos validados com `php -l`, sincronizados para a VPS1 (`projetoame.org`) e homologados.

- **30/09/2026 - Otimização de Viewport e Rolagem Interna em Modais (`modal-dialog-scrollable`):**
    - **Diagnóstico do Overflow em `#presencasModal`:** Em telas convencionais ou notebooks (1366x768 ou 1080p com barras do navegador), a lista de presença com 8+ alunos somada ao switch de rodízio, alerta explicativo, pills de horários e botões de ação ultrapassava a altura da viewport (`100vh`), empurrando os participantes inferiores e o botão *"Confirmar Presenças e Atualizar Rodízio"* para fora da tela.
    - **Correção em `pages/adminescala.php`:**
        - Adicionada a classe `modal-dialog-scrollable` nos modais `#presencasModal`, `#credenciamentoModal`, `#diariasModal`, `#contratanteModal` e `#messageModal`.
        - Implementada estilização CSS dedicada com `max-height: calc(100vh - 3.5rem)`, fixação de header/footer (sticky) e barras de rolagem elegantes (`::-webkit-scrollbar`).
        - Aplicado `max-height: 52vh; overflow-y: auto;` na lista `#presencas-candidatos-list`, permitindo que os controles superiores (switch de rodízio e seleção de aulas/turnos) e os botões inferiores fiquem permanentemente visíveis e acessíveis na tela.
        - Compactado o padding vertical (`py-2 px-3`) dos cards dos alunos e ajustada a imagem para `42x42`, acomodando confortavelmente mais alunos por tela.
        - Aplicado `max-height: 60vh; overflow-y: auto;` com `table-sticky-header` na Ficha de Credenciamento (`#credenciamentoModal`) e `max-height: 55vh; overflow-y: auto;` com cabeçalho fixo na Folha de Diárias (`#diariasModal`).
    - **Varredura e Padronização Global em Demais Modais do Sistema:**
        - Auditados e atualizados com `modal-dialog-scrollable` todos os modais do projeto:
            - `pages/adminprospeccao.php` (`#modalContato` - registro de interação com leads)
            - `pages/adminindex.php` (`#runFolderModal` - processamento de pastas de eventos)
            - `pages/meuperfil.php` (`#inviteModal` - convite de co-responsável)
            - `pages/prospects.php` e `pages/prospect.php` (`#mensagemModal` - envio de mensagens aos prospects)
            - `CRM/events/index.php` (`#addEventModal` - cadastro de novos eventos)
            - `CRM/exhibitors/index.php` (`#addExhibitorModal` - cadastro de expositores)
            - `CRM/kanban/index.php` (`#newOpportunityModal` - criação de oportunidades no pipeline)
            - `CRM/promoters/index.php` (`#addPromoterModal` - cadastro de promotores de feiras)
    - **Deploy & Validação:** Todos os 10 arquivos validados sintaticamente (`php -l`), implantados na VPS1 de produção e homologados.

- **30/09/2026 - Controle de Presença por Horário/Aula, Certificação com Linha de Corte e Folha de Diárias (PIX):**
    - **Reestruturação do 3º Curso de DJ (Evento #73):**
        - O curso foi reestruturado no banco de dados para contemplar suas 4 aulas oficiais (todas as terças-feiras das 14:00 às 15:30: Aula 1 em 15/09, Aula 2 em 22/09, Aula 3 em 29/09 e Aula 4 em 06/10).
        - Os horários 196 (ajustado), 197, 198 e 199 foram criados em `horarios`, e todos os 8 alunos inscritos foram escalados em todas as aulas.
    - **Migração e Modelagem de Dados (VPS1 & `include/funcoes.php`):**
        - Tabela `presenca`: adicionados os campos `horario_id INT(11) NULL` e `valor_pago DECIMAL(10,2) NOT NULL DEFAULT 0.00`, com índice único redefinido para `idx_evento_cand_horario (evento_id, candidato_id, horario_id)`.
        - Tabela `eventos_marcados`: adicionados `linha_corte_presenca INT NOT NULL DEFAULT 75` e `valor_diaria_padrao DECIMAL(10,2) NOT NULL DEFAULT 200.00`.
        - Tabela `horarios`: adicionado `valor_diaria DECIMAL(10,2) NULL DEFAULT NULL`.
        - Rotina de auto-healing em `include/funcoes.php` atualizada para garantir essas colunas e índices em qualquer ambiente.
    - **Backend API (`include/api_escala.php`):**
        - `get_escala_details`: retorna presenças indexadas por `horario_id`, dados bancários (`PIX`, `CPF`, `Telefone`), calcula métricas em tempo real por participante (`total_presencas`, `total_escalas`, `frequencia_pct`, `apto_certificado`, `total_valor_diarias`).
        - `confirmar_presencas`: suporta chamadas granulares por `horario_id`. Em cursos, mantém o rodízio de trabalho congelado (`realizar_rodizio = 0`). Em eventos de trabalho, calcula as diárias devidas conforme as presenças confirmadas.
    - **Interface da Escala (`pages/adminescala.php`):**
        - Seletor dinâmico em Pills para navegar entre as aulas/turnos no modal de presenças (`#presencasModal`).
        - Badges dinâmicos indicando frequência percentual e elegibilidade ao certificado por aluno.
        - Criação do modal e botão *"Folha de Diárias (PIX)"* (`#diariasModal`): listagem consolidada de turnos trabalhados, valor da diária, total a pagar, exibição da chave PIX com botão de cópia com 1 clique, cópia de resumo para WhatsApp e exportação TSV para Excel.
    - **Emissão de Atestados e Certificados (`pages/atestados.php`, `pages/gerar_atestado.php`):**
        - Confronto dinâmico da frequência com a linha de corte do evento (75%).
        - Participantes com frequência $\ge 75\%$: emite **Certificado de Conclusão / Atestado de Participação Plena**.
        - Participantes com frequência $< 75\%$: emite **Declaração de Horas Parciais**, discriminando a carga horária cumprida com ressalva institucional de que a participação parcial não confere o certificado pleno.
    - **Deploy & Validação:** Arquivos sincronizados na VPS1 (`public_html`), verificados com `php -l` e validados via requisições com dados reais.

- **30/09/2026 - Correção da Sincronização de Escala com Modal de Presenças e Rodízio (`pages/adminescala.php`, `include/api_escala.php`):**
    - **Diagnóstico da Mensagem de Alerta:** Ao clicar no botão "Confirmar Presença (No Dia / Pós-Evento)", o sistema exibia o alerta *"Nenhum atendente está marcado como escalado para este evento."*, mesmo com o usuário tendo acabado de marcar os candidatos na tabela. A causa raiz era que a função `attachPresencasListener(dataDetails)` inspecionava apenas a cópia em memória inicial (`dataDetails`) capturada no carregamento da página, sem verificar os checkboxes marcados ao vivo no DOM (`input[type="checkbox"]:checked`) nem o estado dinâmico atualizado.
    - **Solução no Frontend (`pages/adminescala.php`):**
        - Implementado listener em tempo real nos switches da tabela que sincroniza imediatamente qualquer clique com o objeto global `currentEscalaData`.
        - A rotina de abertura do modal de presenças agora inspeciona simultaneamente os switches checados no DOM (`checkedCandIds`) e o estado em memória (`activeData.candidatos`), garantindo que todos os participantes marcados apareçam no modal `#presencasModal`.
        - No salvamento das presenças, o frontend agora também envia o mapa de candidatos selecionados na tabela (`escalados: escaladosObj`), garantindo persistência atômica.
    - **Sincronização no Backend (`include/api_escala.php`):**
        - A action `confirmar_presencas` agora assegura automaticamente que todos os participantes que tiveram presença confirmada recebam `escalado = 1` na tabela `disponibilidade` para os horários do evento, mantendo escala, ficha de credenciamento e presenças em perfeita consonância.
    - **Deploy & Homologação:** Arquivos validados com `php -l` na VPS1 e commitados/enviados no branch `staging`.

- **30/09/2026 - Correção da Rota de Moderação (`/admin/ativarcandidato`) e Classificação de Treinandos no Curso de DJ:**
    - **Diagnóstico da Falha na Ativação:** O botão de moderação rápida enviado por e-mail (`https://projetoame.org/admin/ativarcandidato/{id}`) retornava o erro *"Ops! ID de candidato inválido."* porque `pages/adminativarcandidato.php` lia `$parametros[1]`. Ao acessar com o prefixo `/admin/...`, o Front Controller `index.php` preenche `$parametros[0] = 'admin'`, `$parametros[1] = 'ativarcandidato'` e o ID em `$parametros[2]`. Como `$parametros[1]` não era numérico, o script abortava sem ativar o candidato.
    - **Correção da Rota, Atribuição de Rodízio e Moderação Dupla (`pages/adminativarcandidato.php`, `pages/inscrever.php` e `pages/excluircandidato.php`):**
        - Tratada a extração do ID verificando `$parametros[2]` (chamadas via `/admin/`), `$parametros[1]` (chamadas diretas) e parâmetros GET (`$_GET['candidato_id']` / `$_GET['id']`).
        - Ao ativar o candidato, caso este possua `rodizio <= 0` ou nulo, o script calcula e atribui automaticamente o próximo número na fila (`MAX(rodizio) + 1`), inserindo o participante diretamente na fila ativa.
        - Implementado suporte a aprovação direcionada: `/admin/ativarcandidato/{id}?status=treinando` (`ativo = 0`) ou `?status=atendente` (`ativo = 1`), com comutador interativo na tela de confirmação permitindo alternar entre Treinando e Atendente Pleno em 1 clique.
        - O e-mail de notificação de nova inscrição (`inscrever.php`) foi atualizado para oferecer os dois botões: *"🎓 Aprovar como Treinando"* e *"⭐ Aprovar como Atendente"*.
        - Mesma robustez de extração de ID aplicada em `pages/excluircandidato.php`.
    - **Classificação dos Alunos do 3º Curso de DJ (Evento #73):**
        - O evento conta com 8 alunos com disponibilidade registrada:
          - **Atendentes Plenos (`ativo = 1`):** Isadora Brigo (#69, rodízio 16), Caio Henrique (#47, rodízio 17), Marcella Provenzano (#106, rodízio 24) e Patrick Romano (#234, rodízio 26).
          - **Treinandos (`ativo = 0`):** João Paulo Moreira Rodrigues Leite (#221, rodízio 51), Lucas Andrade Antongiovanni (#231, rodízio 52), Henry Rodrigues Dal Zotto (#230, rodízio 67) e Anna Gabriela Moreira e Faria (#243, rodízio 123).
        - Registrado no histórico/qualificações de Lucas Andrade Antongiovanni (`candidatos.detalhes`): *"Treinamento prático realizado na FEBRATEXTIL (pendente do curso básico de capacitação)."*
    - **Homologação:**
        - Verificação em `api_escala.php` para o evento #73 confirmou que **todos os 8 alunos** constam como participantes com `is_disponivel = 1`, devidamente divididos entre Atendentes e Treinandos, prontos para seleção e emissão de atestados.

- **29/09/2026 - Preservação de Rodízio em Atividades de Capacitação (Cursos & Treinamentos):**
    - **Regra de Negócio Implementada:** Cursos e capacitações (como o 3º Curso de DJ) não representam atividades de trabalho e, portanto, a presença dos participantes não deve rotacionar a fila de oportunidades de atendimento.
    - **Interface Administrativa (`pages/adminescala.php`):**
        - Inserido switch comutador "Realizar Rodízio ao Confirmar Presenças" no modal de confirmação de presenças pós-evento (`#presencasModal`).
        - Detecção inteligente automática: quando o evento for de capacitação (`tipo = 'Curso'` ou `tipo_evento = 'curso'`), o switch inicia **desmarcado por padrão**, alterando o botão de confirmação para *"Confirmar Presenças (Sem Alterar Rodízio)"* e exibindo alerta contextual. Em eventos de trabalho, permanece ativado por padrão, com total liberdade para alternância manual.
    - **Backend & Auditoria (`include/api_escala.php`):**
        - Action `confirmar_presencas` atualizada para respeitar `realizar_rodizio`.
        - Quando desmarcado, registra a presença na tabela `presenca` e audita o log em `historico_rodizio` (`curso_presenca`), mantendo o número de rodízio dos participantes 100% inalterado.
        - Tratamento de campos da tabela `presenca` para garantir persistência robusta em modo estrito.
    - **Deploy & Homologação:** Código sincronizado na VPS1, verificado com `php -l` e validado com simulação transacional (rollback).

- **29/09/2026 - Mapeamento, Integração Visual e Melhorias no Módulo de Atestados & Certificados:**
    - **Localização e Diagnóstico:** Identificado que o sistema de emissão de atestados e confirmações de matrícula já estava implementado em `pages/atestados.php` e `pages/gerar_atestado.php` (com geração via FPDF e assinatura digital da presidência), porém não estava acessível na interface por ausência de links no menu.
    - **Acessibilidade na Interface (UI/UX):**
        1) Inserido item "Atestados & Certificados" no menu lateral administrativo (`include/admin_sidebar.php`).
        2) Inserido botão de ação rápida "Atestado" em cada linha da tabela do Casting (`pages/casting.php`), permitindo acesso em 1 clique direto para o aluno selecionado (`/atestados/{candidato_id}`).
        3) Inserido atalho para "Atestados" no menu dropdown do usuário logado (`include/nav.php`) para gestores com nível >= 3.
    - **Aprimoramentos no PDF & FPDF:**
        - Em `include/funcoes-fpdf.php`, adicionado suporte às tags `<p>` e `<li>` no interpretador `WriteHTML`, garantindo que listagens de cronogramas e datas quebrem linhas com marcadores (`- `) e recuo adequado.
        - Em `pages/gerar_atestado.php`, corrigido erro de concordância textual ("Perfocendo" corrigido para "Perfazendo uma carga horária...").
    - **Mapeamento do 3º Curso de DJ para Eventos (Evento #73):** Identificado que a candidata Marcella Provenzano Daniel (`candidato_id: 106`) está matriculada no evento #73 (`horarios: 196`). Atestado de Matrícula funcional imediatamente via `/atestados/106`, e estrutura para Atestado de Participação detalhado mapeada.
    - **Deploy & Validação:** Arquivos sincronizados para VPS1 via SCP e validados com `php -l` sem erros de sintaxe.

- **29/09/2026 - Correção Crítica do Sistema de Autenticação (Login), Endpoints AJAX e Revisão do Casting:**
    - **Diagnóstico da Causa Raiz:** O endurecimento de segurança aplicado em 26/09/2026 havia introduzido a diretriz `Require all denied` em `/home/projetoame/public_html/include/.htaccess` na VPS1, sob a premissa de que a pasta apenas continha scripts de backend lidos via `include_once`. Contudo, a arquitetura do Projeto AME consome scripts em `include/` diretamente via requisições HTTP (o form do `login.php` submete para `include/valida.php`, e painéis administrativos como `adminatividades.php` usam DataTables AJAX apontando para `include/lista_todos_eventos.php`). Isso causava retorno imediato de **HTTP 403 Forbidden**, impedindo completamente o login de qualquer usuário e quebrando carregamento de tabelas administrativas e webhooks de automação (`api_ame_pautas.php`).
    - **Correção da Governança no `.htaccess`:** Atualizado `/home/projetoame/public_html/include/.htaccess` (e espelhado no repositório) para desativar listagem (`Options -Indexes`), manter bloqueio estrito a arquivos de dados e scripts não-web (`.sql`, `.py`, `.env`, `.bak`, `.log`, `.token`, `.sh`, `.json`, `.md`), mas conceder explicitamente permissão para execução de scripts `.php` via HTTP (`<FilesMatch "\.php$"> Require all granted`).
    - **Aprimoramento de Login & Redirecionamento:** Em `include/valida.php` e `pages/login.php`, tratado o parâmetro `$ref` para evitar loops de redirecionamento para o próprio `/login` ou destinos em branco; login com sucesso agora redireciona com fallback seguro para `/admin` (se nível >= 3) ou `/meuperfil`. Cast de segurança adicionado ao cookie `(int)$usuario_id`.
    - **Revisão e Limpeza do Casting (`pages/casting.php`):** O bloco de inicialização do DataTables e filtros de status foi escopado para renderizar exclusivamente quando o usuário possui nível de permissão autenticado (`$_SESSION['nivel'] >= 3`), eliminando erros de console que ocorriam quando a tela era acessada por usuário não logado (`restrito.php`).
    - **Validação Efetiva em Produção:** Testes via HTTP confirmaram `include/valida.php` processando login (HTTP 302 sem 403), `include/lista_todos_eventos.php` respondendo JSON (HTTP 200 OK), `include/api_ame_pautas.php` respondendo autenticação interna (HTTP 401 ao invés de 403), e arquivos sensíveis como `migrations.sql` devidamente protegidos (HTTP 403 Forbidden). Usuário `pauloaddair` verificado no banco com nível 5 (super-admin).

- **15/09/2026 - ENCERRAMENTO DA SESSÃO DE GOVERNANÇA — relatório de handoff e roteiro de retomada:**
    - **Contexto:** Paulo encerrou o atendimento solicitando atualização documental e um relatório das orientações. Criado `RELATORIO_ENCERRAMENTO_GOVERNANCA_15SET2026.md` (raiz do projeto, whitelist no `.gitignore`) consolidando: decisão de adiar a AGO para **03/10/2026** (edital até **25/09**); achados do estatuto; **sequência obrigatória de quórum** (instalar com base atual → reforma → Regimento Interno → **só então** admitir); parecer sobre a **ratificação** da ATA de 04/10/2024 e averbação conjunta; composição do **Conselho Consultivo** (Marisa Evangelista 2018–2020 + Paulo 2020–2024); **Bloco XI — gestão profissional remunerada (CLT)** com a restrição do **CEBAS art. 30**; os **11 blocos** da reforma; **14 perguntas em aberto**; **16 riscos**; artefatos produzidos; e **roteiro de retomada em 9 tarefas datadas**.
    - **Estado do repositório:** commits `bff0e68d` (análise integral do estatuto + reforma) e `3df35ac2` (Bloco XI + Conselho Consultivo) enviados para `origin/staging`. Working tree limpo.
    - **Próxima ação bloqueante (prazo duro):** **Livro de Associados até 22/09** → **minuta do edital + advogado até 24/09** → **publicar o edital em 25/09**.
    - **Cópia do relatório em `apoio`:** `F:\01_Projetos\apoio\2026-09-15 — Encerramento Sessão Governança AME.md`.

- **15/09/2026 - Análise Integral do Estatuto + Reforma Estatutária Proposta (MUDANÇA DE RUMO: AGO adiada para início de outubro):**
    - **Mudança de rumo definida por Paulo:** a AGO **não** será em 26/09/2026. Foi **adiada para o início de outubro** (data proposta: **03/10/2026, sábado**), em razão do **fim do mandato 2024–2026 em 17/10/2026**. **Consequência imediata:** o prazo do edital (art. 14, §2º — 7 dias) **deixa de ser 19/09 e passa a ser 25/09/2026** para a data de 03/10. Os documentos `PARECER_CONVOCACAO_ASSEMBLEIA_26SET.md`, `PLANO_FORMALIZACAO_QUADRO_SOCIAL_E_GOVERNANCA.md` e `PLANO_ANALISE_COMPLIANCE_ASSEMBLEIA_26SET.md` continuam válidos no mérito, mas **as datas de 26/09 e os prazos retrocedidos estão superados**.
    - **Descoberta documental decisiva:** localizado o **estatuto completo com camada de texto OCR** em `F:\OneDrive\Projeto A.M.E\01_Institucional_e_Legal\ATA E ESTATUTO ATUAL\PROJETO AME - ESTATUTO - 20240626_181102_OCR.pdf` (6 págs., OCR Adobe Paper Capture, gerado em 15/09/2026). Isso **encerrou o bloqueio** de 09/09 (PDFs do estatuto eram scans sem texto) — extraídos **38 artigos integrais** via `pdftotext`. Achados que estavam pendentes: **art. 8º, §1º — "Votar é direito restrito aos associados família"**; **art. 15, §2º — veda membros de mesma família na Diretoria**; **art. 11, §3º — veda cargo público na Diretoria**; **arts. 10 §1º / 13 III-IV-V citam "Conselho de Administração"**, órgão que não existe no estatuto.
    - **Parecer sobre a ratificação da ATA de 04/10/2024:** **sim, a ratificação é o caminho correto e as duas atas devem ser averbadas no mesmo requerimento** — mas a ratificação **não retroage** e **não substitui o edital de 2024** (a ata de 2026 gera **título registrável novo**, com efeitos *ex nunc*, convalidando os atos de 2024). Estrutura de 6 documentos para requerimento único ao 6º RTDPJ (registro de origem nº 173.633) e cláusula de ratificação redigida para constar da ata.
    - **Achado estratégico de quórum:** como o **art. 8º, §1º restringe o voto aos Associados Família**, manter a AGO com o **quadro social ainda restrito aos fundadores** torna o quórum do art. 13, §1º **trivialmente alcançável** (5 Associados Família → 2 presentes para o mínimo de 30% → 2 votos para 50%+1), **inclusive para alteração estatutária**. Fixada a **ordem dos trabalhos obrigatória** para evitar circularidade: instalar → reforma estatutária → Regimento Interno → **só então** referendar as admissões.
    - **Extração da ATA de 04/10/2024 (texto integral do `.docx`):** 13 presentes, realizada em **2ª chamada às 19h30** (formato híbrido), presidida por Paulo Addair com Regina Justo como secretária; prestação de contas out/2022–set/2024 **aprovada por aclamação** (arrecadado R$ 77.956, gastos R$ 75.500, despesas R$ 10.500 → **saldo negativo de R$ 8.044**; campanha "UMA VAN" R$ 10.935 + rifa R$ 1.000; **saldo em caixa R$ 4.991,10**); alteração do art. 15, §1º (até 5 membros, mín. 4 Família + até 1 Honorário, vedado presidir) e eleição da Diretoria 2024–2026 — **sem qualquer menção a Conselho Fiscal ou Conselho Consultivo**. Lista nominal dos 13 presentes registrada.
    - **Reforma estatutária proposta (10 blocos, artigo por artigo):** I objeto/receita própria · II sede eletrônica e mudança de endereço · III quadro social (Fundadores, direitos, deveres, suspensão, exclusão) · IV **assembleia híbrida/eletrônica, voto por procuração, convocação por meios eletrônicos, mesa e fim do conflito Diretoria × Conselho Consultivo** · V Diretoria (composição, **atenuação da regra de parentesco**, cargos adicionais, assinaturas, conflito de interesses) · **VI artigo novo 4º-A — marca, propriedade intelectual, licenciamento, produtos (álbuns, figurinhas, mochilas, necessaires, cadernos, agendas) e uso de imagem** · VII Conselho Fiscal (parentesco, prazo de parecer, vacância) · VIII Conselho Consultivo (presidência, atribuições, até 15 membros, ex-presidentes) · IX LGPD/transparência/voluntariado/certificações · X prazos e disposições.
    - **Artefatos criados:** `ESTATUTO_VIGENTE_TEXTO_INTEGRAL.md` (38 artigos integralmente transcritos do OCR, para uso do advogado) e `ANALISE_ESTATUTO_E_REFORMA_2026.md` (parecer de ratificação, novo calendário da AGO, mapa artigo por artigo, 10 blocos de reforma com redação proposta, ordem do dia de 11 itens, 12 riscos e 10 perguntas de decisão) + cópia geral em `F:\01_Projetos\apoio\2026-09-15 — Análise Estatuto e Reforma AME.md`. Textos brutos de OCR preservados em `scratch/` (`estatuto_OCR_raw.txt`, `estatuto2022_FINAL.txt`).
    - **Composição do Conselho Consultivo definida (art. 26, §2º):** ex-presidentes identificados por Paulo — **Marisa Evangelista (2018–2020, primeira presidente)** e **Paulo Addair Daniel Filho (2020–2022 e 2022–2024)**. Novos riscos mapeados: (a) **Paulo passa automaticamente ao Conselho Consultivo em 17/10/2026** se não se reeleger — órgão **não deliberativo e sem voto** (risco de perda de comando da assembleia, mitigado pela cláusula do Bloco VIII.1); (b) falta o **nome civil completo** de Marisa (buscar nas ATAs de 2018/2020) e a lista de **entidades** (UBRAFE, WTC/Sheraton, SENAI/Theobaldo de Nigris, ABEOC).
    - **Novo Bloco XI da reforma — GESTÃO PROFISSIONAL REMUNERADA (CLT):** Paulo pediu parecer sobre contratar **diretor/gestor administrativo CLT** para prospecção e administração, remunerado pela monetização/patrocínios, **sem** que sejam membros da Diretoria ou dos Conselhos. **Veredito: viável, e a arquitetura proposta é a correta.** Fundamentos: (i) a vedação do **art. 11, §1º** alcança **dirigentes** (Diretoria e Conselhos), **não** empregados; (ii) o **art. 16, V** já autoriza *"admitir, contratar e dispensar funcionários"* — falta apenas disciplina; (iii) 🔴 **restrição crítica:** o **CEBAS (Lei 12.101/2009, art. 30) veda a remuneração de dirigentes** — logo, remunera-se **funcionário**, nunca diretor; se o gestor precisar de poderes, usar **procuração/delegação de competência**, não cargo estatutário. Minuta redigida: **art. 11 §§1º e 1º-A a 1º-D** (vedação de **acumulação** governança × emprego, delegação de poderes), **art. 16, XI + §§1º a 3º** (plano de cargos, processo seletivo simplificado, **vinculação de custeio** a monetização/patrocínio/licenciamento, limite anual de despesa com pessoal, relatório mensal/anual), **art. 13, XIII** (aprovar plano e limite de pessoal) e **art. 36, parágrafo único** (remuneração de empregado **não é** distribuição de resultados). Estrutura faseada de implantação: (1) gestor administrativo → (2) captador de recursos → (3) equipe de apoio → (4) assessoria jurídica/contábil. **Riscos anexos:** remuneração variável por captação de recurso público tem vedações legais (validar); MROSC exige **contabilidade segregada** por fonte; Lei 9.608/1998 exige termo de adesão que afaste vínculo do voluntário. **Pendência bloqueante:** levantar o **enquadramento fiscal atual da AME** (CEBAS / Utilidade Pública / OSCIP / imunidade) com o contador antes de fechar a redação.
    - **Riscos abertos:** (a) **art. 15, §1º** — a alteração de 2024 **não averbada** significa que o estatuto registrado **ainda exige 5 Associados Família**, e a Diretoria atual (Paulo, Jorge Pelarin, José Pires, Solange, Alessandra) tem **1 pessoa não-Família** em situação irregular; (b) **art. 15, §2º** — vedação de parentes na mesma Diretoria **provavelmente violada** hoje (Paulo e Regina são cônjuges); (c) conferir se o OCR (que se declara estatuto aprovado em **02/08/2018**) é o **texto consolidado vigente** ou se a ATA/Estatuto de 2022 trouxe versão posterior.

- **09/09/2026 - Plano de Formalização do Quadro Social, Conselhos e Registro Legal (desdobramento do parecer de convocação):**
    - **Gatilhos informados por Paulo:** (a) os **Associados Família nunca foram formalizados** — tecnicamente só os fundadores são reconhecidos; (b) necessidade de **formalizar o Conselho Consultivo**; (c) a **ata de eleição do mandato 2024-2026 não foi registrada**; (d) a **Dra. Marta (advogada signatária do estatuto original) se aposentou** — é preciso novo advogado.
    - **Levantamento documental da fundação (novo):** localizados o **edital de convocação da Assembleia de Constituição (14/08/2017)** e as atas de constituição de **2018** (02/08/2018 e a versão final de 10/07/2018, com cópia do edital de 16/05/2018). O estatuto de constituição (art. 6º) previa **apenas duas categorias — fundador e honorário** — nominando **5 Associados Fundadores**: Paulo Addair Daniel Filho, Jorge Antonio Villalobos Briones, Regina Aparecida Justo Daniel, Maria de Lourdes Campos Bistafa e Alessandro Martins de Oliveira; ingressos posteriores dependiam de **indicação de fundador → proposta à Diretoria → aprovação em Assembleia Geral**.
    - **Consequências mapeadas:** base de quórum irreal/frágil; **Conselho Fiscal provavelmente vago desde out/2024** (reeleito em 2022 com mandato 2022-2024 e **não renovado** na AGO de 04/10/2024); divergência sobre a presidência da assembleia (art. 14, caput, menciona **Conselho Consultivo** — leitura por OCR, a confirmar pelo advogado); averbação do mandato 2024-2026 em aberto e **edital da AGO de 2024 ausente** do acervo.
    - **Artefato criado:** `PLANO_FORMALIZACAO_QUADRO_SOCIAL_E_GOVERNANCA.md` — plano com as 4 frentes (A. quadro social/Livro de Associados; B. Conselhos Consultivo e Fiscal; C. averbação da eleição 2024-2026 com 3 vias alternativas; D. contratação de novo advogado com termo de referência), **proposta de ordem do dia** para o edital de 26/09, cronograma por data e pendências de verificação. Cópia em `F:\01_Projetos\apoio\2026-09-09 — Plano Formalização Quadro Social e Governança AME.md`.
    - **Observação técnica:** o OCR local (modelo de visão `qwen3-vl:30b` via Ollama SOHO) apresentou instabilidade em páginas densas; as regras já extraídas (arts. 12, 13 §1º, 14 §2º/§3º, 29 e 30) foram validadas em render de 300 dpi, e o caput do art. 14 ficou marcado como pendente de confirmação jurídica.

- **09/09/2026 - Parecer de Convocação da Assembleia Geral de 26/09/2026 (análise do acervo legal):**
    - **Análise realizada:** Leitura do acervo `F:\OneDrive\Projeto A.M.E\01_Institucional_e_Legal` (estatuto vigente digitalizado, atas de 2018/2019/2020/2022/2024, edital-modelo, requerimento de averbação ao 6º RTDPJ, situação cadastral RFB e minutas de estatuto). Os PDFs do estatuto não possuem camada de texto — foi necessário OCR local (modelo de visão `qwen3-vl:30b` no Ollama SOHO, com renderização das páginas via `pdftoppm`).
    - **Achado principal:** O **estatuto vigente (art. 14, §2º) exige apenas 7 (sete) dias** de antecedência, com edital **afixado na sede da Associação e no sítio da Associação**, contendo ordem do dia, data e hora. A regra de **15 dias** existe somente na **minuta proposta** (`ESTATUTO SOCIAL projeto ame sugestões Armando e Vanessa (1).docx`), não em vigor. → **Data-limite estatutária: 19/09/2026**; recomendado publicar até **11/09/2026** (margem + prova robusta).
    - **Regras de quórum extraídas (arts. 12, 13, 14, 29, 30):** instalação em 1ª convocação com maioria absoluta dos associados e qualquer número nas seguintes; deliberações por maioria simples; **itens do art. 13 (eleger/destituir conselhos, alterar estatuto, apreciar relatório anual, aprovar orçamento) exigem 50%+1 dos Associados Família presentes com presença mínima de 30% dos Associados Família**; dissolução exige 50%+1 do total.
    - **Lacunas identificadas:** (1) inexistência de **registro/cadastro formal de associados** (bloqueia apuração de quórum — só há `usuarios` 107 e `candidatos` 112, sem categorização estatutária); (2) **edital da AGO de 04/10/2024 ausente** do acervo, embora exigido como anexo da averbação; (3) **AGO de 2025 não localizada** (art. 14 exige assembleia anual — último relatório aprovado cobre até set/2024); (4) **averbação do mandato 2024-2026 em aberto** no 6º RTDPJ (requerimento sem data/protocolo); (5) divergência estatuto × prática sobre quem preside a assembleia (Conselho Consultivo vs. Diretoria); (6) inconsistência de nomenclatura (art. 13 "Conselho de Administração" × art. 15 "Diretoria").
    - **Artefato criado:** `PARECER_CONVOCACAO_ASSEMBLEIA_26SET.md` (raiz do projeto, com transcrições literais dos artigos, calendário de convocação em mermaid, tabela de quórum, checklist de execução e perguntas de decisão) + cópia em `F:\01_Projetos\apoio\2026-09-09 — Parecer Convocação Assembleia 26-09-2026.md`. O `PLANO_ANALISE_COMPLIANCE_ASSEMBLEIA_26SET.md` recebeu nota de atualização corrigindo a premissa dos 15 dias.

- **09/09/2026 - Registro do Plano de Análise Funcional & Compliance para a Assembleia de 26/09/2026:**
    - **Contexto:** Paulo solicitou registrar a necessidade de análise completa das funcionalidades do Projeto AME (melhores práticas + legislação para entidades beneficentes) visando entregar um site moderno, transparente e acessível na Assembleia de 26/09/2026.
    - **Escopo registrado (5 pilares):** A) Transparência institucional pública (estatuto/atas/balanços/prestação de contas/editais); B) Portal do Responsável seguro (informações da associação + dados do(s) filho(s)/atendente(s) por vínculo); C) Primeiro acesso sem senha (`senha = NULL` + e-mail com link de validação) e convite de novos responsáveis (M:N — 1 usuário → N candidatos e 1 candidato → N responsáveis); D) Álbuns e currículos com fotos identificadas por candidato (base para books/revistas/álbuns de figurinha futuros); E) Compliance LGPD, LBI/WCAG, Lei 12.101/2009, MROSC 13.019/2014, Lei 9.608/1998, governança e OWASP.
    - **Levantamento de estado atual:** pivot `candidatos_usuarios` já modela o M:N com `vinculo_tipo`/`pode_editar`; rotas de token/ativação e tabela `tokens` existem parcialmente; `/meuperfil` filtra por vínculo; foto-análise (VPS3) e tabelas de fotos existem; pendências mapeadas (senha NULL em produção, migração MD5→bcrypt, autorização por vínculo em todas as telas, convite/aceite, consentimento de imagem e LGPD).
    - **Artefato criado:** `PLANO_ANALISE_COMPLIANCE_ASSEMBLEIA_26SET.md` (raiz do projeto; com diagramas mermaid de fluxos e modelo M:N, roadmap por fases até 26/09 e perguntas em aberto) + cópia do relatório geral em `F:\01_Projetos\apoio\2026-09-09 — Plano Análise Compliance Projeto AME.md`.

- **09/09/2026 - Correção de CSS/UX: textos sobrepostos nos campos de `/atendentes`:**
    - **Sintoma:** No print do usuário (`apoio/Captura de tela 2026-09-09 193729.png`), os campos "nome do atendente" e "e-mail" exibiam dois textos sobrepostos dentro da mesma caixa (label escuro do MDB + placeholder cinza).
    - **Causa raiz:** Os campos usam o componente `md-form` do Material Design Bootstrap v4 (CSS carregado via CDN em `include/html_head.php`), que posiciona o `<label>` flutuante **dentro** do input. A flutuação do label para cima depende do **JS do MDB** (`mdb.min.js`), que **não é carregado** na página `/atendentes` (`include/scripts.php` está vazio e não há jQuery/MDB JS no rodapé). Resultado: label e placeholder convivem sobrepostos.
    - **Correção aplicada:** Os labels dos dois campos foram marcados como `class="sr-only"` em `pages/atendentes.php` — ocultos visualmente (o placeholder descritivo permanece visível dentro do campo) e preservados para leitores de tela (acessibilidade). Deploy via scp + `chown projetoame:projetoame` na VPS1 e validado no HTML servido.
    - **Nota adicional:** O texto "16 | SETEMBRO" visto sobre o card do MD MAKE A DIFFERENCE é **parte da imagem promocional** `img/MIRANTE-PARK-MD-2025.jpg` (arte do flyer), não é sobreposição de CSS — nenhuma alteração necessária no card.
    - **Recomendação futura:** O padrão `md-form` (label flutuante) exige o bundle jQuery+MDB JS; ao usar `md-form` em páginas que não carregam esses scripts, aplicar `sr-only` nos labels ou remover o atributo `placeholder` para evitar duplicidade visual.

- **09/09/2026 - Correção: Evento "3ª turma CURSO DJ para Eventos" (id 73) não aparecia em `/atendentes`:**
    - **Sintoma:** Evento criado na base da VPS1 (início 15/09/2026) não era listado em `https://projetoame.org/atendentes`, embora existisse em `eventos_marcados` com horário cadastrado (`horarios.horario_id = 196`, 15 vagas).
    - **Causa raiz:** A query da página pública faz INNER JOIN implícito com `imagens` (`WHERE eventos_marcados.imagem_id = imagens.imagem_id AND final >= CURDATE()`). O evento foi inserido com `imagem_id = 0` (inserção direta na base, fora das telas oficiais `adminnovaatividade.php`/`novoevento.php`, que exigem `imagem_id > 0`), sendo silenciosamente descartado do JOIN por não existir imagem com id 0.
    - **Correção aplicada (produção VPS1):**
        1. Upload do pôster local `public_html/img/poster_AMEDJs.jpg` para `/home/projetoame/public_html/img/` (via scp) com `chown projetoame:projetoame` + `chmod 644`.
        2. `INSERT INTO imagens (url) VALUES ('img/poster_AMEDJs.jpg');` → nova `imagem_id = 102`.
        3. `UPDATE eventos_marcados SET imagem_id = 102 WHERE id = 73;`
    - **Validação:** Query da página retorna o evento 73 com a imagem; página pública `https://projetoame.org/atendentes` exibe o card "3ª turma CURSO DJ para Eventos" (15/Set a 06/Out, 15 vagas).
    - **Lições / Recomendação:** Ao criar eventos fora da interface oficial (SQL direto), garantir sempre um `imagem_id` válido existente em `imagens`; caso contrário o evento fica invisível nas páginas públicas que usam o JOIN.

- **05/09/2026 - Concepção do AME Web-to-Print Studio (AME Magazine & Álbuns de Memória) & Proposta AlphaGraphics:**
    - **Conceito & Arquitetura Editorial:** Estruturação do motor Web-to-Print para geração de publicações personalizadas sob demanda para os responsáveis dos atendentes da AME, transformando fotos reconhecidas por IA nos eventos oficiais em publicações físicas.
    - **4 Modelos Editoriais Definidos no MVP:**
        1. *Revista Celebridades (Estilo CARAS / Quem):* Edição de gala com matéria de capa, cobertura dos eventos e depoimento da família.
        2. *História em Quadrinhos (HQ AME):* Narrativa visual em estilo comic book destacando o atendente como protagonista de inclusão.
        3. *Livro de Colorir & Atividades:* Conversão automática de fotos em traço *Line Art* (P&B) para colorir com passatempos e labirintos da inclusão.
        4. *Álbum de Figurinhas AME:* Álbum A4 (grid 4x) com marca d'água/esboço a 20% de opacidade nas molduras dos cromos (estimulando foco e percepção motora) + matérias-tampão institucionais (*calhau*) + cartela de figurinhas autoadesivas A4.
    - **Acesso Seguro sem Senha:** Planejado o fluxo por Link Mágico com assinatura criptográfica HMAC-SHA256 e expiração temporal.
    - **Documentação & Planejamento:** Criado `PLANO_AME_MAGAZINE_WEB_TO_PRINT.md` com o diagrama de arquitetura e modelo de dados.
    - **Proposta Institucional AlphaGraphics (Etapa 5):** Elaborado o documento `PROPOSTA_PARCERIA_ALPHAGRAPHICS.md` e compilado em `.docx` via Pandoc (também replicado para a pasta `/apoio`), estruturando cotas de patrocínio ESG e apoio gráfico sob demanda.


- **04/09/2026 - Correção de Reconhecimento de Idioma (Galego -> pt-BR) e Supressão de Tradução Indevida:**
    - **Diagnóstico:** O Google Chrome estava exibindo o popup de tradução automática identificando o idioma da página incorretamente como "Galego". A causa raiz era a ausência da tag `<!DOCTYPE html>`, atributos `lang="pt-BR"` e meta tags de identificação de idioma nos templates legados (`include/html_head.php` e `include/html_head_table.php`).
    - **Solução Implementada:**
        - Adicionado `<!DOCTYPE html>` e `<html lang="pt-BR" class="notranslate" translate="no">` no início dos arquivos de cabeçalho global.
        - Inseridas as meta tags `<meta http-equiv="Content-Language" content="pt-BR">` e `<meta name="google" content="notranslate">`.
        - Limpeza de fechamentos prematuros (`</body></html>`) no topo de `include/html_footer_scripts.php`.
        - Sincronização via SCP com a VPS1 e validação em produção.

- **04/09/2026 - Restauração e Correção da Página de Inscrição (`/inscrever`) & Recuperação do Candidato Luiz Renato (ID 45):**
    - **Diagnóstico da Causa Raiz (/inscrever):** O acesso a `https://projetoame.org/inscrever` apresentava `Warning: Undefined variable $inscrito on line 253` e truncava a renderização logo após a tag de breadcrumb. O arquivo `pages/inscrever.php` estava incompleto (apenas 258 linhas), sem o formulário HTML de cadastro, sem os campos de entrada e sem os includes de rodapé (`footer-botton.php`), scripts (`html_footer_scripts.php`) e acessibilidade/VLibras (`end.php`).
    - **Soluções Implementadas em /inscrever:**
        - **Inicialização Segura de Variáveis:** Definidos valores padrão para `$inscrito`, `$msg`, `$status` e array `$dados`, eliminando qualquer aviso ou warning de variável indefinida.
        - **Formulário Completo e Acessível:** Implementado formulário estruturado e responsivo (Bootstrap 4 + MDBootstrap) com seções organizadas (1. Dados do Atendente, 2. Responsável & Contato, 3. Documentos & Informações Complementares) e suporte integral aos modos de Alto Contraste e Fonte Grande.
        - **Tratamento Resiliente de POST:** Inserção e atualização protegidas com escape de caracteres, cálculo dinâmico de rodízio para novos cadastros (status `ativo = -1` para moderação prévia), criação/vinculação de usuário na tabela `usuarios` e `candidatos_usuarios`, upload de anexos em `docs/` registrado na tabela `documentos` e disparo de e-mail de notificação administrativa com botões de moderação rápida.
        - **Card de Confirmação:** Exibição de tela de sucesso amigável e intuitiva com opções de retorno ao início ou consulta de escalas.
        - **Deploy & Homologação:** Arquivo sincronizado com o servidor de produção (VPS1 via `scp`) e validado ao vivo em `https://projetoame.org/inscrever`.
    - **Reposicionamento dos Botões de Acessibilidade (Navbar Topo):**
        - A barra de acessibilidade flutuante lateral (`#barra-acessibilidade` a `left: 10px; top: 120px;`) foi removida de `include/html_head.php` pois sobrepunha e bloqueava os menus laterais (ex: no painel administrativo `#admin-sidebar` e no casting).
        - Os controles de acessibilidade (Alto Contraste e Aumento de Fonte `A+`) foram integrados diretamente em linha no topo da barra de navegação principal (`include/nav.php`), posicionados em grupo estilo pílula antes do menu de usuário/login, proporcionando layout limpo, elegante e 100% livre de sobreposição em todas as páginas.
        - Deploy sincronizado com a VPS1 e validado ao vivo.

        - O candidato havia sido excluído em teste acidental via `/excluircandidato/45`.
        - Como a rotina de exclusão atingia apenas a tabela principal `candidatos`, todas as tabelas dependentes (165 registros de `disponibilidade`, 95 fotos reconhecidas em `fotos_reconhecidas`, documentos de autorização de uso de imagem em `documentos` e vínculos em `candidatos_usuarios`) permaneceram 100% íntegras no banco da VPS1.
        - O registro de `candidatos` (ID 45, Luiz Renato Justo Daniel, ativo = 1, rodizio = 23, foto 24) foi resgatado com precisão cirúrgica a partir dos backups consolidados e reinserido no MariaDB de produção da VPS1.
        - Validado acesso e visualização em `/curriculo?c=45` e `/casting`.



- **02/09/2026 - Correção de Erro de Conexão na Escala (/admin/escala) e Autocura de Tabelas de Apoio:**
    - **Diagnóstico da Causa Raiz:** O acesso a `https://projetoame.org/admin/escala?evento_id=72` exibia o erro `Erro de conexão: Unexpected token '<', "..." is not valid JSON`. O rastreamento revelou que a requisição assíncrona para `include/api_escala.php` (e na página pública de avaliação `pages/avaliacao.php`) disparava um erro fatal do PHP: `Fatal error: Uncaught mysqli_sql_exception: Unknown column 'presente' in 'field list' / 'p.presente' in 'SELECT'`. Como a tabela `presenca` no banco de dados de produção existia sem a coluna `presente`, o MySQL no PHP 8.1+ abortava a execução cuspindo HTML de erro com `<br /><b>Fatal error</b>`, quebrando o parser JSON do JavaScript.
    - **Solução & Autocura Implementadas:**
        - **Autocura de Schema (`include/funcoes.php`):** Criada a rotina `garantir_tabelas_suporte_escala($conexao)` que verifica automaticamente e cria se não existirem (ou adiciona via `ALTER TABLE` colunas ausentes) as tabelas `presenca` (`presente`, `data_confirmacao`, `confirmadopor`), `historico_rodizio` e `avaliacoes`.
        - **Proteção e Fallback na API (`include/api_escala.php`):** Chamada de autocura integrada no bootstrap do endpoint, consultas de `presenca` e `avaliacoes` encapsuladas em blocos `try...catch` com inicialização vazia segura e encapsulamento global em `try...catch (Throwable $e)` garantindo que o endpoint **sempre** retorne JSON válido (`{"success": false, "message": ...}`).
        - **Proteção da Página Pública de Avaliação (`pages/avaliacao.php`):** Integrada a autocura de tabelas e query protegida com fallback automático sem join em caso de inconsistência de schema.
        - **Resiliência no Frontend (`pages/adminescala.php`):** Tratamento do `fetch()` refatorado para ler texto bruto e sanitizar respostas não-JSON antes de lançar erro, evitando quebras genéricas de sintaxe na interface.
        - **Deploy & Homologação em Produção (VPS1):**
            - Verificado que o diretório `/home/projetoame/public_html` na VPS1 não opera como repositório Git clone.
            - Os arquivos atualizados (`funcoes.php`, `api_escala.php`, `avaliacao.php`, `adminescala.php`) foram sincronizados via `scp` diretamente para a VPS1 e alinhados com `chown projetoame:projetoame`.
            - As colunas ausentes na tabela legada `presenca` (`candidato_id`, `presente`, `data_confirmacao`, `confirmadopor`) e o índice único `idx_evento_candidato` foram criados no MariaDB de produção.
            - Validação end-to-end realizada com sucesso: a requisição JSON de `get_escala_details` para o evento 72 retornou status 200 com payload completo (`success: true`), e a rota pública de avaliação (`/avaliacao/{uuid}`) renderizou perfeitamente os atendentes e horários.
        - **Correção no Salvamento Manual da Escala (`salvar_escala`):**
            - **Bug identificado:** Ao sugerir a escala e substituir manualmente um atendente (ex: Henrique Martins por Isabele Maia Silva), o clique em "Salvar Escala" disparava `TypeError: Cannot set properties of null (setting 'innerHTML')`. A causa raiz continha dois fatores: 1) o frontend enviava `action: 'salvar_escala'`, enquanto o backend esperava apenas `action === 'save_escala'`, retornando "Ação inválida"; 2) o elemento `<div id="mensagem-escala">` ficava dentro de `#escala-container` e era apagado do DOM na montagem da tabela (`escalaContainer.innerHTML = tableHtml`), gerando o `TypeError` ao tentar exibir o feedback de erro/sucesso.
            - **Correções aplicadas:** `include/api_escala.php` adaptado para aceitar tanto `salvar_escala` quanto `save_escala`, além de garantir upsert na tabela `disponibilidade` para atendentes escalados manualmente; `pages/adminescala.php` corrigido com a fixação do `#mensagem-escala` fora da área de renderização dinâmica da tabela, com criação sob demanda como fallback resiliente e scroll suave ao topo.
            - **Deploy:** Arquivos sincronizados na VPS1 via `scp` e testados com sucesso via requisição POST real.

- **23/08/2026 - Correção de Data do Evento MD MAKE A DIFFERENCE na Tabela `horarios` (VPS1):**
    - **Bug identificado:** A página `/atendentes` exibia "16/setembro, terça-feira" para o evento MD MAKE A DIFFERENCE. A causa raiz foi identificada diretamente no banco de dados da VPS1: a tabela `eventos_marcados` continha a data correta (`inicio = 2026-09-16`, quarta-feira), mas a tabela `horarios` (que é a fonte dos checkboxes de disponibilidade exibidos na página) continha o `data_inicio = 2025-09-16` (ano errado — terça-feira em 2025).
    - **Correção aplicada:** `UPDATE horarios SET data_inicio = DATE_ADD(data_inicio, INTERVAL 1 YEAR), data_final = DATE_ADD(data_final, INTERVAL 1 YEAR) WHERE horario_id = 195;`
    - **Resultado:** `horarios.horario_id = 195` agora aponta para `2026-09-16` (quarta-feira), alinhado com `eventos_marcados.id = 72`.

- **22/08/2026 - Varredura Automática do Blog WordPress (Biometria) e Ocultação de Fotos:**
    * **Varredura e Mapeamento Histórico (`scan_blog_biometrics.py`):** Criado e executado na VPS1 o script de automação que varre a base de dados do WordPress (`projetoame_wordpress`), associa posts com eventos do CRM por proximidade de data e título, salva as URLs de posts nos eventos correspondentes, resolve os caminhos das mídias físicas no servidor (de 2016 a 2026) e realiza o reconhecimento facial dos atendentes de forma 100% automatizada (identificando 668 fotos).
    * **Ocultação de Fotos pelo Usuário:**
        - Criada a coluna `oculta` (TINYINT) na tabela `fotos_reconhecidas` locais e na VPS1.
        - Criado o endpoint API seguro `pages/api_ocultar_foto.php` que marca `oculta = 1` após validar autenticação e permissão de acesso ao associado.
        - Atualizada a consulta e renderização de fotos no Portal do Responsável (`pages/meuperfil.php`) para filtrar fotos ativas (`oculta = 0`) e renderizar um botão de remoção discreto por hover com animação de fadeOut via AJAX/jQuery.

- **22/08/2026 - Correção e Alinhamento do Banco para Portfólio de Fotos Biométricas (Fase 2):**
    - **Correção da Tabela `fotos_reconhecidas`:** Identificada e corrigida a tabela que havia sido gerada erroneamente como `otos_reconhecidas` (devido ao escape do caractere `\f` no interpretador SQL). O banco de dados local foi ajustado para conter a tabela `fotos_reconhecidas` e colunas corretas (`foto_path` e `data_registro`).
    - **Ajuste no Portal do Responsável (`/meuperfil`):** Atualizada a query e a renderização de imagens em `pages/meuperfil.php` para apontar corretamente para a tabela `fotos_reconhecidas` e colunas `foto_path` e `data_registro`, além de prepender `$GLOBALS['app_web_root']` para resolver o caminho relativo no servidor local e VPS.

- **22/08/2026 - Fluxo de Presenças e Liberação de Ficha de Avaliação de Atendentes:**
    - **Liberação de Ficha de Avaliação por Presença:** Integrada a tabela `presenca` no ecossistema de eventos. A ficha individual de avaliação e a página pública `/avaliacao/{uuid}` agora disponibilizam e destacam prioritariamente os atendentes que tiveram presença confirmada no evento.
    - **Ações Rápidas na Escala (`/admin/escala`):** Adicionada a cópia com 1 clique do link de avaliação seguro de cada participante e botão direto para avaliação.
    - **Mensagem Automatizada para o Contratante:** O modal de envio ao contratante agora formata o texto para o WhatsApp com link dinâmico da página pública de avaliação da equipe presente.
    - **Correção da Gestão de Atividades (`/admin/atividades`):** Resolvido erro 403 no endpoint `/include/lista_todos_eventos.php` com ajuste de permissões e padronização do `include/footer-database-noorder.php` para CDNs oficiais do DataTables/Bootstrap/jQuery.
    - **Ajuste de Status de Eventos:** Evento 71 (CONARH 2026) marcado como `realizado` e Evento 72 (MD MAKE A DIFFERENCE) como `agendado`.
    - **Ações Rápidas de Contato no Casting:** Implementados links diretos `tel:+55...` no ícone/número de telefone (para discagem imediata), `mailto:...` no ícone/e-mail (para abertura do cliente de mensagens) e `https://wa.me/...` no ícone do WhatsApp.
    - **Filtros Dinâmicos no Casting (`/casting`):** Adicionada barra de filtros rápidos por status: "Apenas Ativos" (padrão inicial), "Mostrar Todos" e "Inativos" com contadores automáticos do banco.
    - **Estilização Visual de Inativos:** Implementado badge vermelho discreto (`Inativo`), linha esmaecida e foto de perfil com 50% de opacidade e grayscale para participantes inativos.
    - **Roteamento Dinâmico (Front Controller):** Substituído switch manual de rotas em `index.php` por resolução dinâmica em `pages/` com sanitização regex.
    - **Redirecionamento Home:** Mantido redirecionamento automático da raiz (`/` ou `/index`) para o WordPress em `/home/`.
    - **Formatação de Datas:** Criada função `formataDataEventoBR()` em `include/funcoes.php` e aplicada em `pages/atendentes.php` corrigindo exibição em português.
    - **Casting & Candidatos:** Reformulado `pages/casting.php` com DataTables, pesquisa em tempo real e links rápidos para WhatsApp, CV e edição.
    - **Módulo de Currículo (`/curriculo/{id}`):** Refatorado `pages/curriculo.php` com suporte a `$app_web_root`, preview integrado, emissão em PDF sem conflito de cabeçalhos e inclusão do rodapé `footer-database.php`.
    - **Padronização de Assets (Bootstrap / MDB / jQuery / DataTables):** Migradas as dependências legadas inexistentes em disco para CDNs oficiais estáveis.
    - **PWA Manifest & Acessibilidade:** Criado `img/manifest.json` e widget VLibras ajustado.

- **21/08/2026 - Correção de Redirecionamento e Headers no Front Controller:**
    - **Resolução de Conflito de Headers:** Movido o redirecionamento da raiz (`/` e `/index`) para o topo de `index.php`, antes de qualquer carregamento de cabeçalho (`include/html_head.php`). Isto resolve o erro de "headers already sent" e restaura o redirecionamento automático para a landing page do WordPress (`/home/`).

- **20/08/2026 - Ativação de Rotas e Correção da Landing Page:**
    - **Registro de Rotas no Front Controller:** Mapeadas as rotas `/atestados` e `/gerar_atestado` no front-controller `index.php` para possibilitar a emissão e visualização de comprovantes em PDF.
    - **Correção de Redirecionamento da Raiz:** Ajustado o roteamento do root (`/` e `/index`) para redirecionar diretamente para o blog WordPress (`/home/`), corrigindo o erro de carregamento de constantes duplicadas do legado `conexao_vb.php`.
    - **Verificação dos Recursos do CONARH 2026:** Confirmada a presença de `conarh2026.sql` (evento cadastrado em banco) e dos arquivos `atestados.php` e `gerar_atestado.php` no diretório de páginas.

- **17/08/2026 - Expansão do Portal do Responsável (/painel), Wizard Enriquecido e Vitrine Pública (/atividades):**
    - **Portal do Responsável (/painel):** Ativado alias e roteamento `/painel` no front-controller `index.php` apontando diretamente para `pages/meuperfil.php`.
    - **Wizard de 5 Passos:** Enriquecido o fluxo do perfil com novas seções:
      - *Saúde Avançada & Cuidados:* Adicionados campos dedicados para *Medicação continuada (nomes e dosagens)*, *Horários e instruções de medicação*, *Cuidados especiais/sensoriais*, *Restrições alimentares* e *Orientações gerais*.
      - *Cursos Externos & Qualificações:* Campo estruturado para cadastrar cursos e oficinas fora do AME.
    - **Currículo Dinâmico (PDF & HTML):** Atualizado `pages/curriculo.php` para incorporar automaticamente os cursos externos preenchidos no Wizard tanto na pré-visualização HTML quanto na geração de PDF via FPDF.
    - **Álbum de Fotos Biométrica & Web-to-Print:** Adicionada galeria de fotos reconhecidas nos eventos oficiais pelo motor biométrico e documentada a visão de parceria Web-to-Print com a AlphaGraphics / PrintAdvisor no `REGRAS_DE_NEGOCIO.md`.
    - **Vitrine Pública de Atividades (/atividades):** Reformulada a página `pages/atividades.php` para servir como showcase público institucional de eventos realizados e futuros, com métricas de impacto e CTAs para contratação de equipes via rodízio transparente.

- **11/08/2026 - Arquitetura de UX & Mapeamento Impeccable do Portal do Responsável:**
            - **Integração do Cartão Virtual Contacte.me:** Adicionada a integração do cartão digital público contacte.me/projetoame/{candidato_id} no topo do Painel do Responsável, na geração de QR Code para crachás físicos de feiras e no cabeçalho do Currículo Inclusivo.
    - **Módulo GED & Documentos Obrigatórios:** Adicionada a especificação do Módulo 6 de Documentos e GED (ASO, Autorização de Imagem, Comprovantes de Pagamento/Ajuda de Custo e Laudos) com upload isolado em /docs/{candidato_id}/ e controle automatizado de validade do ASO com disparos pelo n8n.
    - **Definição da Arquitetura UX (docs/UX_PAINEL_DO_RESPONSAVEL_IMPECCABLE.md):** Mapeados os 5 módulos centrais do Painel do Responsável: Acompanhamento de Atividades (/atendentes), Histórico Retroativo & Emissão de Comprovantes/Certificados PDF, Galeria de Fotos Biométrica (Foto_analise), Gerador de Currículo Inclusivo (/curriculo/{id}) e Gestão de Multi-Dependentes/Co-Responsáveis.
    - **Padrões de Design Impeccable:** Definida a paleta da marca (Azul AME #1e3a8a, Amarelo #d97706, Off-White #f8fafc), atrito cognitivo mínimo para acesso via mobile/WhatsApp e área de toque de 48px+.
    - **Saneamento Institucional do Mandato 2024-2026:** Atas da AGO de 04/10/2024 localizadas e organizadas em F:\OneDrive\Projeto A.M.E\01_Institucional_e_Legal\ATA E ESTATUTO ATUAL\. Gerados os documentos REQUERIMENTO DE AVERBACAO - 6 RTDPJ e TERMO DE DOACAO E CESSAO DE DIREITOS AUTORAIS - LIVROS AME em Markdown e DOCX via Pandoc.

# HistÃ³rico de Trabalho - Projeto AME

- **12/07/2026 - Ativação do Currículo do Candidato (OIDC & PDF):**
    - **Mapeamento de Parâmetros:** Atualizada a página `pages/curriculo.php` para aceitar o ID do candidato via parâmetro de URL (ex: `/curriculo/024`), mapeando automaticamente para a visualização correspondente sem precisar selecionar no menu.
    - **Link de Acesso:** Adicionado o link dinâmico para visualização do currículo na barra de navegação/breadcrumbs da página `pages/editacandidato.php`.
    - **Exportação FPDF:** Validada a geração do PDF via FPDF para o perfil do atendente com base no e-mail, telefone, dados de responsáveis e qualificações.


- **12/07/2026 - Customização Avançada do Currículo (Apresentação, Idade & Ocultação de Dados Sensíveis):**
    - **Apresentação do Perfil:** Inserido um bloco dinâmico de apresentação ("Perfil Profissional") na visualização e no PDF (FPDF) para atendentes ativos (`ativo = 1`), destacando os cursos obrigatórios realizados (Curso Básico Comportamental, Prático em Evento Real, Finanças para Vida).
    - **Cálculo Dinâmico de Idade:** Implementada a conversão de `candidatos.Nascimento` para cálculo de idade automática (exibida ao lado da data de nascimento).
    - **Ocultação de Dados Privados:** Removidas as informações de chave PIX e o bloco de Observações/Mensagem interna (`candidatos.mensagem`) tanto do HTML quanto da geração do PDF para garantir privacidade.


- **12/07/2026 - Correção de Layout no PDF (Evitando Sobreposição de Imagem):**
    - Ajustado o cursor de escrita vertical do FPDF para que, se a foto de perfil do atendente existir (que ocupa de Y=10 a Y=50 no canto superior direito), a coordenada Y inicial do restante do texto seja forçada para `Y=52` (abaixo da foto). Isso impede que o parágrafo de Perfil Profissional seja desenhado sobreposto à imagem.


- **12/07/2026 - Migração da Escala de Março/2026 (EXPOPRINT) via Planilha Excel:**
    - Analisada a planilha `AME_ESCALA_MARÇO_2026.xlsx` copiada pelo usuário.
    - Utilizado script Python (`openpyxl`) para extrair as marcações de escalamento pintadas em vermelho (`FFFF0000`) nas colunas 16, 17, 18 e 19 (correspondentes aos turnos da EXPOPRINT: Horarios 83, 84, 86 e 87).
    - Executada a migração dos dados no banco de dados de produção (VPS1) e local, atualizando o status de 6 atendentes para `escalado = 1` nas respectivas tabelas de disponibilidade.


- **12/07/2026 - Migração Completa de Todas as Escalas da Planilha de Março/2026:**
    - Estendida a migração do arquivo `AME_ESCALA_MARÇO_2026.xlsx` para varrer todas as colunas de atividades (como *Make a Difference*, *Agentes da Transformação*, *Cursos Senai*, *EXPOPRINT*, *SBT*, *Curso de Automaquiagem*).
    - Executado o mapeamento completo e atualizado o status de todos os atendentes escalados (células vermelhas) para `escalado = 1` no banco de dados de produção (VPS1). 12 registros atualizados e 4 novas inserções de disponibilidade.


- **12/07/2026 - Importação e Migração em Lote de Planilhas Históricas (2024-2025):**
    - Desenvolvido script de migração em lote (`migrate_historic_sheets.py`) capaz de varrer todas as abas das planilhas `AME_ESCALA_SETEMBRO 2024.xlsx`, `AME_ESCALA_AGOSTO_2025.xlsx` e `Planilha de Controle JULHO 2025.xlsx`.
    - O script mapeia os nomes de colunas a novos registros de eventos e turnos, além de relacionar os atendentes cadastrados no banco de dados.
    - Executado o deploy e migração no banco de dados de produção (VPS1) com sucesso.
    - **Total inserido/atualizado no VPS1:** 25 eventos criados, 74 turnos cadastrados e 687 registros de disponibilidade/escalados importados.


- **12/07/2026 - Migração Histórica Legada (2012-2022):**
    - Executado script de migração em lote para importar dados de participação antigos da pasta `/planilhas_antigas`.
    - Cadastrados eventos como *50º COBEM (2012)*, *Salão Duas Rodas (2017)*, *FESPA (2021)*, *FCE-Cosmetique (2019)*, *Green Nations (2018)* e *Dr. Zan (2019)* com suas respectivas datas e horários reais informados pelo usuário.
    - **Total migrado para a base de produção (VPS1):** 63 novas participações vinculadas com escala e 114 atualizações efetuadas com sucesso.


- **12/07/2026 - Atualização e Deploy da Página de Currículo (Preview/PDF):**
    - Modificado o arquivo [curriculo.php](file:///F:/01_Projetos/Ativos/PROJETO_AME/VPS/public_html/pages/curriculo.php) para exibir a nova seção de "Atuação no Projeto A.M.E. (Histórico)".
    - A seção realiza queries dinâmicas na tabela de disponibilidade filtrando pelo `candidato_id` e status `escalado = 1`, ordenando cronologicamente de forma decrescente.
    - Atualizados tanto o preview HTML quanto a geração de PDF correspondente (via FPDF).
    - Deploy concluído com sucesso na produção (VPS1).


- **12/07/2026 - Criação e Deploy da Página Institucional /nossaatuacao:**
    - Criada a página [nossaatuacao.php](file:///F:/01_Projetos/Ativos/PROJETO_AME/VPS/public_html/pages/nossaatuacao.php) servida publicamente sob a rota `/nossaatuacao`.
    - A página calcula dinamicamente indicadores de impacto institucional obtidos do banco de dados: número de eventos reais de trabalho, número de cursos/capacitações, total de horas de atendimento prestadas (soma das escalas dos atendentes), atendentes ativos, total de cadastrados e a data inicial de atuação.
    - Exibe um painel elegante com cartões coloridos em degradê, uma listagem das feiras de grande porte recentes e um resumo institucional para apresentação corporativa de vendas do AME.
    - Concluído o deploy na produção (VPS1).


- **12/07/2026 - Ajustes de Layout e CTA da Página Institucional /nossaatuacao:**
    - Corrigido o cálculo de Cursos vs Eventos na página de atuação aplicando filtros textuais inteligentes sobre o nome dos eventos (uma vez que os metadados do banco estão uniformizados).
    - Ajustado o empilhamento das seções para dispositivos móveis via classes de ordenação responsiva do Bootstrap 4 (`order-1` e `order-2`), fazendo a coluna de trajetória aparecer acima da listagem histórica de eventos.
    - Adicionado painel Call To Action (CTA) com botões em degradê para doações (*cafezinho.social*) e contatos (*contacte.me*), com o rótulo "Entre em contato".
    - Deploy atualizado concluído com sucesso em produção no VPS1.

- **28/07/2026 - Cadastro de Evento e Revisão de Schema:**
    - Verificada a estabilidade do sistema CRM/Dashboard e a correta configuração da tela de atendentes.
    - Criado e executado script SQL para cadastrar diretamente no servidor VPS1 o evento CONARH 2026.
    - Identificada divergência de schema entre o banco de desenvolvimento local (F:) e o banco de produção VPS1 nas tabelas `eventos_marcados` (coluna `empresa_id` ausente no VPS1, coluna `obs` exigida) e `horarios`.
    - Anotado no GEMINI.md como próximo passo a sincronização e atualização estrutural do banco na VPS1.

## [2026-07-30] - Implementao de Rotas Pblicas ESG e Gerador de Certificados
- Criadas rotas amigveis pblicos de eventos em index.php: /{ano}/{slug} (ex: /2026/conarh), /eventos e /eventos/{ano}.
- Desenvolvido o gerador de Certificados em PDF em formato Paisagem A4 (layout AlphaGraphics) pr-preenchido via FPDF em pages/gerarcertificados.php.
- Criada coluna link_artigo em eventos_marcados para associar o post do blog  biometria facial e galeria de fotos.
- Corrigidos mapeamentos de colunas no BD de produo VPS1 (candidato_id, horario_id, tividade_id, imagem_id).

## [2026-07-30] - Correo de Slugs e Normalizao de Acentos
- Adicionada coluna indexada slug na tabela eventos_marcados no BD de produo.
- Normalizados os 71 eventos existentes convertendo caracteres acentuados ( -> ,  -> , etc.).
- Resolvido o erro de 'Evento no encontrado' para links com acentos como niversario-henri-zylberstajn.

## [2026-07-30] - Adio de Breadcrumbs de Navegao
- Adicionado componente de Breadcrumbs em eventopublico.php e eventosgaleria.php.
- Estrutura de navegao: Incio > Eventos > Ano > Nome do Evento.

## [2026-07-30] - Condicionamento de Mensagem de Dvidas nos Eventos
- Mensagem de orientao aos pais no WhatsApp (Projeto AME Capacitao) configurada para ser exibida exclusivamente em eventos futuros/ativos (inal >= hoje).
- Ocultada a mensagem em eventos passados (ex: 2025).

## [2026-07-30] - Adio do Widget do Carto Virtual
- Adicionado o banner interativo do Carto Virtual (Contacte.me) no rodap de eventopublico.php e eventosgaleria.php.
- Link de direcionamento: https://contacte.me/projetoame (abertura em nova aba).

## [2026-07-30] - Adio da Rota Pblica de Matriz de Escalas (/escala?evento_id=X)
- Criada a rota pblica e sem senha https://projetoame.org/escala?evento_id=X em pages/escala.php.
- Exibe a Matriz de Rodzio e Disponibilidade em formato read-only (sem switches de edio), deixando transparecer o critrio de precedncia.
- Destaca em verde e com badge [ESCALADO] os atendentes quando a escala  fechada.
- Redireciona automaticamente para a pgina institucional em /{ano}/{slug} caso o evento j tenha ocorrido.

## [2026-07-30] - Atualizao de Aviso de Dvidas na Matriz de Escala
- Adicionado banner de orientao em destaque no topo da tabela e no rodap de pages/escala.php para direcionar dvidas sobre o rodzio ao grupo 'Projeto AME Capacitao'.

## [2026-07-30] - Proteo Contra Spam e Moderao de Inscries
- Desativado o candidato bot oqjffddvik (ID 242) no banco de dados de produo (tivo = 0).
- Atualizada a rotina de cadastro (inscrever.php): novas inscries entram por padro com tivo = 0 (Inativo / Pendente de aprovao) para evitar polurem a lista de atendentes ativos.
- Adicionados botes de Ao Rpida no e-mail recebido pelo administrador para 'Aprovar e Ativar' ou 'Excluir (Spam)'.
- Criada a tela pages/adminativarcandidato.php para aprovao direta.
- Ajustada a consulta de escalas pblicas para exibir apenas atendentes ativos (tivo = 1).

## [2026-07-30] - Padronizao do Esquema de Status e Rodzio
- Documentada a especificao de status: candidatos.ativo = -1 (Inativo/Spam), 0 (Treinamento), 1 (Ativo).
- Ajustado o cadastro (inscrever.php) para gravar tivo = -1 por padro para moderao prvia.
- Atualizado registro do bot oqjffddvik para tivo = -1.

## [2026-07-30] - Documentao Completa do Algoritmo de Fila e Rodzio
- Gravada a lgica completa do algoritmo de rodzio: convocao por menor 
odizio, preservao da posio na promoo de tivo = 0 para tivo = 1, e atualizao para 
odizio = MAX(rodizio) + 1 ao escalar.
- Atualizados REGRAS_DE_NEGOCIO.md, GUIA_PROCEDIMENTOS_OPERACIONAIS_EVENTOS.md e verso .docx via Pandoc.

## [2026-07-30] - Atualizao da Regra de Ingresso no Rodzio
- Adicionada a regra de atribuio 
odizio = MAX(rodizio) + 1 no ato da inscrio inicial do candidato.
- Atualizados REGRAS_DE_NEGOCIO.md, GUIA_PROCEDIMENTOS_OPERACIONAIS_EVENTOS.md e verso .docx via Pandoc.

- **31/07/2026 - Atualização da Ordem de Rodízio e Status via Planilha Julho/2026:**
    - Processado o arquivo de controle `AME_ESCALA_JULHO_2026.xlsx` presente na pasta apoio do projeto.
    - Mapeados todos os 53 candidatos da planilha contra os registros da base de dados (produção VPS1 e local).
    - Atualizada a sequência da coluna `rodizio` (1 a 54) conforme a ordem exata da planilha.
    - Atualizado o status `ativo`: candidatos em rodízio com `ativo = 1` e candidatos em treinamento com `ativo = 0`.
    - Inativados (`ativo = -1`) os 12 candidatos que constavam ativos no banco mas não estavam na planilha de controle, sincronizando perfeitamente a visualização da página `/admin/escala?evento_id=71`.

- **31/07/2026 - Implementação do Fluxo em 2 Momentos e Filtro de Rodízio (<1) em /escala:**
    - Atualizada a página pública `/escala?evento_id=71` (escala.php) para alternar automaticamente entre o Momento 1 (Rodízio e Disponibilidade Declarada, com aviso explicativo) e o Momento 2 (Escala Definitiva com selo de ESCALADO).
    - Aplicado o filtro `c.rodizio >= 1` impedindo que candidatos com rodízio zerado/negativo apareçam na matriz pública.
    - Atualizada a API (api_escala.php) para marcar automaticamente `escala_fechada = 1` ao salvar a escala no admin.
    - Realizado o deploy das alterações para a produção (VPS1).

- **31/07/2026 - Correção da Exibição do Selo de Disponibilidade (SIM) em /escala:**
    - Corrigido o carregamento de ícones na página pública `/escala`, adicionando suporte nativo ao FontAwesome e Bootstrap Icons CDN.
    - Atualizado o renderizador de células de disponibilidade para exibir uma pílula verde visível com ícone e texto `✔ SIM`.
    - Validado o correto funcionamento via teste HTTP em produção na VPS1.

- **31/07/2026 - Implementação de Meta Tags OpenGraph Dinâmicas para Compartilhamento em Redes/WhatsApp:**
    - Registrada diretriz no GEMINI.md para futura integração de envio direto via WhatsApp no painel admin.
    - Atualizado o front controller (index.php) e o cabeçalho (html_head.php) para gerar tags OpenGraph (og:title, og:description, og:image, og:url) e Twitter Cards dinamicamente em /escala.
    - Ao compartilhar a URL do evento em grupos de WhatsApp, o preview agora renderiza com a imagem do evento (ex: /img/conarh.jpg), título do momento e detalhes de período e local.
    - Deploy e testes HTTP concluídos com sucesso em produção na VPS1.

- **31/07/2026 - Definição da Engine de Comunicação WhatsApp (Evolution GO / NETGO1200):**
    - Registrada formalmente no REGRAS_DE_NEGOCIO.md a infraestrutura de disparo do WhatsApp.
    - O Projeto AME utilizará a engine **Evolution GO** na VPS2 (https://evogo.netmailing.com.br) conectada via instância **NETGO1200** ao celular oficial da associação.

- **01/08/2026 - Implementação da Ficha de Credenciamento para o Contratante:**
    - Criada a funcionalidade de exportação de dados para credenciamento no painel de administração da escala (/admin/escala).
    - Adicionado o botão 'Ficha de Credenciamento' que abre um modal responsivo com a tabela contendo: Nome Completo, Data de Nascimento (formatada DD/MM/AAAA), RG, CPF e Tamanho da Camiseta.
    - A lista inclui obrigatoriamente a Coordenação (Paulo Addair e Regina Justo) no topo, acompanhados de todos os atendentes escalados.
    - Implementados botões de ação instantânea: 'Copiar Texto (WhatsApp / E-mail)' e 'Copiar Tabela (para Excel)' com formatação tabulada (TSV).
    - Roteador index.php atualizado para dar suporte direto a endpoints de API na pasta /include/.
    - Deploy e testes validados com sucesso em produção na VPS1.

- **09/08/2026 - Correção na Ordenação da Escala Pública (/escala):**
    - Atualizada a consulta SQL dos candidatos em pages/escala.php para ordenar primeiro por status (c.ativo DESC, priorizando atendentes com ativo=1 sobre treinandos com ativo=0) e em seguida por rodízio (c.rodizio ASC).
    - Alinhado o comportamento da escala pública (/escala) com o painel administrativo (include/api_escala.php).


- **09/08/2026 - Proteção do Rodízio na Fase de Pré-Escala (Preservação de Fila):**
    - Eliminada a atualização prematura do campo candidatos.rodizio nas rotas de salvamento da escala (include/api_escala.php e pages/adminescala.php).
    - O salvamento da escala agora registra apenas a marcação de disponibilidade e o status do evento, mantendo a sequência exata e numeração ordinal do rodízio antes do evento.
    - Ajustados no banco de dados os valores de rodízio dos atendentes escalados recentemente para que reapareçam no topo na sua posição ordinal original (posições 1, 2, 3, 4...).
    - O deslocamento da fila (rodizio = MAX + 1) permanece restrito ao pós-evento via processar_rodizio.php, evitando qualquer ruído com as famílias e prevenindo prejuízos em caso de ausências por imprevistos ou doenças.
    - Deploy e validação HTTP concluídos com sucesso no VPS1.


- **09/08/2026 - Integração de Avaliações e Envio de Fichas ao Contratante via WhatsApp:**
    - Adicionado botão 'Avaliar Atendente' no modal de presenças (/admin/escala) permitindo ao coordenador/monitor preencher a avaliação individual de cada atendente.
    - Criada a funcionalidade 'Enviar Avaliação (Contratante)' no painel admin, gerando a mensagem formatada para o contratante com o link da página pública de avaliação (projetoame.org/avaliacao/{evento_uuid}).
    - Implementados botões de envio direto via WhatsApp, cópia rápida de mensagem e validação de telefone.
    - Deploy e testes de sintaxe concluídos com sucesso no VPS1.


- **18/09/2026 - Auditoria de Cobertura do Blog x Base de Atividades:**
    - **Objetivo:** medir quantas das atividades cadastradas no CRM já têm artigo publicado no blog (`projetoame.org/home`) e listar as lacunas para cobertura completa.
    - **Coleta do blog:** 72 posts públicos obtidos via REST API do WordPress (`/wp-json/wp/v2/posts`, `X-WP-Total = 72`), de 03/03/2016 a 15/09/2026. O feed `/home/rss` só expõe os 10 posts mais recentes — por isso a coleta foi feita pela REST, com paginação.
    - **Coleta da base:** tabela `eventos_marcados` do schema `projetoame` na **VPS1 (produção)** — 73 registros, de 01/09/2017 a 06/10/2026. A cópia local (XAMPP) estava defasada em 6 registros (parava em 14/04/2026) e foi descartada como fonte.
    - **Achado de integridade 1:** a tabela `eventos` de produção (981 registros) está **inteiramente preenchida com datas de 2027** (calendário de feiras prospectadas), enquanto a cópia local tem 245 registros entre 2023 e 2027. Não é a base de atividades — a base real é `eventos_marcados`. Registrado para verificação futura.
    - **Achado de integridade 2:** 16 registros legados (ids `47`-`62`) são duplicatas de importação antiga do núcleo com ficha de avaliação (ids `1`-`38`). Sugerida consolidação para não poluir relatórios.
    - **Resultado:** 15 atividades (20,5%) com artigo próprio; 4 com cobertura apenas parcial/duvidosa; **38 sem nenhum artigo** (29 do núcleo com UUID, 7 legados únicos, 1 histórica "Dr. Zan" e 1 agendada — 3ª turma do Curso de DJ).
    - **Lacuna reversa:** o blog documenta atividades ausentes da base (ALESP 20/03/2026, Maio Amarelo/Multa Moral, Dia da Mulher no MASP, barraca de café na FESPA 2023, 9º Simpósio Internacional da Síndrome de Down).
    - **Entregável:** `RELATORIO_COBERTURA_BLOG_ATIVIDADES_18SET2026.md` (raiz do projeto + cópia em `F:\01_Projetos\apoio\`), com tabelas de cobertura, lacunas priorizadas e plano editorial em 5 ondas.
- **18/09/2026 - Consolidação das Duplicatas Legadas de `eventos_marcados` (VPS1):**
    - **Diagnóstico:** 16 registros (`id` 47 a 62) eram um **lote de importação antiga** que refazia registros do núcleo vivo (mesmo evento e data, nome abreviado, sem ficha de avaliação). Ex.: `47` "FESPA" duplicava `2` "FESPA DIGITAL PRINTING 2024".
    - **Backup prévio:** `/root/backups/ame_pre_consolidacao_20260918.sql` (md5 `f35ee4dcfeedf7444dc3b38602312c37`), replicado em `scratch/backups/`. **Nenhuma linha foi destruída** — todas foram movidas para tabelas de arquivo.
    - **Arquivamento:** criada `eventos_marcados_legado_20260918` (16 linhas, com colunas `duplica_de` e `arquivado_em`).
    - **Remapeamento de filhas:** `fotos_reconhecidas` (303 linhas legadas, todas com correspondente 1:1 idêntico em `candidato_id + foto_path` no núcleo — 117/28/51/26/1/80 casados) e `horarios` (48 linhas remapeadas para os eventos núcleo).
    - **Limpeza de placeholders:** identificados via dump de backup os 48 `horario_id` do lote legado — 100% deles eram placeholder puro (`empresa_id=0`, `vagas=0`, `tipo='evento'`), sem nenhuma atribuição real. Arquivados em `horarios_legado_20260918` e removidos.
    - **Resultado:** `eventos_marcados` 73 → **57** · `horarios` 189 → **141** · `fotos_reconhecidas` 668 → **365** · **0 referências órfãs**.
    - **Validação:** rotas `/`, `/home/`, `/admin/atividades`, `/admin/escala` e `/avaliacao` respondendo HTTP 200 após a operação.
    - **Achado relevante:** a tabela já possui a coluna **`link_artigo`** (varchar 255), preenchida em apenas 12 dos 57 registros e com 3 problemas (o post do Curso de DJ está replicado em 4 atividades; `24` e `44` têm artigo mas estão sem link). O campo é a chave para a esteira automatizada de cobertura.
    - **Achado de schema:** a produção tem `slug` e `link_artigo`, e **não** tem `empresa_id` — a cópia local (XAMPP) divergia e foi descartada como fonte.

- **18/09/2026 - Plano da Esteira de Cobertura do Blog (`PLANO_ESTEIRA_COBERTURA_BLOG_AME.md`):**
    - **Diagnóstico da causa raiz dos artigos genéricos:** o motor `content_factory_critic_engine.py` tem `RSS_FEED_URL` hardcoded em `g1.globo.com/rss/g1/tecnologia/` e o pool `TENANT_CURATED_PAUTAS` não tem entrada para `projetoame` — logo o tenant cai no RSS genérico. O bloco `projetoame` em `wp_content_factory_tenants.json` não tem `strict_scope`, `editorial_anchor` nem `primary_cta_url`.
    - **Solução proposta:** modo de pauta *event-driven* (`fetch_activity_pauta()`) alimentado por `eventos_marcados`, com `pauta_source: "activities"` e `strict_scope: true` no tenant; write-back do `link_artigo` após publicação (contador de cobertura = `57 - COUNT(link_artigo <> '')`).
    - **Pipeline de fotos mapeado:** a VPS3 já tem `enrollment.py`, `scan_events.py` e `biometria_venv` (face_recognition/dlib) operacionais; `fotos_reconhecidas` já tem 365 matches de 35 atendentes. Falta ampliar o enrollment (39 de 112 candidatos têm vetor) e indexar o acervo `E:\06_Backup_Local\POCO_PADF\` (73.069 arquivos / 118,55 GB) por EXIF `DateTimeOriginal` para cruzar com as datas dos eventos.
    - **Alerta LGPD registrado:** fotos de pessoas com deficiência são dado sensível e face encoding é dado biométrico — exige base legal, registro de consentimento, respeito ao `fotos_reconhecidas.oculta` (rota `api_ocultar_foto.php`) e revisão humana obrigatória antes de publicar.

- **18/09/2026 - Esteira de Cobertura do Blog Entregue (pauta por atividade + write-back):**
    - **Causa raiz confirmada do conteúdo genérico:** `TENANT_CURATED_PAUTAS["projetoame"]` tinha **apenas 2 pautas editoriais genéricas** no motor — e foram exatamente elas os posts de 12/09 ("Trabalho e Deficiência no Brasil") e 15/09 ("Acolhimento e Equidade Corporativa"). Com o pool esgotado, o próximo artigo cairia no `RSS_FEED_URL` hardcoded (`g1.globo.com/rss/g1/tecnologia/`). A hipótese inicial de "tenant sem pauta curada" estava **errada** e foi corrigida no plano.
    - **Backfill do `link_artigo`:** o campo tinha 12 registros preenchidos, todos com defeito. Causa identificada: o script `database/add_link_artigo.php` fazia o casamento pela **primeira palavra** do nome do evento (`strtok($nome,' ')`), então "CURSO BÁSICO", "CURSO TECNOLOGIA" e "CURSO FINANÇAS" caíram todos no post do Curso de DJ. Corrigido por mapeamento explícito por ID (15 vínculos), validado slug a slug contra o blog. Contador de cobertura agora operacional: **15 com artigo / 42 de lacuna**.
    - **Endpoint `include/api_ame_pautas.php` (VPS1):** serve as atividades realizadas sem artigo, com local, endereço, empresas contratantes, atendentes reconhecidos e fotos. Autenticação fail-closed por header `X-AME-Token`; segredo em `/home/projetoame/ame_pautas.token`, **fora do web root** (o `.htaccess` só reescreve rotas e não bloqueava arquivos estáticos). Aceita `POST` para write-back e só grava URLs do próprio blog.
    - **Endurecimento do `.htaccess`:** adicionado `FilesMatch` negando acesso HTTP a `.token`, `.sql`, `.env`, `.log`, `.bak`, `.ini`. Backup do arquivo anterior em `/root/backups/htaccess_pre_20260918.bak`. Verificado: arquivos de teste `.token`/`.sql` retornam **403**, site 100% em 200.
    - **Provedor `infra/ame_pautas_provider.py` (NASANET):** consome o endpoint e monta a pauta com fatos reais, com instrução explícita de não inventar dados ausentes.
    - **Patches no motor (VPS2):** desvio `pauta_source == "activities"` antes do pool curado e do RSS; âncora factual movida para o *system prompt* (vale em todos os ciclos) com lembrete de reancoragem no ciclo ≥ 2; **trava programática** no revisor que reprova e limita a 60 pts o texto que não cita a atividade; `write_back_ame_link_artigo()` após publicação; box institucional dirigido pelo tenant.
    - **Achado durante o dry-run:** o ciclo 2 **abandonava** a atividade ("Inclusão Produtiva: Quando o Trabalho Deixa de Ser Favor e Vira Estratégia") porque o revisor avalia voz/clichê/fluidez e o prompt de refinamento não repetia a atividade. Após a correção, o ciclo 2 manteve o fato e foi **APROVADO com 95 pts** ("CONARH 2026: Atendentes Muito Especiais Mostram Que Inclusão é Trabalho Real").
    - **Efeito colateral também corrigido:** ao ganhar `primary_cta_url`, o tenant passou a receber o box **hardcoded da Trilogia do PAPONET** — o revisor flagrou no próprio dry-run. O box passou a ser dirigido por `primary_cta_title`/`primary_cta_button`/`primary_cta_body`, com o PAPONET preservado.
    - **Isolamento verificado:** os outros 14 canais não mudaram de comportamento (`pauta_source = None`); teste unitário confirmou que o PAPONET mantém a Trilogia e o AME não.
    - **Riscos registrados:** (1) o `amazon_tag` por tenant em `wp_content_factory_tenants.json` é **campo morto** — o motor usa só a constante `AMAZON_TAG` (correta desde 15/09; o post de 12/09 saiu com `novaeratec0b-20`, inválida); (2) o LiteLLM respondeu **HTTP 402** (OpenRouter sem crédito) e **404** (pool Anthropic) nos dry-runs, caindo no fallback DeepSeek-V3 direto; (3) na cadência atual do `--round-robin` (7 slots/dia entre 15 tenants), cobrir as 40 pendências levaria ~80 dias — considerar slot dedicado ao AME.
    - **Arquivos:** `VPS/public_html/include/api_ame_pautas.php`, `VPS/public_html/.htaccess`, `PLANO_ESTEIRA_COBERTURA_BLOG_AME.md`; no repo NASANET, `infra/ame_pautas_provider.py` e patches em `infra/content_factory_critic_engine.py` + `infra/wp_content_factory_tenants.json` (commit `6fec2c77`).

- **18/09/2026 - Pipeline de Mídia por EXIF (indexação do acervo + cruzamento com atividades):**
    - **Ferramentas criadas:** `tools/indexar_midia_exif.py` (indexa data de captura, GPS, modelo de câmera, dimensões e **categoria de origem** por arquivo) e `tools/cruzar_midia_atividades.py` (cruza as fotos com `eventos_marcados` por janela de data, marcando ambiguidades em vez de adivinhar). Ambas somente-leitura sobre o acervo.
    - **Indexação:** **57.921 arquivos de mídia** processados em `E:\06_Backup_Local\POCO_PADF\`. Categorias: 38.141 caches de app (`device\Pictures\`), 14.030 miniaturas de vídeo (`.thumbnails`), 4.851 imagens de redes sociais, 363 screenshots, **512 fotos de câmera** e 24 downloads/scans.
    - **Achado crítico — a data de arquivo não serve:** apenas **944 mídias (1,6%) têm EXIF real** com `DateTimeOriginal`. As outras 56.977 só têm `mtime`, que é a **data da cópia**. Exemplo do risco: `DCIM\Camera` tem `mtime` de 06 e 16/10/2024, mas EXIF de 13 e 25/06/2024. Um agrupamento inicial de "617 fotos em 26/02/2026" revelou-se um lote de miniaturas de vídeo copiadas naquele dia. **Decisão de projeto:** o critério de confiança do cruzamento passou a ser `fonte_data == 'exif'`, não a pasta nem o nome.
    - **Equipamentos identificados:** `21061110AG` (POCO M3 Pro 5G, 783 fotos), `Mi A3` (125), `NIKON D800`/`D5100`/`SM-M225FV` (6).
    - **Cruzamento:** 944 fotos com data confiável em 252 dias → **21 atividades com fotos candidatas**, sendo **8 sem ambiguidade** e **13 marcadas como ambíguas** para revisão humana (ex.: as turmas I e II do Curso de DJ ocorreram nos mesmos dias e compartilham as mesmas 80 fotos; o Curso de Fotografia SENAI se sobrepõe a seis outras atividades).
    - **Impacto direto na cobertura:** **19 das 42 lacunas agora têm fotos reais**, incluindo prioridades ALTAS — `71` CONARH 2026 (5 fotos), `21` FESPA 2025 (24), `19` FEBRATÊXTIL (23), `35` Automaquiagem (17), `30` ALPHAGRAPHICS 2026 (15), `9` ABF EXPO 2024 (12), `33` EXPOPRINT 2026 (9), `36` FEBRATÊXTIL 2026 (5) e `34` DOWNLANDIA no SBT (4).
    - **Limites registrados:** o reconhecimento facial **ainda não rodou** nas atividades pendentes (as 365 linhas de `fotos_reconhecidas` cobrem só eventos antigos, 2017-2024), então a pauta chega ao redator com `atendentes_presentes: 0` nas lacunas de 2025-2026; o enrollment biométrico tem apenas **39 dos 112 candidatos**; os 8.278 vídeos não entram por EXIF (precisam de `QuickTime CreateDate`, em trilha própria).
    - **Recomendação operacional:** usar `robocopy /COPY:DAT` no próximo offload do celular, para que o `mtime` deixe de ser inútil na preservação de datas.
    - **Saídas:** `RELATORIO_MIDIA_EXIF_ATIVIDADES_18SET2026.md`; índice em `apoio/midia_exif_poco_padf.csv` e cruzamento em `apoio/midia_por_atividade.csv` (não versionados por tamanho). `.gitignore` passou a versionar a pasta `tools/`.
    - **Refinamento no mesmo dia (salto de 50× na base utilizável):** o extrator inicial só reconhecia nomes com hora (`IMG_20240613_164329.jpg`) e descartava o padrão do WhatsApp (`IMG-20250325-WA0004.jpg`), que responde por **37.972 arquivos** em `MIDIA\imagens\<ano>\<mês>\`. Após adicionar os padrões de data sem hora, de nome com separadores (`share_2024-06-27_04_36_33_588`) e de pasta `AAAA\MM`, a indexação passou a **62.963 arquivos**, com **47.946 fotos de data utilizável** (era 944) e 1.036 com EXIF real de câmera.
    - **Controle de qualidade adicionado:** o cruzamento ganhou métricas de **concentração** (dias distintos, dia de pico e % no pico). Constatação importante: **volume não é precisão** — nenhuma atividade passou de 40% de concentração, e o Curso de Fotografia SENAI acumulou 3.096 fotos diluídas em 96 dias (5,7% no pico), ou seja, varredura de WhatsApp do período e não cobertura do curso. O índice serve para **localizar candidatos**, não para montar galeria automaticamente.
    - **Integração com a esteira:** `tools/gerar_midia_json.py` publica o cruzamento em `/home/projetoame/midia_por_atividade.json` (fora do web root) e o `api_ame_pautas.php` passou a anexar `midia_acervo` a cada pauta — com contagem, período e a ressalva de curadoria. Verificado: as 8 primeiras pautas pendentes já retornam evidência (CONARH 2026 = 145 fotos, DOWNLÂNDIA no SBT = 172, Automaquiagem = 705).

- **18/09/2026 - Auditoria da Esteira Noturna NASANET (prospecção parada) e Checagem da AIsa.one:**
    - **Contexto:** verificação de se os 245 registros da tabela local `eventos` estariam fora da esteira do agente noturno.
    - **Resposta: NÃO estão fora — não há nada a injetar.** Comparação nome a nome: **0 eventos da base local ausentes em produção**. A produção tem **965 eventos distintos** (981 linhas, 959 nomes únicos) contra 241 distintos na cópia local — ou seja, a local é um recorte antigo e menor. Os 245 locais já são insumo da esteira.
    - **Onde a esteira roda:** VPS1, via `cron` → `/home/novaeratec/automacao/shift_scheduler.py --tick` (a cada minuto, das 20h às 6h). Ela orquestra **5 turnos**: 20h BiometriaAgent · 22h **EventosAgent** (`eventos_agent_miner.py`) · 00h GraficasAgent · 02h PousadasAgent · 04h PHPConvertAgent. O `eventos_agent_miner.py` opera justamente `projetoame.eventos` (Locais → Eventos → Expositores → Contatos → Enriquecimento IA → Injeção CRM), com `BATCH_SIZE=30`.
    - **Achado crítico — a esteira roda mas colhe zero.** O ciclo de 17/09 marca os 5 turnos como `completed` com **`cota_atual: 0` e `tempo_decorrido_minutos: 1`**. Nos logs: o EventosAgent processou 60 candidatos e **todos falharam** com `HTTP 401 — Invalid proxy server token... Unable to find token in cache or LiteLLM_VerificationTokenTable`; encerrou com *"Leads novos qualificados para o Projeto AME CRM: 0"*. O PousadasAgent falhou pelo mesmo 401 (*0 pousadas, 0 trilhas*). O GraficasAgent sofreu `Read timed out` no `llm.netmailing.com.br` e não extraiu nada. O PHPConvertAgent não tinha fila. **Causa raiz: a virtual key `sk-...jPdQ` usada em `/home/novaeratec/automacao/.env` foi revogada e não existe mais no LiteLLM** — e não consta no `SECRETS.md`, sendo uma chave antiga e não documentada.
    - **Segundo achado — o turno de biometria é um no-op.** O `BiometriaAgent` (20h-22h) está cadastrado com `script_comando: "none"`. Isso explica por que `fotos_reconhecidas` não tem nada posterior a 2024: **o agente que deveria rodar o reconhecimento facial nunca foi conectado a um script**.
    - **Diagnóstico de chaves (testado da própria VPS1, com User-Agent de navegador):** `automacao/.env` → **401** (revogada). `agenet` → **200** em `hermes-local` (escopo correto: `hermes-local`, `triagem-whatsapp`). `novaeratec` → 200 em `text-chat`, mas **400 "Provider returned error"** em `hermes-local`. `projetoame` → 400 nos dois. Observação de método: requisição sem User-Agent recebe **403 do Cloudflare (erro 1010)** em `llm.netmailing.com.br`, o que mascara o resultado real — inclusive de chaves válidas.
    - **AIsa.one — saldo ocioso.** Levantado que **nenhum script de produção referencia a AIsa.one**: não há `AISA_API_KEY` em nenhum `.env` (VPS1, VPS2) e a única menção no workspace é um log de WhatsApp. Ou seja, o saldo está disponível mas **nada o consome**; a integração segue no estágio de "teste piloto" descrito em `apoio/2026-09-11`. Para ativá-la é necessária a chave de API do dashboard.
    - **Degradação simultânea da camada de IA (achado colateral relevante).** Ao tentar ler o print do dashboard da AIsa.one, três caminhos de visão falharam e expuseram o estado real dos pools: (1) **o OpenRouter está sem crédito** — o erro literal é *"This request requires more credits... You requested up to 3000 tokens, but can only afford 172"*, depois *"Prompt tokens limit exceeded: 1622 > 215"*; é a mesma causa do HTTP 402 que o Content Factory já apresentava nos pools `copy-expert`/`paid-fallback`; (2) o pool `vision-ocr` roteia para `grok-2-vision-1212`, ao qual a equipe **perdeu acesso** (404); (3) o `gemini-free-fallback` está em **rate limit/cooldown** (429). O modelo local `qwen3-vl:30b` funciona, mas levou 249s só para carregar os 19,6 GB e não concluiu a inferência em 25 minutos. **Conclusão operacional: hoje não há caminho de visão confiável no ecossistema, e a esteira editorial depende de pools degradados.**
    - **Direitos de imagem — levantamento:** existem **41 termos assinados** em produção (`docs/direito-de-imagem-de-<nome>.pdf`), índice legado em `docs/autorizacoes.csv` e **156 registros para 83 candidatos** na tabela `documentos`. A ocultação por foto **já funciona** (`fotos_reconhecidas.oculta` + `api_ocultar_foto.php`, visível em `/meuperfil`). O que falta é o opt-out **global**, a **página pública** e — o mais importante — o **enforcamento do consentimento na esteira de publicação**, hoje inexistente. Desenho completo em `PLANO_DIREITOS_DE_IMAGEM_AME.md`.
    - **Correção de método registrada:** uma primeira contagem indicou "0 autorizações em produção" por eu ter buscado `direito_de_imagem` (underscore) quando os arquivos usam `direito-de-imagem` (hífen). O número correto é 41.

---

## 🔗 Conexões & Ecossistema
- **Servidores & Infraestrutura:** [[VPS1_Hostinger]], [[VPS2_NASANET]], [[VPS3_Inferencia]].
- **Projetos Relacionados:** [[PRINTADVISOR]], [[AUTOMACAO]], [[contacteme]], [[cafezinhosocial]].
- **Documentação Local:** [[GEMINI.md]], [[REGRAS_DE_NEGOCIO.md]], [[docs/UX_PAINEL_DO_RESPONSAVEL_IMPECCABLE.md]].



## [30/10/2026] - AMEDJs reconhecido como sub-projeto (nao e projeto independente)
- **AMEDJs nao e projeto autonomo:** e sub-projeto do PROJETO_AME, com pasta propria em `Ativos\AMEDJs` (`apoio/`, `local/`, `public_html/`), porem **sem job_id e sem card no painel** -- decisao de Paulo em 30/10/2026.
- **Pendente de definicao:** os detalhes da atuacao junto ao **DJ Pedro Vieira** precisam ser definidos antes de o sub-projeto ganhar escopo, prazo e registro proprio. Ate la, nao criar item no `PAINEL_DE_CONTROLE.json`.
- **Repositorio:** o remote `origin` apontava para um repositorio inexistente no GitHub (`remote: Repository not found`). Em 30/10/2026 o repositorio privado `pauloaddair/AMEDJs` foi recriado e o historico local (12 commits, 178 arquivos) empurrado com upstream configurado. A esteira noturna do VPS3 volta a auditar.
- **Nota de arquitetura:** se e sub-projeto do AME, avaliar no futuro se o codigo deve migrar para dentro de `Ativos\PROJETO_AME` em vez de viver em pasta-irma. A separacao atual e historica, nao deliberada.