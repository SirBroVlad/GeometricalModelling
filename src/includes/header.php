<?php
$currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$requestUri = $_SERVER['REQUEST_URI'] ?? '';

$isBlenderModule = (strpos($requestUri, '/pages/blender/') !== false)
    || (isset($moduleName) && $moduleName === 'blender');

$isCompassModule = (strpos($requestUri, '/pages/compass3d/') !== false)
    || (isset($moduleName) && $moduleName === 'compass3d');

$showSidebar = ($currentScript !== 'index.php');
$bodyClass = trim((string)($pageClass ?? ''));
$moduleSlug = $isBlenderModule ? 'blender' : ($isCompassModule ? 'compass3d' : 'home');
$titleText = htmlspecialchars($pageTitle ?? 'Геометрическое моделирование', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titleText; ?></title>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body<?php if ($bodyClass !== ''): ?> class="<?php echo htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8'); ?>"<?php endif; ?> data-module="<?php echo htmlspecialchars($moduleSlug, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if ($showSidebar): ?>
    <aside class="sidebar-nav" id="sidebar-nav">
        <div class="sidebar-header">
            <h3><?php echo $isBlenderModule ? 'Прогресс модуля по Blender' : 'Прогресс модуля по КОМПАС-3D'; ?></h3>
            <div class="progress-container">
                <div class="progress-bar" id="module-progress-bar" style="width: 0%;"></div>
            </div>
            <p class="progress-text" id="module-progress-text">0% пройдено</p>
        </div>

        <?php if ($isBlenderModule): ?>
        <nav class="sidebar-links">
            <a href="/pages/blender/intro.php" class="nav-link" data-page="intro" data-href="/pages/blender/intro.php">Введение в Blender</a>
            <a href="/pages/blender/interface.php" class="nav-link locked" data-page="interface" data-href="/pages/blender/interface.php">Интерфейс и навигация</a>
            <a href="/pages/blender/objects_transforms.php" class="nav-link locked" data-page="transforms" data-href="/pages/blender/objects_transforms.php">Объекты и трансформации</a>
            <a href="/pages/blender/edit_mode_mesh.php" class="nav-link locked" data-page="mesh" data-href="/pages/blender/edit_mode_mesh.php">Режим редактирования меша</a>
            <a href="/pages/blender/modifiers.php" class="nav-link locked" data-page="modifiers" data-href="/pages/blender/modifiers.php">Модификаторы</a>
            <a href="/pages/blender/collections_origin.php" class="nav-link locked" data-page="collections" data-href="/pages/blender/collections_origin.php">Коллекции и Origin</a>
            <a href="/pages/blender/materials_shading.php" class="nav-link locked" data-page="materials" data-href="/pages/blender/materials_shading.php">Материалы и шейдеры</a>
            <a href="/pages/blender/uv_textures.php" class="nav-link locked" data-page="uv_textures" data-href="/pages/blender/uv_textures.php">UV-развёртка и текстуры</a>
            <a href="/pages/blender/geometry_nodes.php" class="nav-link locked" data-page="geometry_nodes" data-href="/pages/blender/geometry_nodes.php">Geometry Nodes</a>
            <a href="/pages/blender/lighting_world.php" class="nav-link locked" data-page="lighting" data-href="/pages/blender/lighting_world.php">Освещение и мир</a>
            <a href="/pages/blender/camera_render.php" class="nav-link locked" data-page="render" data-href="/pages/blender/camera_render.php">Камера и рендер</a>
            <a href="/pages/blender/final_test.php" class="nav-link locked" data-page="final_test" data-href="/pages/blender/final_test.php">Итоговое тестирование</a>
            <a href="practice.php" data-href="practice.php" class="nav-link locked" data-page="practice">Практика</a>
        </nav>
        <?php else: ?>
        <nav class="sidebar-links">
            <a href="intro.php" data-href="intro.php" class="nav-link" data-page="intro">Знакомство</a>
            <a href="installation.php" data-href="installation.php" class="nav-link locked" data-page="installation">Установка</a>
            <a href="interface.php" data-href="interface.php" class="nav-link locked" data-page="interface">Интерфейс</a>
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
            <a href="practice.php" data-href="practice.php" class="nav-link locked" data-page="practice">Практика</a>
        </nav>
        <?php endif; ?>

        <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Свернуть панель">
            <span><</span>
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
    <main class="site-main">