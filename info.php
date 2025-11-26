<!DOCTYPE html>
<html>
<head>
    <title>System Information</title>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .info-block {
            background: white;
            padding: 20px;
            margin: 10px 0;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        p {
            margin: 8px 0;
            padding: 5px;
            background: #f9f9f9;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <h1>Інформація про систему</h1>

    <div class="info-block">
        <h2>Базова інформація:</h2>
        <?php
        echo "<p><strong>Версія PHP:</strong> " . phpversion() . "</p>";
        echo "<p><strong>Веб-сервер:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
        echo "<p><strong>IP-адреса клієнта:</strong> " . $_SERVER['REMOTE_ADDR'] . "</p>";
        echo "<p><strong>Браузер (User Agent):</strong> " . $_SERVER['HTTP_USER_AGENT'] . "</p>";
        echo "<p><strong>Ім'я хоста сервера:</strong> " . $_SERVER['SERVER_NAME'] . "</p>";
        echo "<p><strong>Порт сервера:</strong> " . $_SERVER['SERVER_PORT'] . "</p>";
        echo "<p><strong>Мова браузера:</strong> " . $_SERVER['HTTP_ACCEPT_LANGUAGE'] . "</p>";
        ?>
    </div>

    <div class="info-block">
        <h2>Додаткова інформація про сервер:</h2>
        <?php
        echo "<p><strong>DOCUMENT_ROOT:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
        echo "<p><strong>SCRIPT_FILENAME:</strong> " . $_SERVER['SCRIPT_FILENAME'] . "</p>";
        echo "<p><strong>Запит:</strong> " . $_SERVER['REQUEST_METHOD'] . "</p>";
        ?>
    </div>

</body>
</html>