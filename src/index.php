<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Геометрическое моделирование</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h1 { color: #2c3e50; }
        .status {
            background: #27ae60;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>🎉 Пособие по геометрическому моделированию</h1>
    
    <div class="status">
        ✅ Сайт работает!<br>
        PHP версия: <?php echo phpversion(); ?><br>
        Сервер: <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'CLI'; ?>
    </div>

    <h2>Разделы:</h2>
    <ul>
        <li>Раздел 1: КОМПАС-3D (в разработке)</li>
        <li>Раздел 2: Blender (в разработке)</li>
    </ul>

    <p><em>Дата: <?php echo date('d.m.Y H:i'); ?></em></p>
</body>
</html>