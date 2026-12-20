<?php
// include/api_encontro2027.php
// API pública e administrativa do 2º Encontro de Inclusão Através do Trabalho (30/01/2027)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_path = dirname(__DIR__) . '/';
if (!isset($conexao)) {
    require_once $base_path . 'database/conexao.php';
}
require_once $base_path . 'include/funcoes.php';
require_once $base_path . 'include/encontro2027_helpers.php';

encontro2027_ensure_schema($conexao);
$action = $_REQUEST['action'] ?? '';

function encontro2027_json_response(array $payload, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function encontro2027_require_admin(): void {
    if (!isset($_SESSION['nivel']) || (int)$_SESSION['nivel'] < 3) {
        encontro2027_json_response(['ok' => false, 'error' => 'Acesso administrativo restrito.'], 403);
    }
}

// 1. Download de arquivo .ics (Agenda)
if ($action === 'ics') {
    $ics = "BEGIN:VCALENDAR\r\n"
         . "VERSION:2.0\r\n"
         . "PRODID:-//Projeto AME//2o Encontro Inclusao 2027//PT-BR\r\n"
         . "METHOD:PUBLISH\r\n"
         . "BEGIN:VEVENT\r\n"
         . "UID:encontro2027-projetoame@projetoame.org\r\n"
         . "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n"
         . "DTSTART;TZID=America/Sao_Paulo:20270130T090000\r\n"
         . "DTEND;TZID=America/Sao_Paulo:20270130T183000\r\n"
         . "SUMMARY:2º Encontro de Inclusão Através do Trabalho — Projeto A.M.E.\r\n"
         . "LOCATION:Auditório Max Schrappe - UNISENAI Theobaldo de Nigris, Rua Bresser, 2315 - Mooca, São Paulo/SP\r\n"
         . "DESCRIPTION:4 blocos de conteúdo + Entrega dos Certificados 2026 + Lançamento do livro 'Eu Sou Feliz' + Happy Hour AME DJs. Credencial e informações: https://projetoame.org/encontro2027\r\n"
         . "URL:https://projetoame.org/encontro2027\r\n"
         . "END:VEVENT\r\n"
         . "END:VCALENDAR\r\n";

    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="2-encontro-inclusao-trabalho-2027.ics"');
    echo $ics;
    exit;
}

// 2. Inscrição pública (90 vagas + lista de espera) ou consulta por e-mail
if ($action === 'inscrever' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['website_url'])) {
        encontro2027_json_response(['ok' => false, 'error' => 'Requisição inválida.'], 400);
    }

    $nome = trim((string)($_POST['nome'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $telefone = trim((string)($_POST['telefone'] ?? ''));
    $organizacao = trim((string)($_POST['organizacao'] ?? ''));
    $cargo = trim((string)($_POST['cargo_profissao'] ?? ''));
    $perfil = trim((string)($_POST['perfil'] ?? 'convidado'));
    $acessibilidade = trim((string)($_POST['acessibilidade_obs'] ?? ''));
    $lgpd = !empty($_POST['consentimento_lgpd']) ? 1 : 0;

    $blocosArr = $_POST['blocos_interesse'] ?? [];
    if (is_array($blocosArr)) {
        $blocos = implode(',', array_map(function($b) { return preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$b); }, $blocosArr));
    } else {
        $blocos = trim((string)$blocosArr);
    }

    $perfisValidos = ['convidado', 'empresa_parceiro', 'familia_associado', 'voluntario', 'palestrante', 'imprensa'];
    if (!in_array($perfil, $perfisValidos, true)) {
        $perfil = 'convidado';
    }

    if (strlen($nome) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen(preg_replace('/\D/', '', $telefone)) < 8 || !$lgpd) {
        encontro2027_json_response(['ok' => false, 'error' => 'Preencha nome completo, e-mail válido, telefone/WhatsApp e aceite o termo LGPD.'], 422);
    }

    $emailSafe = mysqli_real_escape_string($conexao, $email);
    $resExist = mysqli_query($conexao, "SELECT * FROM encontro2027_inscricoes WHERE email = '$emailSafe' AND status != 'cancelado' LIMIT 1");
    if ($resExist && ($rowExist = mysqli_fetch_assoc($resExist))) {
        $cfg = encontro2027_load_config();
        $stats = encontro2027_stats($conexao, (int)$cfg['capacidade_maxima']);
        encontro2027_json_response([
            'ok' => true,
            'ja_inscrito' => true,
            'inscricao' => $rowExist,
            'stats' => $stats
        ]);
    }

    $cfg = encontro2027_load_config();
    $cap = (int)($cfg['capacidade_maxima'] ?? 90);
    $stats = encontro2027_stats($conexao, $cap);
    $status = ($stats['confirmados'] < $cap) ? 'confirmado' : 'lista_espera';

    $codigoQr = encontro2027_gerar_codigo_qr($conexao);
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

    $stmt = mysqli_prepare($conexao, "INSERT INTO encontro2027_inscricoes (codigo_qr, nome, email, telefone, organizacao, cargo_profissao, perfil, blocos_interesse, acessibilidade_obs, consentimento_lgpd, status, ip_origem) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sssssssssiss', $codigoQr, $nome, $email, $telefone, $organizacao, $cargo, $perfil, $blocos, $acessibilidade, $lgpd, $status, $ip);
    if (!mysqli_stmt_execute($stmt)) {
        encontro2027_json_response(['ok' => false, 'error' => 'Não foi possível concluir sua inscrição agora.'], 500);
    }
    $newId = mysqli_insert_id($conexao);
    mysqli_stmt_close($stmt);

    $statsAtualizados = encontro2027_stats($conexao, $cap);
    encontro2027_json_response([
        'ok' => true,
        'ja_inscrito' => false,
        'inscricao' => [
            'id' => $newId,
            'codigo_qr' => $codigoQr,
            'nome' => $nome,
            'email' => $email,
            'telefone' => $telefone,
            'organizacao' => $organizacao,
            'cargo_profissao' => $cargo,
            'perfil' => $perfil,
            'status' => $status
        ],
        'stats' => $statsAtualizados
    ]);
}

// 3. Consulta pública de credencial por e-mail
if ($action === 'consultar_credencial' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        encontro2027_json_response(['ok' => false, 'error' => 'Informe um e-mail válido.'], 422);
    }
    $emailSafe = mysqli_real_escape_string($conexao, $email);
    $res = mysqli_query($conexao, "SELECT codigo_qr, nome, email, organizacao, perfil, status, checkin_em FROM encontro2027_inscricoes WHERE email = '$emailSafe' AND status != 'cancelado' LIMIT 1");
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        encontro2027_json_response(['ok' => true, 'inscricao' => $row]);
    }
    encontro2027_json_response(['ok' => false, 'error' => 'Nenhuma inscrição ativa encontrada para este e-mail.'], 404);
}

// --- AÇÕES ADMINISTRATIVAS ---
if ($action === 'checkin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    encontro2027_require_admin();
    $id = (int)($_POST['id'] ?? 0);
    $codigo = trim((string)($_POST['codigo_qr'] ?? ''));
    $desfazer = !empty($_POST['desfazer']);
    $operador = mysqli_real_escape_string($conexao, $_SESSION['nome'] ?? 'Admin AME');

    if ($id > 0) {
        $where = "id = $id";
    } elseif ($codigo !== '') {
        $codSafe = mysqli_real_escape_string($conexao, strtoupper($codigo));
        $where = "codigo_qr = '$codSafe'";
    } else {
        encontro2027_json_response(['ok' => false, 'error' => 'Informe ID ou código QR.'], 422);
    }

    if ($desfazer) {
        mysqli_query($conexao, "UPDATE encontro2027_inscricoes SET checkin_em = NULL, checkin_por = NULL WHERE $where");
    } else {
        mysqli_query($conexao, "UPDATE encontro2027_inscricoes SET checkin_em = NOW(), checkin_por = '$operador' WHERE $where");
    }

    if (mysqli_affected_rows($conexao) === 0) {
        $rCheck = mysqli_query($conexao, "SELECT id FROM encontro2027_inscricoes WHERE $where LIMIT 1");
        if (!$rCheck || mysqli_num_rows($rCheck) === 0) {
            encontro2027_json_response(['ok' => false, 'error' => 'Credencial não encontrada.'], 404);
        }
    }

    $cfg = encontro2027_load_config();
    encontro2027_json_response(['ok' => true, 'stats' => encontro2027_stats($conexao, (int)$cfg['capacidade_maxima'])]);
}

if ($action === 'status_inscricao' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    encontro2027_require_admin();
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id <= 0 || !in_array($status, ['confirmado', 'lista_espera', 'cancelado'], true)) {
        encontro2027_json_response(['ok' => false, 'error' => 'Parâmetros inválidos.'], 422);
    }
    $statusSafe = mysqli_real_escape_string($conexao, $status);
    mysqli_query($conexao, "UPDATE encontro2027_inscricoes SET status = '$statusSafe' WHERE id = $id");
    $cfg = encontro2027_load_config();
    encontro2027_json_response(['ok' => true, 'stats' => encontro2027_stats($conexao, (int)$cfg['capacidade_maxima'])]);
}

if ($action === 'toggle_palestrante' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    encontro2027_require_admin();
    $pid = $_POST['id'] ?? '';
    $cfg = encontro2027_load_config();
    $atualizado = false;
    foreach ($cfg['palestrantes'] as &$p) {
        if ($p['id'] === $pid) {
            $p['autorizado_publico'] = empty($p['autorizado_publico']);
            $atualizado = $p['autorizado_publico'];
            break;
        }
    }
    unset($p);
    encontro2027_save_config($cfg);
    encontro2027_json_response(['ok' => true, 'autorizado_publico' => $atualizado]);
}

if ($action === 'toggle_apoiador' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    encontro2027_require_admin();
    $aid = $_POST['id'] ?? '';
    $cfg = encontro2027_load_config();
    $atualizado = false;
    foreach ($cfg['apoiadores'] as &$a) {
        if ($a['id'] === $aid) {
            $a['formalizado'] = empty($a['formalizado']);
            $atualizado = $a['formalizado'];
            break;
        }
    }
    unset($a);
    encontro2027_save_config($cfg);
    encontro2027_json_response(['ok' => true, 'formalizado' => $atualizado]);
}

if ($action === 'criar_escala_oficial' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    encontro2027_require_admin();
    $cfg = encontro2027_load_config();

    // Verifica se já existe evento em 2027-01-30
    $qExist = "SELECT id FROM eventos_marcados WHERE inicio = '2027-01-30' AND (nome LIKE '%2º Encontro%Inclus%' OR nome LIKE '%2o Encontro%Inclus%') LIMIT 1";
    $rExist = mysqli_query($conexao, $qExist);
    $eventoId = ($rExist && ($rowEx = mysqli_fetch_assoc($rExist))) ? (int)$rowEx['id'] : 0;

    if ($eventoId === 0) {
        $cols = [];
        $rCols = mysqli_query($conexao, "SHOW COLUMNS FROM eventos_marcados");
        while ($rCols && ($c = mysqli_fetch_assoc($rCols))) {
            $cols[$c['Field']] = true;
        }

        $imagemId = 1;
        $rImg = mysqli_query($conexao, "SELECT imagem_id FROM imagens ORDER BY imagem_id ASC LIMIT 1");
        if ($rImg && ($rowImg = mysqli_fetch_assoc($rImg))) {
            $imagemId = (int)$rowImg['imagem_id'];
        }

        $fields = ['nome', 'inicio', 'final', 'local', 'imagem_id'];
        $values = [
            "'2º Encontro de Inclusão Através do Trabalho'",
            "'2027-01-30'",
            "'2027-01-30'",
            "'Auditório Max Schrappe - UNISENAI Theobaldo de Nigris'",
            (string)$imagemId
        ];

        $extras = [
            'tipo' => "'Trabalho'",
            'endereco' => "'Rua Bresser, 2315 - Mooca, São Paulo/SP'",
            'maps' => "'https://maps.app.goo.gl/1JMQ1L8kyK3767ur7'",
            'obs' => "'Operação completa pelos associados AME (Recepção, Atendimento, LOVE Coffee, Fotografia e AME DJs) + Entrega Certificados 2026 + Lançamento Eu Sou Feliz'",
            'aval_grupo' => '1',
            'escala_fechada' => '0',
            'slug' => "'2-encontro-inclusao-trabalho'",
            'status_evento' => "'agendado'",
            'realizar_rodizio' => '0',
            'uuid' => "'" . mysqli_real_escape_string($conexao, gen_uuid()) . "'"
        ];

        foreach ($extras as $colName => $colVal) {
            if (isset($cols[$colName])) {
                $fields[] = $colName;
                $values[] = $colVal;
            }
        }

        $sqlIns = "INSERT INTO eventos_marcados (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ")";
        if (!mysqli_query($conexao, $sqlIns)) {
            encontro2027_json_response(['ok' => false, 'error' => 'Erro ao criar atividade em eventos_marcados: ' . mysqli_error($conexao)], 500);
        }
        $eventoId = (int)mysqli_insert_id($conexao);

        // Cria 4 turnos operacionais em horarios
        $hCols = [];
        $rHCols = mysqli_query($conexao, "SHOW COLUMNS FROM horarios");
        while ($rHCols && ($hc = mysqli_fetch_assoc($rHCols))) {
            $hCols[$hc['Field']] = true;
        }

        $turnos = [
            ['2027-01-30 08:00:00', '2027-01-30 17:30:00', 6, 'Recepção QR e Atendimento'],
            ['2027-01-30 08:30:00', '2027-01-30 18:30:00', 4, 'Fotografia Inclusiva'],
            ['2027-01-30 08:30:00', '2027-01-30 17:30:00', 2, 'Baristas LOVE Coffee'],
            ['2027-01-30 16:30:00', '2027-01-30 18:30:00', 4, 'Happy Hour AME DJs']
        ];

        foreach ($turnos as $t) {
            $hf = ['evento_id', 'data_inicio', 'data_final', 'vagas'];
            $hv = [$eventoId, "'{$t[0]}'", "'{$t[1]}'", (int)$t[2]];
            if (isset($hCols['empresa_id'])) {
                $hf[] = 'empresa_id';
                $hv[] = '0';
            }
            if (isset($hCols['tipo'])) {
                $hf[] = 'tipo';
                $hv[] = "'" . mysqli_real_escape_string($conexao, $t[3]) . "'";
            }
            if (isset($hCols['valor_diaria'])) {
                $hf[] = 'valor_diaria';
                $hv[] = '0.00';
            }
            @mysqli_query($conexao, "INSERT INTO horarios (" . implode(', ', $hf) . ") VALUES (" . implode(', ', $hv) . ")");
        }
    }

    $cfg['evento_marcados_id'] = $eventoId;
    encontro2027_save_config($cfg);
    encontro2027_json_response(['ok' => true, 'evento_marcados_id' => $eventoId]);
}

if ($action === 'export_csv') {
    encontro2027_require_admin();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="inscritos_encontro_2027.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Codigo QR', 'Nome', 'E-mail', 'Telefone', 'Organizacao', 'Cargo/Profissao', 'Perfil', 'Status', 'Check-in', 'Acessibilidade', 'Inscrito em'], ';');
    $res = mysqli_query($conexao, "SELECT * FROM encontro2027_inscricoes ORDER BY criado_em ASC");
    while ($res && ($r = mysqli_fetch_assoc($res))) {
        fputcsv($out, [
            $r['codigo_qr'], $r['nome'], $r['email'], $r['telefone'], $r['organizacao'],
            $r['cargo_profissao'], $r['perfil'], $r['status'], $r['checkin_em'] ?? '',
            $r['acessibilidade_obs'], $r['criado_em']
        ], ';');
    }
    fclose($out);
    exit;
}

if ($action === 'export_agenet') {
    encontro2027_require_admin();
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="agenet_encontro_2027.json"');
    $lista = [];
    $res = mysqli_query($conexao, "SELECT codigo_qr, nome, email, telefone, organizacao, perfil, status FROM encontro2027_inscricoes WHERE status != 'cancelado' ORDER BY id ASC");
    while ($res && ($r = mysqli_fetch_assoc($res))) {
        $digits = preg_replace('/\D/', '', $r['telefone']);
        if (strlen($digits) >= 10 && substr($digits, 0, 2) !== '55') {
            $digits = '55' . $digits;
        }
        $lista[] = [
            'nome' => $r['nome'],
            'whatsapp' => $digits,
            'email' => $r['email'],
            'organizacao' => $r['organizacao'],
            'perfil' => $r['perfil'],
            'codigo_qr' => $r['codigo_qr'],
            'status' => $r['status']
        ];
    }
    echo json_encode(['evento' => '2o Encontro Inclusao 2027', 'total' => count($lista), 'contatos' => $lista], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'export_certificados_2026_csv') {
    encontro2027_require_admin();
    $dados = encontro2027_cursos_2026($conexao);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="lote_certificados_cursos_2026.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Curso 2026', 'Periodo', 'Linha Corte (%)', 'Aluno', 'E-mail', 'Telefone', 'Aulas Escaladas', 'Presencas', 'Frequencia (%)', 'Documento'], ';');
    foreach ($dados['cursos'] as $c) {
        $periodo = date('d/m/Y', strtotime($c['inicio'])) . ' a ' . date('d/m/Y', strtotime($c['final']));
        foreach ($c['alunos'] as $a) {
            fputcsv($out, [
                $c['nome'],
                $periodo,
                $c['linha_corte'],
                $a['nome'],
                $a['email'],
                $a['telefone'],
                $a['total_aulas'],
                $a['total_presencas'],
                $a['frequencia_pct'],
                $a['tipo_atestado'] === 'integral' ? 'Certificado Integral' : 'Declaracao Horas Parciais'
            ], ';');
        }
    }
    fclose($out);
    exit;
}

encontro2027_json_response(['ok' => false, 'error' => 'Ação não reconhecida.'], 400);
