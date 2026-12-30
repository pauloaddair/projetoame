<?php
// pages/calor_extremo.php — Cartilha Calor Extremo e Verão para Pessoas com T21 e Responsáveis
// Rota pública: /calor-extremo (resolvida automaticamente pelo Front Controller index.php)
$raiz = $GLOBALS['app_web_root'] ?? '/';
$pdf_url = $raiz . 'docs/cartilha-calor-extremo-t21-projeto-ame.pdf';
$share_url = 'https://projetoame.org/calor-extremo';
$whatsapp_msg = rawurlencode("☀️ Cartilha Calor Extremo e Verão para pessoas com T21 (Síndrome de Down) e responsáveis — Projeto A.M.E. (adaptada da cartilha do Ministério da Saúde). Leia e baixe grátis em PDF: {$share_url}");
?>
<?php include_once __DIR__ . '/../include/nav.php'; ?>

<style>
.calor-hero {
    margin-top: 56px;
    background: linear-gradient(135deg, #12284c 0%, #1d3f72 52%, #c2410c 100%);
    color: #fff;
    padding: 58px 0 46px;
    border-radius: 0 0 28px 28px;
}
.calor-hero .lead { color: rgba(255,255,255,.90); }
.calor-pill {
    display: inline-block;
    padding: .35rem .9rem;
    border-radius: 999px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.28);
    font-size: .8rem;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
}
.calor-nav-ancoras a {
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
.calor-nav-ancoras a:hover {
    background: #e05a1e;
    border-color: #e05a1e;
    color: #fff;
}
.calor-secao { scroll-margin-top: 86px; }
.calor-card {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(15,23,42,.05);
    height: 100%;
}
.calor-card-warm {
    background: #fff7ed;
    border-color: #fed7aa;
}
.calor-card-sky {
    background: #eff6ff;
    border-color: #bfdbfe;
}
.calor-card-mint {
    background: #f0fdf4;
    border-color: #bbf7d0;
}
.calor-card-rose {
    background: #fef2f2;
    border-color: #fecaca;
}
.calor-step-num {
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
.calor-emergencia-box {
    border: 2px solid #dc2626;
    border-radius: 18px;
    background: #fef2f2;
}
.calor-tel-card {
    border-radius: 14px;
    background: #fff;
    border: 2px solid #dc2626;
    padding: 1.2rem;
    text-align: center;
}
.calor-tel-num {
    font-size: 2.3rem;
    font-weight: 800;
    line-height: 1;
    color: #b91c1c;
}
.calor-check {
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

<header class="calor-hero">
    <div class="container">
        <span class="calor-pill mb-3"><i class="fas fa-sun mr-2"></i>Guia de Saúde e Autonomia • Projeto A.M.E.</span>
        <h1 class="font-weight-bold display-4 mb-3" style="font-size: clamp(1.9rem, 4vw, 2.9rem);">
            Calor Extremo &amp; Verão: Guia para Pessoas com T21 e Responsáveis
        </h1>
        <p class="lead mb-4" style="max-width: 780px;">
            Material educativo gratuito adaptado da cartilha <em>Série Saúde nas Emergências: Calor Extremo</em> (Ministério da Saúde, dez/2026), com linguagem simples para autonomia, atenções específicas na Trissomia do 21 e dicas práticas para o verão, cursos e eventos.
        </p>
        <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
            <a href="<?php echo htmlspecialchars($pdf_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-warning btn-lg font-weight-bold text-dark shadow-sm" style="border-radius: 30px;">
                <i class="fas fa-file-pdf mr-2"></i>Baixar Cartilha em PDF (12 páginas)
            </a>
            <a href="https://wa.me/?text=<?php echo $whatsapp_msg; ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg font-weight-bold shadow-sm" style="border-radius: 30px;">
                <i class="fab fa-whatsapp mr-2"></i>Compartilhar no WhatsApp
            </a>
            <a href="#linguagem-simples" class="btn btn-outline-light btn-lg" style="border-radius: 30px;">
                <i class="fas fa-book-open mr-2"></i>Ler na página
            </a>
        </div>
    </div>
</header>

<main class="container py-5">

    <!-- Navegação rápida -->
    <nav class="calor-nav-ancoras text-center mb-5" aria-label="Atalhos das seções da cartilha">
        <a href="#linguagem-simples"><i class="fas fa-smile mr-1"></i>Linguagem Simples (T21)</a>
        <a href="#atencao-t21"><i class="fas fa-heartbeat mr-1"></i>Atenções na T21</a>
        <a href="#verao-extra"><i class="fas fa-umbrella-beach mr-1"></i>Dicas de Verão</a>
        <a href="#trabalho-eventos"><i class="fas fa-briefcase mr-1"></i>Feiras, Cursos e Eventos</a>
        <a href="#emergencia"><i class="fas fa-ambulance mr-1"></i>Emergência (192)</a>
    </nav>

    <!-- PARTE 1: LINGUAGEM SIMPLES -->
    <section id="linguagem-simples" class="calor-secao mb-5">
        <div class="mb-4">
            <span class="badge badge-success px-3 py-2 mb-2" style="border-radius: 20px;">PARTE 1 • LEITURA FÁCIL E AUTONOMIA</span>
            <h2 class="font-weight-bold text-dark">Como eu me cuido nos dias muito quentes</h2>
            <p class="text-muted mb-0">Orientações diretas para você com T21 se cuidar com segurança em casa, na escola, nos cursos e no trabalho.</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="calor-card calor-card-warm p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="calor-step-num" style="background: #e05a1e;">1</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Beba água o tempo todo — mesmo sem sede</h3>
                        <p class="mb-0">Leve sempre sua garrafinha com nome. Dê vários goles ao longo do dia. Evite refrigerantes, bebidas muito doces ou excesso de café.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="calor-card calor-card-sky p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="calor-step-num" style="background: #1d4ed8;">2</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Use roupas leves, claras e boné</h3>
                        <p class="mb-0">Prefira camisetas de algodão e folgadas. Ao sair no sol, use boné, chapéu ou sombrinha, passe protetor solar e use óculos escuros se gostar.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="calor-card calor-card-mint p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="calor-step-num" style="background: #15803d;">3</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Procure sombra e lugares frescos</h3>
                        <p class="mb-0">Entre 10h e 16h o sol é mais forte. Evite correr no sol nesse horário e prefira lugares com sombra, ventilador ou ar-condicionado.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="calor-card calor-card-warm p-4 d-flex align-items-start" style="gap: 14px;">
                    <span class="calor-step-num" style="background: #d97706;">4</span>
                    <div>
                        <h3 class="h5 font-weight-bold mb-1">Coma leve e refresque o corpo</h3>
                        <p class="mb-0">Frutas (melancia, melão, laranja), saladas e banhos frescos ajudam muito. Nunca entre sozinho em piscina, rio ou mar.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="calor-card calor-card-rose p-4 mt-2">
            <h3 class="h5 font-weight-bold text-danger mb-2"><i class="fas fa-hand-paper mr-2"></i>Quando parar e pedir ajuda na hora?</h3>
            <p class="mb-2">Se você sentir <strong>dor de cabeça, tontura, boca muito seca, enjoo, fraqueza forte, coração muito acelerado ou falta de ar</strong>, pare na hora e avise um familiar, professor ou monitor.</p>
            <p class="mb-0 font-weight-bold text-dark">Você pode dizer: <em>"Estou com muito calor, preciso sentar na sombra e beber água."</em> Pedir ajuda é cuidar de você!</p>
        </div>

        <div class="calor-card calor-card-warm p-4 mt-3">
            <h3 class="h5 font-weight-bold mb-3"><i class="fas fa-backpack mr-2 text-warning"></i>Checklist da mochila nos dias de calor</h3>
            <div class="row">
                <div class="col-sm-6 col-md-4 mb-2"><div class="calor-check"><i class="far fa-check-square text-warning mr-2"></i>Garrafinha com nome</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="calor-check"><i class="far fa-check-square text-warning mr-2"></i>Boné ou sombrinha</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="calor-check"><i class="far fa-check-square text-warning mr-2"></i>Protetor solar e labial</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="calor-check"><i class="far fa-check-square text-warning mr-2"></i>Toalhinha ou lenço</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="calor-check"><i class="far fa-check-square text-warning mr-2"></i>Soro fisiológico nasal</div></div>
                <div class="col-sm-6 col-md-4 mb-2"><div class="calor-check"><i class="far fa-check-square text-warning mr-2"></i>Contato do responsável</div></div>
            </div>
        </div>
    </section>

    <!-- PARTE 2: ATENÇÕES ESPECÍFICAS NA T21 -->
    <section id="atencao-t21" class="calor-secao mb-5">
        <div class="mb-4">
            <span class="badge badge-primary px-3 py-2 mb-2" style="border-radius: 20px;">PARTE 2 • FAMÍLIAS, RESPONSÁVEIS E MONITORES</span>
            <h2 class="font-weight-bold text-dark">Atenções específicas na Trissomia do 21 (T21)</h2>
            <p class="text-muted mb-0">Além dos impactos gerais do calor extremo (estresse térmico, desidratação e insolação), observe estes pontos importantes:</p>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="calor-card calor-card-sky p-4">
                    <h3 class="h5 font-weight-bold text-primary mb-2"><i class="fas fa-tint mr-2"></i>Hidratação ativa &amp; sinais comportamentais</h3>
                    <p class="mb-2">Muitas pessoas com T21 percebem a sede mais tarde ou demoram a verbalizar desconforto térmico. <strong>Ofereça pequenos goles em intervalos combinados (30–60 min)</strong> e observe sinais como irritabilidade súbita, apatia, sonolência fora de hora, lentidão ou urina escura.</p>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="calor-card calor-card-rose p-4">
                    <h3 class="h5 font-weight-bold text-danger mb-2"><i class="fas fa-heart mr-2"></i>Cardiopatias congênitas</h3>
                    <p class="mb-0">O calor aumenta a carga de trabalho do coração. Para quem tem cardiopatia (operada ou em acompanhamento), siga a orientação hídrica do cardiologista, mantenha medicações em dia e busque atendimento imediato diante de falta de ar, tontura ou cansaço desproporcional.</p>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="calor-card p-4">
                    <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-lungs mr-2 text-info"></i>Vias aéreas, rinite, asma e sono</h3>
                    <p class="mb-0">Vias aéreas superiores mais estreitas sofrem mais com ar seco, fumaça e calor noturno. Use <strong>soro fisiológico 0,9%</strong> no nariz, mantenha o quarto fresco e ventilado à noite e tenha medicações de crise sempre à mão.</p>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="calor-card calor-card-mint p-4">
                    <h3 class="h5 font-weight-bold text-success mb-2"><i class="fas fa-allergies mr-2"></i>Pele, olhos e sensibilidade sensorial</h3>
                    <p class="mb-0">A pele tende a ser mais seca e os olhos mais sensíveis (ressecamento/blefarite). Use hidratante suave, protetor labial e óculos UV. Se houver desconforto tátil com cremes, teste <strong>protetor em gel leve/spray</strong> e <strong>camisetas com proteção UV50+</strong>.</p>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="calor-card calor-card-warm p-4">
                    <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-pills mr-2 text-warning"></i>Tireoide, saúde mental e medicações</h3>
                    <p class="mb-0">Hipotireoidismo e medicações psiquiátricas/TDAH (antipsicóticos, ansiolíticos, estimulantes e lítio) exigem atenção extra à hidratação e à regulação térmica. <strong>Nunca interrompa ou altere doses por conta própria.</strong></p>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="calor-card p-4">
                    <h3 class="h5 font-weight-bold text-dark mb-2"><i class="fas fa-users mr-2 text-primary"></i>Bebês, crianças e adultos 40–50+</h3>
                    <p class="mb-0">Bebês menores de 6 meses em aleitamento exclusivo devem mamar com mais frequência (sem água/chás). Já adultos com T21 a partir de 40–50 anos merecem os mesmos cuidados recomendados para pessoas idosas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DICAS EXTRAS DE VERÃO -->
    <section id="verao-extra" class="calor-secao mb-5">
        <div class="mb-4">
            <span class="badge badge-warning text-dark px-3 py-2 mb-2" style="border-radius: 20px;">ESPECIAL VERÃO NO BRASIL</span>
            <h2 class="font-weight-bold text-dark">Outras dicas essenciais para o Verão</h2>
        </div>

        <div class="row">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="calor-card calor-card-mint p-3">
                    <h3 class="h6 font-weight-bold text-success mb-2"><i class="fas fa-water mr-1"></i>Praia, piscina e ouvidos</h3>
                    <p class="small mb-0">Na T21 os canais auditivos são mais estreitos, favorecendo <strong>otites de verão</strong>. Seque suavemente as orelhas com toalha limpa ao sair da água (sem hastes flexíveis) e mantenha supervisão constante.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="calor-card calor-card-warm p-3">
                    <h3 class="h6 font-weight-bold text-dark mb-2"><i class="fas fa-bug mr-1 text-warning"></i>Dengue e repelente</h3>
                    <p class="small mb-0">Elimine água parada em casa. Ao sair, aplique <strong>primeiro o protetor solar</strong>, aguarde 15 minutos e passe o repelente adequado à idade por cima.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="calor-card calor-card-sky p-3">
                    <h3 class="h6 font-weight-bold text-primary mb-2"><i class="fas fa-cloud-showers-heavy mr-1"></i>Tempestades e raios</h3>
                    <p class="small mb-0">Evite andar em áreas alagadas (risco de leptospirose e buracos ocultos) e nunca se abrigue sob árvores durante chuvas com raios.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="calor-card p-3">
                    <h3 class="h6 font-weight-bold text-dark mb-2"><i class="fas fa-apple-alt mr-1 text-danger"></i>Alimentos &amp; hidratação</h3>
                    <p class="small mb-0">Aposte em frutas geladas, picolés naturais e água saborizada. Mantenha perecíveis refrigerados e evite alimentos expostos ao sol em praias e passeios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TRABALHO, CURSOS E EVENTOS (PROJETO AME) -->
    <section id="trabalho-eventos" class="calor-secao mb-5">
        <div class="calor-card p-4 p-md-5" style="background: #12284c; color: #fff; border-radius: 20px;">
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
                        <p class="small mb-0" style="color: rgba(255,255,255,.9);">Pausas coletivas de água a cada 45–60 min, ponto de apoio com cadeiras à sombra/ar-condicionado e revezamento em áreas quentes.</p>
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

    <!-- EMERGÊNCIA -->
    <section id="emergencia" class="calor-secao mb-5">
        <div class="calor-emergencia-box p-4 p-md-5">
            <h2 class="font-weight-bold text-danger mb-3"><i class="fas fa-exclamation-triangle mr-2"></i>Emergência: quando agir e quem chamar</h2>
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
                    <div class="calor-tel-card">
                        <div class="calor-tel-num">192</div>
                        <div class="font-weight-bold text-dark">SAMU</div>
                        <div class="small text-muted">Emergências médicas</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="calor-tel-card" style="border-color: #e05a1e;">
                        <div class="calor-tel-num" style="color: #e05a1e;">193</div>
                        <div class="font-weight-bold text-dark">BOMBEIROS</div>
                        <div class="small text-muted">Resgate e incêndios</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="calor-tel-card" style="border-color: #12284c;">
                        <div class="calor-tel-num" style="color: #12284c;">199</div>
                        <div class="font-weight-bold text-dark">DEFESA CIVIL</div>
                        <div class="small text-muted">Alertas climáticos</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CRÉDITOS E DOWNLOAD -->
    <section class="calor-card calor-card-warm p-4 p-md-5 text-center">
        <h2 class="h4 font-weight-bold text-dark mb-2">Baixe, imprima e compartilhe esta cartilha</h2>
        <p class="text-muted mb-4" style="max-width: 720px; margin: 0 auto;">
            Versão em PDF com 12 páginas (formato A4, pronta para celular ou impressão). Conteúdo educativo adaptado da publicação <em>Série Saúde nas Emergências: Calor Extremo</em> (Ministério da Saúde / SUS, 1ª ed., dez/2026). Este material tem caráter informativo e não substitui acompanhamento médico individualizado.
        </p>
        <div class="d-flex flex-wrap justify-content-center" style="gap: 12px;">
            <a href="<?php echo htmlspecialchars($pdf_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg font-weight-bold" style="border-radius: 30px;">
                <i class="fas fa-download mr-2"></i>Baixar Cartilha em PDF
            </a>
            <a href="https://wa.me/?text=<?php echo $whatsapp_msg; ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg font-weight-bold" style="border-radius: 30px;">
                <i class="fab fa-whatsapp mr-2"></i>Enviar no WhatsApp
            </a>
        </div>
        <p class="small text-muted mt-4 mb-0">
            Realização: <strong>Projeto A.M.E. / A.B.I.A.T.</strong> · Tecnologia &amp; Infraestrutura operadas por <a href="https://novaeratec.com.br" target="_blank" rel="noopener">Nova Era Tecnologia</a>
        </p>
    </section>

</main>

<?php include_once __DIR__ . '/../include/html_footer_scripts.php'; ?>
<?php include_once __DIR__ . '/../include/end.php'; ?>
