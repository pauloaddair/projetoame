<?php
// include/encontro2027_helpers.php
// Helpers do 2º Encontro de Inclusão Através do Trabalho (30/01/2027)

function encontro2027_data_dir(): string {
    $dir = dirname(__DIR__) . '/data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $htaccess = $dir . '/.htaccess';
    if (!file_exists($htaccess)) {
        $htaccessContent = "Options -Indexes\n<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n";
        @file_put_contents($htaccess, $htaccessContent);
    }
    return $dir;
}

function encontro2027_config_path(): string {
    return encontro2027_data_dir() . '/encontro2027_config.json';
}

function encontro2027_default_config(): array {
    return [
        'capacidade_maxima' => 90,
        'evento_marcados_id' => 0,
        'blocos' => [
            [
                'id' => 'abertura',
                'horario' => '08h50 – 09h15',
                'titulo' => 'Early Bird Show (08h50) & Abertura Oficial (09h00)',
                'descricao' => 'Às 08h50, exibição de vídeo de boas-vindas e retrospectiva no telão para entrada no auditório; às 09h00, abertura institucional da A.B.I.A.T. / Projeto A.M.E.'
            ],
            [
                'id' => 'bloco_1',
                'horario' => '09h15 – 10h45',
                'titulo' => 'Bloco 1 — Políticas Públicas e Educação Profissional',
                'descricao' => 'Palestras de especialistas em políticas públicas de inclusão e de pedagogos e educadores com experiência na formação profissional de pessoas neurodivergentes, seguidas de painel de debate aberto a perguntas da plateia (60 min de exposições + 30 min de painel).'
            ],
            [
                'id' => 'bloco_2',
                'horario' => '11h00 – 12h30',
                'titulo' => 'Bloco 2 — O Mercado de Eventos, Indústria e Serviços como Porta de Entrada',
                'descricao' => 'Palestras de profissionais e gestores com experiência prática na contratação e integração produtiva de talentos neurodivergentes nos setores de eventos, comunicação visual e tecnologia, seguidas de painel de debate aberto a perguntas da plateia (60 min de exposições + 30 min de painel).'
            ],
            [
                'id' => 'bloco_3',
                'horario' => '14h00 – 15h30',
                'titulo' => 'Bloco 3 — Saúde Integral, Família, Autonomia e Rede de Apoio',
                'descricao' => 'Precedido pelo Early Bird Show às 13h50. Palestras de profissionais da área da saúde com experiência clínica em Síndrome de Down (T21), lideranças familiares e articuladores de redes de apoio à autonomia, seguidas de painel de debate aberto a perguntas da plateia (60 min de exposições + 30 min de painel).'
            ],
            [
                'id' => 'bloco_4',
                'horario' => '15h45 – 17h15',
                'titulo' => 'Bloco 4 — Protagonismo na Prática, Entrega dos Certificados 2026 & Lançamento Editorial',
                'descricao' => 'Três módulos de 30 minutos: (1) relatos práticos dos próprios associados do Projeto A.M.E. sobre suas vivências de trabalho; (2) Cerimônia Oficial de Entrega dos Certificados dos Cursos de 2026; e (3) lançamento do livro "Eu Sou Feliz: A crônica de um coração músico", de Luiz Renato Justo Daniel.'
            ],
            [
                'id' => 'happy_hour',
                'horario' => '17h15 – 18h30',
                'titulo' => 'Encerramento — Happy Hour AME DJs, Sessão de Autógrafos & Ante-sala',
                'descricao' => 'Confraternização musical comandada pelos AME DJs, sessão de autógrafos do livro "Eu Sou Feliz" e visita às mesas de produtos licenciados do Projeto A.M.E. na ante-sala.'
            ]
        ],
        'palestrantes' => [
            [
                'id' => 'silvia_grecco',
                'bloco' => 'bloco_1',
                'nome' => 'Silvia Grecco',
                'minicurriculo_pf' => 'Gestora pública, atuação dedicada a políticas municipais para pessoas com deficiência (SMPED).',
                'descricao_anonima' => 'Gestora pública especialista em políticas municipais para pessoas com deficiência',
                'autorizado_publico' => false
            ],
            [
                'id' => 'docentes_unisenai',
                'bloco' => 'bloco_1',
                'nome' => 'Élcio de Souza, Anselmo e Prof. Valdo',
                'minicurriculo_pf' => 'Docentes e especialistas em educação profissional e tecnológica em São Paulo.',
                'descricao_anonima' => 'Docentes e especialistas em educação profissional e tecnológica',
                'autorizado_publico' => false
            ],
            [
                'id' => 'armando_mello',
                'bloco' => 'bloco_2',
                'nome' => 'Armando Campos Mello',
                'minicurriculo_pf' => 'Executivo e referência histórica do setor de feiras e eventos corporativos (UBRAFE).',
                'descricao_anonima' => 'Executivo e liderança histórica do setor de feiras e eventos',
                'autorizado_publico' => false
            ],
            [
                'id' => 'vivi_macedo',
                'bloco' => 'bloco_2',
                'nome' => 'Vivi Macedo',
                'minicurriculo_pf' => 'Empreendedora e organizadora de eventos voltados à neurodiversidade e inclusão (Expo TEA).',
                'descricao_anonima' => 'Empreendedora e organizadora de grandes eventos inclusivos e neurodiversidade',
                'autorizado_publico' => false
            ],
            [
                'id' => 'rodrigo_abreu',
                'bloco' => 'bloco_2',
                'nome' => 'Rodrigo Abreu',
                'minicurriculo_pf' => 'Gestor e liderança do setor gráfico e comunicação visual (AlphaGraphics).',
                'descricao_anonima' => 'Gestor e especialista do setor gráfico e comunicação visual',
                'autorizado_publico' => false
            ],
            [
                'id' => 'dra_ligia',
                'bloco' => 'bloco_3',
                'nome' => 'Dra. Ligia',
                'minicurriculo_pf' => 'Médica especialista em Síndrome de Down (T21), atuante no InCor.',
                'descricao_anonima' => 'Médica especialista em Síndrome de Down (T21) e acompanhamento clínico',
                'autorizado_publico' => false
            ],
            [
                'id' => 'debora_goldzveig',
                'bloco' => 'bloco_3',
                'nome' => 'Débora Goldzveig',
                'minicurriculo_pf' => 'Ativista e coordenadora de iniciativas de apoio a famílias e irmãos (Projeto Irmãos).',
                'descricao_anonima' => 'Ativista e coordenadora de rede de apoio a famílias e irmãos',
                'autorizado_publico' => false
            ],
            [
                'id' => 'pam_downlandia',
                'bloco' => 'bloco_3',
                'nome' => 'Pâm',
                'minicurriculo_pf' => 'Liderança comunitária no fortalecimento de famílias e autonomia (Downlândia).',
                'descricao_anonima' => 'Liderança comunitária no fortalecimento de famílias e inclusão',
                'autorizado_publico' => false
            ],
            [
                'id' => 'associados_ame',
                'bloco' => 'bloco_4',
                'nome' => 'Profissionais Capacitados pelo Projeto A.M.E.',
                'minicurriculo_pf' => 'Relatos práticos de atuação em recepção, atendimento, baristas LOVE Coffee, fotografia e AME DJs.',
                'descricao_anonima' => 'Profissionais capacitados pelo Projeto A.M.E. em operação (Recepção, Fotografia, LOVE Coffee e AME DJs)',
                'autorizado_publico' => false
            ],
            [
                'id' => 'luiz_renato',
                'bloco' => 'bloco_4',
                'nome' => 'Luiz Renato Justo Daniel',
                'minicurriculo_pf' => 'Autor de "Eu Sou Feliz: A crônica de um coração músico" (Nova Era Editorial) e associado Projeto A.M.E.',
                'descricao_anonima' => 'Autor de "Eu Sou Feliz: A crônica de um coração músico"',
                'autorizado_publico' => false
            ]
        ],
        'apoiadores' => [
            [
                'id' => 'alphagraphics',
                'nome' => 'AlphaGraphics',
                'categoria' => 'Patrocinador Gráfico Oficial (Permuta)',
                'formalizado' => false
            ],
            [
                'id' => 'aps',
                'nome' => 'APS Eventos / APS Foundation',
                'categoria' => 'Parceiro Setorial de Feiras & Eventos',
                'formalizado' => false
            ],
            [
                'id' => 'canon',
                'nome' => 'Canon',
                'categoria' => 'Parceiro de Imagem & Fotografia Inclusiva',
                'formalizado' => false
            ],
            [
                'id' => 'epson',
                'nome' => 'Epson',
                'categoria' => 'Apoio Institucional & Tecnologia de Impressão',
                'formalizado' => false
            ],
            [
                'id' => 'xerox',
                'nome' => 'Xerox',
                'categoria' => 'Apoio Institucional ESG',
                'formalizado' => false
            ],
            [
                'id' => 'ricoh',
                'nome' => 'Ricoh',
                'categoria' => 'Apoio Institucional ESG',
                'formalizado' => false
            ]
        ]
    ];
}

function encontro2027_load_config(): array {
    $path = encontro2027_config_path();
    $default = encontro2027_default_config();
    if (!file_exists($path)) {
        @file_put_contents($path, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $default;
    }
    $decoded = json_decode(@file_get_contents($path), true);
    if (!is_array($decoded)) {
        return $default;
    }
    return array_merge($default, $decoded);
}

function encontro2027_save_config(array $cfg): bool {
    $path = encontro2027_config_path();
    return @file_put_contents($path, json_encode($cfg, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function encontro2027_ensure_schema($conexao): void {
    $sql = "CREATE TABLE IF NOT EXISTS encontro2027_inscricoes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo_qr VARCHAR(20) NOT NULL UNIQUE,
        nome VARCHAR(160) NOT NULL,
        email VARCHAR(160) NOT NULL,
        telefone VARCHAR(40) NOT NULL,
        organizacao VARCHAR(160) DEFAULT NULL,
        cargo_profissao VARCHAR(160) DEFAULT NULL,
        perfil VARCHAR(50) NOT NULL DEFAULT 'convidado',
        blocos_interesse VARCHAR(255) DEFAULT NULL,
        acessibilidade_obs TEXT DEFAULT NULL,
        consentimento_lgpd TINYINT(1) NOT NULL DEFAULT 1,
        status ENUM('confirmado','lista_espera','cancelado') NOT NULL DEFAULT 'confirmado',
        checkin_em DATETIME DEFAULT NULL,
        checkin_por VARCHAR(100) DEFAULT NULL,
        ip_origem VARCHAR(64) DEFAULT NULL,
        criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    @mysqli_query($conexao, $sql);
}

function encontro2027_stats($conexao, int $capacidade = 90): array {
    encontro2027_ensure_schema($conexao);
    $stats = [
        'capacidade' => $capacidade,
        'confirmados' => 0,
        'vagas_restantes' => $capacidade,
        'lista_espera' => 0,
        'checkins' => 0,
        'voluntarios' => 0
    ];
    $q = "SELECT 
            SUM(CASE WHEN status = 'confirmado' THEN 1 ELSE 0 END) AS confirmados,
            SUM(CASE WHEN status = 'lista_espera' THEN 1 ELSE 0 END) AS lista_espera,
            SUM(CASE WHEN checkin_em IS NOT NULL THEN 1 ELSE 0 END) AS checkins,
            SUM(CASE WHEN status != 'cancelado' AND perfil = 'voluntario' THEN 1 ELSE 0 END) AS voluntarios
          FROM encontro2027_inscricoes";
    $res = @mysqli_query($conexao, $q);
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $stats['confirmados'] = (int)($row['confirmados'] ?? 0);
        $stats['lista_espera'] = (int)($row['lista_espera'] ?? 0);
        $stats['checkins'] = (int)($row['checkins'] ?? 0);
        $stats['voluntarios'] = (int)($row['voluntarios'] ?? 0);
        $stats['vagas_restantes'] = max(0, $capacidade - $stats['confirmados']);
    }
    return $stats;
}

function encontro2027_gerar_codigo_qr($conexao): string {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    for ($i = 0; $i < 10; $i++) {
        $suf = '';
        for ($j = 0; $j < 6; $j++) {
            $suf .= $chars[random_int(0, strlen($chars) - 1)];
        }
        $cod = 'ENC27-' . $suf;
        $safe = mysqli_real_escape_string($conexao, $cod);
        $r = @mysqli_query($conexao, "SELECT id FROM encontro2027_inscricoes WHERE codigo_qr = '$safe' LIMIT 1");
        if (!$r || mysqli_num_rows($r) === 0) {
            return $cod;
        }
    }
    return 'ENC27-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
}

function encontro2027_cursos_2026($conexao): array {
    $cursos = [];
    $sql_ev = "SELECT id, nome, inicio, final, tipo, linha_corte_presenca
               FROM eventos_marcados
               WHERE YEAR(inicio) = 2026
                 AND (
                     LOWER(tipo) LIKE '%curso%'
                     OR LOWER(tipo) LIKE '%capacita%'
                     OR LOWER(tipo) LIKE '%treinamento%'
                     OR LOWER(nome) LIKE '%curso%'
                     OR LOWER(nome) LIKE '%capacita%'
                     OR LOWER(nome) LIKE '%treinamento%'
                     OR LOWER(nome) LIKE '%oficina%'
                     OR LOWER(nome) LIKE '%fotografia%'
                     OR LOWER(nome) LIKE '%dj%'
                 )
               ORDER BY inicio ASC";
    $res_ev = @mysqli_query($conexao, $sql_ev);
    if (!$res_ev) {
        return ['cursos' => [], 'totais' => ['cursos' => 0, 'integrais' => 0, 'parciais' => 0, 'alunos' => 0]];
    }

    $tot_integrais = 0;
    $tot_parciais = 0;
    $tot_alunos = 0;

    while ($ev = mysqli_fetch_assoc($res_ev)) {
        $ev_id = (int)$ev['id'];
        $linha_corte = !empty($ev['linha_corte_presenca']) ? (int)$ev['linha_corte_presenca'] : 75;

        $sql_alunos = "SELECT c.candidato_id, c.nome, c.Email, c.Telefone,
                              COUNT(DISTINCT d.atividade_id) AS total_aulas,
                              SUM(CASE WHEN p.presente = 1 THEN 1 ELSE 0 END) AS total_presencas
                       FROM disponibilidade d
                       JOIN horarios h ON d.atividade_id = h.horario_id
                       JOIN candidatos c ON d.candidato_id = c.candidato_id
                       LEFT JOIN presenca p ON p.evento_id = h.evento_id
                                          AND p.candidato_id = d.candidato_id
                                          AND p.horario_id = h.horario_id
                       WHERE h.evento_id = $ev_id AND d.escalado = 1
                       GROUP BY c.candidato_id, c.nome, c.Email, c.Telefone
                       ORDER BY c.nome ASC";
        $res_al = @mysqli_query($conexao, $sql_alunos);
        $alunos = [];
        if ($res_al) {
            while ($al = mysqli_fetch_assoc($res_al)) {
                $aulas = max(1, (int)$al['total_aulas']);
                $pres = (int)$al['total_presencas'];
                $pct = round(($pres / $aulas) * 100, 1);
                $integral = ($pct >= $linha_corte);
                if ($integral) {
                    $tot_integrais++;
                } else {
                    $tot_parciais++;
                }
                $tot_alunos++;
                $alunos[] = [
                    'candidato_id' => (int)$al['candidato_id'],
                    'nome' => $al['nome'],
                    'email' => $al['Email'] ?? '',
                    'telefone' => $al['Telefone'] ?? '',
                    'total_aulas' => (int)$al['total_aulas'],
                    'total_presencas' => $pres,
                    'frequencia_pct' => $pct,
                    'tipo_atestado' => $integral ? 'integral' : 'parcial'
                ];
            }
        }

        $cursos[] = [
            'evento_id' => $ev_id,
            'nome' => $ev['nome'],
            'inicio' => $ev['inicio'],
            'final' => $ev['final'],
            'linha_corte' => $linha_corte,
            'alunos' => $alunos
        ];
    }

    return [
        'cursos' => $cursos,
        'totais' => [
            'cursos' => count($cursos),
            'integrais' => $tot_integrais,
            'parciais' => $tot_parciais,
            'alunos' => $tot_alunos
        ]
    ];
}
