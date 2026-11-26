<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Richiesta di Preventivo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333333;
            line-height: 1.5;
            padding: 20px;
            margin: 0;
        }

        h2 {
            color: #111111;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 8px;
            margin-top: 0;
        }

        .campo {
            margin-bottom: 8px;
        }

        .bold {
            font-weight: bold;
        }

        .box-richiesta {
            background-color: #f9f9f9;
            border: 1px solid #e5e5e5;
            padding: 12px;
            margin-top: 15px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <h2>Richiesta di Preventivo</h2>
    <p>Un utente ha inviato una nuova richiesta di preventivo:</p>

    <div class="campo">
        <span class="bold">Nome:</span> {{ $username }}
    </div>
    <div class="campo">
        <span class="bold">Email:</span> {{ $email }}
    </div>

    <div class="box-richiesta">
        <div class="bold" style="margin-bottom: 5px;">Richiesta:</div>
        <div>{{ $description }}</div>
    </div>

</body>
</html>