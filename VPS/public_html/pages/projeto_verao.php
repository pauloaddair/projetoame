<?php
// pages/projeto_verao.php — Projeto Verão: Guia de Cuidados e Bem-Estar para Pessoas com T21 e Responsáveis
// Rota pública principal: /projeto-verao (aliases: /verao, /calor-extremo, /cartilha-calor)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf_projeto_verao'])) {
    $_SESSION['csrf_projeto_verao'] = bin2hex(random_bytes(24));
}

$raiz = $GLOBALS['app_web_root'] ?? '/';
$pdf_ame_url = $raiz . 'docs/cartilha-projeto-verao-t21-projeto-ame.pdf';
$pdf_ms_url  = $raiz . 'docs/cartilha-ministerio-saude-calor-extremo-2026.pdf';
$share_url   = 'https://projetoame.org/projeto-verao';
$whatsapp_msg = rawurlencode("☀️ Projeto Verão — Guia prático de cuidados nos dias quentes para pessoas com T21 (Síndrome de Down) e responsáveis, preparado pelo Projeto A.M.E. (com a cartilha oficial do Ministério da Saúde). Leia e baixe grátis: {$share_url}");

// Carrega status de modo evento (config nao versionada + fallback seguro)
$cfg_path = __DIR__ . '/../data/projeto_verao_config.json';
$cfg = is_readable($cfg_path) ? json_decode((string)file_get_contents($cfg_path), true) : [];
if (!is_array($cfg)) {
    $cfg = [];
}
$evento_ativo = isset($cfg['evento_ativo']) ? (bool)$cfg['evento_ativo'] : true;
$evento_nome  = trim((string)($cfg['evento_nome'] ?? 'Eventos e Capacitações do Projeto A.M.E.'));
$nome_sessao  = !empty($_SESSION['nome']) ? trim((string)$_SESSION['nome']) : '';
$csrf_token   = $_SESSION['csrf_projeto_verao'];
?>
<?php include_once __DIR__ . '/../include/nav.php'; ?>

<style>
.verao-hero {
    margin-top: 56px;
    background: linear-gradient(135deg, #0f2c59 0%, #1d4e89 52%, #ea7317 100%);
    color: #fff;
    padding: 58px 0 46px;
    border-radius: 0 0 28px 28px;
}
.verao-hero .lead { color: rgba(255,255,255,.92); }
.verao-pill {
    display: inline-block;
    padding: .35rem .95rem;
    border-radius: 999px;
    background: rgba(255,255,255,.16);
    border: 1px solid rgba(255,255,255,.30);
    font-size: .8rem;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
}
.verao-nav-ancoras a {
    display: inline-block;
    border-radius: 50px;
    border: 1px solid #fed7aa;
    background: #fff7ed;
    color: #9a3412;
    font-weight: 600;
    font-size: .9rem;
    padding: .42rem 1rem;
    margin: 0 .25rem .5rem;
    text-decoration: none;
    transition: all .2s ease;
}
.verao-nav-ancoras a:hover {
    background: #e05a1e;
    border-color: #e05a1e;
    color: #fff;
}
.verao-secao { scroll-margin-top: 86px; }
.verao-card {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(15,23,42,.05);
    height: 100%;
}
.verao-card-warm { background: #fff7ed; border-color: #fed7aa; }
.verao-card-sky  { background: #eff6ff; border-color: #bfdbfe; }
.verao-card-mint { background: #f0fdf4; border-color: #bbf7d0; }
.verao-card-rose { background: #fef2f2; border-color: #fecaca; }

.verao-step-num {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    color: #fff;
    font-weight: 800;
    font-size: 1.2rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.verao-sos-banner {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border: 2px solid #f59e0b;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(245, 158, 11, .16);
}
.verao-sos-btn {
    border-radius: 32px;
    font-weight: 800;
    padding: .8rem 1.6rem;
    box-shadow: 0 6px 16px rgba(220, 38, 38, .28);
}
.verao-situacao-btn {
    border: 2px solid #cbd5e1;
    border-radius: 12px;
    background: #fff;
    color: #0f2c59;
    font-weight: 700;
    text-align: left;
    padding: .8rem 1rem;
    width: 100%;
    transition: all .15s ease;
}
.verao-situacao-btn.active {
    border-color: #e05a1e;
    background: #fff7ed;
    color: #9a3412;
}
.verao-emergencia-box {
    border: 2px solid #dc2626;
    border-radius: 18px;
    background: #fef2f2;
}
.verao-tel-card {
    border-radius: 14px;
    background: #fff;
    border: 2px solid #dc2626;
    padding: 1.2rem;
    text-align: center;
}
.verao-tel-num {
    font-size: 2.3rem;
    font-weight: 800;
    line-height: 1;
    color: #b91c1c;
}
.verao-check {
    display: flex;
    align-items: center;
    padding: .65rem .9rem;
    border-radius: 10px;
    background: #fff;
    border: 1px solid #fed7aa;
    font-weight: 600;
    color: #12284c;
}
</style>

<header class="verao-hero">
    <div class="container">
        <span class="verao-pill mb-3"><i class="fas fa-sun mr-2"></i>Projeto Verão • Bem-Estar, Saúde e Autonomia</span>
        <h1 class="font-weight-bold display-4 mb-3" style="font-size: clamp(1.9rem, 4vw, 2.9rem);">
            Projeto Verão: Guia de Cuidados para Pessoas com T21 e Responsáveis
        </h1>
        <p class="lead mb-4" style="max-width: 780px;">
            Material acolhedor e gratuito do <strong>Projeto A.M.E. (A.B.I.A.T.)</strong> para aproveitar os dias quentes com saúde, leveza e segurança — adaptado da cartilha oficial do Ministério da Saúde (dez/2026), com linguagem simples, atenções na T21 e apoio rápido durante eventos.
        </p>
        <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
            <a href="<?php echo htmlspecialchars($pdf_ame_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-warning btn-lg font-weight-bold text-dark shadow-sm" style="border-radius: 30px;">
                <i class="fas fa-file-pdf mr-2"></i>Cartilha Projeto Verão (PDF T21)
            </a>
            <a href="<?php echo htmlspecialchars($pdf_ms_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-light btn-lg font-weight-bold text-dark shadow-sm" style="border-radius: 30px;">
                <i class="fas fa-landmark mr-2"></i>Cartilha Oficial do Ministério da Saúde (PDF)
            </a>
            <a href="https://wa.me/?text=<?php echo $whatsapp_msg; ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg font-weight-bold shadow-sm" style="border-radius: 30px;">
                <i class="fab fa-whatsapp mr-2"></i>Compartilhar
            </a>
        </div>
    </div>
</header>

<main class="container py-5">

    <?php if ($evento_ativo): ?>
    <!-- BOTÃO DE AJUDA RÁPIDA EM EVENTOS (COM LOCALIZAÇÃO GPS -> NETGO1200) -->
    <section id="ajuda-evento" class="verao-sos-banner p-4 mb-5" aria-label="Apoio rápido em eventos do Projeto A.M.E.">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-3 mb-lg-0">
                <span class="badge badge-warning text-dark px-3 py-1 mb-2" style="border-radius: 20px;">
                    <i class="fas fa-map-marker-alt mr-1"></i>APOIO RÁPIDO EM EVENTOS • <?php echo htmlspecialchars($evento_nome, ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <h2 class="h4 font-weight-bold text-dark mb-1">Sentiu muito calor, tontura ou precisa de água agora?</h2>
                <p class="mb-0 text-dark">
                    Se você está em um evento ou curso do Projeto A.M.E., toque no botão ao lado. Enviamos um aviso direto para nossa equipe com a <strong>sua localização</strong> para ir até você rapidinho.
                </p>
            </div>
            <div class="col-lg-4 text-lg-right">
                <button type="button" class="btn btn-danger btn-lg verao-sos-btn" data-toggle="modal" data-target="#modalAjudaVerao">
                    <i class="fas fa-hand-holding-heart mr-2"></i>Preciso de Ajuda Agora
                </button>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Navegação rápida -->
    <nav class="verao-nav-ancoras text-center mb-5" aria-label="Atalhos das seções do Projeto Verão">
        <a href="#linguagem-simples"><i class="fas fa-smile mr-1"></i>Linguagem Simples (T21)</a>
        <a href="#atencao-t21"><i class="fas fa-heartbeat mr-1"></i>Atenções na T21</a>
        <a href="#verao-extra"><i class="fas fa-umbrella-beach mr-1"></i>Dicas de Verão</a>
        <a href="#trabalho-eventos"><i class="fas fa-briefcase mr-1"></i>Feiras, Cursos e Eventos</a>
        <a href="#cartilhas-pdf"><i class="fas fa-file-pdf mr-1"></i>Baixar Cartilhas (PDF)</a>
        <a href="#emergencia"><i class="fas fa-ambulance mr-1"></i>Urgência (192)</a>
    </nav>

    <!-- PARTE 1: LINGUAGEM SIMPLES -->
    <section id="linguagem-simples" class="verao-secao mb-5">
        <div class="mb-4">
            <span class="badge badge-success px-3 py-2 mb-2" style="border-radius: 20px;">PARTE 1 • LEITURA FÁCIL E AUTONOMIA</span>
            <h2 class="font-weight-bold text-dark">Como eu me cuido nos dias de verão</h2>
            <p class="text-muted mb-0">Hábitos leves e simples para você com T21 ficar bem e disposto em casa, na escola, nos passeios e no trabalho.</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="verao-card verao-card-warm p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="verao-step-num" style="background: #e05a1e;">1</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Beba água o tempo todo — mesmo sem sede</h3>
                        <p class="mb-0">Leve sempre sua garrafinha com nome. Dê vários goles ao longo do dia. Evite refrigerantes, bebidas muito doces ou excesso de café.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="verao-card verao-card-sky p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="verao-step-num" style="background: #1d4ed8;">2</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Use roupas leves, claras e boné</h3>
                        <p class="mb-0">Prefira camisetas de algodão e folgadas. Ao sair no sol, use boné, chapéu ou sombrinha, passe protetor solar e use óculos escuros se gostar.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="verao-card verao-card-mint p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="verao-step-num" style="background: #15803d;">3</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Procure sombra e lugares frescos</h3>
                        <p class="mb-0">Entre 10h e 16h o sol é mais forte. Prefira lugares com sombra, ventilador ou ar-condicionado nesse horário.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="verao-card verao-card-warm p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="verao-step-num" style="background: #d97706;">4</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Coma leve e refresque o corpo</h3>
                        <p class="mb-0">Frutas (melancia, melão, laranja), saladas e banhos frescos ajudam muito. Na piscina, rio ou mar, entre sempre acompanhado.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="verao-card verao-card-warm p-4 mt-2">
            <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-hand-paper mr-2 text-warning"></i>Quando fazer uma pausa e pedir ajuda?</h3>
            <p class="mb-2">Se você sentir <strong>dor de cabeça, tontura, boca muito seca, enjoo, fraqueza forte, coração muito acelerado ou falta de ar</strong>, pare um pouquinho e avise um familiar, professor ou monitor.</p>
            <p class="mb-0 font-weight-bold text-dark">Você pode dizer: <em>"Estou com muito calor, preciso sentar na sombra e beber água."</em> Pedir ajuda é cuidar de você!</p>
        </div>

        <div class="verao-card verao-card-sky p-4 mt-3">
            <h3 class="h5 font-weight-bold mb-3"><i class="fas fa-suitcase-rolling mr-2 text-primary"></i>Checklist da minha mochila no verão</h3>
            <div class="row">
                <div class="col-sm-6 col-md-4 mb-2"><div class="verao-check"><i class="far fa-check-square text-warning mr-2"></i>Garrafinha com nome</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="verao-check"><i class="far fa-check-square text-warning mr-2"></i>Boné ou sombrinha</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="verao-check"><i class="far fa-check-square text-warning mr-2"></i>Protetor solar e labial</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="verao-check"><i class="far fa-check-square text-warning mr-2"></i>Toalhinha ou lenço</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="verao-check"><i class="far fa-check-square text-warning mr-2"></i>Soro fisiológico nasal</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="verao-check"><i class="far fa-check-square text-warning mr-2"></i>Contato do responsável</div></div>
            </div>
        </div>
    </section>

    <!-- PARTE 2: ATENÇÕES ESPECÍFICAS NA T21 -->
    <section id="atencao-t21" class="verao-secao mb-5">
        <div class="mb-4">
            <span class="badge badge-primary px-3 py-2 mb-2" style="border-radius: 20px;">PARTE 2 • FAMÍLIAS, RESPONSÁVEIS E MONITORES</span>
            <h2 class="font-weight-bold text-dark">Atenções específicas na Trissomia do 21 (T21)</h2>
            <p class="text-muted mb-0">Orientações práticas para prevenir desconforto térmico, desidratação e sobrecarga nos dias mais quentes:</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="verao-card verao-card-sky p-4">
                    <h3 class="h5 font-weight-bold text-primary mb-2"><i class="fas fa-tint mr-2"></i>Hidratação ativa &amp; sinais comportamentais</h3>
                    <p class="mb-0">Muitas pessoas com T21 percebem a sede mais tarde ou demoram a verbalizar desconforto. <strong>Ofereça pequenos goles em intervalos combinados (30–60 min)</strong> e observe irritabilidade súbita, apatia, sonolência fora de hora, lentidão ou urina escura.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="verao-card verao-card-rose p-4">
                    <h3 class="h5 font-weight-bold text-danger mb-2"><i class="fas fa-heart mr-2"></i>Cardiopatias congênitas</h3>
                    <p class="mb-0">O calor aumenta o esforço do coração. Para quem tem cardiopatia (operada ou em acompanhamento), siga a orientação hídrica do cardiologista, mantenha medicações em dia e procure avaliação diante de falta de ar, tontura ou cansaço desproporcional.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="verao-card p-4">
                    <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-lungs mr-2 text-info"></i>Vias aéreas, rinite, asma e sono</h3>
                    <p class="mb-0">Vias aéreas superiores mais estreitas sofrem mais com ar seco, fumaça e calor noturno. Use <strong>soro fisiológico 0,9%</strong> no nariz, mantenha o quarto fresco e ventilado à noite e tenha medicações de crise acessíveis.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="verao-card verao-card-mint p-4">
                    <h3 class="h5 font-weight-bold text-success mb-2"><i class="fas fa-allergies mr-2"></i>Pele, olhos e sensibilidade sensorial</h3>
                    <p class="mb-0">A pele tende a ser mais seca e os olhos mais sensíveis (ressecamento/blefarite). Use hidratante suave, protetor labial e óculos UV. Se houver incômodo tátil com cremes, teste <strong>protetor em gel leve/spray</strong> e <strong>camisetas UV50+</strong>.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="verao-card verao-card-warm p-4">
                    <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-pills mr-2 text-warning"></i>Tireoide, saúde mental e medicações</h3>
                    <p class="mb-0">Hipotireoidismo e medicações psiquiátricas/TDAH (antipsicóticos, ansiolíticos, estimulantes e lítio) exigem atenção extra à hidratação e regulação térmica. <strong>Nunca interrompa ou altere doses por conta própria.</strong></p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="verao-card p-4">
                    <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-users mr-2 text-primary"></i>Bebês, crianças e adultos 40–50+</h3>
                    <p class="mb-0">Bebês menores de 6 meses em aleitamento exclusivo devem mamar com mais frequência (sem água/chás). Já adultos com T21 a partir de 40–50 anos merecem os mesmos cuidados recomendados para pessoas idosas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DICAS EXTRAS DE VERÃO -->
    <section id="verao-extra" class="verao-secao mb-5">
        <div class="mb-4">
            <span class="badge badge-warning text-dark px-3 py-2 mb-2" style="border-radius: 20px;">ESPECIAL VERÃO NO BRASIL</span>
            <h2 class="font-weight-bold text-dark">Outras dicas importantes para o Verão</h2>
        </div>

        <div class="row">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="verao-card verao-card-mint p-3">
                    <h3 class="h6 font-weight-bold text-success mb-2"><i class="fas fa-water mr-1"></i>Praia, piscina e ouvidos</h3>
                    <p class="small mb-0">Na T21 os canais auditivos são mais estreitos, favorecendo <strong>otites de verão</strong>. Seque suavemente as orelhas com toalha limpa ao sair da água (sem hastes flexíveis) e mantenha supervisão constante.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="verao-card verao-card-warm p-3">
                    <h3 class="h6 font-weight-bold text-dark mb-2"><i class="fas fa-bug mr-1 text-warning"></i>Dengue e repelente</h3>
                    <p class="small mb-0">Elimine água parada em casa. Ao sair, aplique <strong>primeiro o protetor solar</strong>, aguarde 15 minutos e passe o repelente adequado à idade por cima.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="verao-card verao-card-sky p-3">
                    <h3 class="h6 font-weight-bold text-primary mb-2"><i class="fas fa-cloud-showers-heavy mr-1"></i>Tempestades e raios</h3>
                    <p class="small mb-0">Evite andar em áreas alagadas (risco de leptospirose e buracos ocultos) e nunca se abrigue sob árvores durante chuvas com raios.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="verao-card p-3">
                    <h3 class="h6 font-weight-bold text-dark mb-2"><i class="fas fa-apple-alt mr-1 text-danger"></i>Alimentos &amp; hidratação</h3>
                    <p class="small mb-0">Aposte em frutas geladas, picolés naturais e água saborizada. Mantenha perecíveis refrigerados e evite alimentos expostos ao sol em praias e passeios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TRABALHO, CURSOS E EVENTOS (PROJETO AME) -->
    <section id="trabalho-eventos" class="verao-secao mb-5">
        <div class="verao-card p-4 p-md-5" style="background: #12284c; color: #fff; border-radius: 20px;">
            <span class="badge badge-warning text-dark px-3 py-2 mb-3" style="border-radius: 20px;">DNA PROJETO A.M.E. • INCLUSÃO NO TRABALHO</span>
            <h2 class="font-weight-bold text-white mb-3">Cuidados em feiras, eventos, cursos e deslocamentos</h2>
            <p class="mb-4" style="color: rgba(255,255,255,.88);">
                Conforto térmico protege a saúde e sustenta o protagonismo dos nossos Atendentes Muito Especiais em cada jornada:
            </p>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="p-3 rounded h-100" style="background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.18);">
                        <h3 class="h6 font-weight-bold text-warning">1. Antes de sair</h3>
                        <p class="small mb-0" style="color: rgba(255,255,255,.9);">Alimentação leve, garrafinha identificada cheia, protetor solar aplicado, boné para o trajeto e uniforme confortável.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="p-3 rounded h-100" style="background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.18);">
                        <h3 class="h6 font-weight-bold text-warning">2. Durante o turno</h3>
                        <p class="small mb-0" style="color: rgba(255,255,255,.9);">Pausas coletivas de água a cada 45–60 min, ponto de apoio com cadeiras à sombra/ar-condicionado e botão de ajuda rápida nesta página.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="p-3 rounded h-100" style="background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.18);">
                        <h3 class="h6 font-weight-bold text-warning">3. Monitores e contratantes</h3>
                        <p class="small mb-0" style="color: rgba(255,255,255,.9);">Convide para pausas de forma natural sem infantilizar, observe sinais de cansaço e mantenha o contato do responsável acessível.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DOWNLOAD DAS DUAS CARTILHAS (PROJETO AME + MINISTÉRIO DA SAÚDE) -->
    <section id="cartilhas-pdf" class="verao-secao mb-5">
        <div class="mb-4 text-center">
            <span class="badge badge-info px-3 py-2 mb-2" style="border-radius: 20px;">MATERIAIS GRATUITOS EM PDF</span>
            <h2 class="font-weight-bold text-dark">Baixe, imprima e compartilhe</h2>
            <p class="text-muted mb-0">Disponibilizamos a nossa edição especial voltada à comunidade T21 e também a cartilha oficial do Ministério da Saúde na íntegra.</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="verao-card verao-card-warm p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge badge-warning text-dark mb-2">EDIÇÃO PROJETO A.M.E. (12 PÁGINAS)</span>
                        <h3 class="h5 font-weight-bold text-dark mb-2">Cartilha Projeto Verão — T21 e Responsáveis</h3>
                        <p class="text-muted small mb-4">Com seção em Linguagem Simples, cuidados clínicos na T21 (coração, vias aéreas, ouvidos, pele/sensorial), rotina em eventos e dicas extras de verão.</p>
                    </div>
                    <a href="<?php echo htmlspecialchars($pdf_ame_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-primary btn-block font-weight-bold" style="border-radius: 25px;">
                        <i class="fas fa-download mr-2"></i>Baixar Cartilha Projeto Verão (PDF)
                    </a>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="verao-card verao-card-sky p-4 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge badge-primary mb-2">REFERÊNCIA OFICIAL • MINISTÉRIO DA SAÚDE (13 PÁGINAS)</span>
                        <h3 class="h5 font-weight-bold text-dark mb-2">Série Saúde nas Emergências: Calor Extremo (SUS)</h3>
                        <p class="text-muted small mb-4">Publicação original do Departamento de Emergências em Saúde Pública (Volume 1, 1ª edição, Dezembro de 2026), disponibilizada integralmente para consulta.</p>
                    </div>
                    <a href="<?php echo htmlspecialchars($pdf_ms_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-block font-weight-bold" style="border-radius: 25px;">
                        <i class="fas fa-file-pdf mr-2"></i>Baixar Cartilha do Ministério da Saúde (PDF)
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- EMERGÊNCIA -->
    <section id="emergencia" class="verao-secao mb-5">
        <div class="verao-emergencia-box p-4 p-md-5">
            <h2 class="font-weight-bold text-danger mb-3"><i class="fas fa-exclamation-triangle mr-2"></i>Quando buscar atendimento urgente</h2>
            <p class="mb-3">
                Diante de <strong>confusão mental, desmaio, convulsões, temperatura corporal muito elevada, vômitos persistentes ou dificuldade para respirar</strong> após exposição ao calor, <strong>ligue imediatamente para o SAMU (192)</strong>.
            </p>
            <p class="mb-4">
                <strong>Enquanto o socorro chega:</strong> leve a pessoa para um local fresco, retire o excesso de roupas e resfrie o corpo com água fresca e panos molhados (pescoço, axilas e virilhas). <strong>NÃO ofereça líquidos se a pessoa estiver confusa, inconsciente ou com dificuldade para engolir.</strong>
            </p>
            <p class="alert alert-danger font-weight-bold mb-4">
                <i class="fas fa-car mr-2"></i>SEGURANÇA EM VEÍCULOS: NUNCA deixe crianças, pessoas com deficiência, pessoas idosas ou animais sozinhos em veículos estacionados — nem por poucos minutos e nem com os vidros parcialmente abertos.
            </p>

            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="verao-tel-card">
                        <div class="verao-tel-num">192</div>
                        <div class="font-weight-bold text-dark">SAMU</div>
                        <div class="small text-muted">Emergências médicas</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="verao-tel-card" style="border-color: #e05a1e;">
                        <div class="verao-tel-num" style="color: #e05a1e;">193</div>
                        <div class="font-weight-bold text-dark">BOMBEIROS</div>
                        <div class="small text-muted">Resgate e incêndios</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="verao-tel-card" style="border-color: #12284c;">
                        <div class="verao-tel-num" style="color: #12284c;">199</div>
                        <div class="font-weight-bold text-dark">DEFESA CIVIL</div>
                        <div class="small text-muted">Alertas climáticos</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center text-muted small pt-2">
        <p class="mb-1">
            Nota educativa: este conteúdo tem caráter informativo e não substitui acompanhamento médico individualizado.
        </p>
        <p class="mb-0">
            Realização: <strong>Projeto A.M.E. / A.B.I.A.T.</strong> · Tecnologia &amp; Infraestrutura operadas por <a href="https://novaeratec.com.br" target="_blank" rel="noopener">Nova Era Tecnologia</a>
        </p>
    </footer>

</main>

<!-- MODAL: PEDIDO DE AJUDA RÁPIDA COM LOCALIZAÇÃO GPS -->
<div class="modal fade" id="modalAjudaVerao" tabindex="-1" role="dialog" aria-labelledby="modalAjudaVeraoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title font-weight-bold" id="modalAjudaVeraoLabel">
                    <i class="fas fa-hand-holding-heart mr-2"></i>Pedir Ajuda à Equipe Projeto A.M.E.
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-muted mb-3">
                    Respire fundo e sente-se em um lugar com sombra. Escolha o que você está sentindo e envie sua localização para nossa equipe chegar rápido:
                </p>

                <div class="form-group">
                    <label for="sosNome" class="font-weight-bold small">Seu nome</label>
                    <input type="text" id="sosNome" class="form-control" maxlength="80" placeholder="Digite seu nome" value="<?php echo htmlspecialchars($nome_sessao, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold small d-block">Como você está se sentindo?</label>
                    <div class="d-flex flex-column" style="gap: 8px;">
                        <button type="button" class="verao-situacao-btn active" data-situacao="agua_sombra">
                            💧 Preciso de água e sombra
                        </button>
                        <button type="button" class="verao-situacao-btn" data-situacao="tontura_calor">
                            😵 Estou tonto(a) ou com dor de cabeça
                        </button>
                        <button type="button" class="verao-situacao-btn" data-situacao="urgente">
                            🆘 Estou passando muito mal — preciso de ajuda urgente
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sosReferencia" class="font-weight-bold small">Onde você está agora? <span class="text-muted font-weight-normal">(opcional)</span></label>
                    <input type="text" id="sosReferencia" class="form-control" maxlength="140" placeholder="Ex.: perto da entrada, auditório, estande 12, banheiro">
                </div>

                <div id="sosGpsStatus" class="alert alert-light border small py-2 mb-3">
                    <i class="fas fa-location-arrow text-primary mr-1"></i>Ao tocar em enviar, pediremos a localização do seu celular para a equipe encontrar você mais rápido.
                </div>

                <div id="sosFeedback" class="d-none alert small mb-3"></div>

                <button type="button" id="btnEnviarSos" class="btn btn-danger btn-lg btn-block font-weight-bold" style="border-radius: 30px;">
                    <i class="fas fa-paper-plane mr-2"></i>Enviar Pedido de Ajuda com Localização
                </button>

                <div id="sosFallbackActions" class="d-none mt-3">
                    <a id="btnSosWhatsappFallback" href="#" target="_blank" rel="noopener" class="btn btn-success btn-block font-weight-bold" style="border-radius: 30px;">
                        <i class="fab fa-whatsapp mr-2"></i>Enviar agora pelo meu WhatsApp
                    </a>
                </div>

                <div class="text-center mt-3 pt-2 border-top">
                    <a href="tel:192" class="text-danger font-weight-bold small">
                        <i class="fas fa-phone-alt mr-1"></i>Em caso de desmaio ou emergência grave, ligue direto para o SAMU: 192
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var situacaoAtual = 'agua_sombra';
    var csrfToken = <?php echo json_encode($csrf_token); ?>;
    var endpoint = <?php echo json_encode($raiz . 'include/api_projeto_verao_sos.php'); ?>;

    var botoesSituacao = document.querySelectorAll('.verao-situacao-btn');
    botoesSituacao.forEach(function (btn) {
        btn.addEventListener('click', function () {
            botoesSituacao.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            situacaoAtual = btn.getAttribute('data-situacao') || 'agua_sombra';
        });
    });

    var btnEnviar = document.getElementById('btnEnviarSos');
    var gpsStatus = document.getElementById('sosGpsStatus');
    var feedback = document.getElementById('sosFeedback');
    var fallbackWrap = document.getElementById('sosFallbackActions');
    var fallbackLink = document.getElementById('btnSosWhatsappFallback');

    if (!btnEnviar) { return; }

    function mostrarFeedback(tipo, texto, waUrl) {
        feedback.className = 'alert small mb-3 alert-' + tipo;
        feedback.textContent = texto;
        if (waUrl) {
            fallbackLink.setAttribute('href', waUrl);
            fallbackWrap.classList.remove('d-none');
        } else {
            fallbackWrap.classList.add('d-none');
        }
    }

    function dispararPedido(coords) {
        var payload = {
            csrf_token: csrfToken,
            nome: (document.getElementById('sosNome').value || '').trim(),
            situacao: situacaoAtual,
            referencia: (document.getElementById('sosReferencia').value || '').trim(),
            lat: coords ? coords.latitude : null,
            lng: coords ? coords.longitude : null,
            accuracy: coords ? coords.accuracy : null
        };

        fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            btnEnviar.disabled = false;
            btnEnviar.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Enviar Pedido de Ajuda com Localização';
            if (json && json.success) {
                mostrarFeedback('success', json.message || 'Pedido pronto! Aguarde nossa equipe na sombra.', json.wa_url || null);
                if (json.mode === 'wa_me' && json.wa_url) {
                    window.open(json.wa_url, '_blank', 'noopener');
                }
            } else {
                mostrarFeedback('warning', (json && json.message) ? json.message : 'Não foi possível enviar automaticamente.', json ? json.wa_url : null);
            }
        })
        .catch(function () {
            btnEnviar.disabled = false;
            btnEnviar.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Enviar Pedido de Ajuda com Localização';
            mostrarFeedback('danger', 'Sem conexão com o servidor. Se precisar de socorro imediato, ligue 192 (SAMU) ou avise quem está ao seu lado.');
        });
    }

    btnEnviar.addEventListener('click', function () {
        btnEnviar.disabled = true;
        btnEnviar.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Localizando e enviando...';
        feedback.classList.add('d-none');
        fallbackWrap.classList.add('d-none');

        if (navigator.geolocation) {
            gpsStatus.innerHTML = '<i class="fas fa-spinner fa-spin text-primary mr-1"></i>Obtendo sua localização pelo GPS...';
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    gpsStatus.innerHTML = '<i class="fas fa-check-circle text-success mr-1"></i>Localização obtida! Enviando aviso para a equipe...';
                    dispararPedido(pos.coords);
                },
                function () {
                    gpsStatus.innerHTML = '<i class="fas fa-info-circle text-warning mr-1"></i>GPS não autorizado no aparelho — enviando mesmo assim com seus dados.';
                    dispararPedido(null);
                },
                { enableHighAccuracy: true, timeout: 7000, maximumAge: 30000 }
            );
        } else {
            dispararPedido(null);
        }
    });
})();
</script>

<?php include_once __DIR__ . '/../include/html_footer_scripts.php'; ?>
<?php include_once __DIR__ . '/../include/end.php'; ?>
