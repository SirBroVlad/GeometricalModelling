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
                <p>Соберите рабочий набор модификаторов для интерьерной сцены комнаты: вырежьте оконный проём в стене, задайте стеклу толщину 0.01 м, размножьте 7 книг на полке с разделением на отдельные меши и отзеркальте крепление карниза по оси X. Выберите нужные модификаторы и задайте параметры ниже.</p>

                <div id="blender-modifiers-mount" class="practice-mount-box">
                    <div class="blender-sim-grid">
                        <div class="blender-sim-controls">
                            <div class="blender-sim-block">
                                <h3>Стек модификаторов сцены</h3>
                                <div class="blender-mod-toggles" id="blender-mod-list">
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-boolean">
                                        <span><strong>Логический (Boolean)</strong> — проём окна в стене</span>
                                    </label>
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-solidify">
                                        <span><strong>Объёмность (Solidify)</strong> — толщина оконного стекла</span>
                                    </label>
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-array">
                                        <span><strong>Массив (Array)</strong> — ряд книг на настенной полке</span>
                                    </label>
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-subsurf">
                                        <span><strong>Подразделение поверхности (Subdivision)</strong> — сглаживание матраса и подушки</span>
                                    </label>
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-mirror">
                                        <span><strong>Симметрия (Mirror)</strong> — парное крепление карниза к стене</span>
                                    </label>
                                </div>
                            </div>

                            <div class="blender-sim-block">
                                <h3>Параметры операций</h3>
                                <div class="blender-param-row">
                                    <label for="param-boolean-op">Операция «Логический»:</label>
                                    <select id="param-boolean-op">
                                        <option value="intersect">Пересечение</option>
                                        <option value="union">Объединение</option>
                                        <option value="difference">Разница</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-solidify-thick">Толщина стекла (м):</label>
                                    <input type="number" id="param-solidify-thick" min="0.005" max="0.2" step="0.005" value="0.05">
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-array-count">Книг в массиве (шт):</label>
                                    <input type="number" id="param-array-count" min="2" max="12" step="1" value="4">
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-books-split">Разделение книг после «Применить»:</label>
                                    <select id="param-books-split">
                                        <option value="single">Оставить единым мешем</option>
                                        <option value="loose">P -> По несвязанным + центр масс</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-mirror-axis">Ось симметрии креплений:</label>
                                    <select id="param-mirror-axis">
                                        <option value="X">Ось X</option>
                                        <option value="Y">Ось Y</option>
                                        <option value="Z">Ось Z</option>
                                    </select>
                                </div>
                            </div>

                            <div class="blender-sim-actions">
                                <button type="button" class="btn btn-primary" id="btn-check-blender-mods">Проверить сборку комнаты</button>
                                <button type="button" class="btn btn-secondary" id="btn-reset-blender-mods">Сбросить</button>
                            </div>
                        </div>

                        <div class="blender-sim-preview">
                            <h3>Макет сцены комнаты (3D Viewport)</h3>
                            <div class="blender-svg-wrapper">
                                <svg id="blender-room-svg" viewBox="0 0 360 280" width="100%" height="280" aria-label="Схема комнаты в Blender">
                                    <rect x="20" y="20" width="320" height="240" rx="8" fill="#232730" />
                                    <text x="180" y="145" text-anchor="middle" fill="#9ca3af" font-size="13">Включите модификаторы для сборки сцены</text>
                                </svg>
                            </div>
                            <div id="blender-mods-feedback" class="practice-feedback" role="status" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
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