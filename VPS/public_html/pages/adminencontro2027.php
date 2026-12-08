<?php
// pages/adminencontro2027.php — Painel Administrativo do 2º Encontro (30/01/2027)
if (!isset($conexao)) {
    require_once __DIR__ . '/../database/conexao.php';
    require_once __DIR__ . '/../include/funcoes.php';
}
require_once __DIR__ . '/../include/encontro2027_helpers.php';

if (!isset($_SESSION['nivel']) || (int)$_SESSION['nivel'] < 3) {
    include_once __DIR__ . '/restrito.php';
    include_once __DIR__ . '/../include/html_footer_scripts.php';
    include_once __DIR__ . '/../include/end.php';
    return;
}

encontro2027_ensure_schema($conexao);
$cfg = encontro2027_load_config();
$cap = (int)($cfg['capacidade_maxima'] ?? 90);
$stats = encontro2027_stats($conexao, $cap);
$cursos2026 = encontro2027_cursos_2026($conexao);
$apiUrl = $GLOBALS['app_web_root'] . 'include/api_encontro2027.php';

$inscritos = [];
$resInsc = mysqli_query($conexao, "SELECT * FROM encontro2027_inscricoes ORDER BY criado_em DESC");
while ($resInsc && ($row = mysqli_fetch_assoc($resInsc))) {
    $inscritos[] = $row;
}

include_once __DIR__ . '/../include/nav.php';
include_once __DIR__ . '/../include/admin_sidebar.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold text-dark mb-1">2º Encontro de Inclusão Através do Trabalho (30/01/2027)</h2>
            <p class="text-muted mb-0">Auditório Max Schrappe • Gestão de 90 Vagas, Check-in QR, Escala AME, Certificados 2026 &amp; LGPD</p>
        </div>
        <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="<?php echo $GLOBALS['app_web_root']; ?>encontro2027" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-external-link-alt mr-1"></i>Ver Página Pública
            </a>
            <a href="<?php echo htmlspecialchars($apiUrl); ?>?action=export_csv" class="btn btn-outline-success btn-sm">
                <i class="fas fa-file-csv mr-1"></i>CSV Excel
            </a>
            <a href="<?php echo htmlspecialchars($apiUrl); ?>?action=export_agenet" class="btn btn-outline-info btn-sm">
                <i class="fas fa-paper-plane mr-1"></i>Exportar ageNET (JSON)
            </a>
        </div>
    </div>

    <!-- KPIs -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Confirmados / Lotação</small>
                <div class="h3 font-weight-bold text-primary mb-0"><?php echo $stats['confirmados']; ?> / <?php echo $cap; ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Check-ins Realizados</small>
                <div class="h3 font-weight-bold text-success mb-0"><?php echo $stats['checkins']; ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Lista de Espera</small>
                <div class="h3 font-weight-bold text-warning mb-0"><?php echo $stats['lista_espera']; ?></div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted">Formandos Cursos 2026</small>
                <div class="h3 font-weight-bold text-dark mb-0"><?php echo $cursos2026['totais']['integrais']; ?> <small class="text-muted" style="font-size:0.9rem;">integrais / <?php echo $cursos2026['totais']['parciais']; ?> parciais</small></div>
            </div>
        </div>
    </div>

    <!-- ABAS -->
    <ul class="nav nav-tabs mb-4" id="adminEnc27Tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-inscritos" role="tab">1. Inscritos &amp; Check-in Recepção</a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-escala" role="tab">2. Escala dos Associados (4 Frentes)</a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-certificados" role="tab">3. Certificados Cursos 2026 (AlphaGraphics)</a>
        </li>
        <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lgpd" role="tab">4. Governança LGPD &amp; Marcas</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- ABA 1: INSCRITOS & CHECK-IN -->
        <div class="tab-pane fade show active" id="tab-inscritos" role="tabpanel">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="font-weight-bold mb-3"><i class="fas fa-qrcode text-primary mr-2"></i>Check-in Rápido na Recepção (Operado pelos Associados)</h5>
                <form id="form-checkin-rapido" class="form-inline">
                    <input type="text" id="input-codigo-qr" class="form-control form-control-lg mr-2 mb-2" placeholder="Digite ou escaneie ENC27-XXXXXX" style="min-width: 280px; text-transform: uppercase;">
                    <button type="submit" class="btn btn-success btn-lg mb-2 font-weight-bold">
                        <i class="fas fa-check mr-1"></i>Confirmar Entrada
                    </button>
                    <span id="checkin-feedback" class="ml-3 font-weight-bold"></span>
                </form>
            </div>

            <div class="card border-0 shadow-sm p-3">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>Código QR</th>
                                <th>Nome</th>
                                <th>Perfil</th>
                                <th>Organização</th>
                                <th>WhatsApp / E-mail</th>
                                <th>Status</th>
                                <th>Check-in</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($inscritos)): ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma inscrição registrada até o momento.</td></tr>
                            <?php else: ?>
                                <?php foreach ($inscritos as $ins): ?>
                                    <tr>
                                        <td><code class="font-weight-bold"><?php echo htmlspecialchars($ins['codigo_qr']); ?></code></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($ins['nome']); ?></strong>
                                            <?php if (!empty($ins['acessibilidade_obs'])): ?>
                                                <br><small class="text-info"><i class="fas fa-wheelchair mr-1"></i><?php echo htmlspecialchars($ins['acessibilidade_obs']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge badge-light border"><?php echo htmlspecialchars($ins['perfil']); ?></span></td>
                                        <td><?php echo htmlspecialchars($ins['organizacao'] ?: '—'); ?></td>
                                        <td><small><?php echo htmlspecialchars($ins['telefone']); ?><br><?php echo htmlspecialchars($ins['email']); ?></small></td>
                                        <td>
                                            <span class="badge badge-<?php echo $ins['status'] === 'confirmado' ? 'success' : ($ins['status'] === 'lista_espera' ? 'warning text-dark' : 'secondary'); ?>">
                                                <?php echo htmlspecialchars($ins['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($ins['checkin_em'])): ?>
                                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i><?php echo date('H:i', strtotime($ins['checkin_em'])); ?></span>
                                                <button type="button" class="btn btn-link btn-sm text-danger p-0 ml-1 btn-checkin-toggle" data-id="<?php echo (int)$ins['id']; ?>" data-desfazer="1">Desfazer</button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-outline-success btn-checkin-toggle" data-id="<?php echo (int)$ins['id']; ?>" data-desfazer="0">Check-in</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ABA 2: ESCALA -->
        <div class="tab-pane fade" id="tab-escala" role="tabpanel">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="font-weight-bold mb-2">Integração com a Escala Oficial do Projeto A.M.E.</h5>
                <p class="text-muted">Cria automaticamente o registro de <strong>30/01/2027</strong> em <code>eventos_marcados</code> e os 4 turnos em <code>horarios</code> (Recepção QR/Atendimento, Fotografia Inclusiva, LOVE Coffee e AME DJs).</p>

                <?php if ((int)($cfg['evento_marcados_id'] ?? 0) > 0): ?>
                    <div class="alert alert-success">
                        Atividade vinculada no banco! <strong>evento_id = #<?php echo (int)$cfg['evento_marcados_id']; ?></strong>
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <a href="<?php echo $GLOBALS['app_web_root']; ?>admin/escala" class="btn btn-primary">Abrir Painel de Escala</a>
                        <a href="<?php echo $GLOBALS['app_web_root']; ?>escala?evento_id=<?php echo (int)$cfg['evento_marcados_id']; ?>" target="_blank" class="btn btn-outline-primary">Ver Escala Pública</a>
                        <a href="<?php echo $GLOBALS['app_web_root']; ?>atendentes" target="_blank" class="btn btn-outline-success">Página de Disponibilidade (/atendentes)</a>
                    </div>
                <?php else: ?>
                    <button type="button" id="btn-criar-escala" class="btn btn-primary btn-lg align-self-start">
                        <i class="fas fa-calendar-check mr-2"></i>Criar Atividade Oficial 30/01/2027 + 4 Turnos na Escala
                    </button>
                    <div id="escala-feedback" class="mt-3"></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ABA 3: CERTIFICADOS CURSOS 2026 -->
        <div class="tab-pane fade" id="tab-certificados" role="tabpanel">
            <div class="card border-0 shadow-sm p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="font-weight-bold mb-1">Lote de Certificados dos Cursos de 2026 (Entrega no Bloco 4)</h5>
                        <p class="text-muted small mb-0">
                            Cursos encontrados em 2026: <strong><?php echo $cursos2026['totais']['cursos']; ?></strong> •
                            Certificados Integrais: <strong><?php echo $cursos2026['totais']['integrais']; ?></strong> •
                            Declarações Parciais: <strong><?php echo $cursos2026['totais']['parciais']; ?></strong>
                        </p>
                    </div>
                    <a href="<?php echo htmlspecialchars($apiUrl); ?>?action=export_certificados_2026_csv" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel mr-1"></i>Exportar Lista p/ AlphaGraphics &amp; Cerimonial (CSV)
                    </a>
                </div>

                <?php if (empty($cursos2026['cursos'])): ?>
                    <div class="alert alert-info mb-0">Nenhum curso/treinamento cadastrado com data em 2026 encontrado no momento.</div>
                <?php else: ?>
                    <?php foreach ($cursos2026['cursos'] as $curso): ?>
                        <div class="border rounded p-3 mb-3">
                            <h6 class="font-weight-bold text-primary mb-2">
                                <?php echo htmlspecialchars($curso['nome']); ?>
                                <small class="text-muted">(<?php echo date('d/m/Y', strtotime($curso['inicio'])); ?> a <?php echo date('d/m/Y', strtotime($curso['final'])); ?> • corte <?php echo (int)$curso['linha_corte']; ?>%)</small>
                            </h6>
                            <?php if (empty($curso['alunos'])): ?>
                                <p class="small text-muted mb-0">Nenhum aluno escalado neste curso.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Aluno</th>
                                                <th>Presenças</th>
                                                <th>Frequência</th>
                                                <th>Documento</th>
                                                <th>Gerar PDF</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($curso['alunos'] as $al): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($al['nome']); ?></td>
                                                    <td><?php echo $al['total_presencas']; ?> / <?php echo $al['total_aulas']; ?></td>
                                                    <td><?php echo $al['frequencia_pct']; ?>%</td>
                                                    <td>
                                                        <?php if ($al['tipo_atestado'] === 'integral'): ?>
                                                            <span class="badge badge-success">Certificado Integral</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-warning text-dark">Declaração Parcial</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <form action="<?php echo $GLOBALS['app_web_root']; ?>gerar_atestado" method="POST" target="_blank" class="d-inline">
                                                            <input type="hidden" name="candidato_id" value="<?php echo (int)$al['candidato_id']; ?>">
                                                            <input type="hidden" name="evento_id" value="<?php echo (int)$curso['evento_id']; ?>">
                                                            <input type="hidden" name="tipo" value="<?php echo $al['tipo_atestado'] === 'integral' ? 'participacao' : 'parcial'; ?>">
                                                            <button type="submit" class="btn btn-xs btn-outline-primary">
                                                                <i class="fas fa-file-pdf mr-1"></i>PDF
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- ABA 4: GOVERNANCA LGPD -->
        <div class="tab-pane fade" id="tab-lgpd" role="tabpanel">
            <div class="row">
                <div class="col-lg-7 mb-3">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="font-weight-bold mb-3">Liberação Nominal de Palestrantes (LGPD)</h5>
                        <table class="table table-sm">
                            <thead><tr><th>Nome</th><th>Bloco</th><th>Exibição Pública</th></tr></thead>
                            <tbody>
                                <?php foreach ($cfg['palestrantes'] as $pal): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($pal['nome']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($pal['minicurriculo_pf']); ?></small></td>
                                        <td><code><?php echo htmlspecialchars($pal['bloco']); ?></code></td>
                                        <td>
                                            <button type="button" class="btn btn-sm <?php echo !empty($pal['autorizado_publico']) ? 'btn-success' : 'btn-outline-secondary'; ?> btn-toggle-pal" data-id="<?php echo htmlspecialchars($pal['id']); ?>">
                                                <?php echo !empty($pal['autorizado_publico']) ? 'Autorizado (Público)' : 'Blindado (PF Anônimo)'; ?>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="font-weight-bold mb-3">Formalização de Marcas / Apoiadores</h5>
                        <table class="table table-sm">
                            <thead><tr><th>Empresa</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($cfg['apoiadores'] as $ap): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($ap['nome']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($ap['categoria']); ?></small></td>
                                        <td>
                                            <button type="button" class="btn btn-sm <?php echo !empty($ap['formalizado']) ? 'btn-success' : 'btn-outline-secondary'; ?> btn-toggle-ap" data-id="<?php echo htmlspecialchars($ap['id']); ?>">
                                                <?php echo !empty($ap['formalizado']) ? 'Formalizado' : 'Aguardando Termo'; ?>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var apiUrl = <?php echo json_encode($apiUrl); ?>;

    function postApi(params, cb) {
        var fd = new FormData();
        Object.keys(params).forEach(function(k) { fd.append(k, params[k]); });
        fetch(apiUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(cb);
    }

    var formCk = document.getElementById('form-checkin-rapido');
    if (formCk) {
        formCk.addEventListener('submit', function(e) {
            e.preventDefault();
            var cod = document.getElementById('input-codigo-qr').value.trim();
            var fb = document.getElementById('checkin-feedback');
            if (!cod) return;
            postApi({ action: 'checkin', codigo_qr: cod }, function(d) {
                if (d.ok) {
                    fb.className = 'ml-3 font-weight-bold text-success';
                    fb.textContent = 'Check-in confirmado para ' + cod.toUpperCase() + '!';
                    setTimeout(function() { location.reload(); }, 700);
                } else {
                    fb.className = 'ml-3 font-weight-bold text-danger';
                    fb.textContent = d.error || 'Erro no check-in.';
                }
            });
        });
    }

    document.querySelectorAll('.btn-checkin-toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            postApi({ action: 'checkin', id: this.dataset.id, desfazer: this.dataset.desfazer }, function(d) {
                if (d.ok) location.reload();
            });
        });
    });

    var btnEsc = document.getElementById('btn-criar-escala');
    if (btnEsc) {
        btnEsc.addEventListener('click', function() {
            btnEsc.disabled = true;
            postApi({ action: 'criar_escala_oficial' }, function(d) {
                if (d.ok) {
                    location.reload();
                } else {
                    btnEsc.disabled = false;
                    document.getElementById('escala-feedback').innerHTML = '<div class="alert alert-danger">' + (d.error || 'Erro') + '</div>';
                }
            });
        });
    }

    document.querySelectorAll('.btn-toggle-pal').forEach(function(btn) {
        btn.addEventListener('click', function() {
            postApi({ action: 'toggle_palestrante', id: this.dataset.id }, function(d) {
                if (d.ok) location.reload();
            });
        });
    });

    document.querySelectorAll('.btn-toggle-ap').forEach(function(btn) {
        btn.addEventListener('click', function() {
            postApi({ action: 'toggle_apoiador', id: this.dataset.id }, function(d) {
                if (d.ok) location.reload();
            });
        });
    });
})();
</script>

<?php
include_once __DIR__ . '/../include/admin_sidebar_footer.php';
include_once __DIR__ . '/../include/html_footer_scripts.php';
include_once __DIR__ . '/../include/end.php';
?>
