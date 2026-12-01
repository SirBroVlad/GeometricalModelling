<?php
$pageTitle = 'Главная – Геометрическое моделирование';
$pageClass = 'home-page';
include 'includes/header.php';
?>

<div class="container">
    <section class="hero">
        <h2>Добро пожаловать в пособие по геометрическому моделированию</h2>
        <p>Интерактивное руководство по работе с КОМПАС-3D и Blender</p>
    </section>

    <section class="sections-grid">
        <div class="section-card section-card--compass">
            <h3>Раздел 1: КОМПАС-3D</h3>
            <p>САПР для инженерного проектирования и 3D-моделирования</p>
            <ul>
                <li>Интерфейс и основные инструменты</li>
                <li>Создание эскизов и 3D-моделей</li>
                <li>Сборки и чертежи</li>
            </ul>
            <div class="section-card-actions">
                <a href="/pages/compass3d/intro.php" class="btn btn-compass">Перейти в КОМПАС-3D →</a>
            </div>
        </div>

        <div class="section-card section-card--blender">
            <h3>Раздел 2: Blender</h3>
            <p>Профессиональный инструмент для 3D-моделирования и анимации</p>
            <ul>
                <li>Интерфейс и навигация</li>
                <li>Моделирование и текстурирование</li>
                <li>Освещение и рендеринг</li>
            </ul>
            <div class="section-card-actions">
                <a href="/pages/blender/intro.php" class="btn btn-blender">Перейти в Blender →</a>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>