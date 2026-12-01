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
                                <svg id="blender-room-svg" viewBox="0 0 360 280" width="100%" height="280" aria-label="Схема комнаты в Blender"></svg>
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
const blenderPracticeState = {
    modsDone: false,
    physicsDone: false,
    materialsDone: false,
    lightingDone: false
};

function getBlenderModState() {
    return {
        boolean: Boolean(document.getElementById('mod-boolean')?.checked),
        solidify: Boolean(document.getElementById('mod-solidify')?.checked),
        array: Boolean(document.getElementById('mod-array')?.checked),
        subsurf: Boolean(document.getElementById('mod-subsurf')?.checked),
        mirror: Boolean(document.getElementById('mod-mirror')?.checked),
        booleanOp: document.getElementById('param-boolean-op')?.value || 'intersect',
        solidifyThick: parseFloat(document.getElementById('param-solidify-thick')?.value || '0.05'),
        arrayCount: Math.max(1, Math.min(12, parseInt(document.getElementById('param-array-count')?.value || '1', 10))),
        booksSplit: document.getElementById('param-books-split')?.value || 'single',
        mirrorAxis: document.getElementById('param-mirror-axis')?.value || 'X'
    };
}

function renderBlenderRoomSvg() {
    const svg = document.getElementById('blender-room-svg');
    if (!svg) return;

    const st = getBlenderModState();
    const ns = 'http://www.w3.org/2000/svg';

    function el(tag, attrs = {}) {
        const node = document.createElementNS(ns, tag);
        Object.entries(attrs).forEach(([k, v]) => node.setAttribute(k, String(v)));
        return node;
    }

    svg.innerHTML = '';

    svg.appendChild(el('rect', { x: 0, y: 0, width: 360, height: 280, rx: 8, fill: '#1e222a' }));
    svg.appendChild(el('polygon', { points: '30,190 190,130 330,190 170,255', fill: '#323846', stroke: '#4b5563', 'stroke-width': 1.5 }));
    svg.appendChild(el('polygon', { points: '30,190 30,65 190,20 190,130', fill: '#3d4454', stroke: '#525d73', 'stroke-width': 1.5 }));
    svg.appendChild(el('polygon', { points: '190,130 190,20 330,65 330,190', fill: '#475063', stroke: '#5c677d', 'stroke-width': 1.5 }));

    const winX = 72;
    const winY = 66;
    const winW = 72;
    const winH = 54;

    if (st.boolean && st.booleanOp === 'difference') {
        svg.appendChild(el('rect', { x: winX, y: winY, width: winW, height: winH, rx: 3, fill: '#60a5fa', 'fill-opacity': 0.35, stroke: '#93c5fd', 'stroke-width': 2 }));
        if (st.solidify) {
            const frameStroke = Math.max(1.5, Math.min(6, st.solidifyThick * 180));
            svg.appendChild(el('rect', { x: winX + 3, y: winY + 3, width: winW - 6, height: winH - 6, rx: 2, fill: 'none', stroke: '#e5e7eb', 'stroke-width': frameStroke }));
        }
    } else {
        svg.appendChild(el('rect', { x: winX, y: winY, width: winW, height: winH, rx: 3, fill: '#525d73', stroke: '#9ca3af', 'stroke-dasharray': '4 3', 'stroke-width': 1.5 }));
        const lbl = el('text', { x: winX + winW / 2, y: winY + winH / 2 + 4, 'text-anchor': 'middle', fill: '#fca5a5', 'font-size': 9.5 });
        lbl.textContent = 'Нет проёма';
        svg.appendChild(lbl);
    }

    const rodY = winY - 10;
    svg.appendChild(el('line', { x1: winX - 10, y1: rodY, x2: winX + winW + 10, y2: rodY, stroke: '#e5e7eb', 'stroke-width': 2.5 }));
    svg.appendChild(el('rect', { x: winX - 6, y: winY - 14, width: 5, height: 8, fill: '#f97316' }));
    if (st.mirror && st.mirrorAxis === 'X') {
        svg.appendChild(el('rect', { x: winX + winW + 1, y: winY - 14, width: 5, height: 8, fill: '#fb923c' }));
    }

    const shelfX = 212;
    const shelfY = 82;
    svg.appendChild(el('rect', { x: shelfX, y: shelfY, width: 92, height: 6, rx: 1, fill: '#d1d5db' }));

    const booksShown = st.array ? st.arrayCount : 1;
    const palette = ['#f97316', '#38bdf8', '#a78bfa', '#34d399', '#fbbf24', '#f472b6', '#60a5fa'];
    for (let i = 0; i < booksShown; i++) {
        const shiftX = st.booksSplit === 'loose' && i % 2 === 1 ? 1.5 : 0;
        const bx = shelfX + 6 + i * 10 + shiftX;
        const by = shelfY - 16;
        svg.appendChild(el('rect', {
            x: bx,
            y: by,
            width: 7,
            height: 16,
            rx: 1,
            fill: palette[i % palette.length],
            stroke: st.booksSplit === 'loose' ? '#fef08a' : 'none',
            'stroke-width': st.booksSplit === 'loose' ? 0.8 : 0
        }));
    }

    svg.appendChild(el('rect', { x: 185, y: 162, width: 105, height: 22, rx: 3, fill: '#6b7280' }));
    svg.appendChild(el('rect', {
        x: 190,
        y: 152,
        width: 95,
        height: 14,
        rx: st.subsurf ? 7 : 1,
        fill: st.subsurf ? '#f97316' : '#9ca3af',
        'fill-opacity': st.subsurf ? 0.85 : 0.7
    }));
}

function checkBlenderMods() {
    const st = getBlenderModState();
    const feedback = document.getElementById('blender-mods-feedback');
    if (!feedback) return;

    const issues = [];
    if (!st.boolean || st.booleanOp !== 'difference') {
        issues.push('Для оконного проёма включите «Логический» модификатор с операцией «Разница».');
    }
    if (!st.solidify || Math.abs(st.solidifyThick - 0.01) > 0.001) {
        issues.push('Для стекла включите «Объёмность» и задайте толщину 0.01 м.');
    }
    if (!st.array || st.arrayCount !== 7 || st.booksSplit !== 'loose') {
        issues.push('Для книг на полке включите «Массив» на 7 копий и выберите разделение P -> По несвязанным с пересчётом центра масс.');
    }
    if (!st.subsurf) {
        issues.push('Добавьте «Подразделение поверхности» для сглаживания матраса и подушки.');
    }
    if (!st.mirror || st.mirrorAxis !== 'X') {
        issues.push('Включите «Симметрию» по оси X для парного крепления карниза.');
    }

    if (issues.length === 0) {
        blenderPracticeState.modsDone = true;
        feedback.className = 'practice-feedback success';
        feedback.textContent = 'Сборка комнаты выполнена верно: проём вырезан, толщина стекла 0.01 м, 7 книг разделены на отдельные объекты, матрас сглажен, а крепления карниза отзеркалены по оси X.';
    } else {
        blenderPracticeState.modsDone = false;
        feedback.className = 'practice-feedback error';
        feedback.textContent = issues[0];
    }
}

function resetBlenderMods() {
    ['mod-boolean', 'mod-solidify', 'mod-array', 'mod-subsurf', 'mod-mirror'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.checked = false;
    });
    const op = document.getElementById('param-boolean-op');
    const thick = document.getElementById('param-solidify-thick');
    const count = document.getElementById('param-array-count');
    const split = document.getElementById('param-books-split');
    const axis = document.getElementById('param-mirror-axis');
    if (op) op.value = 'intersect';
    if (thick) thick.value = '0.05';
    if (count) count.value = '4';
    if (split) split.value = 'single';
    if (axis) axis.value = 'X';

    blenderPracticeState.modsDone = false;
    const feedback = document.getElementById('blender-mods-feedback');
    if (feedback) {
        feedback.className = 'practice-feedback';
        feedback.textContent = '';
    }
    renderBlenderRoomSvg();
}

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

    const modInputs = document.querySelectorAll('#task-blender-modifiers input, #task-blender-modifiers select');
    modInputs.forEach(input => {
        input.addEventListener('input', renderBlenderRoomSvg);
        input.addEventListener('change', renderBlenderRoomSvg);
    });

    document.getElementById('btn-check-blender-mods')?.addEventListener('click', checkBlenderMods);
    document.getElementById('btn-reset-blender-mods')?.addEventListener('click', resetBlenderMods);

    renderBlenderRoomSvg();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>