<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Projeto PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f4f8;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
        }
        h1 {
            color: #4a90d9;
        }
        p {
            color: #555;
            font-size: 1.1em;
        }
        .info {
            background: #eaf4fb;
            border-left: 4px solid #4a90d9;
            padding: 10px 20px;
            margin-top: 20px;
            text-align: left;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Olá, PHP!</h1>
        <p>Seu servidor Apache com PHP está funcionando corretamente.</p>
        <div class="info">
            <strong>Versão do PHP:</strong> <?php echo phpversion(); ?><br>
            <strong>Data e hora:</strong> <?php echo date('d/m/Y H:i:s'); ?><br>
            <strong>Servidor:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?>
        </div>
    </div>
</body>
</html>
