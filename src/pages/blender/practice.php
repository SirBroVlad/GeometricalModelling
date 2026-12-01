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
                <p>Соберите рабочий набор модификаторов и подготовительных операций для сцены комнаты: вырежьте оконный проём через «Логический» («Разница»), задайте стеклу толщину 0.01 м («Объёмность»), размножьте 7 книг через «Массив» с применением и разделением в Edit Mode (P -> По несвязанным + центр масс), сгладьте матрас и подушку («Подразделение поверхности»), отзеркальте крепление карниза по оси X («Симметрия») и включите привязку к граням/вершинам, чтобы мебель не висела в воздухе.</p>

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
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-triangulate">
                                        <span><strong>Триангуляция</strong> — разбить полигоны комнаты на треугольники (лишнее)</span>
                                    </label>
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-decimate">
                                        <span><strong>Упрощение (Decimate)</strong> — грубо урезать сетку мебели (лишнее)</span>
                                    </label>
                                    <label class="blender-check-item">
                                        <input type="checkbox" id="mod-remesh">
                                        <span><strong>Remesh</strong> — перестроить сетку стены в жёсткий воксельный блок (лишнее)</span>
                                    </label>
                                </div>
                            </div>

                            <div class="blender-sim-block">
                                <h3>Параметры операций и привязки</h3>
                                <div class="blender-param-row">
                                    <label for="param-boolean-op">Операция «Логический»:</label>
                                    <select id="param-boolean-op">
                                        <option value="intersect">Пересечение (съест стену)</option>
                                        <option value="union">Объединение (не вырежет проём)</option>
                                        <option value="difference">Разница</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-solidify-thick">Толщина стекла (м):</label>
                                    <input type="number" id="param-solidify-thick" min="0.005" max="0.2" step="0.005" value="0.05">
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-array-count">Книг в массиве (шт):</label>
                                    <input type="number" id="param-array-count" min="1" max="12" step="1" value="4">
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
                                <div class="blender-param-row">
                                    <label for="param-apply-mode">Порядок применения перед правкой меша:</label>
                                    <select id="param-apply-mode">
                                        <option value="skip_apply">Не применять перед P / правкой (ошибка)</option>
                                        <option value="apply_clean">Применить нужные модификаторы</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-snap-mode">Привязка мебели к полу и стенам (Shift+Tab):</label>
                                    <select id="param-snap-mode">
                                        <option value="off">Выключена (объекты проваливаются/висят)</option>
                                        <option value="increment">Только по шагу сетки (неточно по высоте)</option>
                                        <option value="face_vertex">К грани / вершине с выравниванием</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="param-subsurf-order">Порядок в стеке для матраса:</label>
                                    <select id="param-subsurf-order">
                                        <option value="after_tri">После триангуляции (заломы на углах)</option>
                                        <option value="clean_stack">Чистый стек с фаской/подразделением</option>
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
                <p>Настройте покрывало над кроватью (свойство «Ткань», столкновение у матраса/подушки/кровати и «Объёмность» для толщины) и чашу с конфетами («Твёрдое тело»: чаша — «Пассивный», конфеты — «Активный», форма столкновения — «Меш», отступ чувствительности — 0.01, затем фиксация трансформации и объединение).</p>

                <div id="blender-physics-mount" class="practice-mount-box">
                    <div class="blender-sim-grid">
                        <div class="blender-sim-controls">
                            <div class="blender-sim-block">
                                <h3>Покрывало на кровати (Ткань)</h3>
                                <div class="blender-param-row">
                                    <label for="phys-blanket-mode">Физика покрывала:</label>
                                    <select id="phys-blanket-mode">
                                        <option value="none">Не задана</option>
                                        <option value="soft">Мягкое тело без столкновений</option>
                                        <option value="cloth">Ткань + Столкновение кровати</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="phys-blanket-thick">Придать толщину (модификатор):</label>
                                    <select id="phys-blanket-thick">
                                        <option value="off">Без толщины (плоскость)</option>
                                        <option value="solidify">Объёмность (Solidify)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="blender-sim-block">
                                <h3>Чаша и конфеты (Твёрдое тело)</h3>
                                <div class="blender-param-row">
                                    <label for="phys-bowl-type">Тип чаши:</label>
                                    <select id="phys-bowl-type">
                                        <option value="active">Активный</option>
                                        <option value="passive">Пассивный</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="phys-candy-type">Тип конфет:</label>
                                    <select id="phys-candy-type">
                                        <option value="passive">Пассивный</option>
                                        <option value="active">Активный</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="phys-collision-shape">Форма столкновения:</label>
                                    <select id="phys-collision-shape">
                                        <option value="convex_hull">Выпуклая оболочка</option>
                                        <option value="sphere">Сфера</option>
                                        <option value="mesh">Меш</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="phys-margin">Чувствительность конфет (м):</label>
                                    <input type="number" id="phys-margin" min="0" max="0.1" step="0.01" value="0">
                                </div>
                                <div class="blender-param-row">
                                    <label for="phys-finalize">Фиксация симуляции:</label>
                                    <select id="phys-finalize">
                                        <option value="none">Не зафиксировано</option>
                                        <option value="apply_join">Применить трансформацию + Ctrl+J</option>
                                    </select>
                                </div>
                            </div>

                            <div class="blender-sim-actions">
                                <button type="button" class="btn btn-secondary" id="btn-step-blender-sim">Шаг симуляции (+10 кадров)</button>
                                <button type="button" class="btn btn-primary" id="btn-check-blender-physics">Проверить физику</button>
                                <button type="button" class="btn btn-secondary" id="btn-reset-blender-physics">Сбросить</button>
                            </div>
                        </div>

                        <div class="blender-sim-preview">
                            <h3>Предпросмотр симуляции (Кадр <span id="blender-sim-frame">0</span>)</h3>
                            <div class="blender-svg-wrapper">
                                <svg id="blender-physics-svg" viewBox="0 0 360 240" width="100%" height="240" aria-label="Симуляция ткани и твёрдых тел"></svg>
                            </div>
                            <div id="blender-physics-feedback" class="practice-feedback" role="status" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="practice-task-card" id="task-blender-materials">
                <div class="practice-task-header">
                    <span class="practice-step-badge">Задание 3</span>
                    <h2>Узлы материалов, UV и прозрачность</h2>
                </div>
                <p>Настройте материал для обоев, пола и стекла в комнате: подключите «Текстурные координаты» (UV) к «Изображение-текстура», передайте цвет в «Принципиальный BSDF» -> «Вывод материала» и выберите режим прозрачности в Eevee. Избегайте смешивания несовместимых типов сокетов (вектор/шейдер/цвет), кривых UV и отключения отображения текстуры.</p>

                <div id="blender-materials-mount" class="practice-mount-box">
                    <div class="blender-sim-grid">
                        <div class="blender-sim-controls">
                            <div class="blender-sim-block">
                                <h3>Связи узлов (Shading)</h3>
                                <div class="blender-param-row">
                                    <label for="mat-coord-link">Координаты -> Текстура:</label>
                                    <select id="mat-coord-link">
                                        <option value="broken_shader">Шейдер BSDF -> Вектор (несовместимый тип)</option>
                                        <option value="generated_only">Сгенерировать (без развёртки)</option>
                                        <option value="uv_vector">Текстурные координаты (UV) -> Вектор</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="mat-bsdf-link">Текстура -> Шейдер:</label>
                                    <select id="mat-bsdf-link">
                                        <option value="uv_to_color">Вектор (синий) -> Основной цвет (жёлтый, ошибка)</option>
                                        <option value="color_to_base">Цвет (жёлтый) -> Основной цвет BSDF</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="mat-uv-seam">UV-развёртка и швы (U / Ctrl+E):</label>
                                    <select id="mat-uv-seam">
                                        <option value="overlap">Наложение UV и растянутые полигоны</option>
                                        <option value="seams_unwrapped">Швы «Пометить шов» + Развернуть</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="mat-eevee-alpha">Прозрачность стекла в Eevee:</label>
                                    <select id="mat-eevee-alpha">
                                        <option value="opaque">Непрозрачно (оконный вид закрыт)</option>
                                        <option value="alpha_blend">Альфа-смешивание / Альфа-хеш</option>
                                    </select>
                                </div>
                                <div class="blender-param-row">
                                    <label for="mat-extra-noise">Лишний узел шума поверх развёртки:</label>
                                    <select id="mat-extra-noise">
                                        <option value="noise_mess">Забить шум в шероховатость и нормали (лишнее)</option>
                                        <option value="clean_nodes">Оставить чистую цепочку без лишних узлов</option>
                                    </select>
                                </div>
                            </div>

                            <div class="blender-sim-actions">
                                <button type="button" class="btn btn-primary" id="btn-check-blender-materials">Проверить материал и UV</button>
                                <button type="button" class="btn btn-secondary" id="btn-reset-blender-materials">Сбросить</button>
                            </div>
                        </div>

                        <div class="blender-sim-preview">
                            <h3>Диаграмма узлов и UV</h3>
                            <div class="blender-svg-wrapper">
                                <svg id="blender-materials-svg" viewBox="0 0 360 220" width="100%" height="220" aria-label="Схема нодов материала">
                                    <rect x="0" y="0" width="360" height="220" rx="8" fill="#1e222a" />
                                    <rect x="18" y="54" width="94" height="58" rx="5" fill="#7f1d1d" stroke="#f87171" />
                                    <text x="65" y="80" text-anchor="middle" fill="#fecaca" font-size="10">Coords / UV</text>
                                    <text x="65" y="96" text-anchor="middle" fill="#fca5a5" font-size="9">проверка связи</text>

                                    <rect x="134" y="54" width="96" height="58" rx="5" fill="#78350f" stroke="#fbbf24" />
                                    <text x="182" y="80" text-anchor="middle" fill="#fef3c7" font-size="10">Image Texture</text>
                                    <text x="182" y="96" text-anchor="middle" fill="#fde68a" font-size="9">Цвет / Альфа</text>

                                    <rect x="252" y="54" width="90" height="58" rx="5" fill="#14532d" stroke="#4ade80" />
                                    <text x="297" y="80" text-anchor="middle" fill="#dcfce7" font-size="10">Principled BSDF</text>
                                    <text x="297" y="96" text-anchor="middle" fill="#bbf7d0" font-size="9">-> Вывод</text>

                                    <line x1="112" y1="83" x2="134" y2="83" stroke="#f87171" stroke-width="2" stroke-dasharray="4 2" />
                                    <line x1="230" y1="83" x2="252" y2="83" stroke="#fbbf24" stroke-width="2" />
                                    <text x="180" y="156" text-anchor="middle" fill="#9ca3af" font-size="10.5">Логику и SVG-схему 3 задания подключим в следующем коммите</text>
                                </svg>
                            </div>
                            <div id="blender-materials-feedback" class="practice-feedback" role="status" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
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
                <p>Этапы практики пройдены, прогресс сохранён.</p>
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
    lightingDone: false,
    simFrame: 0
};

function syncBlenderPracticeProgress() {
    localStorage.setItem('blender_practice_steps', JSON.stringify({
        modsDone: blenderPracticeState.modsDone,
        physicsDone: blenderPracticeState.physicsDone,
        materialsDone: blenderPracticeState.materialsDone,
        lightingDone: blenderPracticeState.lightingDone
    }));

    const allCompleted = blenderPracticeState.modsDone && blenderPracticeState.physicsDone;
    const banner = document.getElementById('blender-practice-completion');

    if (allCompleted) {
        localStorage.setItem('blender_practice_completed', 'true');
        if (banner) banner.style.display = 'block';
    } else {
        localStorage.removeItem('blender_practice_completed');
        if (banner) banner.style.display = 'none';
    }

    if (typeof updateSidebarProgress === 'function') {
        updateSidebarProgress();
    }
}

function restoreBlenderPracticeProgress() {
    try {
        const saved = JSON.parse(localStorage.getItem('blender_practice_steps') || '{}');
        blenderPracticeState.modsDone = Boolean(saved.modsDone);
        blenderPracticeState.physicsDone = Boolean(saved.physicsDone);
        blenderPracticeState.materialsDone = Boolean(saved.materialsDone);
        blenderPracticeState.lightingDone = Boolean(saved.lightingDone);
    } catch (e) {
        blenderPracticeState.modsDone = false;
        blenderPracticeState.physicsDone = false;
        blenderPracticeState.materialsDone = false;
        blenderPracticeState.lightingDone = false;
    }

    const banner = document.getElementById('blender-practice-completion');
    if (banner && localStorage.getItem('blender_practice_completed') === 'true') {
        banner.style.display = 'block';
    }
}

function resetBlenderPractice() {
    blenderPracticeState.modsDone = false;
    blenderPracticeState.physicsDone = false;
    blenderPracticeState.materialsDone = false;
    blenderPracticeState.lightingDone = false;
    localStorage.removeItem('blender_practice_steps');
    localStorage.removeItem('blender_practice_completed');
    resetBlenderMods();
    resetBlenderPhysics();
    syncBlenderPracticeProgress();
}

function getBlenderModState() {
    return {
        boolean: Boolean(document.getElementById('mod-boolean')?.checked),
        solidify: Boolean(document.getElementById('mod-solidify')?.checked),
        array: Boolean(document.getElementById('mod-array')?.checked),
        subsurf: Boolean(document.getElementById('mod-subsurf')?.checked),
        mirror: Boolean(document.getElementById('mod-mirror')?.checked),
        triangulate: Boolean(document.getElementById('mod-triangulate')?.checked),
        decimate: Boolean(document.getElementById('mod-decimate')?.checked),
        remesh: Boolean(document.getElementById('mod-remesh')?.checked),
        booleanOp: document.getElementById('param-boolean-op')?.value || 'intersect',
        solidifyThick: parseFloat(document.getElementById('param-solidify-thick')?.value || '0.05'),
        arrayCount: Math.max(1, Math.min(12, parseInt(document.getElementById('param-array-count')?.value || '1', 10))),
        booksSplit: document.getElementById('param-books-split')?.value || 'single',
        mirrorAxis: document.getElementById('param-mirror-axis')?.value || 'X',
        applyMode: document.getElementById('param-apply-mode')?.value || 'skip_apply',
        snapMode: document.getElementById('param-snap-mode')?.value || 'off',
        subsurfOrder: document.getElementById('param-subsurf-order')?.value || 'after_tri'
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
    svg.appendChild(el('polygon', { points: '30,190 30,65 190,20 190,130', fill: st.remesh ? '#7f1d1d' : '#3d4454', stroke: st.remesh ? '#f87171' : '#525d73', 'stroke-width': 1.5 }));
    svg.appendChild(el('polygon', { points: '190,130 190,20 330,65 330,190', fill: '#475063', stroke: '#5c677d', 'stroke-width': 1.5 }));

    if (st.remesh) {
        for (let gx = 42; gx < 180; gx += 16) {
            svg.appendChild(el('line', { x1: gx, y1: 35, x2: gx, y2: 180, stroke: '#fca5a5', 'stroke-opacity': 0.35, 'stroke-width': 1 }));
        }
        for (let gy = 45; gy < 175; gy += 16) {
            svg.appendChild(el('line', { x1: 32, y1: gy, x2: 188, y2: gy, stroke: '#fca5a5', 'stroke-opacity': 0.35, 'stroke-width': 1 }));
        }
    }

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
        lbl.textContent = st.booleanOp === 'intersect' ? 'Стена срезана' : 'Нет проёма';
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

    // Привязка кровати к полу (если выключена — кровать висит выше уровня пола)
    const bedOffsetY = st.snapMode === 'face_vertex' ? 0 : (st.snapMode === 'increment' ? -6 : -14);
    svg.appendChild(el('rect', { x: 185, y: 162 + bedOffsetY, width: 105, height: 22, rx: st.decimate ? 0 : 3, fill: '#6b7280' }));
    svg.appendChild(el('rect', {
        x: 190,
        y: 152 + bedOffsetY,
        width: 95,
        height: 14,
        rx: st.subsurf && !st.decimate && st.subsurfOrder === 'clean_stack' ? 7 : 1,
        fill: st.decimate ? '#ef4444' : (st.subsurf ? '#f97316' : '#9ca3af'),
        'fill-opacity': st.subsurf ? 0.85 : 0.7
    }));

    if (st.triangulate) {
        svg.appendChild(el('line', { x1: 185, y1: 152 + bedOffsetY, x2: 290, y2: 184 + bedOffsetY, stroke: '#fca5a5', 'stroke-width': 1, 'stroke-dasharray': '2 2' }));
        svg.appendChild(el('line', { x1: 290, y1: 152 + bedOffsetY, x2: 185, y2: 184 + bedOffsetY, stroke: '#fca5a5', 'stroke-width': 1, 'stroke-dasharray': '2 2' }));
    }
}

function checkBlenderMods() {
    const st = getBlenderModState();
    const feedback = document.getElementById('blender-mods-feedback');
    if (!feedback) return;

    const issues = [];
    if (st.triangulate || st.decimate || st.remesh) {
        issues.push('Уберите лишние модификаторы (Триангуляция, Упрощение, Remesh) — они искажают сетку комнаты и мебели.');
    }
    if (!st.boolean || st.booleanOp !== 'difference') {
        issues.push('Для оконного проёма включите «Логический» модификатор с операцией «Разница».');
    }
    if (!st.solidify || Math.abs(st.solidifyThick - 0.01) > 0.001) {
        issues.push('Для стекла включите «Объёмность» и задайте толщину 0.01 м.');
    }
    if (!st.array || st.arrayCount !== 7 || st.booksSplit !== 'loose') {
        issues.push('Для книг на полке включите «Массив» на 7 копий и выберите разделение P -> По несвязанным с пересчётом центра масс.');
    }
    if (st.applyMode !== 'apply_clean') {
        issues.push('Не забудьте применить модификаторы перед отделением мешей и дальнейшей правкой.');
    }
    if (!st.subsurf || st.subsurfOrder !== 'clean_stack') {
        issues.push('Добавьте «Подразделение поверхности» в чистый стек (без предшествующей триангуляции) для сглаживания матраса.');
    }
    if (!st.mirror || st.mirrorAxis !== 'X') {
        issues.push('Включите «Симметрию» по оси X для парного крепления карниза.');
    }
    if (st.snapMode !== 'face_vertex') {
        issues.push('Включите привязку к грани/вершине с выравниванием, чтобы мебель точно встала на пол и к стене.');
    }

    if (issues.length === 0) {
        blenderPracticeState.modsDone = true;
        feedback.className = 'practice-feedback success';
        feedback.textContent = 'Сборка комнаты выполнена верно: без лишних модификаторов, проём вырезан («Разница»), толщина стекла 0.01 м, 7 книг разделены на отдельные меши, привязка мебели и стек настроены чисто.';
    } else {
        blenderPracticeState.modsDone = false;
        feedback.className = 'practice-feedback error';
        feedback.textContent = issues[0];
    }
    syncBlenderPracticeProgress();
}

function resetBlenderMods() {
    ['mod-boolean', 'mod-solidify', 'mod-array', 'mod-subsurf', 'mod-mirror', 'mod-triangulate', 'mod-decimate', 'mod-remesh'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.checked = false;
    });
    const op = document.getElementById('param-boolean-op');
    const thick = document.getElementById('param-solidify-thick');
    const count = document.getElementById('param-array-count');
    const split = document.getElementById('param-books-split');
    const axis = document.getElementById('param-mirror-axis');
    const applyMode = document.getElementById('param-apply-mode');
    const snapMode = document.getElementById('param-snap-mode');
    const subsurfOrder = document.getElementById('param-subsurf-order');
    if (op) op.value = 'intersect';
    if (thick) thick.value = '0.05';
    if (count) count.value = '4';
    if (split) split.value = 'single';
    if (axis) axis.value = 'X';
    if (applyMode) applyMode.value = 'skip_apply';
    if (snapMode) snapMode.value = 'off';
    if (subsurfOrder) subsurfOrder.value = 'after_tri';

    blenderPracticeState.modsDone = false;
    const feedback = document.getElementById('blender-mods-feedback');
    if (feedback) {
        feedback.className = 'practice-feedback';
        feedback.textContent = '';
    }
    renderBlenderRoomSvg();
    syncBlenderPracticeProgress();
}

function renderBlenderPhysicsSvg() {
    const svg = document.getElementById('blender-physics-svg');
    const frameLabel = document.getElementById('blender-sim-frame');
    if (!svg) return;
    if (frameLabel) frameLabel.textContent = String(blenderPracticeState.simFrame);

    const ns = 'http://www.w3.org/2000/svg';
    function el(tag, attrs = {}) {
        const node = document.createElementNS(ns, tag);
        Object.entries(attrs).forEach(([k, v]) => node.setAttribute(k, String(v)));
        return node;
    }

    const blanketMode = document.getElementById('phys-blanket-mode')?.value || 'none';
    const blanketThick = document.getElementById('phys-blanket-thick')?.value || 'off';
    const bowlType = document.getElementById('phys-bowl-type')?.value || 'active';
    const candyType = document.getElementById('phys-candy-type')?.value || 'passive';
    const shape = document.getElementById('phys-collision-shape')?.value || 'convex_hull';

    const progress = Math.min(1, blenderPracticeState.simFrame / 30);

    svg.innerHTML = '';
    svg.appendChild(el('rect', { x: 0, y: 0, width: 360, height: 240, rx: 8, fill: '#1e222a' }));

    svg.appendChild(el('rect', { x: 24, y: 155, width: 132, height: 34, rx: 4, fill: '#4b5563' }));
    svg.appendChild(el('rect', { x: 30, y: 138, width: 120, height: 18, rx: 6, fill: '#9ca3af' }));

    const blanketY = blanketMode === 'cloth'
        ? 92 + progress * 42
        : 92 + progress * 66;
    const drape = blanketMode === 'cloth' ? 10 * progress : 0;
    const strokeW = blanketThick === 'solidify' ? 4 : 2;
    const dBlanket = `M 24 ${blanketY} Q 90 ${blanketY - 6 + drape * 0.4} 156 ${blanketY} L 156 ${blanketY + drape} M 24 ${blanketY} L 24 ${blanketY + drape}`;

    svg.appendChild(el('path', {
        d: dBlanket,
        fill: 'none',
        stroke: blanketMode === 'cloth' ? '#f97316' : '#94a3b8',
        'stroke-width': strokeW,
        'stroke-linecap': 'round'
    }));

    const bowlY = bowlType === 'active' ? 148 + progress * 22 : 148;
    svg.appendChild(el('path', {
        d: `M 205 ${bowlY} L 222 ${bowlY + 34} L 298 ${bowlY + 34} L 315 ${bowlY} Z`,
        fill: '#374151',
        stroke: bowlType === 'passive' ? '#38bdf8' : '#f87171',
        'stroke-width': 2
    }));

    const candyDrop = candyType === 'active' ? progress * 34 : 0;
    const candyY = shape === 'mesh' ? Math.min(166, 128 + candyDrop) : Math.min(156, 128 + candyDrop);

    [240, 260, 280].forEach((cx, idx) => {
        svg.appendChild(el('circle', {
            cx: cx,
            cy: candyY - (idx % 2) * 5,
            r: 7,
            fill: ['#f97316', '#fbbf24', '#34d399'][idx]
        }));
    });
}

function checkBlenderPhysics() {
    const feedback = document.getElementById('blender-physics-feedback');
    if (!feedback) return;

    const blanketMode = document.getElementById('phys-blanket-mode')?.value || 'none';
    const blanketThick = document.getElementById('phys-blanket-thick')?.value || 'off';
    const bowlType = document.getElementById('phys-bowl-type')?.value || 'active';
    const candyType = document.getElementById('phys-candy-type')?.value || 'passive';
    const shape = document.getElementById('phys-collision-shape')?.value || 'convex_hull';
    const margin = parseFloat(document.getElementById('phys-margin')?.value || '0');
    const finalize = document.getElementById('phys-finalize')?.value || 'none';

    const issues = [];
    if (blanketMode !== 'cloth') {
        issues.push('Для покрывала выберите «Ткань + Столкновение кровати», чтобы оно легло по форме матраса и подушки.');
    }
    if (blanketThick !== 'solidify') {
        issues.push('Добавьте модификатор «Объёмность» на покрывало, чтобы задать ткани толщину.');
    }
    if (bowlType !== 'passive' || candyType !== 'active') {
        issues.push('Для твёрдых тел чаша должна быть «Пассивный», а конфеты — «Активный».');
    }
    if (shape !== 'mesh') {
        issues.push('Переключите форму столкновения на «Меш», чтобы конфеты проваливались внутрь чаши, а не застревали на выпуклой оболочке.');
    }
    if (Math.abs(margin - 0.01) > 0.001) {
        issues.push('Задайте отступ чувствительности конфет равный 0.01 м.');
    }
    if (finalize !== 'apply_join') {
        issues.push('Зафиксируйте результат: примените трансформацию твёрдых тел и объедините объекты.');
    }

    if (issues.length === 0) {
        blenderPracticeState.physicsDone = true;
        feedback.className = 'practice-feedback success';
        feedback.textContent = 'Физика настроена верно: покрывало облегает кровать с толщиной, конфеты легли внутрь чаши с формой «Меш» и отступом 0.01, трансформации применены.';
    } else {
        blenderPracticeState.physicsDone = false;
        feedback.className = 'practice-feedback error';
        feedback.textContent = issues[0];
    }
    syncBlenderPracticeProgress();
}

function resetBlenderPhysics() {
    const bMode = document.getElementById('phys-blanket-mode');
    const bThick = document.getElementById('phys-blanket-thick');
    const bowl = document.getElementById('phys-bowl-type');
    const candy = document.getElementById('phys-candy-type');
    const shape = document.getElementById('phys-collision-shape');
    const margin = document.getElementById('phys-margin');
    const finalize = document.getElementById('phys-finalize');

    if (bMode) bMode.value = 'none';
    if (bThick) bThick.value = 'off';
    if (bowl) bowl.value = 'active';
    if (candy) candy.value = 'passive';
    if (shape) shape.value = 'convex_hull';
    if (margin) margin.value = '0';
    if (finalize) finalize.value = 'none';

    blenderPracticeState.simFrame = 0;
    blenderPracticeState.physicsDone = false;
    const feedback = document.getElementById('blender-physics-feedback');
    if (feedback) {
        feedback.className = 'practice-feedback';
        feedback.textContent = '';
    }
    renderBlenderPhysicsSvg();
    syncBlenderPracticeProgress();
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

    restoreBlenderPracticeProgress();

    const modInputs = document.querySelectorAll('#task-blender-modifiers input, #task-blender-modifiers select');
    modInputs.forEach(input => {
        input.addEventListener('input', renderBlenderRoomSvg);
        input.addEventListener('change', renderBlenderRoomSvg);
    });

    document.getElementById('btn-check-blender-mods')?.addEventListener('click', checkBlenderMods);
    document.getElementById('btn-reset-blender-mods')?.addEventListener('click', resetBlenderMods);

    const physInputs = document.querySelectorAll('#task-blender-physics input, #task-blender-physics select');
    physInputs.forEach(input => {
        input.addEventListener('input', renderBlenderPhysicsSvg);
        input.addEventListener('change', renderBlenderPhysicsSvg);
    });

    document.getElementById('btn-step-blender-sim')?.addEventListener('click', function() {
        blenderPracticeState.simFrame = Math.min(30, blenderPracticeState.simFrame + 10);
        renderBlenderPhysicsSvg();
    });
    document.getElementById('btn-check-blender-physics')?.addEventListener('click', checkBlenderPhysics);
    document.getElementById('btn-reset-blender-physics')?.addEventListener('click', resetBlenderPhysics);

    renderBlenderRoomSvg();
    renderBlenderPhysicsSvg();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>