<?php
$pageTitle = 'Практика – КОМПАС-3D';
$currentModule = 'compass3d';
$currentPage = 'practice';
require_once __DIR__ . '/../../includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="breadcrumbs">
            <a href="../../index.php">Главная</a>
            <span>/</span>
            <a href="intro.php">КОМПАС-3D</a>
            <span>/</span>
            <span>Практика</span>
        </div>

        <header class="lesson-header">
            <h1>Практикум по КОМПАС-3D</h1>
            <p class="lesson-subtitle">Сборка дерева построения детали и настройка зависимостей в эскизе</p>
        </header>

        <div id="practice-locked-notice" class="practice-locked-card" style="display: none;">
            <h2>Раздел практики пока закрыт</h2>
            <p>Чтобы приступить к практическим тренажёрам по КОМПАС-3D, сначала успешно завершите итоговое тестирование по теории (не менее 80% правильных ответов).</p>
            <div class="practice-actions">
                <a href="final_test.php" class="btn btn-primary">Перейти к итоговому тесту</a>
            </div>
        </div>

        <div id="practice-workspace" class="practice-workspace">
            <section class="practice-task-card" id="task-tree-builder">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 1</span>
                    <h2>Сборка дерева построения фланца</h2>
                </div>
                <p>Соберите модель детали в правильной последовательности операций и задайте рабочие параметры.</p>
                <div id="tree-builder-mount" class="practice-mount-box"></div>
            </section>

            <section class="practice-task-card" id="task-sketch-constraints">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 2</span>
                    <h2>Зависимости и размеры в эскизе</h2>
                </div>
                <p>Зафиксируйте геометрии эскиза зависимостями и размерами, чтобы убрать лишние степени свободы.</p>
                <div id="sketch-constraints-mount" class="practice-mount-box"></div>
            </section>

            <div id="practice-completion-banner" class="practice-completion-banner" style="display: none;">
                <h3>Практикум по КОМПАС-3D выполнен</h3>
                <p>Оба практических задания пройдены. Прогресс сохранён в браузере.</p>
                <div class="practice-actions">
                    <button type="button" class="btn btn-secondary" onclick="resetCompassPractice()">Пройти заново</button>
                    <a href="../../index.php" class="btn btn-primary">На главную</a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isTestPassed = localStorage.getItem('compass3d_module_completed') === 'true';
    const lockedNotice = document.getElementById('practice-locked-notice');
    const workspace = document.getElementById('practice-workspace');

    if (!isTestPassed) {
        if (lockedNotice) lockedNotice.style.display = 'block';
        if (workspace) workspace.style.display = 'none';
    } else {
        if (lockedNotice) lockedNotice.style.display = 'none';
        if (workspace) workspace.style.display = 'block';
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>