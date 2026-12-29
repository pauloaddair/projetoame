<?php
// pages/encontro2027.php — Página Oficial, Inscrição Gratuita (90 vagas) e Credencial QR
if (!isset($conexao)) {
    require_once __DIR__ . '/../database/conexao.php';
    require_once __DIR__ . '/../include/funcoes.php';
}
require_once __DIR__ . '/../include/encontro2027_helpers.php';

$cfg = encontro2027_load_config();
$cap = (int)($cfg['capacidade_maxima'] ?? 90);
$stats = encontro2027_stats($conexao, $cap);
$eventoEscalaId = (int)($cfg['evento_marcados_id'] ?? 0);
$eventoImagemUrl = '';
if ($eventoEscalaId > 0) {
    $qEventoImagem = "SELECT i.url FROM eventos_marcados e LEFT JOIN imagens i ON e.imagem_id = i.imagem_id WHERE e.id = {$eventoEscalaId} LIMIT 1";
    $rEventoImagem = mysqli_query($conexao, $qEventoImagem);
    if ($rEventoImagem && ($rowEventoImagem = mysqli_fetch_assoc($rEventoImagem)) && !empty($rowEventoImagem['url'])) {
        $eventoImagemUrl = trim((string)$rowEventoImagem['url']);
    }
}
$apiUrl = $GLOBALS['app_web_root'] . 'include/api_encontro2027.php';

$palestrantesPorBloco = [];
foreach ($cfg['palestrantes'] as $p) {
    $palestrantesPorBloco[$p['bloco']][] = $p;
}

$apoiadoresFormalizados = array_filter($cfg['apoiadores'], function ($a) {
    return !empty($a['formalizado']);
});
?>
<?php include_once __DIR__ . '/../include/nav.php'; ?>

<style>
.enc27-hero {
    margin-top: 56px;
    background: linear-gradient(135deg, #0b1e36 0%, #173b6c 55%, #1e40af 100%);
    color: #fff;
    padding: 56px 16px 44px;
    border-radius: 0 0 28px 28px;
}
.enc27-card {
    border: 0;
    border-radius: 18px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.07);
}
.enc27-badge-vagas {
    background: rgba(16, 185, 129, 0.2);
    border: 1px solid rgba(52, 211, 153, 0.6);
    color: #d1fae5;
    padding: 6px 14px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-block;
}
.enc27-badge-espera {
    background: rgba(245, 158, 11, 0.22);
    border: 1px solid rgba(251, 191, 36, 0.7);
    color: #fef3c7;
    padding: 6px 14px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-block;
}
.enc27-bloco {
    border-left: 4px solid #2563eb;
    background: #fff;
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 18px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
}
.enc27-credencial {
    border: 2px dashed #2563eb;
    border-radius: 18px;
    background: #f8fafc;
    padding: 24px;
}
@media print {
    @page { size: A4 portrait; margin: 14mm; }
    nav, .navbar, footer, .enc27-hero, #enc27-form, #enc27-alert,
    .enc27-bloco, .col-lg-4, [vw], .vw-plugin-wrapper,
    #inscricao .card > h3, #inscricao .card > p, #inscricao .card > .alert,
    .container > .row:not(#inscricao),
    .container > .mb-5:not(#inscricao),
    .container > .card,
    .container > .text-center.border-top {
        display: none !important;
    }
    body, .container, #inscricao, #inscricao .col-lg-8, #inscricao .card {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        box-shadow: none !important;
        background: #fff !important;
    }
    #enc27-credencial-box {
        display: block !important;
        margin: 0 auto !important;
        padding: 28px !important;
        border: 2px solid #1e40af !important;
        background: #fff !important;
        page-break-inside: avoid;
    }
    #cred-qrcode img, #cred-qrcode canvas {
        width: 180px !important;
        height: 180px !important;
    }
}
</style>

<section class="enc27-hero text-center">
    <div class="container">
        <div class="mb-3">
            <?php if ($stats['vagas_restantes'] > 0): ?>
                <span class="enc27-badge-vagas">
                    <i class="fas fa-chair mr-1"></i>
                    <?php echo $stats['vagas_restantes']; ?> de <?php echo $cap; ?> vagas disponíveis (Auditório Max Schrappe)
                </span>
            <?php else: ?>
                <span class="enc27-badge-espera">
                    <i class="fas fa-clock mr-1"></i>
                    Lotação de <?php echo $cap; ?> vagas atingida — Lista de Espera aberta
                </span>
            <?php endif; ?>
        </div>

        <p class="text-uppercase font-weight-bold mb-2" style="letter-spacing: 1px; color: #93c5fd; font-size: 0.85rem;">
            Realização: A.B.I.A.T. — Associação Brasileira de Inclusão Através do Trabalho (Projeto A.M.E.)
        </p>
        <h1 class="display-4 font-weight-bold mb-3">2º Encontro de Inclusão Através do Trabalho</h1>
        <p class="lead mx-auto mb-4" style="max-width: 780px; color: #e2e8f0;">
            <strong>Sábado, 30 de janeiro de 2027 • Early Bird às 08h50 • Abertura às 09h00 • Encerramento às 18h30</strong><br>
            Auditório Max Schrappe — UNISENAI Theobaldo de Nigris (Rua Bresser, 2315 – Mooca, São Paulo/SP)
        </p>

        <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
            <a href="#inscricao" class="btn btn-warning text-dark font-weight-bold btn-lg px-4">
                <i class="fas fa-ticket-alt mr-2"></i>Garantir Vaga Gratuita
            </a>
            <a href="<?php echo htmlspecialchars($apiUrl); ?>?action=ics" class="btn btn-outline-light btn-lg px-4">
                <i class="far fa-calendar-plus mr-2"></i>Salvar na Agenda (.ics)
            </a>
            <a href="https://virtualbag.com.br/encontro2027" target="_blank" rel="noopener" class="btn btn-info btn-lg px-4">
                <i class="fas fa-shopping-bag mr-2"></i>Sacola Digital do Evento
            </a>
        </div>
        <div class="mt-3">
            <a href="https://projetoame.org/home/1o-encontro-de-inclusao-atraves-do-trabalho/" target="_blank" rel="noopener" class="text-light small" style="text-decoration: underline; opacity: 0.9;">
                <i class="fas fa-history mr-1"></i>Memória do 1º Encontro de Inclusão Através do Trabalho (2018)
            </a>
        </div>
    </div>
</section>

<?php if ($eventoImagemUrl !== ''): ?>
<div class="container mt-4">
    <figure class="mb-0 text-center">
        <img src="<?php echo htmlspecialchars($GLOBALS['app_web_root'] . $eventoImagemUrl); ?>"
             alt="Capa oficial do 2º Encontro de Inclusão Através do Trabalho — sábado, 30 de janeiro de 2027, Auditório Max Schrappe"
             class="img-fluid w-100"
             width="1600" height="900"
             loading="lazy" decoding="async"
             style="max-width: 1200px; height: auto; border-radius: 18px; box-shadow: 0 6px 24px rgba(15, 23, 42, 0.12);">
    </figure>
</div>
<?php endif; ?>

<div class="container my-5">

    <!-- SERVICO COMPLETO PELOS ASSOCIADOS -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="font-weight-bold text-dark">Protagonismo na Prática: Operação Completa AME</h2>
            <p class="text-muted mb-0">Toda a linha de frente do encontro é operada pelos profissionais com Síndrome de Down (T21) capacitados pelo Projeto A.M.E.</p>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card enc27-card h-100 p-3 text-center">
                <div class="h2 text-primary mb-2"><i class="fas fa-qrcode"></i></div>
                <h5 class="font-weight-bold">Recepção & QR Code</h5>
                <p class="small text-muted mb-0">Acolhimento e credenciamento digital na entrada do auditório desde às 08h00.</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card enc27-card h-100 p-3 text-center">
                <div class="h2 text-warning mb-2"><i class="fas fa-mug-hot"></i></div>
                <h5 class="font-weight-bold">LOVE Coffee & Sala</h5>
                <p class="small text-muted mb-0">Atendimento de sala, apoio aos painéis e serviço de café especial inclusivo.</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card enc27-card h-100 p-3 text-center">
                <div class="h2 text-success mb-2"><i class="fas fa-camera-retro"></i></div>
                <h5 class="font-weight-bold">Fotografia Inclusiva</h5>
                <p class="small text-muted mb-0">Cobertura fotográfica oficial realizada pelos nossos fotógrafos formados.</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card enc27-card h-100 p-3 text-center">
                <div class="h2 text-info mb-2"><i class="fas fa-headphones-alt"></i></div>
                <h5 class="font-weight-bold">Happy Hour AME DJs</h5>
                <p class="small text-muted mb-0">Encerramento festivo das 17h15 às 18h30 comandado pelos AME DJs.</p>
            </div>
        </div>
    </div>

    <!-- DESTAQUES ESPECIAIS BLOCO 4 -->
    <div class="row mb-5">
        <div class="col-md-6 mb-3">
            <div class="card enc27-card h-100 p-4" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left: 5px solid #d97706;">
                <span class="badge badge-warning text-dark align-self-start mb-2 px-3 py-1">Bloco 4 • 15h45 às 17h15</span>
                <h4 class="font-weight-bold text-dark"><i class="fas fa-certificate text-warning mr-2"></i>Cerimônia de Entrega dos Certificados 2026</h4>
                <p class="text-dark mb-0" style="font-size: 0.95rem;">
                    Momento solene de reconhecimento e entrega oficial dos certificados aos alunos formados nos cursos e capacitações de 2026 do Projeto A.M.E., diante de familiares, docentes e parceiros do mercado.
                </p>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card enc27-card h-100 p-4" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 5px solid #2563eb;">
                <span class="badge badge-primary align-self-start mb-2 px-3 py-1">Bloco 4 & Happy Hour</span>
                <h4 class="font-weight-bold text-dark"><i class="fas fa-book-open text-primary mr-2"></i>Lançamento: "Eu Sou Feliz!"</h4>
                <p class="text-dark mb-3" style="font-size: 0.95rem;">
                    Lançamento oficial e sessão de autógrafos da obra <strong>"Eu Sou Feliz: A crônica de um coração músico"</strong>, de <strong>Luiz Renato Justo Daniel</strong> (Nova Era Editorial), celebrando autonomia, música e protagonismo.
                </p>
                <a href="https://novaeraeditorial.com.br/soufeliz" target="_blank" rel="noopener" class="btn btn-sm btn-primary align-self-start">
                    Conhecer o Livro &amp; Campanha <i class="fas fa-external-link-alt ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- ANTE-SALA & ESPACO EXPERIENCIA -->
    <div class="card enc27-card p-4 mb-5" style="background: #f8fafc; border: 1px solid #e2e8f0;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge badge-info mb-2 px-3 py-1">Ante-sala (Foyer) • Aberta desde 08h00</span>
                <h4 class="font-weight-bold text-dark mb-2">Espaço Experiência, Produtos Licenciados &amp; Livro "Eu Sou Feliz"</h4>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">
                    Nos intervalos, na recepção e no Happy Hour, visite as mesas da ante-sala com os <strong>produtos licenciados do Projeto A.M.E.</strong>, o livro <strong>"Eu Sou Feliz"</strong> e o <strong>WindBanner oficial</strong> com acesso rápido à Sacola Digital (materiais de apoio e perguntas) e às doações via <strong>Cafezinho Social</strong>.
                </p>
            </div>
            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <a href="https://cafezinho.social/projetoame" target="_blank" rel="noopener" class="btn btn-warning text-dark font-weight-bold btn-sm mb-1">
                    <i class="fas fa-coffee mr-1"></i>Apoiar via Cafezinho Social
                </a>
                <a href="https://virtualbag.com.br/encontro2027" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm mb-1">
                    <i class="fas fa-shopping-bag mr-1"></i>Abrir Sacola Digital
                </a>
            </div>
        </div>
    </div>

    <!-- PROGRAMAÇÃO -->
    <div id="programacao" class="mb-5">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold text-dark">Programação Oficial (4 Blocos no Formato 60+30)</h2>
            <p class="text-muted">Recepção e ante-sala abertas às 08h00 • Early Bird Show às 08h50 e 13h50 • Cada bloco tem 60 min de exposições + 30 min de painel aberto à plateia • Almoço de 90 min (12h30–14h00).</p>
        </div>

        <?php foreach ($cfg['blocos'] as $bloco): ?>
            <?php
            $confirmadosBloco = array_filter($palestrantesPorBloco[$bloco['id']] ?? [], function ($p) {
                return !empty($p['autorizado_publico']);
            });
            ?>
            <div class="enc27-bloco">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                    <h4 class="font-weight-bold text-dark mb-1"><?php echo htmlspecialchars($bloco['titulo']); ?></h4>
                    <span class="badge badge-primary px-3 py-2"><?php echo htmlspecialchars($bloco['horario']); ?></span>
                </div>
                <p class="text-muted <?php echo !empty($confirmadosBloco) ? 'mb-3' : 'mb-0'; ?>"><?php echo htmlspecialchars($bloco['descricao']); ?></p>
                <?php if (!empty($confirmadosBloco)): ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($confirmadosBloco as $pal): ?>
                            <li class="mb-2">
                                <i class="fas fa-user-check text-success mr-2"></i>
                                <strong><?php echo htmlspecialchars($pal['nome']); ?></strong> — <?php echo htmlspecialchars($pal['minicurriculo_pf']); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($apoiadoresFormalizados)): ?>
        <div class="card enc27-card p-4 mb-5 text-center">
            <h4 class="font-weight-bold mb-3">Apoio & Parcerias Formalizadas</h4>
            <div class="d-flex flex-wrap justify-content-center" style="gap: 12px;">
                <?php foreach ($apoiadoresFormalizados as $ap): ?>
                    <span class="badge badge-light border px-3 py-2" style="font-size: 0.95rem;">
                        <strong><?php echo htmlspecialchars($ap['nome']); ?></strong>
                        <small class="text-muted"> — <?php echo htmlspecialchars($ap['categoria']); ?></small>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO DE INSCRICAO & CREDENCIAL -->
    <div id="inscricao" class="row mb-5">
        <div class="col-lg-8 mb-4">
            <div class="card enc27-card p-4 p-md-5">
                <h3 class="font-weight-bold text-dark mb-1">Inscrição Gratuita (90 Lugares)</h3>
                <p class="text-muted mb-3">Preencha seus dados para emitir na hora sua credencial digital com QR Code.</p>

                <div class="alert alert-info py-2 px-3 small mb-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    <strong>Associados da Equipe A.M.E.:</strong> quem vai trabalhar na escala (<a href="<?php echo $GLOBALS['app_web_root']; ?>atendentes" class="alert-link">/atendentes</a>) já tem acesso garantido com o crachá da equipe e <strong>não precisa</strong> se inscrever aqui como plateia. Faça a inscrição abaixo apenas para familiares, acompanhantes ou quem virá exclusivamente como público.
                </div>

                <div id="enc27-alert" class="alert d-none" role="alert"></div>

                <form id="enc27-form">
                    <input type="text" name="website_url" value="" style="display:none;" tabindex="-1" autocomplete="off">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Nome Completo *</label>
                            <input type="text" name="nome" class="form-control" required minlength="3" placeholder="Seu nome completo">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">E-mail *</label>
                            <input type="email" name="email" class="form-control" required placeholder="voce@exemplo.com">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">WhatsApp / Telefone *</label>
                            <input type="text" name="telefone" class="form-control" required placeholder="(11) 99999-9999">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Perfil de Participação *</label>
                            <select name="perfil" class="form-control">
                                <option value="convidado">Convidado / Público Geral</option>
                                <option value="familia_associado">Família / Associado Projeto AME</option>
                                <option value="voluntario">Quero atuar como Voluntário(a)</option>
                                <option value="empresa_parceiro">Empresa / Parceiro / Patrocinador</option>
                                <option value="palestrante">Palestrante / Debatedor</option>
                                <option value="imprensa">Imprensa / Mídia</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Empresa / Instituição</label>
                            <input type="text" name="organizacao" class="form-control" placeholder="Opcional">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Cargo / Profissão</label>
                            <input type="text" name="cargo_profissao" class="form-control" placeholder="Opcional">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold d-block">Blocos de maior interesse</label>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="b1" name="blocos_interesse[]" value="bloco_1" checked>
                            <label class="custom-control-label" for="b1">Bloco 1 (Manhã)</label>
                        </div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="b2" name="blocos_interesse[]" value="bloco_2" checked>
                            <label class="custom-control-label" for="b2">Bloco 2 (Mercado)</label>
                        </div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="b3" name="blocos_interesse[]" value="bloco_3" checked>
                            <label class="custom-control-label" for="b3">Bloco 3 (Tarde)</label>
                        </div>
                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input type="checkbox" class="custom-control-input" id="b4" name="blocos_interesse[]" value="bloco_4" checked>
                            <label class="custom-control-label" for="b4">Bloco 4 + Certificados + Happy Hour</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Necessidades de Acessibilidade / Observações</label>
                        <textarea name="acessibilidade_obs" rows="2" class="form-control" placeholder="Ex.: intérprete de Libras, assento reservado, mobilidade reduzida..."></textarea>
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="lgpd" name="consentimento_lgpd" value="1" required>
                        <label class="form-check-label small text-muted" for="lgpd">
                            Autorizo a A.B.I.A.T. (Projeto A.M.E.) a utilizar meus dados exclusivamente para credenciamento e comunicações deste encontro, conforme a LGPD.
                        </label>
                    </div>
                    <button type="submit" id="enc27-submit" class="btn btn-primary btn-lg btn-block font-weight-bold">
                        <i class="fas fa-check-circle mr-2"></i>Confirmar Inscrição e Gerar Credencial QR
                    </button>
                </form>

                <!-- CREDENCIAL GERADA -->
                <div id="enc27-credencial-box" class="enc27-credencial mt-4 d-none">
                    <div class="d-none d-print-block border-bottom pb-3 mb-3">
                        <div class="text-uppercase font-weight-bold text-primary small">A.B.I.A.T. — Projeto A.M.E. (Atendentes Muito Especiais)</div>
                        <h3 class="font-weight-bold text-dark mb-1">2º Encontro de Inclusão Através do Trabalho</h3>
                        <div class="text-muted small">
                            <strong>Sábado, 30 de janeiro de 2027</strong> • 08h50 às 18h30<br>
                            Auditório Max Schrappe — UNISENAI Theobaldo de Nigris (Rua Bresser, 2315 – Mooca, São Paulo/SP)
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <span id="cred-status-badge" class="badge badge-success mb-2 px-3 py-1">INSCRIÇÃO CONFIRMADA</span>
                            <h4 id="cred-nome" class="font-weight-bold text-dark mb-1"></h4>
                            <p id="cred-detalhes" class="text-muted small mb-2"></p>
                            <div class="p-2 bg-white border rounded d-inline-block mb-3">
                                <small class="text-muted d-block">Código de Check-in na Recepção:</small>
                                <strong id="cred-codigo" class="h4 text-primary font-monospace mb-0"></strong>
                            </div>
                            <div class="d-flex flex-wrap d-print-none" style="gap: 8px;">
                                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-print mr-1"></i>Imprimir / Salvar PDF
                                </button>
                                <a href="<?php echo htmlspecialchars($apiUrl); ?>?action=ics" class="btn btn-sm btn-outline-success">
                                    <i class="far fa-calendar-alt mr-1"></i>Agenda (.ics)
                                </a>
                                <a href="https://virtualbag.com.br/encontro2027" target="_blank" rel="noopener" class="btn btn-sm btn-info">
                                    <i class="fas fa-shopping-bag mr-1"></i>Sacola Digital
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 text-center mt-3 mt-md-0">
                            <div id="cred-qrcode" class="d-inline-block p-2 bg-white border rounded"></div>
                            <small class="d-block text-muted mt-1">Apresente na recepção</small>
                        </div>
                    </div>
                    <div class="alert alert-light border mt-3 mb-0 py-2 px-3 small d-print-none">
                        <i class="fas fa-heart text-danger mr-1"></i>
                        <strong>Sua vaga está garantida (evento 100% gratuito).</strong> Quer apoiar a remuneração da equipe A.M.E. que opera o encontro?
                        <a href="#apoio-pix" class="font-weight-bold text-success ml-1">Contribuir via PIX (doe@projetoame.org)</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUNA LATERAL: CONSULTA + ESCALA ASSOCIADOS + PARCEIROS -->
        <div class="col-lg-4">
            <div class="card enc27-card p-4 mb-4">
                <h5 class="font-weight-bold text-dark mb-2"><i class="fas fa-search text-primary mr-2"></i>Já se inscreveu?</h5>
                <p class="small text-muted">Recupere sua credencial e código QR informando seu e-mail:</p>
                <form id="enc27-consulta-form">
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" required placeholder="Seu e-mail cadastrado">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Buscar</button>
                        </div>
                    </div>
                </form>
                <div id="enc27-consulta-msg" class="small mt-2"></div>
            </div>

            <div class="card enc27-card p-4 mb-4">
                <h5 class="font-weight-bold text-dark mb-2"><i class="fas fa-users text-success mr-2"></i>Associados & Escala AME</h5>
                <p class="small text-muted">Os jovens formados pelo Projeto AME atuam na recepção, atendimento, fotografia inclusiva e AME DJs.</p>
                <a href="<?php echo $GLOBALS['app_web_root']; ?>atendentes" class="btn btn-outline-success btn-sm btn-block mb-2">
                    Declarar Disponibilidade (/atendentes)
                </a>
                <?php if ($eventoEscalaId > 0): ?>
                    <a href="<?php echo $GLOBALS['app_web_root']; ?>escala?evento_id=<?php echo $eventoEscalaId; ?>" class="btn btn-outline-primary btn-sm btn-block">
                        Ver Escala do Encontro
                    </a>
                <?php endif; ?>
            </div>

            <div id="apoio-pix" class="card enc27-card p-4 mb-4 border-success" style="border-width: 1px;">
                <span class="badge badge-success mb-2 align-self-start px-2 py-1">EVENTO 100% GRATUITO</span>
                <h5 class="font-weight-bold text-dark mb-2"><i class="fas fa-heart text-danger mr-2"></i>Apoie a Equipe A.M.E. (PIX)</h5>
                <p class="small text-muted mb-3">
                    A entrada é totalmente gratuita e <strong>não depende de doação</strong>. Contribuições voluntárias serão destinadas à remuneração/ajuda de custo dos associados do Projeto A.M.E. escalados na operação do evento e à manutenção das atividades da A.B.I.A.T.
                </p>
                <div class="text-center mb-3">
                    <img src="<?php echo $GLOBALS['app_web_root']; ?>img/pix_doe_projetoame.png" alt="QR Code PIX doe@projetoame.org" class="img-fluid border rounded p-2 bg-white" style="max-width: 180px;">
                </div>
                <div class="input-group input-group-sm mb-2">
                    <input type="text" id="enc27-pix-key" class="form-control bg-light font-weight-bold text-center" value="doe@projetoame.org" readonly>
                    <div class="input-group-append">
                        <button type="button" id="enc27-pix-copy" class="btn btn-success font-weight-bold" onclick="(function(btn){ var i=document.getElementById('enc27-pix-key'); if(navigator.clipboard){ navigator.clipboard.writeText(i.value); } else { i.select(); document.execCommand('copy'); } var orig=btn.innerHTML; btn.innerHTML='<i class=\'fas fa-check mr-1\'></i>Copiado!'; setTimeout(function(){ btn.innerHTML=orig; }, 2200); })(this)">
                            <i class="far fa-copy mr-1"></i>Copiar
                        </button>
                    </div>
                </div>
                <small class="text-muted d-block text-center mb-2">A.B.I.A.T. • CNPJ 32.131.752/0001-88</small>
                <a href="https://cafezinho.social/projetoame" target="_blank" rel="noopener" class="btn btn-outline-warning text-dark font-weight-bold btn-sm btn-block">
                    <i class="fas fa-coffee mr-1"></i>Ou apoie via Cafezinho Social
                </a>
            </div>

            <div class="card enc27-card p-4">
                <h5 class="font-weight-bold text-dark mb-2"><i class="fas fa-handshake text-warning mr-2"></i>Patrocínio & Apoio ESG</h5>
                <p class="small text-muted mb-3">Empresas interessadas em painéis, comodato de equipamentos, permuta gráfica ou apoio ESG podem falar direto com a coordenação.</p>
                <a href="https://contacte.me/projetoame" target="_blank" rel="noopener" class="btn btn-warning text-dark font-weight-bold btn-sm btn-block">
                    <i class="fas fa-id-card mr-1"></i>Canais Oficiais (Contacte.me)
                </a>
            </div>
        </div>
    </div>

    <!-- RODAPE INSTITUCIONAL -->
    <div class="text-center pt-4 border-top">
        <p class="font-weight-bold mb-1">A.B.I.A.T. — Associação Brasileira de Inclusão Através do Trabalho (Projeto A.M.E.)</p>
        <p class="text-muted small mb-2">CNPJ nº 32.131.752/0001-88 • Auditório Max Schrappe (Rua Bresser, 2315 – Mooca, São Paulo/SP)</p>
        <p class="text-muted small mb-0">
            Tecnologia &amp; Infraestrutura operadas por <a href="https://novaeratec.com.br" target="_blank" rel="noopener">Nova Era Tecnologia</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(function() {
    var apiUrl = <?php echo json_encode($apiUrl); ?>;

    function exibirCredencial(insc) {
        var box = document.getElementById('enc27-credencial-box');
        var badge = document.getElementById('cred-status-badge');
        document.getElementById('cred-nome').textContent = insc.nome;
        document.getElementById('cred-codigo').textContent = insc.codigo_qr;
        document.getElementById('cred-detalhes').textContent = (insc.email || '') + (insc.organizacao ? ' • ' + insc.organizacao : '');

        if (insc.status === 'lista_espera') {
            badge.className = 'badge badge-warning text-dark mb-2 px-3 py-1';
            badge.textContent = 'LISTA DE ESPERA';
        } else {
            badge.className = 'badge badge-success mb-2 px-3 py-1';
            badge.textContent = 'INSCRIÇÃO CONFIRMADA (30/01/2027)';
        }

        var qrEl = document.getElementById('cred-qrcode');
        qrEl.innerHTML = '';
        if (window.QRCode) {
            new QRCode(qrEl, {
                text: insc.codigo_qr,
                width: 132,
                height: 132
            });
        } else {
            qrEl.textContent = insc.codigo_qr;
        }
        box.classList.remove('d-none');
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    document.getElementById('enc27-form').addEventListener('submit', function(e) {
        e.preventDefault();
        var btn = document.getElementById('enc27-submit');
        var alertEl = document.getElementById('enc27-alert');
        alertEl.classList.add('d-none');
        btn.disabled = true;

        var fd = new FormData(this);
        fd.append('action', 'inscrever');

        fetch(apiUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                btn.disabled = false;
                if (!data.ok) {
                    alertEl.className = 'alert alert-danger';
                    alertEl.textContent = data.error || 'Erro ao enviar inscrição.';
                    alertEl.classList.remove('d-none');
                    return;
                }
                alertEl.className = 'alert alert-success';
                alertEl.textContent = data.ja_inscrito
                    ? 'Você já estava inscrito(a)! Recuperamos sua credencial abaixo.'
                    : 'Inscrição registrada com sucesso! Sua credencial está pronta abaixo.';
                alertEl.classList.remove('d-none');
                exibirCredencial(data.inscricao);
            })
            .catch(function() {
                btn.disabled = false;
                alertEl.className = 'alert alert-danger';
                alertEl.textContent = 'Falha de comunicação. Tente novamente.';
                alertEl.classList.remove('d-none');
            });
    });

    document.getElementById('enc27-consulta-form').addEventListener('submit', function(e) {
        e.preventDefault();
        var msg = document.getElementById('enc27-consulta-msg');
        msg.textContent = 'Consultando...';
        var fd = new FormData(this);
        fd.append('action', 'consultar_credencial');

        fetch(apiUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!data.ok) {
                    msg.className = 'small mt-2 text-danger';
                    msg.textContent = data.error || 'Não encontrado.';
                    return;
                }
                msg.className = 'small mt-2 text-success';
                msg.textContent = 'Credencial localizada: ' + data.inscricao.codigo_qr;
                exibirCredencial(data.inscricao);
            })
            .catch(function() {
                msg.className = 'small mt-2 text-danger';
                msg.textContent = 'Erro ao consultar.';
            });
    });
})();
</script>

<?php
include_once __DIR__ . '/../include/html_footer_scripts.php';
include_once __DIR__ . '/../include/end.php';
?>
