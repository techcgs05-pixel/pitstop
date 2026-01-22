<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PITSTOPRH - Obrigado pelo Contato!</title>
    
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            /* Remove o padding-top do header fixo, já que não temos header aqui */
            padding-top: 0; 
            background-color: var(--bg-light-gray);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
        }

        .thank-you-container {
            background-color: var(--bg-white);
            padding: 3rem;
            border-radius: 0.75rem; /* rounded-xl */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            max-width: 600px;
            margin: 1.5rem; /* Espaçamento para telas pequenas */
        }

        .thank-you-container ion-icon {
            font-size: 5rem; /* text-8xl */
            color: var(--pitstop-blue);
            margin-bottom: 1rem;
        }

        .thank-you-container h1 {
            color: var(--text-dark);
            font-size: 2.25rem; /* text-3xl */
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .thank-you-container h1 span {
            color: var(--pitstop-red);
        }

        .thank-you-container p {
            color: var(--text-light);
            font-size: 1.125rem; /* text-lg */
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Reutilizando a classe .btn do seu style.css */
        .btn-voltar {
            /* btn-primary (com gradiente) */
            background-image: linear-gradient(to right, var(--pitstop-blue) 0%, var(--pitstop-blue-hover) 100%);
            color: var(--bg-white);
            box-shadow: 0 10px 15px -3px rgba(0, 74, 153, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border: none;
            
            /* btn */
            display: inline-block;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            font-size: 1.125rem;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
        }
        
        .btn-voltar:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -3px rgba(0, 74, 153, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

    </style>
</head>
<body>

    <div class="thank-you-container">
        <ion-icon name="checkmark-done-circle-outline"></ion-icon>
        
        <h1>
            <span>Obrigado</span> pelo contato!
        </h1>
        
        <p>
            Sua solicitação de orçamento foi enviada com sucesso. Nossa equipe de especialistas analisará sua demanda e entrará em contato o mais breve possível.
        </p>
        
        <a href="index" class="btn-voltar">
            Voltar ao Início
        </a>
    </div>

</body>
</html>