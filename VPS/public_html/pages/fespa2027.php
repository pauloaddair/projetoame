<?php
// pages/fespa2027.php - Landing Page Oficial para Expositores da FESPA Digital Printing 2027
// Projeto A.M.E. (Atendentes Muito Especiais) & APS Eventos Corporativos

$titulo = "Projeto A.M.E. na FESPA Digital Printing 2027 — Estande Inclusivo";
$og_title = "Inclusão no seu Estande: Projeto A.M.E. na FESPA 2027";
$og_description = "Contrate atendentes com Síndrome de Down e os AME DJs para o seu estande na FESPA 2027. Endossado oficialmente pela APS Eventos.";
$og_image = "https://projetoame.org/img/APS-FESPA-Expositores.jpg";
$og_url = "https://projetoame.org/fespa2027";
?>

<style>
.fespa-hero {
    background: linear-gradient(135deg, #0b1e36 0%, #173b6c 50%, #1f5093 100%);
    color: #ffffff;
    padding: 70px 20px 50px 20px;
    border-radius: 0 0 30px 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.fespa-badge-aps {
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    display: inline-block;
    backdrop-filter: blur(5px);
}
.pricing-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    height: 100%;
}
.pricing-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    border-color: #3b82f6;
}
.pricing-card.featured {
    border: 2px solid #2563eb;
    position: relative;
    overflow: hidden;
}
.pricing-ribbon {
    position: absolute;
    top: 18px;
    right: -32px;
    background: #2563eb;
    color: white;
    font-size: 0.75rem;
    font-weight: bold;
    padding: 4px 38px;
    transform: rotate(45deg);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.seal-box {
    background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
    border-radius: 20px;
    border-left: 6px solid #10b981;
    padding: 30px;
}
.cta-btn-whatsapp {
    background: #25D366;
    color: #ffffff !important;
    font-weight: bold;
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
}
.cta-btn-whatsapp:hover {
    background: #1eb956;
    transform: scale(1.02);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
}
.benefit-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
}
.benefit-icon {
    color: #10b981;
    font-size: 1.2rem;
    line-height: 1.2;
}
</style>

<!-- HERO SECTION -->
<div class="fespa-hero text-center mb-5">
    <div class="container">
        <div class="mb-3">
            <span class="fespa-badge-aps">
                📢 Endosso Oficial da APS Eventos Corporativos
            </span>
        </div>
        <h1 class="display-4 font-weight-bold mb-3">
            Torne seu estande inesquecível na <br class="d-none d-md-block">
            <span style="color: #60a5fa;">FESPA Digital Printing 2027</span>
        </h1>
        <p class="lead max-w-700 mx-auto text-light opacity-90 mb-4" style="max-width: 780px;">
            A inclusão profissional com simpatia e engajamento real. Contrate os <strong>Atendentes Muito Especiais (Síndrome de Down)</strong> e a energia dos <strong>AME DJs</strong> para transformar a experiência dos visitantes no seu estande.
        </p>
        <div>
            <a href="#planos" class="btn btn-primary btn-rounded btn-lg px-4 mr-2 mb-2">Ver Planos & Diárias</a>
            <a href="https://wa.me/5511985118423?text=Ol%C3%A1%2C%20gostaria%20de%20informa%C3%A7%C3%B5es%20sobre%20o%20Projeto%20AME%20na%20FESPA%202027" target="_blank" class="btn btn-outline-light btn-rounded btn-lg px-4 mb-2">
                Falar com a Coordenação
            </a>
        </div>
    </div>
</div>

<!-- CONTAINER PRINCIPAL -->
<div class="container mb-5">

    <!-- RECONHECIMENTO APS -->
    <div class="card border-0 shadow-sm rounded-lg mb-5 bg-light p-4">
        <div class="row align-items-center">
            <div class="col-md-3 text-center mb-3 mb-md-0">
                <img src="<?php echo $GLOBALS['app_web_root']; ?>img/APS-FESPA-Expositores.jpg" alt="APS e FESPA apoiam o Projeto AME" class="img-fluid rounded shadow-sm" style="max-height: 140px;">
            </div>
            <div class="col-md-9">
                <h5 class="text-primary font-weight-bold mb-2">
                    Iniciativa Recomendada aos Expositores
                </h5>
                <blockquote class="blockquote mb-0 font-italic" style="font-size: 0.95rem;">
                    "A APS Eventos Corporativos tem o orgulho de apoiar iniciativas de inclusão social por meio do Projeto A.M.E. Contamos com o seu apoio para tornar a FESPA DIGITAL PRINTING 2027 um evento ainda mais inclusivo, humano e inspirador."
                </blockquote>
                <div class="text-muted mt-2 font-weight-bold" style="font-size: 0.85rem;">
                    — Equipe Operacional APS Eventos Corporativos
                </div>
            </div>
        </div>
    </div>

    <!-- PLANOS E VALORES -->
    <div id="planos" class="text-center mb-5">
        <h2 class="font-weight-bold text-dark">Planos de Contratação para Expositores</h2>
        <p class="text-muted">Praticidade operacional, gestão inclusiva e remuneração direta e imediata aos atendentes.</p>
    </div>

    <div class="row mb-5">
        <!-- PLANO 1: RECEPÇÃO E ATENDIMENTO -->
        <div class="col-lg-6 mb-4">
            <div class="pricing-card featured p-4 p-md-5">
                <div class="pricing-ribbon">Mais Procurado</div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge badge-primary px-3 py-2 text-uppercase font-weight-bold">Recepção & Estande</span>
                </div>
                <h3 class="font-weight-bold text-dark mb-1">Atendente Muito Especial</h3>
                <p class="text-muted mb-4">Recepção calorosa, distribuição de brindes, credenciamento e acolhimento dos visitantes.</p>
                
                <div class="mb-4">
                    <span class="h1 font-weight-bold text-primary">R$ 350</span>
                    <span class="text-muted">/ diária de até 6h</span>
                </div>

                <div class="flex-grow-1">
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Carga horária:</strong> até 6 horas diárias por atendente.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Supervisão Inclusa:</strong> 1 monitor especializado para cada grupo de 5 atendentes.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Remuneração Direta:</strong> Repasse realizado diariamente ao término do expediente, fortalecendo a autonomia e o valor do trabalho.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Selo Estande Inclusivo:</strong> Direito de uso do selo oficial nas comunicações do seu estande.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Kit Inclusão:</strong> Bottons oficiais do Projeto A.M.E. para sua equipe de estande.</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="https://wa.me/5511985118423?text=Ol%C3%A1%2C%20tenho%20interesse%20em%20contratar%20Atendentes%20AME%20para%20o%20estande%20na%20FESPA%202027" target="_blank" class="cta-btn-whatsapp w-100">
                        <i class="fab fa-whatsapp"></i> Reservar Atendentes
                    </a>
                </div>
            </div>
        </div>

        <!-- PLANO 2: AME DJs -->
        <div class="col-lg-6 mb-4">
            <div class="pricing-card p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge badge-info px-3 py-2 text-uppercase font-weight-bold">Atração & Música</span>
                </div>
                <h3 class="font-weight-bold text-dark mb-1">Apresentação AME DJs</h3>
                <p class="text-muted mb-4">Música vibrante, alto astral e impacto visual inigualável para o seu estande ou coquetel.</p>
                
                <div class="mb-4">
                    <span class="h1 font-weight-bold text-dark">R$ 1.200</span>
                    <span class="text-muted">/ apresentação (1 hora)</span>
                </div>

                <div class="flex-grow-1">
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Equipe Artística:</strong> 4 atendentes especiais treinados nos pickups + 1 DJ-monitor profissional.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Momento Nobre:</strong> Ideal para coquetéis de estande, lançamento de produtos ou happy hours de relacionamento.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Engajamento Instantâneo:</strong> Aglomeração espontânea e atração magnética de público qualificado.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Mídia Espontânea:</strong> Altíssimo potencial de fotos, vídeos e compartilhamento nas redes sociais e LinkedIn.</span>
                    </div>
                    <div class="benefit-item">
                        <span class="benefit-icon">✓</span>
                        <span><strong>Selo Estande Inclusivo</strong> oficial incluso no pacote.</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="https://wa.me/5511985118423?text=Ol%C3%A1%2C%20tenho%20interesse%20na%20apresenta%C3%A7%C3%A3o%20dos%20AME%20DJs%20na%20FESPA%202027" target="_blank" class="cta-btn-whatsapp w-100">
                        <i class="fab fa-whatsapp"></i> Contratar AME DJs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- O SELO ESTANDE INCLUSIVO -->
    <div class="seal-box mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="font-weight-bold text-dark mb-2">
                    🌟 Selo & Bottons Oficiais: "Eu Apoio a Inclusão — Projeto A.M.E."
                </h4>
                <p class="text-muted mb-0">
                    Ao contratar os serviços do Projeto A.M.E., sua empresa recebe a chancela digital em alta resolução para incluir em seus banners de estande, anúncios do catálogo da feira e publicações corporativas (ESG). Além disso, fornecemos os <strong>bottons comemorativos</strong> para todos os seus colaboradores presentes vestirem o compromisso com orgulho.
                </p>
            </div>
            <div class="col-md-4 text-center mt-3 mt-md-0">
                <div class="p-3 bg-white rounded-lg shadow-sm border text-center d-inline-block">
                    <div class="h5 font-weight-bold text-success mb-1">🏅 Estande Inclusivo</div>
                    <div class="small text-muted">FESPA Digital Printing 2027</div>
                    <div class="badge badge-light border mt-2">Certificado Oficial AME</div>
                </div>
            </div>
        </div>
    </div>

    <!-- COMO FUNCIONA O ATENDIMENTO -->
    <div class="card border-0 shadow-sm rounded-lg p-4 p-md-5 mb-5">
        <h3 class="font-weight-bold text-dark text-center mb-4">Como contratar para o seu estande</h3>
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="h2 text-primary font-weight-bold mb-2">1</div>
                <h5 class="font-weight-bold">Defina a Necessidade</h5>
                <p class="text-muted small">Escolha a quantidade de atendentes por dia de feira (16 a 19 de Março/2027) e se deseja um show dos AME DJs.</p>
            </div>
            <div class="col-md-4 mb-3">
                <div class="h2 text-primary font-weight-bold mb-2">2</div>
                <h5 class="font-weight-bold">Alinhamento Rápido</h5>
                <p class="text-muted small">Nossa equipe confirma o briefing do seu estande, horários de revezamento e kits dos atendentes.</p>
            </div>
            <div class="col-md-4 mb-3">
                <div class="h2 text-primary font-weight-bold mb-2">3</div>
                <h5 class="font-weight-bold">Presença & Sucesso</h5>
                <p class="text-muted small">Os atendentes chegam pontualmente com seus monitores, prontos para encantar seus clientes e parceiros.</p>
            </div>
        </div>
        <div class="text-center mt-3">
            <a href="https://wa.me/5511985118423?text=Ol%C3%A1%2C%20gostaria%20de%20um%20or%C3%A7amento%20personalizado%20para%20o%20meu%20estande%20na%20FESPA%202027" target="_blank" class="cta-btn-whatsapp px-5">
                <i class="fab fa-whatsapp"></i> Iniciar Atendimento via WhatsApp
            </a>
        </div>
    </div>

    <!-- CONTATOS DIRETOS -->
    <div class="row justify-content-center text-center">
        <div class="col-md-8">
            <h5 class="font-weight-bold text-muted mb-3">Coordenação & Contratos Oficiais</h5>
            <p class="mb-1"><strong>Regina Justo</strong> — Diretoria Operacional</p>
            <p class="mb-1">E-mail: <a href="mailto:regina.justo@projetoame.org">regina.justo@projetoame.org</a></p>
            <p class="mb-0">WhatsApp Direto: <a href="tel:+5511985118423">+55 (11) 98511-8423</a></p>
        </div>
    </div>

</div>

<?php
// Carrega o footer padrão
include_once($base_path . 'include/footer.php');
?>
