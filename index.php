 <!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- 
      SEO BÁSICO E REDES SOCIAIS (Atualizado e Alinhado)
    -->
    <title>PITSTOPRH - Consultoria em Recursos Humanos</title>
    <meta name="description" content="A PITSTOPRH é sua parada estratégica para o sucesso em RH. Oferecemos soluções em Recrutamento e Seleção, Mão de Obra Temporária e Terceirização de Serviços. Conectamos talentos e empresas com agilidade e propósito.">
    <meta name="robots" content="index, follow">
    
    <!-- Troque pela URL oficial do seu site quando estiver no ar -->
    <link rel="canonical" href="https://www.pitstoprh.com.br">
    <link rel="icon" href="imgs/LOGO COLORIDO.png" type="image/x-icon">

    <!-- Open Graph (WhatsApp, Facebook, LinkedIn) -->
    <meta property="og:title" content="PITSTOPRH - Consultoria em Recursos Humanos">
    <meta property="og:description" content="Sua parada estratégica para o sucesso em RH. Soluções ágeis em Recrutamento, Temporários e Terceirização.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.pitstoprh.com.br">
    <!-- URL Absoluta da Imagem (Troque pelo seu domínio) -->
    <meta property="og:image" content="https://www.pitstoprh.com.br/imgs/FUNDO CAPA LINKEDIN.png">
    <meta property="og:image:alt" content="A parada certa para o seu sucesso - PitStop RH">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="PITSTOPRH - Consultoria em Recursos Humanos">
    <meta name="twitter:description" content="Sua parada estratégica para o sucesso em RH. Soluções ágeis em Recrutamento, Temporários e Terceirização.">
    <meta name="twitter:image" content="https://www.pitstoprh.com.br/imgs/FUNDO CAPA LINKEDIN.png">

    <!-- 
      CSS E JS EXTERNOS
    -->
    
    <!-- Link para seu CSS (ajuste o caminho se necessário) -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="imgs/logo.svg" type="image/x-icon">
    <!-- Link para Animate on Scroll (AOS) - Adicionei o CSS e JS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Ionicons (Ícones) -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</head>
<body>

<?php
require "includes/header.php";

?>

        <section class="hero-carousel" id="heroCarousel">
            <div class="carousel-track">
                <div class="slide active">
                    <img src="imgs/FUNDO CAPA LINKEDIN.png" alt="Banner da PitStop RH com o slogan A Parada certa para o seu Sucesso" class="slide-bg">
                    <div class="slide-content">
                        <h1>A <span class="red">Parada</span> certa para o seu <span class="red">Sucesso</span></h1>
                        <p>Na PitStop RH, cada contratação é uma parada estratégica para o sucesso.
                        Conectamos empresas e talentos com propósito, velocidade e precisão.
                        
                        </p>
                        <a href="#servicos" class="btn">Conheça a PitStop RH</a>
                    </div>
                </div> 
                <div class="slide">
                    <img src="imgs/operarioo(1).svg" alt="Profissional qualificado em ambiente de trabalho" class="slide-bg">
                    <div class="slide-content">
                        <h1>A <span class="red">Parada</span> certa para o seu <span class="red">Sucesso</span></h1>
                        <p>Encontre talentos qualificados para sua empresa.
                            Mais do que contratar, é sobre conectar pessoas e propósitos. Na PitStop RH, transformamos talentos em resultados e resultados em crescimento.</p>
                        <a href="#servicos" class="btn">Para Empresas</a>
                    </div>
                </div> 
                 <div class="slide">
                    <img src="imgs/KKKK.jpg" alt="Profissional buscando nova oportunidade de carreira" class="slide-bg">
                    <div class="slide-content">
                        <h1>A <span class="red">Parada</span> certa para o seu <span class="red">Sucesso</span></h1>
                        <p>Sua carreira em movimento.
                            Toda carreira precisa de uma parada estratégica para acelerar. Encontre oportunidades que combinam com o seu propósito.
                        </p>
                        <a href="#vagas" class="btn">Sou Profissional</a> <!-- Linkado para a seção de vagas -->
                    </div>
                </div> 
            </div>
            <div class="carousel-dots" id="carouselDots"></div>
        </section>

        <section class="logo-scroller-section">
            <div class="container">
                <h3 class="logo-scroller-title">Empresas que confiam na <span style="color: blue; font-weight: bold;">PITSTOP</span> <span style="color: red; font-weight: bold;">RH</span></h3>
                <div class="logo-scroller">
                    <ul class="logo-scroller-inner">
                        <li><img src="imgs/Eximport.jpg" alt="Logo Cliente Eximport"></li>
                        <li><img src="imgs/Ambev_logo.svg.png" alt="Logo Cliente Ambev"></li>
                        
                        <li><img src="imgs/odontom.svg" alt="Logo Cliente Odonto"></li>
                        <li><img src="imgs/Oticas carol.jpg" alt="Logo Cliente Óticas Carol"></li>
                        <li><img src="imgs/Salocar.jpg" alt="Logo Cliente Salocar"></li>
                        <li><img src="imgs/IN_logo_principal.png" alt="Logo Cliente imediato Nexway"></li>
                        <!-- Repetição para scroll -->
                        <li><img src="imgs/Eximport.jpg" alt="Logo Cliente Eximport"></li>
                        <li><img src="imgs/Ambev_logo.svg.png" alt="Logo Cliente Ambev"></li>
                      
                        <li><img src="imgs/odontom.svg" alt="Logo Cliente Odonto"></li>
                        <li><img src="imgs/Oticas carol.jpg" alt="Logo Cliente Óticas Carol"></li>
                        <li><img src="imgs/Salocar.jpg" alt="Logo Cliente Salocar"></li>
                        <li><img src="imgs/IN_logo_principal.png" alt="Logo Cliente imediato Nexway"></li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Seção de Vagas com ID para o link "Sou Profissional" -->
        <section id="vagas" class="curva-section">
               <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="subtitle">ENCONTRE O PRÓXIMO PASSO DA SUA JORNADA PROFISSIONAL</span>
                    <h2>Vagas em Destaque</h2>
                    <p>Sua próxima oportunidade está logo à frente. Prepare-se e avance.</p>
                </div>
                
                <div class="job-grid">
                    <div class="job-card" data-aos="zoom-in-up" data-aos-delay="100">
                        <h3 class="job-title">Auxiliar de Qualidade</h3>
                        <ul class="job-details-list">
                            <li><ion-icon name="location-outline"></ion-icon> Santo Amaro – SP</li>
                            <li><ion-icon name="briefcase-outline"></ion-icon> Efetivo – CLT</li>
                            <li><ion-icon name="time-outline"></ion-icon> 08:00 às 18:00 (5x2)</li>
                            <li><ion-icon name="business-outline"></ion-icon> Presencial</li>
                            <li><ion-icon name="cash-outline"></ion-icon> R$ 2.000,00 + Benefícios</li>
                        </ul>
                        <a href="https://pitstoprh.com.br/pitstoprh_portal/public/" class="btn-apply">Quero me Candidatar</a>
                    </div>
                    <div class="job-card" data-aos="zoom-in-up" data-aos-delay="200">
                        <h3 class="job-title">Comprador Pleno</h3>
                        <ul class="job-details-list">
                            <li><ion-icon name="location-outline"></ion-icon> Santo Amaro – São Paulo/SP</li>
                            <li><ion-icon name="briefcase-outline"></ion-icon> Efetivo – CLT</li>
                            <li><ion-icon name="time-outline"></ion-icon> 08:00 às 18:00 (5x2)</li>
                             <li><ion-icon name="business-outline"></ion-icon> Presencial</li>
                            <li><ion-icon name="cash-outline"></ion-icon> R$ 7.000,00 + Benefícios</li>
                        </ul>
                        <a href="https://pitstoprh.com.br/pitstoprh_portal/public/" class="btn-apply">Quero me Candidatar</a>
                    </div>
                    <div class="job-card" data-aos="zoom-in-up" data-aos-delay="300">
                        <h3 class="job-title">Analista de Contas a Pagar</h3>
                        <ul class="job-details-list">
                            <li><ion-icon name="location-outline"></ion-icon> Santo Amaro – São Paulo/SP</li>
                            <li><ion-icon name="briefcase-outline"></ion-icon> Efetivo – CLT</li>
                            <li><ion-icon name="time-outline"></ion-icon> Comercial</li>
                             <li><ion-icon name="business-outline"></ion-icon> Presencial</li>
                            <li><ion-icon name="cash-outline"></ion-icon> R$ A Combinar + Benefícios</li>
                        </ul>
                        <a href="https://pitstoprh.com.br/pitstoprh_portal/public/" class="btn-apply">Quero me Candidatar</a>
                    </div>
                </div> 
            </div> 
        </section>

        <section id="servicos" class="section-padding">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="subtitle claro">Soluções que <span class="red">aceleram </span> resultados</span>
                    <h2 class="claro maior">Gestão de talentos que move seu negócio.</h2>
                    <p class="claro">
                        Da Atração ao desenvolvimento, somos a parada estratégica que garante o talento certo, no tempo certo, para o crescimento da sua organização.
                    </p>
                </div>
                <div class="services-grid">
                    <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                        <ion-icon name="search-circle-outline"></ion-icon>
                        <h3>Recrutamento e Seleção</h3>
                        <p> Encontramos os profissionais ideais para cada desafio da sua empresa.</p>
                        <p>Processos ágeis, assertivos e humanizados do operacional ao estratégico.</p>
                        <a href="#contato">Saiba mais</a>
                    </div>
                    <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                        <ion-icon name="calendar-outline"></ion-icon>
                        <h3>Mão de Obra Temporária</h3>
                        <p>Agilidade para demandas sazonais, substituições emergenciais ou projetos pontuais.</p>
                        <p>Flexibilidade que mantém seu negócio sempre em movimento.</p>
                         <a href="#contato">Saiba mais</a>
                    </div>
                    <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                        <ion-icon name="briefcase-outline"></ion-icon>
                        <h3>Terceirização de Serviços</h3>
                        <p>Simplifique sua operação e maximize resultados.</p>
                        <p>Oferecemos terceirização inteligente com administração de equipes, Limpeza, Recepção, logistica e apoio corporativo.</p>
                         <a href="#contato">Saiba mais</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="numeros section-padding">
            <div class="container">
                 <div class="section-header">
                <h2>Performance Comprovada. Resultados Reais.</h2>
                <p>Por trás de cada número, existe uma história de conquista. A cada processo, conectamos talentos, empresas e propósitos.</p>
</div>      
                <div class="nmr-grid">
                    <div class="nmr-card" data-aos="zoom-in" data-aos-delay="100">
                        <span>+1000</span>
                        <p><strong>Processos Seletivos por Ano</strong></p>
                        <p>Mais de mil oportunidades geridas com agilidade e precisão.</p>
                    </div>
                    <div class="nmr-card" data-aos="zoom-in" data-aos-delay="200">
                        <span>+600</span>
                        <p><strong>Vagas fechadas</strong></p>
                        <p>Contratações assertivas que impulsionam o crescimento de nossos clientes.</p>
                    </div>
                    <div class="nmr-card" data-aos="zoom-in" data-aos-delay="300">
                        <span>+1000</span>
                        <p><strong>Currículos Cadastrados</strong></p>
                        <p>Profissionais qualificados conectados a empresas que valorizam o talento.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="sobre" class="about-section section-padding">
            <div class="container about-grid">
                <div class="about-image" data-aos="fade-right">
                    <!-- Imagem de fundo via CSS -->
                </div>
                <div class="about-text" data-aos="fade-left">
                    <span class="subtitle">Nosso DNA</span>
                    <h2>Nossa metodologia <span style="letter-spacing: 3px;">P.I.T</span></h2>
                    <p>Performance, Inteligência e Tempo o motor da PitStop RH.</p>
                    <p>Na PitStop RH, acreditamos que resultados sólidos começam com processos inteligentes e ágeis. Cada Projeto é tratado como uma parada estratégica: o momento certo para ajustar, impulsionar e voltar à pista com mais forma.</p>
                    <ul class="about-list">
                        <li><ion-icon name="trending-up-outline"></ion-icon> <strong>Performance:</strong> <p>Soluções para PMEs e Grandes Corporações.</p></li>
                        <li><ion-icon name="bulb-outline"></ion-icon> <strong>Inteligência:</strong> <p>Atendimento em todos os níveis.</p></li>
                        <li><ion-icon name="time-outline"></ion-icon> <strong>Tempo:</strong> <p>Processos rápidos para sua empresa não parar.</p></li>
                    </ul>
                    <a href="sobre.html" class="btn btn-tertiary">
                        Conheça a metodologia <span style="letter-spacing: 3px;">P.I.T</span>
                    </a>
                </div>
            </div>
        </section>

        <section id="metodologia" class="section-padding bg-white">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="subtitle">Nosso Processo</span>
                    <h2><span class="red">S.T.O.P</span> - A Parada Estratégica da PitStop RH</h2>
                    <p>Como garantimos o talento certo?</p>
                </div>
                <div class="process-grid">
                    <div class="process-step" data-aos="fade-up" data-aos-delay="100">
                        <div class="step-icon"><ion-icon name="compass-outline"></ion-icon></div>
                        <h3>Sinergia e Diagnóstico</h3>
                        <p>Mergulhamos na cultura e nas necessidades da sua empresa para compreender o desafio real da vaga. Identificamos o perfil ideal, tanto técnico quanto comportamental, garantindo total alinhamento desde o início.</p>
                    </div>
                    <div class="process-step" data-aos="fade-up" data-aos-delay="200">
                        <div class="step-icon"><ion-icon name="search-outline"></ion-icon></div>
                        <h3>Triagem e Mapeamento</h3>
                        <p>Realizamos busca ativa (hunting) para encontrar os melhores profissionais mesmo os que não estão procurando novas oportunidades.</p>
                    </div>
                    <div class="process-step" data-aos="fade-up" data-aos-delay="300">
                        <div class="step-icon"><ion-icon name="checkmark-circle-outline"></ion-icon></div>
                        <h3>Observação e Seleção Humanizada</h3>
                        <p>Conduzimos entrevistas e avaliações personalizadas, focadas em competências, valores e aderência cultural. Garantimos uma experiência positiva e uma seleção que une performance e empatia.</p>
                    </div>
                    <div class="process-step" data-aos="fade-up" data-aos-delay="400">
                        <div class="step-icon"><ion-icon name="rocket-outline"></ion-icon></div>
                        <h3>Parceria e Acompanhamento</h3>
                        <p>Após a contratação, seguimos junto com o cliente e o profissional. Reforçando nosso compromisso com a performance e a continuidade.</p>
                    </div>
                </div> 
            </div> 
        </section>

        <section id="faq" class="section-padding bg-white">
            <div class="container">
                <div class="section-header" data-aos="fade-up">
                    <span class="subtitle">Tire suas Dúvidas</span>
                    <h2>Perguntas Frequentes (FAQ)</h2>
                    <p>Respostas rápidas sobre nossos serviços, metodologia e processos de recrutamento.</p>
                </div>
                <div class="faq-container" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>Quais tipos de empresa a <span style="color: blue; font-weight: bold;">PITSTOP</span> <span style="color: red; font-weight: bold;">RH</span> atende?</span>
                            <ion-icon name="add-outline" class="faq-icon"></ion-icon>
                        </button>
                        <div class="faq-answer">
                            <p>Atendemos empresas de todos os portes pequenas, médias e grandes, e de diversos segmentos de mercado. Adaptamos as soluções de Recrutamento & Seleção, Temporários e Terceirização à realidade e ritmo do seu negócio do chão de fábrica à alta gestão.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>Sou candidato. Como me candidato às vagas?</span>
                            <ion-icon name="add-outline" class="faq-icon"></ion-icon>
                        </button>
                        <div class="faq-answer">
                            <p>Ótima pergunta! Nós centralizamos a divulgação de nossas vagas principalmente em nosso <strong>LinkedIn</strong>. Não temos um portal de "Trabalhe Conosco" no site, pois acreditamos na agilidade das redes profissionais. Siga-nos no LinkedIn para acompanhar todas as oportunidades em tempo real.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>Qual o diferencial da <span style="color: blue; font-weight: bold;">PITSTOP</span> <span style="color: red; font-weight: bold;">RH </span> em Recrutamento e Seleção?</span>
                            <ion-icon name="add-outline" class="faq-icon"></ion-icon>
                        </button>
                        <div class="faq-answer">
                            <p>Nosso diferencial está em ser a “parada estratégica” das empresas que buscam resultados reais. Trabalhamos com agilidade, assertividade e inteligencia, por meio da nossa Metodologia P.I.T. Mais do que um fornecedor, somos a extensão do seu RH, conectando o talento certo à cultura da sua empresa, para que ela siga crescendo no seu ritmo.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>A <span style="color: blue; font-weight: bold;">PITSTOP</span> <span style="color: red; font-weight: bold;">RH  </span> cobra alguma taxa dos candidatos?</span>
                            <ion-icon name="add-outline" class="faq-icon"></ion-icon>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Nunca.</strong> Nossos serviços são 100% gratuitos para os candidatos. A PitStop RH é contratada pelas empresas para conduzir processos seletivos e encontrar os melhores profissionais do mercado.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">
                            <span>Como posso solicitar um orçamento?</span>
                            <ion-icon name="add-outline" class="faq-icon"></ion-icon>
                        </button>
                        <div class="faq-answer">
                            <p>Você pode preencher nosso <a href="#contato">formulário de contato</a>, entrar em contato pelo WhatsApp (disponível na seção de Contato) ou enviar um e-mail direto para nossa equipe. Um de nossos consultores retornará o mais breve possível para entender sua demanda e apresentar a melhor solução para o seu negócio.</p>
                        </div>
                    </div>
                </div> 
            </div>
        </section>

        <section id="contato" class="contact-section section-padding">
            <div class="container contact-grid">
                <div class="contact-info" data-aos="fade-right">
                   <img style="border-radius:20px; width:100%" src="imgs/sobre.png" alt="Equipe da PitStop RH em uma reunião de planejamento">
                    <span class="subtitle">Fale Conosco</span>
                    <h2>PRONTO PARA DAR O PRÓXIMO PASSO NO SEU RH?</h2>
                    <p>Fale com nossos consultores e descubra como podemos tornar seu recrutamento mais rápido, inteligente e eficiente.</p>
                    <div class="contact-details">
                        <p><ion-icon name="logo-whatsapp"></ion-icon> Prefere agilidade? <a href="https://wa.me/5511933320173" target="_blank">Chame no WhatsApp</a></p>
                        <p><ion-icon name="mail-outline"></ion-icon> atendimento@pitstoprh.com.br</p>
                        <p><ion-icon name="logo-linkedin"></ion-icon> Siga-nos no <a href="https://www.linkedin.com/company/pitstoprh" target="_blank">LinkedIn</a></p>
                    </div>
                </div>
                
                <div class="contact-form-wrapper" data-aos="fade-left">
                    <form class="contact-form" action="salvar-contato.php" method="POST">
                        <div class="form-group">
                            <label for="nome-empresa">Nome da Empresa*</label>
                            <input type="text" name="nome-empresa" id="nome-empresa" required>
                        </div>
                        <div class="form-group">
                            <label for="cnpj">CNPJ*</label>
                            <input type="text" name="cnpj" id="cnpj" required>
                        </div>
                        <div class="form-group">
                            <label for="nome-contato">Seu Nome*</label>
                            <input type="text" name="nome-contato" id="nome-contato" required>
                        </div>
                        <div class="form-group">
                            <label for="email">E-mail Corporativo*</label>
                            <input type="email" name="email" id="email" required>
                        </div>
                        <div class="form-group">
                            <label for="telefone">Telefone / WhatsApp*</label>
                            <input type="tel" name="telefone" id="telefone" required>
                        </div>
                        <div class="form-group">
                            <label for="mensagem">Descreva sua necessidade</label>
                            <textarea name="mensagem" id="mensagem" rows="4"></textarea>
                        </div>
                        <div class="form-group form-group-checkbox">
                            <input type="checkbox" name="lgpd_consent" id="lgpd_consent" required>
                            <label for="lgpd_consent">
                                Eu li e concordo com a <a href="politica" target="_blank">Política de Privacidade</a> e autorizo o uso dos meus dados para esta solicitação.
                            </label>
                        </div>
                        <div>
                            <button type="submit" class="btn-submit">
                                Solicitar Orçamento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </main>

    <?php
    require "includes/footer.php";
    
    ?>

    <!-- Scripts JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- 
      SCRIPT GERAL DO SITE (Menu, FAQ, Cookies, etc.)
      (Substitui o seu "js/script.js" - pode colocar isso num ficheiro externo se preferir)
    -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            // --- INICIALIZAÇÃO DO AOS (Animações) ---
            AOS.init({
                duration: 800, // Duração da animação (em milissegundos)
                once: true,    // Anima o elemento apenas uma vez
                offset: 100    // Começa a animação 100px antes do elemento aparecer
            });

            // --- LÓGICA DO MENU MOBILE ---
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenuCloseBtn = document.getElementById('mobile-menu-close-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuOverlay = document.getElementById('menu-overlay');

            if (mobileMenuBtn && mobileMenu && menuOverlay && mobileMenuCloseBtn) {
                const openMenu = () => {
                    mobileMenu.classList.add('active');
                    menuOverlay.classList.add('active');
                };
                
                const closeMenu = () => {
                    mobileMenu.classList.remove('active');
                    menuOverlay.classList.remove('active');
                };

                mobileMenuBtn.addEventListener('click', openMenu);
                mobileMenuCloseBtn.addEventListener('click', closeMenu);
                menuOverlay.addEventListener('click', closeMenu);
                
                // Fechar o menu ao clicar num link (para navegação na mesma página)
                mobileMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', (e) => {
                        // Só fecha se for um link de âncora na mesma página
                        if (link.getAttribute('href').startsWith('#') || (link.getAttribute('href').startsWith('index.html#'))) {
                            closeMenu();
                        }
                    });
                });
            }

            // --- LÓGICA DO BANNER DE COOKIES ---
            const cookieBanner = document.getElementById('cookie-banner');
            const cookieAcceptBtn = document.getElementById('cookie-accept-btn');
            
            // Verifica se o cookie já foi aceite
            if (!localStorage.getItem('cookieAccepted')) {
                if (cookieBanner) {
                    cookieBanner.style.display = 'block';
                }
            }

            if (cookieAcceptBtn) {
                cookieAcceptBtn.addEventListener('click', () => {
                    if (cookieBanner) {
                        cookieBanner.style.display = 'none';
                    }
                    localStorage.setItem('cookieAccepted', 'true');
                });
            }

            // --- LÓGICA DO FAQ (ACCORDION) ---
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                const answer = item.querySelector('.faq-answer');
                const icon = item.querySelector('.faq-icon');

                if (question && answer && icon) {
                    question.addEventListener('click', () => {
                        const isActive = item.classList.toggle('active');
                        
                        if (isActive) {
                            answer.style.maxHeight = answer.scrollHeight + 'px';
                            icon.setAttribute('name', 'remove-outline');
                        } else {
                            answer.style.maxHeight = '0';
                            icon.setAttribute('name', 'add-outline');
                        }

                        // Fechar outros itens (opcional, descomente se quiser)
                        // faqItems.forEach(otherItem => {
                        //     if (otherItem !== item && otherItem.classList.contains('active')) {
                        //         otherItem.classList.remove('active');
                        //         otherItem.querySelector('.faq-answer').style.maxHeight = '0';
                        //         otherItem.querySelector('.faq-icon').setAttribute('name', 'add-outline');
                        //     }
                        // });
                    });
                }
            });

            // --- LÓGICA DO SCROLLER DE LOGOS ---
            const scroller = document.querySelector('.logo-scroller');
            if (scroller) {
                // Não é necessário JS se a animação for puramente CSS
                // O clone dos itens já foi feito no HTML (duplicação da lista)
            }
        });
    </script>

    <!-- 
      SCRIPT DE VALIDAÇÃO DO FORMULÁRIO
      (Substitui o seu "js/validacao.js")
    -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('.contact-form');
            if (!form) return; // Não executa se o formulário não existir

            form.addEventListener('submit', (event) => {
                const nomeEmpresa = document.getElementById('nome-empresa');
                const cnpj = document.getElementById('cnpj');
                const nomeContato = document.getElementById('nome-contato');
                const email = document.getElementById('email');
                const telefone = document.getElementById('telefone');
                const lgpdConsent = document.getElementById('lgpd_consent');

                let isValid = true;
                let errorMessages = [];

                // 1. Validação do Nome da Empresa
                if (nomeEmpresa.value.trim() === '') {
                    isValid = false;
                    errorMessages.push('O campo "Nome da Empresa" é obrigatório.');
                }

                // 2. Validação do CNPJ
                const cnpjValue = cnpj.value.replace(/\D/g, ''); // Remove tudo que não for dígito
                if (cnpjValue === '') {
                    isValid = false;
                    errorMessages.push('O campo "CNPJ" é obrigatório.');
                } else if (cnpjValue.length !== 14) {
                    isValid = false;
                    errorMessages.push('O CNPJ deve conter 14 dígitos.');
                }

                // 3. Validação do Nome de Contato
                if (nomeContato.value.trim() === '') {
                    isValid = false;
                    errorMessages.push('O campo "Seu Nome" é obrigatório.');
                }

                // 4. Validação do E-mail
                if (email.value.trim() === '') {
                    isValid = false;
                    errorMessages.push('O campo "E-mail Corporativo" é obrigatório.');
                } else if (!validateEmail(email.value.trim())) {
                    isValid = false;
                    errorMessages.push('Por favor, insira um formato de e-mail válido.');
                }

                // 5. Validação do Telefone
                const telefoneValue = telefone.value.replace(/\D/g, ''); // Remove tudo que não for dígito
                if (telefoneValue === '') {
                    isValid = false;
                    errorMessages.push('O campo "Telefone / WhatsApp" é obrigatório.');
                } else if (telefoneValue.length < 10 || telefoneValue.length > 11) {
                    isValid = false;
                    errorMessages.push('O Telefone deve conter o DDD + número (10 ou 11 dígitos).');
                }

                // 6. Validação do Checkbox LGPD
                if (!lgpdConsent.checked) {
                    isValid = false;
                    errorMessages.push('Você deve concordar com a Política de Privacidade para continuar.');
                }

                // --- Fim das Validações ---
                if (!isValid) {
                    event.preventDefault(); // Impede o envio do formulário
                    // Em vez de alert(), idealmente você mostraria os erros no HTML.
                    // Mas, para manter a simplicidade do pedido original:
                    alert('Por favor, corrija os seguintes erros:\n\n' + errorMessages.join('\n'));
                }
                // Se for válido, o formulário envia normalmente para "salvar-contato.php"
            });
        });

        /**
         * Função auxiliar para validar o formato do e-mail (Regex).
         */
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(String(email).toLowerCase());
        }
    </script>

    <!-- 
      SCRIPT DO CARROSSEL
      (Lógica do carrossel que estava no seu HTML)
    -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const track = document.querySelector('.carousel-track');
            if (!track) return; // Parar se o carrossel não existir

            const slides = Array.from(track.children);
            const dotsContainer = document.getElementById('carouselDots');
            
            if (!dotsContainer || slides.length === 0) return; // Parar se não houver slides ou dots

            let currentIndex = 0;
            let autoPlayInterval;

            // 1. Criação automática dos indicadores (dots)
            slides.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.classList.add('dot');
                if (index === 0) dot.classList.add('active');
                dot.addEventListener('click', () => goToSlide(index));
                dotsContainer.appendChild(dot);
            });

            const dots = Array.from(dotsContainer.children);

            // 2. Função principal para mudar o slide
            function goToSlide(index) {
                if (index < 0) {
                    index = slides.length - 1;
                } else if (index >= slides.length) {
                    index = 0;
                }

                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));

                slides[index].classList.add('active');
                dots[index].classList.add('active');
                
                currentIndex = index;
                resetAutoPlay();
            }

            function nextSlide() {
                goToSlide(currentIndex + 1);
            }

            function startAutoPlay() {
                clearInterval(autoPlayInterval); 
                autoPlayInterval = setInterval(nextSlide, 5000); // Muda a cada 5 segundos
            }

            function resetAutoPlay() {
                clearInterval(autoPlayInterval);
                startAutoPlay();
            }

            const heroCarousel = document.getElementById('heroCarousel');
            if (heroCarousel) {
                heroCarousel.addEventListener('mouseenter', () => clearInterval(autoPlayInterval));
                heroCarousel.addEventListener('mouseleave', startAutoPlay);
            }

            startAutoPlay();
        });
    </script>

</body>
</html>