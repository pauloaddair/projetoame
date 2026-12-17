<?php
// pages/fotografia.php — Portfólio do Curso de Fotografia (Turma SENAI / Projeto A.M.E. 2026)
// Conteúdo gerado por tools/fotografia/processar_publicacao.py a partir da seleção
// curada em tools/fotografia/selecao.json (o Drive é apenas a origem/arquivo).
$raiz = $GLOBALS['app_web_root'] ?? '/';

$manifesto = __DIR__ . '/../include/portfolio_fotografia.json';
$dados = is_readable($manifesto) ? json_decode(file_get_contents($manifesto), true) : null;

$img_base = $raiz . 'img/portfolio/fotografia/2026/';
$contato_url = 'https://projetoame.org/home/contato/';

$total_fotos = 0;
if ($dados && !empty($dados['alunos'])) {
    foreach ($dados['alunos'] as $aluno_conta) {
        $total_fotos += count($aluno_conta['fotos']);
    }
}
?>
<?php include_once __DIR__ . '/../include/nav.php'; ?>

<style>
.fotografia-hero {
    margin-top: 56px;
    background: linear-gradient(135deg, #0b1e36 0%, #173b6c 55%, #1e40af 100%);
    color: #fff;
    padding: 60px 0 46px;
    border-radius: 0 0 28px 28px;
}
.fotografia-hero .lead { color: rgba(255,255,255,.86); }
.fotografia-hero .badge { letter-spacing: .4px; }
.fotografia-numeros { border-top: 1px solid rgba(255,255,255,.16); }
.fotografia-numeros .numero { font-size: 1.9rem; font-weight: 700; line-height: 1.1; }
.fotografia-numeros .rotulo { font-size: .78rem; text-transform: uppercase; letter-spacing: .08em; color: rgba(255,255,255,.65); }
.fotografia-pulo a {
    border-radius: 50px;
    border: 1px solid #d7dee8;
    background: #fff;
    color: #173b6c;
    font-weight: 600;
    padding: .45rem 1.1rem;
    margin: 0 .25rem .5rem;
    display: inline-block;
    text-decoration: none;
    transition: all .2s ease;
}
.fotografia-pulo a:hover { background: #173b6c; border-color: #173b6c; color: #fff; }
.fotografia-secao { scroll-margin-top: 84px; }
.fotografia-secao + .fotografia-secao { border-top: 1px solid #e7ebf0; padding-top: 2.5rem; }
.fotografia-galeria {
    column-count: 4;
    column-gap: 14px;
}
@media (max-width: 1199px) { .fotografia-galeria { column-count: 3; } }
@media (max-width: 767px)  { .fotografia-galeria { column-count: 2; } }
@media (max-width: 480px)  { .fotografia-galeria { column-count: 1; } }
.fotografia-foto {
    display: block;
    break-inside: avoid;
    margin: 0 0 14px;
    border-radius: 12px;
    overflow: hidden;
    background: #e9edf2;
    box-shadow: 0 3px 14px rgba(15,23,42,.08);
    cursor: zoom-in;
}
.fotografia-foto img {
    display: block;
    width: 100%;
    height: auto;
    transition: transform .35s ease;
}
.fotografia-foto:hover img,
.fotografia-foto:focus img { transform: scale(1.03); }
.fotografia-foto:focus { outline: 3px solid #f59e0b; outline-offset: 2px; }
.fotografia-avatar {
    width: 52px; height: 52px; border-radius: 50%;
    background: #173b6c; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 1.25rem; flex: 0 0 52px;
}
.fotografia-cta { background: #f4f7fb; border-radius: 20px; }
.fotografia-aviso { font-size: .86rem; color: #6b7280; }
.fotografia-lightbox {
    border: 0;
    background: transparent;
    padding: 0;
    max-width: 94vw;
    max-height: 94vh;
    overflow: visible;
}
.fotografia-lightbox::backdrop { background: rgba(4, 9, 18, .92); }
.fotografia-lightbox figure { margin: 0; text-align: center; }
.fotografia-lightbox img {
    max-width: 92vw;
    max-height: 84vh;
    width: auto;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 20px 60px rgba(0,0,0,.5);
}
.fotografia-lightbox figcaption {
    color: #e5e7eb;
    font-size: .88rem;
    padding: .7rem 1rem 0;
    max-width: 720px;
    margin: 0 auto;
}
.fotografia-lightbox-fechar {
    position: fixed;
    top: 14px; right: 18px;
    width: 44px; height: 44px;
    border: 0; border-radius: 50%;
    background: rgba(255,255,255,.92);
    color: #111827;
    font-size: 1.7rem; line-height: 1;
    cursor: pointer;
    z-index: 10;
}
.fotografia-lightbox-fechar:hover { background: #fff; }
</style>

<main class="fotografia-pagina">
    <header class="fotografia-hero">
        <div class="container">
            <span class="badge badge-warning text-dark px-3 py-2 mb-3">Fotografia Inclusiva</span>
            <h1 class="display-4 font-weight-bold mb-3">Um olhar que também é conquista</h1>
            <p class="lead mb-4" style="max-width: 780px;">
                Portfólio do <strong>Curso de Fotografia Profissional</strong> da Faculdade SENAI Theobaldo de Nigris,
                realizado em parceria com o Projeto A.M.E. em 2026. Retratos, luz, composição e narrativa
                produzidos por quem está aprendendo a enxergar o mundo com mais cuidado.
            </p>
            <div class="row fotografia-numeros pt-4">
                <div class="col-4 col-md-3 mb-3">
                    <div class="numero"><?php echo $dados ? count($dados['alunos']) : 4; ?></div>
                    <div class="rotulo">Fotógrafos</div>
                </div>
                <div class="col-4 col-md-3 mb-3">
                    <div class="numero"><?php echo $total_fotos ?: 32; ?></div>
                    <div class="rotulo">Imagens selecionadas</div>
                </div>
                <div class="col-4 col-md-3 mb-3">
                    <div class="numero"><?php echo $dados ? (int)$dados['ano'] : 2026; ?></div>
                    <div class="rotulo">Turma SENAI · AME</div>
                </div>
            </div>
        </div>
    </header>

    <section class="container my-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="font-weight-bold mb-3">Fotografia como formação e trabalho</h2>
                <p>
                    Durante as aulas, os alunos praticaram retrato, fotometria, enquadramento e edição —
                    dentro da sala de aula e nos espaços da faculdade. As imagens desta página são uma
                    seleção do trabalho produzido por cada um, a partir das pastas que organizaram no Drive da turma.
                </p>
                <p class="mb-0">
                    O Projeto A.M.E. acredita que capacitar é abrir caminho: o que começa como exercício de
                    sala de aula se transforma em repertório, autonomia e possibilidade de renda.
                    Por isso, a <strong>Fotografia Inclusiva</strong> integra a esteira de formação da associação.
                </p>
            </div>
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm rounded-lg">
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted font-weight-bold small mb-3">Sobre o curso</h6>
                        <p class="mb-2"><i class="fas fa-camera mr-2 text-primary"></i><strong>Curso:</strong> Fotografia Profissional</p>
                        <p class="mb-2"><i class="fas fa-university mr-2 text-primary"></i><strong>Instituição:</strong> Faculdade SENAI Theobaldo de Nigris</p>
                        <p class="mb-2"><i class="fas fa-users mr-2 text-primary"></i><strong>Turma:</strong> SENAI-ProjetoAME 2026</p>
                        <p class="mb-0"><i class="fas fa-images mr-2 text-primary"></i><strong>Seleção:</strong> <?php echo $total_fotos ?: 32; ?> imagens de <?php echo $dados ? count($dados['alunos']) : 4; ?> alunos</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if ($dados && !empty($dados['alunos'])): ?>
    <section class="container mb-5">
        <div class="text-center fotografia-pulo">
            <span class="text-muted small d-block mb-2">Ir para a galeria de</span>
            <?php foreach ($dados['alunos'] as $aluno): ?>
                <a href="#<?php echo htmlspecialchars($aluno['slug']); ?>"><?php echo htmlspecialchars($aluno['nome_curto']); ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="container pb-4">
        <?php $posicao = 0; foreach ($dados['alunos'] as $aluno): $posicao++; ?>
        <article id="<?php echo htmlspecialchars($aluno['slug']); ?>" class="fotografia-secao mb-5">
            <div class="d-flex align-items-center justify-content-between flex-wrap mb-3">
                <div class="d-flex align-items-center mb-2 mb-md-0">
                    <div class="fotografia-avatar mr-3"><?php echo htmlspecialchars(substr($aluno['nome'], 0, 1)); ?></div>
                    <div>
                        <span class="badge badge-light border text-muted mb-1">Fotógrafo(a) · 0<?php echo $posicao; ?></span>
                        <h2 class="h3 font-weight-bold mb-0"><?php echo htmlspecialchars($aluno['nome']); ?></h2>
                        <small class="text-muted">
                            Seleção de <?php echo count($aluno['fotos']); ?>
                            <?php echo (!empty($aluno['total_pasta'])) ? 'de ' . (int)$aluno['total_pasta'] . ' imagens da pasta do aluno' : 'imagens'; ?>
                        </small>
                    </div>
                </div>
                <?php if (!empty($aluno['candidato_id'])): ?>
                <a href="<?php echo $raiz; ?>curriculo/<?php echo (int)$aluno['candidato_id']; ?>"
                   class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fas fa-id-card mr-1"></i> Ver currículo
                </a>
                <?php endif; ?>
            </div>

            <div class="fotografia-galeria">
                <?php foreach ($aluno['fotos'] as $foto): ?>
                <a class="fotografia-foto"
                   href="<?php echo htmlspecialchars($img_base . $foto['arquivo']); ?>"
                   data-alt="<?php echo htmlspecialchars($foto['alt']); ?>">
                    <img src="<?php echo htmlspecialchars($img_base . $foto['thumb']); ?>"
                         alt="<?php echo htmlspecialchars($foto['alt']); ?>"
                         width="<?php echo (int)$foto['thumb_largura']; ?>"
                         height="<?php echo (int)$foto['thumb_altura']; ?>"
                         loading="lazy" decoding="async">
                </a>
                <?php endforeach; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </section>
    <?php else: ?>
    <section class="container py-5">
        <div class="alert alert-warning rounded-lg">O portfólio está sendo atualizado. Volte em breve.</div>
    </section>
    <?php endif; ?>

    <section class="container mb-5">
        <div class="fotografia-cta p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <h3 class="font-weight-bold mb-2">Leve a Fotografia Inclusiva para o seu evento</h3>
                    <p class="text-muted mb-0">
                        A equipe de Fotografia Inclusiva do Projeto A.M.E. é formada por alunos capacitados
                        em cursos como este e atua na cobertura de eventos e ações institucionais.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <a href="<?php echo htmlspecialchars($contato_url); ?>" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-envelope mr-1"></i> Fale com o Projeto A.M.E.
                    </a>
                </div>
            </div>
        </div>
        <p class="fotografia-aviso mt-3 mb-0">
            As imagens desta página foram produzidas durante as aulas do curso. Se você aparece em alguma
            fotografia e deseja solicitar a remoção ou a correção de crédito,
            <a href="<?php echo htmlspecialchars($contato_url); ?>">fale com a equipe do Projeto A.M.E.</a>
        </p>
    </section>
</main>

<dialog id="fotografia-lightbox" class="fotografia-lightbox" aria-label="Visualização ampliada da fotografia">
    <button type="button" class="fotografia-lightbox-fechar" aria-label="Fechar imagem">&times;</button>
    <figure>
        <img id="fotografia-lightbox-img" src="" alt="">
        <figcaption id="fotografia-lightbox-legenda"></figcaption>
    </figure>
</dialog>

<script>
(function () {
    var dialog = document.getElementById('fotografia-lightbox');
    if (!dialog || typeof dialog.showModal !== 'function') { return; }

    var imagem = document.getElementById('fotografia-lightbox-img');
    var legenda = document.getElementById('fotografia-lightbox-legenda');
    var fechar = dialog.querySelector('.fotografia-lightbox-fechar');

    document.querySelectorAll('.fotografia-foto').forEach(function (link) {
        link.addEventListener('click', function (evento) {
            evento.preventDefault();
            imagem.src = link.getAttribute('href');
            imagem.alt = link.getAttribute('data-alt') || '';
            legenda.textContent = link.getAttribute('data-alt') || '';
            dialog.showModal();
        });
    });

    fechar.addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('click', function (evento) {
        if (evento.target === dialog) { dialog.close(); }
    });
    dialog.addEventListener('close', function () {
        imagem.src = '';
        imagem.alt = '';
    });
})();
</script>

<?php include_once __DIR__ . '/../include/html_footer_scripts.php'; ?>
<?php include_once __DIR__ . '/../include/end.php'; ?>
