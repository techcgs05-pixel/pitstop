// Aguarda o documento HTML ser completamente carregado
document.addEventListener('DOMContentLoaded', function() {
    
    /* =========================================
     * 1. FUNCIONALIDADE DO MENU MOBILE (LATERAL)
     * =========================================
     */
    // Seleciona todos os elementos necessários para o menu
    const menuBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('mobile-menu-close-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('menu-overlay');
    const body = document.body; // Pega o body para travar o scroll

    // Função para ABRIR o menu
    function openMenu() {
        if (mobileMenu) mobileMenu.classList.add('active');
        if (overlay) overlay.classList.add('active');
        body.style.overflow = 'hidden'; // Trava o scroll da página
    }

    // Função para FECHAR o menu
    function closeMenu() {
        if (mobileMenu) mobileMenu.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        body.style.overflow = 'auto'; // Libera o scroll da página
    }

    // Verifica se os elementos existem e adiciona os "ouvintes" de clique
    if (menuBtn) {
        menuBtn.addEventListener('click', openMenu); // Clique no ícone de menu abre
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', closeMenu); // Clique no 'X' fecha
    }
    if (overlay) {
        overlay.addEventListener('click', closeMenu); // Clique no fundo escuro fecha
    }

    /* =========================================
     * 2. FUNCIONALIDADE DAS ABAS (TABS)
     * =========================================
     */
    // Encontra todos os botões e painéis de abas
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    if (tabButtons.length > 0 && tabPanels.length > 0) {
        // Adiciona um "ouvinte" de clique para cada botão
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                
                // 1. Remove a classe 'active' de TODOS os botões e painéis
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabPanels.forEach(panel => panel.classList.remove('active'));
               
                // 2. Adiciona 'active' APENAS no botão clicado
                button.classList.add('active');
                
                // 3. Pega o alvo (data-tab) do botão
                const targetTabId = button.getAttribute('data-tab');
              
               // 4. Encontra o painel correspondente e o ativa
                const targetPanel = document.getElementById(targetTabId);
                if (targetPanel) {
                    targetPanel.classList.add('active');
                }
            });
        });
    }


    /* =========================================
     * 3. FUNCIONALIDADE DO FAQ (ACORDEÃO)
     * =========================================
     */
    const faqQuestions = document.querySelectorAll('.faq-question');
    const allFaqItems = document.querySelectorAll('.faq-item'); // Pega todos os itens

    if (faqQuestions.length > 0) {
        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                const item = this.parentElement; // Pega o .faq-item
                const wasActive = item.classList.contains('active');

               // 1. Fecha todos os outros itens
               allFaqItems.forEach(el => {
                    el.classList.remove('active');
                });

               // 2. Se o item clicado não estava ativo, abre ele
                if (!wasActive) {
                    item.classList.add('active');
                }
                // Se já estava ativo, o passo 1 já cuidou de fechá-lo
           });
        });
     }




/* =========================================
LÓGICA DO BANNER DE COOKIES (LGPD)
=========================================
*/



    // Encontra os elementos no HTML
    const banner = document.getElementById('cookie-banner');
    const acceptBtn = document.getElementById('cookie-accept-btn');

    // Se não encontrar o banner ou o botão, para a execução
    if (!banner || !acceptBtn) {
        return;
    }

    // --- Funções auxiliares para gerenciar cookies ---

    // Função para CRIAR um cookie
    function setCookie(name, value, days) {
        let expires = "";
        if (days) {
            let date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    // Função para LER um cookie
    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // --- Lógica Principal ---

    // 1. Verifica se o usuário JÁ aceitou os cookies
    if (!getCookie('pitstoprh_cookie_consent')) {
        // 2. Se não aceitou (cookie não existe), MOSTRA o banner
        banner.classList.add('show');
    }

    // 3. Define o que acontece quando o usuário CLICA no botão
    acceptBtn.addEventListener('click', () => {
        // 4. Esconde o banner
        banner.classList.remove('show');
        
        // 5. Salva a escolha do usuário em um cookie (válido por 1 ano)
        setCookie('pitstoprh_cookie_consent', 'true', 365);
    });

}); // <-- Fim do DOMContentLoaded