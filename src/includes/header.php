<?php 
$currentPage = basename($_SERVER['PHP_SELF']);
$showSidebar = ($currentPage !== 'index.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Геометрическое моделирование'; ?></title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body>
    <?php if ($showSidebar): ?>
    <aside class="sidebar-nav" id="sidebar-nav">
        <div class="sidebar-header">
            <h3>Прогресс модуля по КОМПАС-3D</h3>
            <div class="progress-container">
                <div class="progress-bar" id="module-progress-bar" style="width: 0%;"></div>
            </div>
            <p class="progress-text" id="module-progress-text">0% пройдено</p>
        </div>
        
        <nav class="sidebar-links">
            <a href="interface.php" data-href="interface.php" class="nav-link" data-page="interface">Интерфейс</a>
            <a href="sketch-basics.php" data-href="sketch-basics.php" class="nav-link locked" data-page="sketch">Основы эскизов</a>
            <a href="primitives.php" data-href="primitives.php" class="nav-link locked" data-page="primitives">Геометрические примитивы</a>
            <a href="dimensions.php" data-href="dimensions.php" class="nav-link locked" data-page="dimensions">Размеры и допуски</a>
            <a href="constraints.php" data-href="constraints.php" class="nav-link locked" data-page="constraints">Геометрические зависимости</a>
            <a href="extrude.php" data-href="extrude.php" class="nav-link locked" data-page="extrude">Операция выдавливания</a>
            <a href="revolve.php" data-href="revolve.php" class="nav-link locked" data-page="revolve">Операция вращения</a>
            <a href="cuts_holes.php" data-href="cuts_holes.php" class="nav-link locked" data-page="cuts">Вырезание и отверстия</a>
            <a href="fillets_chamfers.php" data-href="fillets_chamfers.php" class="nav-link locked" data-page="fillets">Скругления и фаски</a>
            <a href="patterns.php" data-href="patterns.php" class="nav-link locked" data-page="patterns">Массивы элементов</a>
            <a href="assemblies.php" data-href="assemblies.php" class="nav-link locked" data-page="assemblies">Основы сборок</a>
            <a href="export_import.php" data-href="export_import.php" class="nav-link locked" data-page="export">Экспорт и импорт</a>
            <a href="final_test.php" data-href="final_test.php" class="nav-link locked" data-page="final_test">Итоговое тестирование</a>
        </nav>
        
        <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Свернуть панель">
            <span>&lt;</span>
        </button>
    </aside>
    <div class="main-content-wrapper">
    <?php endif; ?>

    <header class="site-header">
        <div class="container">
            <h1 class="logo">
                <a href="/">Геометрическое моделирование</a>
            </h1>
            <nav class="main-nav">
                <ul>
                    <li><a href="/">Главная</a></li>
                    <li><a href="/pages/compass3d/intro.php">КОМПАС-3D</a></li>
                    <li><a href="/pages/blender/intro.php">Blender</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main class="site-main"></main>
    <?php if ($showSidebar): ?>
    </div>
    <?php endif; ?>
</body>