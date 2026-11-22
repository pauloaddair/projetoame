<?php
// pages/orcamento.php - Formulário Oficial de Solicitação de Orçamento B2B
// Projeto A.M.E. (Atendentes Muito Especiais)

$titulo = "Solicitação de Orçamento de Equipe — Projeto A.M.E.";
$og_title = "Dê um UP no seu evento com os Atendentes Muito Especiais";
$og_description = "Contrate profissionais com síndrome de Down devidamente capacitados. Recepção, Credenciamento, Auxiliar de Palco, DJs e Baristas com trabalho assistido.";
$og_image = "https://projetoame.org/img/ame2023.jpg";
$og_url = "https://projetoame.org/orcamento";

$eventoPre = isset($_GET['evento']) ? htmlspecialchars(trim($_GET['evento'])) : '';
$localPre = isset($_GET['local']) ? htmlspecialchars(trim($_GET['local'])) : '';

$mensagemSucesso = false;
$dadosEnviados = null;

// Processamento do Envio do Formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_orcamento'])) {
    $nomeContato = trim($_POST['nome_contato'] ?? '');
    $empresa = trim($_POST['empresa'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $nomeEvento = trim($_POST['nome_evento'] ?? '');
    $localEvento = trim($_POST['local_evento'] ?? '');
    $dataEvento = trim($_POST['data_evento'] ?? '');
    $qtdAtendentes = (int)($_POST['qtd_atendentes'] ?? 5);
    $servicos = isset($_POST['servicos']) && is_array($_POST['servicos']) ? $_POST['servicos'] : [];
    $observacoes = trim($_POST['observacoes'] ?? '');

    $qtdMonitores = ceil($qtdAtendentes / 5);
    if ($qtdMonitores < 1 && $qtdAtendentes > 0) $qtdMonitores = 1;

    // Tentativa de gravação no banco (tabela prospects ou log)
    if (isset($conexao) && $conexao) {
        $servicosStr = mysqli_real_escape_string($conexao, implode(', ', $servicos));
        $anotacaoCompleta = "SOLICITAÇÃO DE ORÇAMENTO (Calendário/Virtual Bag):\n" .
                            "Evento: $nomeEvento ($localEvento)\n" .
                            "Data: $dataEvento\n" .
                            "Serviços: " . implode(', ', $servicos) . "\n" .
                            "Equipe: $qtdAtendentes atendentes + $qtdMonitores monitor(es)\n" .
                            "Obs: $observacoes";
        
        $sqlInsert = "INSERT INTO prospects (contato, expositor, email, telefone, anotacao, agendamento) 
                      VALUES ('" . mysqli_real_escape_string($conexao, $nomeContato) . "', 
                              '" . mysqli_real_escape_string($conexao, $empresa) . "', 
                              '" . mysqli_real_escape_string($conexao, $email) . "', 
                              '" . mysqli_real_escape_string($conexao, $whatsapp) . "', 
                              '" . mysqli_real_escape_string($conexao, $anotacaoCompleta) . "', 
                              CURDATE())";
        @mysqli_query($conexao, $sqlInsert);
    }

    $dadosEnviados = [
        'nome' => $nomeContato,
        'empresa' => $empresa,
        'email' => $email,
        'whatsapp' => $whatsapp,
        'evento' => $nomeEvento,
        'local' => $localEvento,
        'data' => $dataEvento,
        'qtd' => $qtdAtendentes,
        'monitores' => $qtdMonitores,
        'servicos' => $servicos,
        'obs' => $observacoes
    ];
    $mensagemSucesso = true;
}
?>

<style>
.orcamento-hero {
    background: linear-gradient(135deg, #091a30 0%, #173b6c 50%, #1f5093 100%);
    color: #ffffff;
    padding: 60px 20px 45px 20px;
    border-radius: 0 0 25px 25px;
    margin-bottom: 35px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}
.orcamento-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 6px 25px rgba(0,0,0,0.06);
    padding: 35px 30px;
}
.badge-monitor-calc {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 12px 18px;
    border-radius: 12px;
    font-weight: 600;
}
.service-checkbox-card {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 18px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #f8fafc;
}
.service-checkbox-card:hover {
    border-color: #3b82f6;
    background: #f0f7ff;
}
.service-checkbox-card input[type="checkbox"]:checked ~ label {
    font-weight: 700;
    color: #1d4ed8;
}
.btn-whatsapp-direto {
    background: #25D366;
    color: #ffffff !important;
    font-weight: 700;
    border-radius: 50px;
    padding: 14px 28px;
    font-size: 1.05rem;
    box-shadow: 0 4px 15px rgba(37, 211, 102, 0.35);
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none !important;
    border: none;
}
.btn-whatsapp-direto:hover {
    background: #1eb956;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.45);
}
</style>

<!-- HERO DO FORMULÁRIO -->
<div class="orcamento-hero text-center">
    <div class="container">
        <span class="badge badge-warning text-dark px-3 py-2 text-uppercase font-weight-bold mb-3" style="letter-spacing: 0.8px; border-radius: 50px;">
            ✦ Equipe de Eventos Projeto A.M.E. ✦
        </span>
        <h1 class="display-5 font-weight-bold mb-2">Solicite uma Proposta para seu Evento</h1>
        <p class="lead text-light mb-0" style="max-width: 750px; margin: 0 auto;">
            Recepção, Credenciamento & Auxiliar de palco &bull; DJs &bull; Baristas
        </p>
        <div class="mt-3">
            <small class="text-white-50">
                <i class="fas fa-shield-alt text-success mr-1"></i> Profissionais devidamente capacitados com trabalho assistido (1 monitor dedicado a cada 5 atendentes).
            </small>
        </div>
    </div>
</div>

<div class="container mb-5">
    <?php if ($mensagemSucesso && $dadosEnviados): ?>
        <?php
        // Montar texto para o WhatsApp com os dados enviados
        $msgWhats = "Olá, Equipe Projeto A.M.E.! Solicitei um orçamento pelo formulário do Calendário:\n\n" .
                    "👤 Nome: " . $dadosEnviados['nome'] . "\n" .
                    "🏢 Empresa: " . $dadosEnviados['empresa'] . "\n" .
                    "📱 WhatsApp: " . $dadosEnviados['whatsapp'] . "\n" .
                    "🎪 Evento: " . $dadosEnviados['evento'] . "\n" .
                    "📍 Local: " . $dadosEnviados['local'] . "\n" .
                    "📅 Data: " . $dadosEnviados['data'] . "\n" .
                    "👥 Equipe: " . $dadosEnviados['qtd'] . " atendente(s) + " . $dadosEnviados['monitores'] . " monitor(es)\n" .
                    "🛠️ Serviços: " . implode(', ', $dadosEnviados['servicos']) . "\n" .
                    "📝 Obs: " . $dadosEnviados['obs'];
        $urlWhats = "https://wa.me/5511999999999?text=" . urlencode($msgWhats); // Substituível pelo número comercial AME
        ?>
        <div class="orcamento-card text-center mb-5 border-success">
            <div class="mb-3">
                <i class="fas fa-check-circle text-success" style="font-size: 3.5rem;"></i>
            </div>
            <h2 class="font-weight-bold text-dark mb-2">Solicitação Recebida com Sucesso!</h2>
            <p class="text-muted lead mb-4" style="max-width: 650px; margin: 0 auto;">
                Obrigado, <strong><?php echo htmlspecialchars($dadosEnviados['nome']); ?></strong>! Registramos o pedido de equipe para o evento <strong><?php echo htmlspecialchars($dadosEnviados['evento'] ?: 'seu evento'); ?></strong>.
            </p>
            
            <div class="p-3 bg-light rounded text-left mx-auto mb-4" style="max-width: 600px; border: 1px dashed #cbd5e1;">
                <h6 class="font-weight-bold text-dark mb-2 border-bottom pb-1">Resumo do Briefing:</h6>
                <p class="mb-1 small"><strong>Empresa:</strong> <?php echo htmlspecialchars($dadosEnviados['empresa'] ?: 'Não informada'); ?></p>
                <p class="mb-1 small"><strong>Equipe Solicitada:</strong> <?php echo $dadosEnviados['qtd']; ?> atendentes + <?php echo $dadosEnviados['monitores']; ?> monitor(es) dedicado(s)</p>
                <p class="mb-1 small"><strong>Serviços:</strong> <?php echo htmlspecialchars(implode(', ', $dadosEnviados['servicos'])); ?></p>
                <?php if (!empty($dadosEnviados['data'])): ?>
                    <p class="mb-1 small"><strong>Data/Período:</strong> <?php echo htmlspecialchars($dadosEnviados['data']); ?></p>
                <?php endif; ?>
            </div>
            
            <p class="font-weight-bold text-primary mb-3">
                Deseja agilizar o atendimento? Fale agora mesmo com nossa coordenação comercial:
            </p>
            
            <a href="https://wa.me/5511947881771?text=<?php echo urlencode($msgWhats); ?>" target="_blank" class="btn-whatsapp-direto">
                <i class="fab fa-whatsapp fs-4"></i> Continuar pelo WhatsApp Comercial
            </a>
            
            <div class="mt-4">
                <a href="/orcamento" class="btn btn-outline-secondary btn-sm">Nova Solicitação</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="orcamento-card">
                    <h3 class="font-weight-bold text-dark mb-1">Briefing Rápido de Equipe</h3>
                    <p class="text-muted small mb-4">
                        Preencha os dados do seu evento para montarmos a proposta ideal com equipe capacitada e suporte assistido.
                    </p>

                    <form method="POST" action="" id="formOrcamentoAME">
                        <input type="hidden" name="enviar_orcamento" value="1">

                        <!-- DADOS DO CONTRATANTE -->
                        <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3">
                            <i class="fas fa-id-card mr-2"></i> 1. Seus Dados de Contato
                        </h5>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Seu Nome Completo *</label>
                                <input type="text" name="nome_contato" id="nome_contato" class="form-control" required placeholder="Ex: Roberto Silva">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">Empresa / Produtora / Agência *</label>
                                <input type="text" name="empresa" id="empresa" class="form-control" required placeholder="Ex: Agência Alfa Eventos">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">E-mail Corporativo *</label>
                                <input type="email" name="email" id="email" class="form-control" required placeholder="roberto@empresa.com.br">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="font-weight-bold">WhatsApp com DDD *</label>
                                <input type="tel" name="whatsapp" id="whatsapp" class="form-control" required placeholder="(11) 98765-4321">
                            </div>
                        </div>

                        <!-- DADOS DO EVENTO -->
                        <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-4">
                            <i class="fas fa-calendar-alt mr-2"></i> 2. Sobre o Evento
                        </h5>
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label class="font-weight-bold">Nome do Evento / Feira</label>
                                <input type="text" name="nome_evento" id="nome_evento" class="form-control" value="<?php echo $eventoPre; ?>" placeholder="Ex: FESPA 2027, CONARH, Encontro Anual">
                            </div>
                            <div class="form-group col-md-4">
                                <label class="font-weight-bold">Data ou Período Previsto</label>
                                <input type="text" name="data_evento" id="data_evento" class="form-control" placeholder="Ex: 15 a 18/03/2027">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="font-weight-bold">Local / Pavilhão / Cidade</label>
                                <input type="text" name="local_evento" id="local_evento" class="form-control" value="<?php echo $localPre; ?>" placeholder="Ex: Expo Center Norte, São Paulo Expo, Hotel Renaissance...">
                            </div>
                        </div>

                        <!-- SERVIÇOS DESEJADOS -->
                        <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-4">
                            <i class="fas fa-concierge-bell mr-2"></i> 3. Serviços Desejados
                        </h5>
                        <div class="row mb-3">
                            <!-- Serviço 1 -->
                            <div class="col-md-6 mb-3">
                                <div class="service-checkbox-card">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-servico" id="servico1" name="servicos[]" value="Recepção, Credenciamento & Auxiliar de palco" checked>
                                        <label class="custom-control-label" for="servico1">
                                            <strong>Recepção & Credenciamento</strong>
                                            <span class="d-block text-muted small mt-1">Auxiliar de palco, entrega de crachás, boas-vindas e orientação de público.</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Serviço 2 -->
                            <div class="col-md-6 mb-3">
                                <div class="service-checkbox-card">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-servico" id="servico2" name="servicos[]" value="Baristas AME (Estação de Café)">
                                        <label class="custom-control-label" for="servico2">
                                            <strong>Baristas AME</strong>
                                            <span class="d-block text-muted small mt-1">Preparo de café espresso profissional e atendimento no balcão/lounge.</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Serviço 3 -->
                            <div class="col-md-6 mb-3">
                                <div class="service-checkbox-card">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-servico" id="servico3" name="servicos[]" value="DJs AME (Sonorização & Lounge)">
                                        <label class="custom-control-label" for="servico3">
                                            <strong>DJs Muito Especiais</strong>
                                            <span class="d-block text-muted small mt-1">Sets musicais para estandes, happy hours corporativos e encerramentos.</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Serviço 4 -->
                            <div class="col-md-6 mb-3">
                                <div class="service-checkbox-card">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-servico" id="servico4" name="servicos[]" value="Apoio Geral e Hospitalidade">
                                        <label class="custom-control-label" for="servico4">
                                            <strong>Apoio Geral de Salão</strong>
                                            <span class="d-block text-muted small mt-1">Controle de acessos, entrega de brindes e suporte às plenárias.</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DIMENSIONAMENTO DA EQUIPE ASSISTIDA -->
                        <h5 class="text-primary font-weight-bold border-bottom pb-2 mb-3 mt-4">
                            <i class="fas fa-users-cog mr-2"></i> 4. Dimensionamento & Trabalho Assistido
                        </h5>
                        <div class="form-row align-items-center mb-3">
                            <div class="form-group col-md-5">
                                <label class="font-weight-bold">Quantidade Estimada de Atendentes:</label>
                                <select name="qtd_atendentes" id="qtd_atendentes" class="form-control">
                                    <option value="2">2 Atendentes</option>
                                    <option value="3">3 Atendentes</option>
                                    <option value="4">4 Atendentes</option>
                                    <option value="5" selected>5 Atendentes (Padrão)</option>
                                    <option value="8">8 Atendentes</option>
                                    <option value="10">10 Atendentes</option>
                                    <option value="15">15 Atendentes</option>
                                    <option value="20">20+ Atendentes</option>
                                </select>
                            </div>
                            <div class="form-group col-md-7">
                                <label class="font-weight-bold d-block">Supervisão Inclusa (Ratio 1:5):</label>
                                <div class="badge-monitor-calc" id="calculoMonitorTexto">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    Sua equipe terá <strong>5 Atendentes AME</strong> + <strong>1 Monitor Dedicado</strong>
                                </div>
                            </div>
                        </div>

                        <!-- OBSERVAÇÕES -->
                        <div class="form-group mt-3">
                            <label class="font-weight-bold">Detalhes Adicionais ou Necessidades Específicas:</label>
                            <textarea name="observacoes" id="observacoes" rows="3" class="form-control" placeholder="Descreva horários de escala, uniforme padrão, público estimado ou qualquer detalhe relevante..."></textarea>
                        </div>

                        <!-- BOTÕES DE SUBMISSÃO -->
                        <div class="mt-4 pt-3 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <button type="submit" class="btn btn-primary btn-lg font-weight-bold px-4 py-3 mb-3 mb-md-0 shadow" style="border-radius: 50px;">
                                <i class="fas fa-paper-plane mr-2"></i> Enviar Solicitação de Orçamento
                            </button>

                            <button type="button" id="btnEnviarWhatsAppDireto" class="btn-whatsapp-direto">
                                <i class="fab fa-whatsapp fs-4"></i> Orçamento Direto no WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const selectQtd = document.getElementById("qtd_atendentes");
    const divCalc = document.getElementById("calculoMonitorTexto");
    const btnWhats = document.getElementById("btnEnviarWhatsAppDireto");

    function atualizarCalculo() {
        if (!selectQtd || !divCalc) return;
        const qtd = parseInt(selectQtd.value) || 5;
        let monitores = Math.ceil(qtd / 5);
        if (monitores < 1) monitores = 1;

        const pluralMon = monitores > 1 ? "Monitores Dedicados" : "Monitor Dedicado";
        divCalc.innerHTML = `<i class="fas fa-check-circle text-success mr-1"></i> Sua equipe terá <strong>${qtd} Atendentes AME</strong> + <strong>${monitores} ${pluralMon}</strong> inclusos!`;
    }

    if (selectQtd) {
        selectQtd.addEventListener("change", atualizarCalculo);
        atualizarCalculo();
    }

    // Ação do Botão Enviar Direto pelo WhatsApp
    if (btnWhats) {
        btnWhats.addEventListener("click", function() {
            const nome = document.getElementById("nome_contato")?.value.trim() || "";
            const empresa = document.getElementById("empresa")?.value.trim() || "";
            const whats = document.getElementById("whatsapp")?.value.trim() || "";
            const evento = document.getElementById("nome_evento")?.value.trim() || "";
            const local = document.getElementById("local_evento")?.value.trim() || "";
            const dataEv = document.getElementById("data_evento")?.value.trim() || "";
            const qtd = document.getElementById("qtd_atendentes")?.value || "5";
            const obs = document.getElementById("observacoes")?.value.trim() || "";

            let monitores = Math.ceil(parseInt(qtd) / 5);
            if (monitores < 1) monitores = 1;

            const servicos = [];
            document.querySelectorAll(".chk-servico:checked").forEach(el => servicos.push(el.value));

            let texto = `Olá, Equipe do Projeto A.M.E.! Gostaria de um orçamento para meu evento:\n\n`;
            if (nome) texto += `👤 Nome: ${nome}\n`;
            if (empresa) texto += `🏢 Empresa: ${empresa}\n`;
            if (whats) texto += `📱 WhatsApp: ${whats}\n`;
            if (evento) texto += `🎪 Evento: ${evento}\n`;
            if (local) texto += `📍 Local: ${local}\n`;
            if (dataEv) texto += `📅 Data: ${dataEv}\n`;
            texto += `👥 Equipe estimada: ${qtd} Atendentes + ${monitores} Monitor(es)\n`;
            if (servicos.length > 0) texto += `🛠️ Serviços: ${servicos.join(", ")}\n`;
            if (obs) texto += `📝 Obs: ${obs}\n`;

            const url = `https://wa.me/5511947881771?text=${encodeURIComponent(texto)}`;
            window.open(url, "_blank");
        });
    }
});
</script>
