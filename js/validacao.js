// Espera o HTML ser completamente carregado antes de executar o script
document.addEventListener('DOMContentLoaded', () => {

    // Seleciona o formulário pela classe
    const form = document.querySelector('.contact-form');

    // Adiciona um "ouvinte" para o evento de 'submit' (envio)
    form.addEventListener('submit', (event) => {
        
        // Pega os elementos do formulário pelos seus IDs
        const nomeEmpresa = document.getElementById('nome-empresa');
        const cnpj = document.getElementById('cnpj');
        const nomeContato = document.getElementById('nome-contato');
        const email = document.getElementById('email');
        const telefone = document.getElementById('telefone');
        const lgpdConsent = document.getElementById('lgpd_consent');

        let isValid = true; // Começa assumindo que o formulário é válido
        let errorMessages = []; // Lista para guardar as mensagens de erro

        // --- Início das Validações ---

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
        // Nota: Uma validação *real* de CNPJ (com cálculo dos dígitos) é mais complexa.
        // Isto apenas verifica o preenchimento e o tamanho.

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
            // Verifica se tem pelo menos 10 (Fixo/Celular antigo) ou 11 (Celular com 9)
            isValid = false;
            errorMessages.push('O Telefone deve conter o DDD + número (10 ou 11 dígitos).');
        }

        // 6. Validação do Checkbox LGPD
        if (!lgpdConsent.checked) {
            isValid = false;
            errorMessages.push('Você deve concordar com a Política de Privacidade para continuar.');
        }

        // --- Fim das Validações ---

        // Se o formulário NÃO for válido
        if (!isValid) {
            event.preventDefault(); // Impede o envio do formulário

            // Mostra um alerta com todos os erros juntos
            alert('Por favor, corrija os seguintes erros:\n\n' + errorMessages.join('\n'));
        }
        
        // Se 'isValid' for true, o script não faz nada,
        // e o formulário é enviado normalmente para "salvar-contato.php".
    });

});

/**
 * Função auxiliar para validar o formato do e-mail usando uma expressão regular (Regex).
 * @param {string} email
 * @returns {boolean}
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
}