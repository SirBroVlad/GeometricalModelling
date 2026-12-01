<?php
$pageTitle = 'Практика – Blender';
$currentModule = 'blender';
$currentPage = 'practice';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="breadcrumbs">
            <a href="../../index.php">Главная</a>
            <span>/</span>
            <a href="intro.php">Blender</a>
            <span>/</span>
            <span>Практика</span>
        </div>

        <header class="lesson-header">
            <h1>Практикум по Blender</h1>
            <p class="lesson-subtitle">Сборка сцены комнаты: модификаторы, физика, шейдеры и рендер</p>
        </header>

        <div id="blender-practice-locked" class="practice-locked-card" style="display: none;">
            <h2>Практика по Blender пока закрыта</h2>
            <p>Сначала пройдите итоговое тестирование по модулю Blender (не менее 80% правильных ответов), чтобы открыть интерактивные тренажёры.</p>
            <div class="practice-actions">
                <a href="final_test.php" class="btn btn-primary">Перейти к итоговому тесту</a>
            </div>
        </div>

        <div id="blender-practice-workspace" class="practice-workspace">
            <section class="practice-task-card" id="task-blender-modifiers">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 1</span>
                    <h2>Модификаторы и геометрия комнаты</h2>
                </div>
                <p>Соберите цепочку модификаторов и преобразований для элементов комнаты: оконного проёма, стекла с рамой, стопки книг на полке и креплений.</p>
                <div id="blender-modifiers-mount" class="practice-mount-box"></div>
            </section>

            <section class="practice-task-card" id="task-blender-physics">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 2</span>
                    <h2>Физика ткани и твёрдых тел</h2>
                </div>
                <p>Настройте симуляцию покрывала над кроватью и падение конфет в чашу так, чтобы объекты корректно сталкивались и не проваливались.</p>
                <div id="blender-physics-mount" class="practice-mount-box"></div>
            </section>

            <section class="practice-task-card" id="task-blender-materials">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 3</span>
                    <h2>Узлы материалов, UV и прозрачность</h2>
                </div>
                <p>Свяжите выходы нодов по типам данных, подключите UV-координаты к текстуре и настройте прозрачность для движка Eevee.</p>
                <div id="blender-materials-mount" class="practice-mount-box"></div>
            </section>

            <section class="practice-task-card" id="task-blender-lighting-render">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 4</span>
                    <h2>Освещение, камера и рендер сцены</h2>
                </div>
                <p>Подберите источники света под задачи сцены, наведите камеру и выставите параметры визуализации.</p>
                <div id="blender-lighting-mount" class="practice-mount-box"></div>
            </section>

            <div id="blender-practice-completion" class="practice-completion-banner" style="display: none;">
                <h3>Практикум по Blender выполнен</h3>
                <p>Все четыре практических этапа пройдены. Прогресс сохранён.</p>
                <div class="practice-actions">
                    <button type="button" class="btn btn-secondary" onclick="resetBlenderPractice()">Пройти заново</button>
                    <a href="../../index.php" class="btn btn-primary">На главную</a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const testPassed = localStorage.getItem('blender_module_completed') === 'true';
    const lockedBox = document.getElementById('blender-practice-locked');
    const workspace = document.getElementById('blender-practice-workspace');

    if (!testPassed) {
        if (lockedBox) lockedBox.style.display = 'block';
        if (workspace) workspace.style.display = 'none';
    } else {
        if (lockedBox) lockedBox.style.display = 'none';
        if (workspace) workspace.style.display = 'block';
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>