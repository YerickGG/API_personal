<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://meme-api.com/gimme");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    die("Error al conectar con la API");
}


curl_close($ch);

// Convertir JSON a arreglo
$data = json_decode($response, true);

// Validar que exista la URL del meme
$memeUrl = $data['url'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Memes con API</title>
    <style>
        body {
            background: #f4f4f4;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
        }

        h1 {
            margin-bottom: 15px;
        }

        img {
            max-width: 100%;
            border-radius: 8px;
        }

        button {
            margin-top: 15px;
            padding: 10px 18px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            background: #007bff;
            color: #fff;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>😂 Meme aleatorio</h1>

    <?php if ($memeUrl): ?>
        <img src="<?php echo $memeUrl; ?>" alt="Meme aleatorio">
    <?php else: ?>
        <p>No se pudo cargar el meme 😢</p>
    <?php endif; ?>

    <button onclick="location.reload()">🔄 Otro meme</button>
</div>

</body>
</html>
