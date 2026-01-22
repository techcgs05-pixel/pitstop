<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Contato - PITSTOPRH</title>
    
    <link rel="stylesheet" href="css/style.css">
    
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    
    
    <style>
        /* Ajuste opcional para garantir que o rodapé fique no final
           se a página de contato for muito curta */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex-grow: 1;
        }
    </style>
</head>
<body>

    <?php
    require "includes/header.php";
    ?>

    <main>
        
        <section id="contato" class="contact-section section-padding" style="padding-top: 8rem;">
            <div class="container contact-grid">
                
                <div class="contact-info" data-aos="fade-right">
                    <img style="border-radius:20px; width:100%" src="imgs/sobre.png" alt="Equipe da PitStop RH em uma reunião de planejamento">
                    <span class="subtitle">Fale Conosco</span>
                    <h2>Pronto para otimizar seu RH?</h2>
                    <p>
                        Preencha o formulário e um de nossos consultores entrará em contato para entender sua demanda e desenhar uma proposta sem compromisso.
                    </p>
                    <div class="contact-details">
                        <p><ion-icon name="logo-whatsapp"></ion-icon> Prefere agilidade? <a href="https://wa.me/5511933320173" target="_blank">Chame no WhatsApp</a></p>
                        <p><ion-icon name="mail-outline"></ion-icon> atendimento@pitstoprh.com.br</p>
                        <p><ion-icon name="logo-linkedin"></ion-icon> Siga-nos no <a href="https://www.linkedin.com/company/pitstoprh" target="_blank">LinkedIn</a></p>
                    </div>
                </div>
                
                <div class="contact-form-wrapper" data-aos="fade-left" data-aos-delay="100">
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
                                Eu li e concordo com a <a href="politica-privacidade.html" target="_blank">Política de Privacidade</a> e autorizo o uso dos meus dados para esta solicitação.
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

    </body>
</html>