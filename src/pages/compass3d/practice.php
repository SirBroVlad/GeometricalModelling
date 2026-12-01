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
                <p>Соберите модель фланца в логичной последовательности операций САПР и задайте рабочие параметры. Целевые параметры: внешний диаметр 120 мм, толщина выдавливания 16 мм, центральное отверстие Ø36 мм, 4 крепёжных отверстия на окружности Ø84 мм, скругление кромок R3 мм.</p>

                <div id="tree-builder-mount" class="practice-mount-box">
                    <div class="cad-sim-grid">
                        <div class="cad-sim-controls">
                            <div class="cad-sim-block">
                                <h3>Доступные операции</h3>
                                <div class="cad-ops-list" id="cad-available-ops">
                                    <button type="button" class="cad-op-btn" data-op="sketch_base">1. Эскиз фланца (Ø120 мм)</button>
                                    <button type="button" class="cad-op-btn" data-op="extrude_body">2. Выдавливание тела</button>
                                    <button type="button" class="cad-op-btn" data-op="center_hole">3. Центральное отверстие</button>
                                    <button type="button" class="cad-op-btn" data-op="bolt_pattern">4. Массив крепёжных отверстий</button>
                                    <button type="button" class="cad-op-btn" data-op="edge_fillet">5. Скругление кромок</button>
                                </div>
                            </div>

                            <div class="cad-sim-block">
                                <h3>Дерево построения</h3>
                                <ol class="cad-tree-list" id="cad-build-tree">
                                    <li class="cad-tree-empty">Операции пока не добавлены</li>
                                </ol>
                            </div>

                            <div class="cad-sim-block" id="cad-params-panel">
                                <h3>Параметры операций</h3>
                                <div class="cad-param-row">
                                    <label for="param-extrude-depth">Толщина выдавливания, мм:</label>
                                    <input type="number" id="param-extrude-depth" min="4" max="50" step="1" value="16">
                                </div>
                                <div class="cad-param-row">
                                    <label for="param-center-hole">Диаметр центрального отверстия, мм:</label>
                                    <input type="number" id="param-center-hole" min="10" max="80" step="1" value="36">
                                </div>
                                <div class="cad-param-row">
                                    <label for="param-bolt-count">Количество отверстий по окружности (Ø84 мм):</label>
                                    <select id="param-bolt-count">
                                        <option value="3">3 отверстия</option>
                                        <option value="4" selected>4 отверстия</option>
                                        <option value="6">6 отверстий</option>
                                    </select>
                                </div>
                                <div class="cad-param-row">
                                    <label for="param-fillet-radius">Радиус скругления кромок, мм:</label>
                                    <input type="number" id="param-fillet-radius" min="0" max="10" step="0.5" value="3">
                                </div>
                            </div>

                            <div class="cad-sim-actions">
                                <button type="button" class="btn btn-primary" id="btn-check-tree">Проверить построение</button>
                                <button type="button" class="btn btn-secondary" id="btn-undo-op">Шаг назад</button>
                                <button type="button" class="btn btn-secondary" id="btn-reset-tree">Сбросить дерево</button>
                            </div>
                        </div>

                        <div class="cad-sim-preview">
                            <h3>Схема детали (вид спереди / торец)</h3>
                            <div class="cad-svg-wrapper">
                                <svg id="flange-preview-svg" viewBox="0 0 320 320" width="100%" height="300" aria-label="Схема фланца">
                                    <circle cx="160" cy="160" r="130" fill="none" stroke="#cbd5e1" stroke-width="2" stroke-dasharray="6 4" />
                                    <text x="160" y="165" text-anchor="middle" fill="#64748b" font-size="13">Добавьте базовый эскиз</text>
                                </svg>
                            </div>
                            <div id="tree-builder-feedback" class="practice-feedback" role="status" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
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