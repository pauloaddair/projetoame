<?php
/**
 * include/api_projeto_verao_sos.php
 * Endpoint seguro de pedido de ajuda/socorro rapido em eventos do Projeto A.M.E. (/projeto-verao).
 * Dispara alerta via Evolution GO (instancia GONET1200 / NETGO1200) com localizacao GPS.
 *
 * Credenciais e destino NAO ficam hardcoded no codigo:
 * carregados via variaveis de ambiente ou data/projeto_verao_config.json (nao versionado).
 */
ini_set('display_errors', 0);
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=UTF-8');
header('X-Robots-Tag: noindex, nofollow');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode((string)$raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

// 1. Validacao CSRF
$csrf_sent = (string)($data['csrf_token'] ?? '');
$csrf_sess = (string)($_SESSION['csrf_projeto_verao'] ?? '');
if ($csrf_sess === '' || !hash_equals($csrf_sess, $csrf_sent)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Sessão expirada. Atualize a página e tente novamente.']);
    exit;
}

// 2. Rate limit simples por sessao (1 alerta a cada 45 segundos)
$agora = time();
$ultimo_envio = (int)($_SESSION['projeto_verao_last_sos'] ?? 0);
if ($ultimo_envio > 0 && ($agora - $ultimo_envio) < 45) {
    $espera = 45 - ($agora - $ultimo_envio);
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => "Seu pedido de ajuda acabou de ser enviado. Aguarde {$espera}s para enviar novamente ou ligue 192 em caso de emergência."
    ]);
    exit;
}

// 3. Sanitizacao dos dados do pedido
$nome = trim(strip_tags((string)($data['nome'] ?? '')));
if ($nome === '' && !empty($_SESSION['nome'])) {
    $nome = trim((string)$_SESSION['nome']);
}
if ($nome === '') {
    $nome = 'Participante (não identificado)';
}
$nome = mb_substr($nome, 0, 80, 'UTF-8');

$situacoes_validas = [
    'agua_sombra' => '💧 Preciso de água e sombra',
    'tontura_calor' => '😵 Estou tonto(a) ou com dor de cabeça',
    'urgente' => '🆘 Estou passando muito mal — preciso de ajuda urgente'
];
$situacao_key = (string)($data['situacao'] ?? 'agua_sombra');
$situacao_txt = $situacoes_validas[$situacao_key] ?? $situacoes_validas['agua_sombra'];

$referencia = trim(strip_tags((string)($data['referencia'] ?? '')));
$referencia = mb_substr($referencia, 0, 140, 'UTF-8');

$lat = isset($data['lat']) && is_numeric($data['lat']) ? round((float)$data['lat'], 6) : null;
$lng = isset($data['lng']) && is_numeric($data['lng']) ? round((float)$data['lng'], 6) : null;
$precisao = isset($data['accuracy']) && is_numeric($data['accuracy']) ? (int)round((float)$data['accuracy']) : null;

// Valida limites geograficos
if ($lat !== null && ($lat < -90 || $lat > 90)) { $lat = null; }
if ($lng !== null && ($lng < -180 || $lng > 180)) { $lng = null; }

// 4. Carrega configuracao (JSON local nao versionado + env vars)
$cfg_path = __DIR__ . '/../data/projeto_verao_config.json';
$cfg = [];
if (is_readable($cfg_path)) {
    $decoded = json_decode((string)file_get_contents($cfg_path), true);
    if (is_array($decoded)) {
        $cfg = $decoded;
    }
}

$evento_nome = trim((string)(getenv('PROJETO_VERAO_EVENTO_NOME') ?: ($cfg['evento_nome'] ?? 'Evento Projeto A.M.E.')));
$modo_envio  = trim((string)(getenv('PROJETO_VERAO_MODO_ENVIO') ?: ($cfg['modo_envio'] ?? 'wa_me')));
$evogo_base  = rtrim((string)(getenv('EVOGO_BASE_URL') ?: ($cfg['evogo_base_url'] ?? 'https://evogo.netmailing.com.br')), '/');
$evogo_inst  = trim((string)(getenv('EVOGO_INSTANCE') ?: ($cfg['evogo_instance'] ?? 'GONET1200')));
$evogo_key   = trim((string)(getenv('EVOGO_API_KEY') ?: ($cfg['evogo_api_key'] ?? '')));
$destino     = preg_replace('/\D/', '', (string)(getenv('PROJETO_VERAO_DESTINO') ?: ($cfg['destino_whatsapp'] ?? '')));
$fallback_wa = preg_replace('/\D/', '', (string)(getenv('PROJETO_VERAO_FALLBACK_WA') ?: ($cfg['whatsapp_fallback_numero'] ?? $destino)));

if (strlen($destino) === 10 || strlen($destino) === 11) {
    $destino = '55' . $destino;
}
if (strlen($fallback_wa) === 10 || strlen($fallback_wa) === 11) {
    $fallback_wa = '55' . $fallback_wa;
}

// 5. Monta mensagem objetiva para a coordenacao
$horario = date('d/m/Y H:i:s');
$linhas = [
    "☀️ *PROJETO VERÃO — PEDIDO DE AJUDA EM EVENTO*",
    "📅 *Evento:* {$evento_nome}",
    "👤 *Pessoa:* {$nome}",
    "📋 *Situação:* {$situacao_txt}",
];
if ($referencia !== '') {
    $linhas[] = "📍 *Ponto de referência:* {$referencia}";
}
if ($lat !== null && $lng !== null) {
    $maps = "https://maps.google.com/?q={$lat},{$lng}";
    $acc_txt = ($precisao !== null && $precisao > 0) ? " (~{$precisao}m)" : '';
    $linhas[] = "🗺️ *Localização GPS{$acc_txt}:* {$maps}";
} else {
    $linhas[] = "🗺️ *Localização GPS:* não autorizada/indisponível no aparelho";
}
$linhas[] = "🕒 *Horário:* {$horario}";
$linhas[] = "— Enviado via projetoame.org/projeto-verao";
$mensagem = implode("\n", $linhas);

// Registra log operacional local (sem segredos)
$log_dir = __DIR__ . '/../data';
if (is_dir($log_dir) && is_writable($log_dir)) {
    $log_entry = sprintf(
        "[%s] nome=%s | situacao=%s | gps=%s | ref=%s\n",
        $horario,
        str_replace(["\r", "\n"], ' ', $nome),
        $situacao_key,
        ($lat !== null && $lng !== null) ? "{$lat},{$lng}" : 'none',
        str_replace(["\r", "\n"], ' ', $referencia)
    );
    @file_put_contents($log_dir . '/projeto_verao_alertas.log', $log_entry, FILE_APPEND | LOCK_EX);
}

$wa_fallback_url = $fallback_wa !== ''
    ? 'https://wa.me/' . $fallback_wa . '?text=' . rawurlencode($mensagem)
    : 'https://wa.me/?text=' . rawurlencode($mensagem);

// Modo direto via wa.me (padrao atual) ou quando Evolution GO nao estiver ativo
if ($modo_envio === 'wa_me' || $evogo_key === '' || $destino === '') {
    $_SESSION['projeto_verao_last_sos'] = $agora;
    echo json_encode([
        'success' => true,
        'mode' => 'wa_me',
        'wa_url' => $wa_fallback_url,
        'message' => 'Mensagem pronta com sua localização! Toque no botão verde abaixo para enviar agora pelo WhatsApp da coordenação.'
    ]);
    exit;
}

// 6. Disparo via Evolution GO (GONET1200 / NETGO1200)
$url = "{$evogo_base}/message/sendText/{$evogo_inst}";
$payload = json_encode([
    'number' => $destino,
    'text' => $mensagem
], JSON_UNESCAPED_UNICODE);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_TIMEOUT, 12);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 6);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'apikey: ' . $evogo_key
]);

$resp = curl_exec($ch);
$http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_err = curl_error($ch);
curl_close($ch);

if ($curl_err === '' && ($http_code === 200 || $http_code === 201)) {
    $_SESSION['projeto_verao_last_sos'] = $agora;
    echo json_encode([
        'success' => true,
        'message' => 'Pedido de ajuda enviado para a equipe do Projeto A.M.E.! Fique em um lugar com sombra, sente-se e aguarde o atendimento.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'wa_url' => $wa_fallback_url,
        'message' => 'Não foi possível enviar automaticamente agora. Use o botão abaixo para enviar sua localização direto pelo WhatsApp ou ligue 192.'
    ]);
}
