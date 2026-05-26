<?php
$mensaje = "";
$claveUsuario = "";
$error = "";
$ivHex = "";
$textoCifrado = "";
$textoDescifrado = "";
$claveNormalizada = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensaje = trim($_POST["mensaje"] ?? "");
    $claveUsuario = trim($_POST["clave"] ?? "");

    if ($mensaje === "" || $claveUsuario === "") {
        $error = "Debe completar el mensaje y la clave secreta compartida.";
    } else {
        $algoritmo = "AES-128-CBC";

        // Normalizar la clave a exactamente 16 caracteres para AES-128
        $claveNormalizada = substr(str_pad($claveUsuario, 16, "0"), 0, 16);

        // Generar IV dinámico según el algoritmo
        $ivLength = openssl_cipher_iv_length($algoritmo);
        $iv = openssl_random_pseudo_bytes($ivLength);

        // Cifrar el mensaje. Con opción 0, OpenSSL devuelve Base64.
        $textoCifrado = openssl_encrypt($mensaje, $algoritmo, $claveNormalizada, 0, $iv);

        // Descifrar inmediatamente para verificar el resultado
        $textoDescifrado = openssl_decrypt($textoCifrado, $algoritmo, $claveNormalizada, 0, $iv);

        // Convertir IV a hexadecimal para mostrarlo
        $ivHex = bin2hex($iv);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cifrado Simétrico con OpenSSL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.12);
        }

        h1 {
            text-align: center;
            color: #1f3c5b;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        textarea, input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            margin-top: 20px;
            padding: 12px 18px;
            background: #1f3c5b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #305d8a;
        }

        .error {
            background: #ffe1e1;
            color: #9b0000;
            padding: 12px;
            border-radius: 6px;
            margin-top: 15px;
        }

        .resultado {
            background: #eef4ff;
            border-left: 5px solid #1f3c5b;
            padding: 15px;
            margin-top: 18px;
            border-radius: 6px;
            word-wrap: break-word;
        }

        .resultado h3 {
            margin-top: 0;
            color: #1f3c5b;
        }

        .dato {
            font-family: Consolas, monospace;
            background: #fff;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #d6d6d6;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h1>Cifrado Simétrico Interactivo con OpenSSL</h1>

    <form method="POST" action="">
        <label for="mensaje">Mensaje en claro:</label>
        <textarea name="mensaje" id="mensaje" rows="5" required><?= htmlspecialchars($mensaje) ?></textarea>

        <label for="clave">Clave secreta compartida:</label>
        <input type="text" name="clave" id="clave" required value="<?= htmlspecialchars($claveUsuario) ?>">

        <button type="submit">Cifrar y verificar</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($textoCifrado !== "" && $textoDescifrado !== ""): ?>
        <div class="resultado">
            <h3>Vector de Inicialización IV en hexadecimal</h3>
            <div class="dato"><?= htmlspecialchars($ivHex) ?></div>
        </div>

        <div class="resultado">
            <h3>Texto cifrado en Base64</h3>
            <div class="dato"><?= htmlspecialchars($textoCifrado) ?></div>
        </div>

        <div class="resultado">
            <h3>Resultado final del descifrado</h3>
            <div class="dato"><?= htmlspecialchars($textoDescifrado) ?></div>
        </div>

        <div class="resultado">
            <h3>Clave normalizada a 16 caracteres</h3>
            <div class="dato"><?= htmlspecialchars($claveNormalizada) ?></div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>