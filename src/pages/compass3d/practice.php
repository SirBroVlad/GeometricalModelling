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
                <p>Соберите дерево построения фланца в правильном инженерном порядке (от эскиза и выдавливания к вырезам/массиву и финальному скруглению кромок) и задайте рабочие параметры: толщина фланца 16 мм, центральное отверстие Ø36 мм, 4 крепёжных отверстия по окружности, скругление кромок R3 мм.</p>

                <div id="tree-builder-mount" class="practice-mount-box">
                    <div class="cad-sim-grid">
                        <div class="cad-sim-controls">
                            <div class="cad-sim-block">
                                <h3>Доступные операции</h3>
                                <div class="cad-ops-list" id="cad-available-ops">
                                    <button type="button" class="cad-op-btn" data-op="sketch_base">Эскиз фланца</button>
                                    <button type="button" class="cad-op-btn" data-op="extrude_body">Выдавливание тела</button>
                                    <button type="button" class="cad-op-btn" data-op="center_hole">Центральное отверстие</button>
                                    <button type="button" class="cad-op-btn" data-op="bolt_pattern">Массив крепёжных отверстий</button>
                                    <button type="button" class="cad-op-btn" data-op="edge_fillet">Скругление кромок</button>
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
                                    <input type="number" id="param-extrude-depth" min="4" max="50" step="1" value="10">
                                </div>
                                <div class="cad-param-row">
                                    <label for="param-center-hole">Диаметр центрального отверстия, мм:</label>
                                    <input type="number" id="param-center-hole" min="10" max="80" step="1" value="24">
                                </div>
                                <div class="cad-param-row">
                                    <label for="param-bolt-count">Количество отверстий по окружности:</label>
                                    <select id="param-bolt-count">
                                        <option value="3">3 отверстия</option>
                                        <option value="4">4 отверстия</option>
                                        <option value="6">6 отверстий</option>
                                    </select>
                                </div>
                                <div class="cad-param-row">
                                    <label for="param-fillet-radius">Радиус скругления кромок, мм:</label>
                                    <input type="number" id="param-fillet-radius" min="0" max="10" step="0.5" value="1.5">
                                </div>
                            </div>

                            <div class="cad-sim-actions">
                                <button type="button" class="btn btn-primary" id="btn-check-tree">Проверить построение</button>
                                <button type="button" class="btn btn-secondary" id="btn-undo-op">Шаг назад</button>
                                <button type="button" class="btn btn-secondary" id="btn-reset-tree">Сбросить дерево</button>
                            </div>
                        </div>

                        <div class="cad-sim-preview">
                            <h3>Схема детали</h3>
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
                <p>Подберите подходящие зависимости и задайте размеры эскиза: длина основания 100 мм, ширина паза 18 мм, диаметр отверстия 24 мм – так, чтобы убрать лишние степени свободы и перевести эскиз в определённое состояние.</p>

                <div id="sketch-constraints-mount" class="practice-mount-box">
                    <div class="cad-sim-grid">
                        <div class="cad-sim-controls">
                            <div class="cad-sim-block">
                                <h3>Геометрические зависимости</h3>
                                <div class="cad-constraints-list" id="sketch-constraints-list">
                                    <label class="cad-check-item">
                                        <input type="checkbox" id="constraint-horizontal">
                                        <span>Горизонтальность нижнего ребра базы</span>
                                    </label>
                                    <label class="cad-check-item">
                                        <input type="checkbox" id="constraint-parallel">
                                        <span>Параллельность стенок паза</span>
                                    </label>
                                    <label class="cad-check-item">
                                        <input type="checkbox" id="constraint-concentric">
                                        <span>Концентричность отверстия центру бобышки</span>
                                    </label>
                                </div>
                            </div>

                            <div class="cad-sim-block">
                                <h3>Размерные ограничения</h3>
                                <div class="cad-param-row">
                                    <label for="dim-base-length">Длина основания, мм:</label>
                                    <input type="number" id="dim-base-length" min="50" max="180" step="1" value="80">
                                </div>
                                <div class="cad-param-row">
                                    <label for="dim-slot-width">Ширина паза, мм:</label>
                                    <input type="number" id="dim-slot-width" min="6" max="50" step="1" value="12">
                                </div>
                                <div class="cad-param-row">
                                    <label for="dim-hole-diam">Диаметр отверстия, мм:</label>
                                    <input type="number" id="dim-hole-diam" min="8" max="60" step="1" value="16">
                                </div>
                            </div>

                            <div class="cad-sim-status">
                                <span>Степеней свободы:</span>
                                <strong id="sketch-dof-count">6</strong>
                                <span id="sketch-dof-label" class="cad-dof-badge loose">Неопределён</span>
                            </div>

                            <div class="cad-sim-actions">
                                <button type="button" class="btn btn-primary" id="btn-check-sketch">Проверить эскиз</button>
                                <button type="button" class="btn btn-secondary" id="btn-reset-sketch">Сбросить эскиз</button>
                            </div>
                        </div>

                        <div class="cad-sim-preview">
                            <h3>Предпросмотр эскиза</h3>
                            <div class="cad-svg-wrapper">
                                <svg id="sketch-preview-svg" viewBox="0 0 320 320" width="100%" height="300" aria-label="Предпросмотр эскиза">
                                    <rect x="55" y="110" width="210" height="110" rx="4" fill="#eff6ff" stroke="#3b82f6" stroke-width="2" stroke-dasharray="6 4" />
                                    <text x="160" y="168" text-anchor="middle" fill="#64748b" font-size="13">Настройте зависимости и размеры</text>
                                </svg>
                            </div>
                            <div id="sketch-constraints-feedback" class="practice-feedback" role="status" aria-live="polite"></div>
                        </div>
                    </div>
                </div>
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
const COMPASS_OP_META = {
    sketch_base: {
        title: 'Эскиз фланца',
        shortTitle: 'Эскиз фланца'
    },
    extrude_body: {
        title: 'Выдавливание тела',
        shortTitle: 'Выдавливание'
    },
    center_hole: {
        title: 'Центральное отверстие',
        shortTitle: 'Отверстие центр'
    },
    bolt_pattern: {
        title: 'Массив крепёжных отверстий',
        shortTitle: 'Массив отверстий'
    },
    edge_fillet: {
        title: 'Скругление кромок',
        shortTitle: 'Скругление R'
    }
};

const EXPECTED_TREE_ORDER = [
    'sketch_base',
    'extrude_body',
    'center_hole',
    'bolt_pattern',
    'edge_fillet'
];

let compassTreeOps = [];
let compassTask1Passed = false;
let compassTask2Passed = false;

function getCompassParams() {
    const depthRaw = parseFloat(document.getElementById('param-extrude-depth')?.value);
    const holeRaw = parseFloat(document.getElementById('param-center-hole')?.value);
    const boltRaw = parseInt(document.getElementById('param-bolt-count')?.value, 10);
    const filletRaw = parseFloat(document.getElementById('param-fillet-radius')?.value);

    return {
        depth: Number.isFinite(depthRaw) ? depthRaw : 10,
        centerHole: Number.isFinite(holeRaw) ? holeRaw : 24,
        boltCount: Number.isFinite(boltRaw) ? boltRaw : 3,
        filletRadius: Number.isFinite(filletRaw) ? filletRaw : 1.5
    };
}

function getSketchState() {
    const hVal = parseFloat(document.getElementById('dim-base-length')?.value);
    const sVal = parseFloat(document.getElementById('dim-slot-width')?.value);
    const dVal = parseFloat(document.getElementById('dim-hole-diam')?.value);

    return {
        horizontal: Boolean(document.getElementById('constraint-horizontal')?.checked),
        parallel: Boolean(document.getElementById('constraint-parallel')?.checked),
        concentric: Boolean(document.getElementById('constraint-concentric')?.checked),
        baseLength: Number.isFinite(hVal) ? hVal : 80,
        slotWidth: Number.isFinite(sVal) ? sVal : 12,
        holeDiam: Number.isFinite(dVal) ? dVal : 16
    };
}

function calculateSketchDof(st) {
    let dof = 6;
    if (st.horizontal) dof--;
    if (st.parallel) dof--;
    if (st.concentric) dof--;
    if (st.baseLength === 100) dof--;
    if (st.slotWidth === 18) dof--;
    if (st.holeDiam === 24) dof--;
    return Math.max(0, dof);
}

function updateSketchDofStatus() {
    const st = getSketchState();
    const dof = calculateSketchDof(st);
    const countEl = document.getElementById('sketch-dof-count');
    const labelEl = document.getElementById('sketch-dof-label');

    if (countEl) {
        countEl.textContent = String(dof);
    }

    if (labelEl) {
        if (dof === 0) {
            labelEl.textContent = 'Определён';
            labelEl.className = 'cad-dof-badge defined';
        } else if (dof <= 2) {
            labelEl.textContent = 'Частично задан';
            labelEl.className = 'cad-dof-badge partial';
        } else {
            labelEl.textContent = 'Неопределён';
            labelEl.className = 'cad-dof-badge loose';
        }
    }

    return dof;
}

function setTreeFeedback(message, type) {
    const box = document.getElementById('tree-builder-feedback');
    if (!box) return;
    box.textContent = message;
    box.className = 'practice-feedback show ' + type;
}

function clearTreeFeedback() {
    const box = document.getElementById('tree-builder-feedback');
    if (!box) return;
    box.textContent = '';
    box.className = 'practice-feedback';
}

function setSketchFeedback(message, type) {
    const box = document.getElementById('sketch-constraints-feedback');
    if (!box) return;
    box.textContent = message;
    box.className = 'practice-feedback show ' + type;
}

function clearSketchFeedback() {
    const box = document.getElementById('sketch-constraints-feedback');
    if (!box) return;
    box.textContent = '';
    box.className = 'practice-feedback';
}

function updateOpButtonsState() {
    document.querySelectorAll('#cad-available-ops .cad-op-btn').forEach(btn => {
        const op = btn.getAttribute('data-op');
        const used = compassTreeOps.includes(op);
        btn.disabled = used;
        btn.classList.toggle('used', used);
    });
}

function renderBuildTreeList() {
    const listEl = document.getElementById('cad-build-tree');
    if (!listEl) return;

    if (compassTreeOps.length === 0) {
        listEl.innerHTML = '<li class="cad-tree-empty">Операции пока не добавлены</li>';
        updateOpButtonsState();
        return;
    }

    listEl.innerHTML = compassTreeOps.map((opKey, idx) => {
        const meta = COMPASS_OP_META[opKey] || { title: opKey };
        return `<li class="cad-tree-item"><span class="cad-tree-num">${idx + 1}.</span> ${meta.title}</li>`;
    }).join('');

    updateOpButtonsState();
}

function renderFlangePreview() {
    const svg = document.getElementById('flange-preview-svg');
    if (!svg) return;

    const params = getCompassParams();
    const hasSketch = compassTreeOps.includes('sketch_base');
    const hasExtrude = compassTreeOps.includes('extrude_body');
    const hasCenterHole = compassTreeOps.includes('center_hole');
    const hasBoltPattern = compassTreeOps.includes('bolt_pattern');
    const hasFillet = compassTreeOps.includes('edge_fillet');

    if (!hasSketch && !hasExtrude && !hasCenterHole && !hasBoltPattern && !hasFillet) {
        svg.innerHTML = `
            <circle cx="160" cy="160" r="105" fill="none" stroke="#94a3b8" stroke-width="2" stroke-dasharray="6 4" />
            <text x="160" y="156" text-anchor="middle" fill="#64748b" font-size="13">Начните с операции «Эскиз фланца»</text>
            <text x="160" y="176" text-anchor="middle" fill="#94a3b8" font-size="11">Схема обновится автоматически</text>
        `;
        return;
    }

    const outerRadius = 104;
    const clampedHole = Math.max(8, Math.min(72, params.centerHole));
    const holeRadius = (clampedHole / 120) * outerRadius;
    const boltCircleRadius = (84 / 120) * outerRadius;
    const boltHoleRadius = 6.5;

    let parts = [];

    parts.push(`
        <line x1="28" y1="160" x2="292" y2="160" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="5 3" />
        <line x1="160" y1="28" x2="160" y2="292" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="5 3" />
    `);

    if (hasExtrude) {
        const depthShift = Math.max(3, Math.min(14, Math.round(params.depth * 0.45)));
        parts.push(`
            <circle cx="${160 + depthShift}" cy="${160 + depthShift}" r="${outerRadius}" fill="#cbd5e1" opacity="0.65" />
        `);
    }

    const fillColor = hasExtrude ? '#dbeafe' : 'rgba(219, 234, 254, 0.25)';
    const strokeColor = hasExtrude ? '#1d4ed8' : '#2563eb';
    const dashAttr = hasExtrude ? '' : 'stroke-dasharray="6 4"';
    parts.push(`
        <circle cx="160" cy="160" r="${outerRadius}" fill="${fillColor}" stroke="${strokeColor}" stroke-width="2.5" ${dashAttr} />
    `);

    if (hasFillet && params.filletRadius > 0) {
        const innerBevelR = Math.max(20, outerRadius - Math.min(14, params.filletRadius * 2.5));
        parts.push(`
            <circle cx="160" cy="160" r="${innerBevelR}" fill="none" stroke="#0284c7" stroke-width="1.4" stroke-dasharray="3 3" />
        `);
    }

    if (hasBoltPattern) {
        parts.push(`
            <circle cx="160" cy="160" r="${boltCircleRadius}" fill="none" stroke="#64748b" stroke-width="1" stroke-dasharray="4 3" />
        `);

        const count = Math.max(2, params.boltCount);
        for (let i = 0; i < count; i++) {
            const angle = (i * 2 * Math.PI) / count - Math.PI / 2;
            const bx = 160 + boltCircleRadius * Math.cos(angle);
            const by = 160 + boltCircleRadius * Math.sin(angle);
            parts.push(`
                <circle cx="${bx.toFixed(1)}" cy="${by.toFixed(1)}" r="${boltHoleRadius}" fill="#ffffff" stroke="#1e293b" stroke-width="2" />
            `);
        }
    }

    if (hasCenterHole) {
        parts.push(`
            <circle cx="160" cy="160" r="${holeRadius.toFixed(1)}" fill="#ffffff" stroke="#0f172a" stroke-width="2.2" />
        `);
    }

    parts.push(`
        <text x="160" y="306" text-anchor="middle" fill="#334155" font-size="11.5" font-weight="600">
            S = ${params.depth} мм | Ø отв. = ${params.centerHole} мм | Отв. = ${params.boltCount} шт | R = ${params.filletRadius} мм
        </text>
    `);

    svg.innerHTML = parts.join('');
}

function renderSketchPreview() {
    const svg = document.getElementById('sketch-preview-svg');
    if (!svg) return;

    const st = getSketchState();
    const clampedLen = Math.max(50, Math.min(180, st.baseLength));
    const clampedSlot = Math.max(6, Math.min(50, st.slotWidth));
    const clampedHole = Math.max(8, Math.min(60, st.holeDiam));

    const widthPx = 110 + ((clampedLen - 50) / 130) * 110;
    const baseHeightPx = 68;
    const startX = 160 - widthPx / 2;
    const baseBottomY = st.horizontal ? 215 : 223;
    const baseTopY = baseBottomY - baseHeightPx;

    const slotWpx = 14 + ((clampedSlot - 6) / 44) * 32;
    const slotHpx = 34;
    const slotSkew = st.parallel ? 0 : 7;
    const slotX = 160 - slotWpx / 2;
    const slotY = baseTopY + 12;

    const bossR = 34;
    const bossCy = baseTopY;
    const holeR = Math.max(5, Math.min(24, (clampedHole / 60) * 22));
    const holeCy = st.concentric ? bossCy : bossCy - 7;

    const baseStroke = st.horizontal && clampedLen === 100 ? '#15803d' : '#1d4ed8';
    const slotStroke = st.parallel && clampedSlot === 18 ? '#15803d' : '#0284c7';
    const holeStroke = st.concentric && clampedHole === 24 ? '#15803d' : '#0f172a';

    const slotPoints = st.parallel
        ? `${slotX.toFixed(1)},${slotY.toFixed(1)} ${(slotX + slotWpx).toFixed(1)},${slotY.toFixed(1)} ${(slotX + slotWpx).toFixed(1)},${(slotY + slotHpx).toFixed(1)} ${slotX.toFixed(1)},${(slotY + slotHpx).toFixed(1)}`
        : `${(slotX - slotSkew).toFixed(1)},${slotY.toFixed(1)} ${(slotX + slotWpx).toFixed(1)},${slotY.toFixed(1)} ${(slotX + slotWpx + slotSkew).toFixed(1)},${(slotY + slotHpx).toFixed(1)} ${slotX.toFixed(1)},${(slotY + slotHpx).toFixed(1)}`;

    svg.innerHTML = `
        <line x1="25" y1="${baseBottomY}" x2="295" y2="${baseBottomY}" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4 3" />
        <line x1="160" y1="36" x2="160" y2="255" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4 3" />

        <circle cx="160" cy="${bossCy.toFixed(1)}" r="${bossR}" fill="#dbeafe" stroke="${baseStroke}" stroke-width="2" ${st.horizontal ? '' : 'stroke-dasharray="5 3"'} />
        <rect x="${startX.toFixed(1)}" y="${baseTopY.toFixed(1)}" width="${widthPx.toFixed(1)}" height="${baseHeightPx}" rx="3" fill="#eff6ff" stroke="${baseStroke}" stroke-width="2.4" ${st.horizontal ? '' : 'stroke-dasharray="5 3"'} />

        <polygon points="${slotPoints}" fill="#ffffff" stroke="${slotStroke}" stroke-width="2" ${st.parallel ? '' : 'stroke-dasharray="4 2"'} />

        <circle cx="160" cy="${holeCy.toFixed(1)}" r="${holeR.toFixed(1)}" fill="#ffffff" stroke="${holeStroke}" stroke-width="2.2" />

        <text x="160" y="274" text-anchor="middle" fill="#334155" font-size="11.5" font-weight="600">
            L = ${st.baseLength} мм | Паз = ${st.slotWidth} мм | Ø = ${st.holeDiam} мм
        </text>
        <text x="160" y="294" text-anchor="middle" fill="#64748b" font-size="11">
            ${st.horizontal ? 'Горизонт ✓' : 'Горизонт –'} · ${st.parallel ? 'Параллельность ✓' : 'Параллельность –'} · ${st.concentric ? 'Концентричность ✓' : 'Концентричность –'}
        </text>
    `;

    updateSketchDofStatus();
}

function updateCompassPracticeCompletion() {
    const banner = document.getElementById('practice-completion-banner');
    if (compassTask1Passed && compassTask2Passed) {
        localStorage.setItem('compass3d_practice_completed', 'true');
        if (banner) {
            banner.style.display = 'block';
        }
        if (typeof updateSidebarProgress === 'function') {
            updateSidebarProgress();
        }
    } else if (banner) {
        banner.style.display = 'none';
    }
}

function resetCompassPractice() {
    localStorage.removeItem('compass3d_practice_completed');
    resetCompassTree();
    resetCompassSketch();
    updateCompassPracticeCompletion();
    if (typeof updateSidebarProgress === 'function') {
        updateSidebarProgress();
    }
}

function checkCompassTree() {
    if (compassTreeOps.length === 0) {
        setTreeFeedback('Дерево построения пустое. Добавьте операции, начиная с базового эскиза.', 'fail');
        return;
    }

    if (compassTreeOps[0] !== 'sketch_base') {
        setTreeFeedback('Ошибка логики САПР: первой операцией должен быть базовый эскиз фланца, на основе которого строится твёрдое тело.', 'fail');
        return;
    }

    const extrudeIdx = compassTreeOps.indexOf('extrude_body');
    if (extrudeIdx === -1) {
        setTreeFeedback('Не хватает операции выдавливания – без неё модель остаётся плоским эскизом.', 'fail');
        return;
    }

    if (extrudeIdx !== 1) {
        setTreeFeedback('Выдавливание должно идти сразу после базового эскиза, до вырезов, массивов и скруглений.', 'fail');
        return;
    }

    const filletIdx = compassTreeOps.indexOf('edge_fillet');
    if (filletIdx !== -1 && filletIdx !== compassTreeOps.length - 1) {
        setTreeFeedback('Скругление кромок в САПР выполняют на завершающем этапе построения, после создания отверстий и массивов.', 'fail');
        return;
    }

    if (compassTreeOps.length < EXPECTED_TREE_ORDER.length) {
        setTreeFeedback(`Добавлено ${compassTreeOps.length} из ${EXPECTED_TREE_ORDER.length} операций. Завершите сборку всех элементов фланца.`, 'fail');
        return;
    }

    const isOrderExact = EXPECTED_TREE_ORDER.every((op, idx) => compassTreeOps[idx] === op);
    if (!isOrderExact) {
        setTreeFeedback('Проверьте порядок элементов: после выдавливания выполните центральное отверстие, затем массив крепёжных отверстий и в конце скругление.', 'fail');
        return;
    }

    const params = getCompassParams();
    if (params.depth !== 16) {
        setTreeFeedback('Порядок операций верный, но толщина выдавливания не соответствует геометрии фланца.', 'fail');
        return;
    }
    if (params.centerHole !== 36) {
        setTreeFeedback('Порядок операций верный, но диаметр центрального отверстия не соответствует посадке.', 'fail');
        return;
    }
    if (params.boltCount !== 4) {
        setTreeFeedback('Порядок операций верный, но количество крепёжных отверстий выбрано неверно.', 'fail');
        return;
    }
    if (params.filletRadius !== 3) {
        setTreeFeedback('Порядок операций верный, но радиус скругления кромок выбран неверно.', 'fail');
        return;
    }

    compassTask1Passed = true;
    setTreeFeedback('Отлично! Дерево построения собрано без ошибок, параметры фланца заданы верно.', 'success');
    updateCompassPracticeCompletion();
}

function checkCompassSketch() {
    const st = getSketchState();

    if (!st.horizontal) {
        setSketchFeedback('Включите зависимость горизонтальности нижнего ребра базы, чтобы кронштейн не наклонялся.', 'fail');
        return;
    }
    if (!st.parallel) {
        setSketchFeedback('Включите параллельность стенок паза – иначе стороны паза могут расходиться.', 'fail');
        return;
    }
    if (!st.concentric) {
        setSketchFeedback('Включите концентричность отверстия центру бобышки.', 'fail');
        return;
    }
    if (st.baseLength !== 100) {
        setSketchFeedback('Длина основания ещё не зафиксирована корректным размером.', 'fail');
        return;
    }
    if (st.slotWidth !== 18) {
        setSketchFeedback('Ширина паза ещё не зафиксирована корректным размером.', 'fail');
        return;
    }
    if (st.holeDiam !== 24) {
        setSketchFeedback('Диаметр отверстия ещё не зафиксирован корректным размером.', 'fail');
        return;
    }

    compassTask2Passed = true;
    setSketchFeedback('Эскиз полностью определён: степеней свободы 0, все зависимости и размеры заданы корректно.', 'success');
    updateCompassPracticeCompletion();
}

function resetCompassSketch() {
    const hCheck = document.getElementById('constraint-horizontal');
    const pCheck = document.getElementById('constraint-parallel');
    const cCheck = document.getElementById('constraint-concentric');
    const lInput = document.getElementById('dim-base-length');
    const sInput = document.getElementById('dim-slot-width');
    const dInput = document.getElementById('dim-hole-diam');

    if (hCheck) hCheck.checked = false;
    if (pCheck) pCheck.checked = false;
    if (cCheck) cCheck.checked = false;
    if (lInput) lInput.value = '80';
    if (sInput) sInput.value = '12';
    if (dInput) dInput.value = '16';

    compassTask2Passed = false;
    clearSketchFeedback();
    renderSketchPreview();
}

function addCompassOp(opKey) {
    if (!COMPASS_OP_META[opKey]) return;
    if (compassTreeOps.includes(opKey)) return;
    compassTreeOps.push(opKey);
    compassTask1Passed = false;
    clearTreeFeedback();
    renderBuildTreeList();
    renderFlangePreview();
}

function undoCompassOp() {
    if (compassTreeOps.length === 0) return;
    compassTreeOps.pop();
    compassTask1Passed = false;
    clearTreeFeedback();
    renderBuildTreeList();
    renderFlangePreview();
}

function resetCompassTree() {
    compassTreeOps = [];
    compassTask1Passed = false;
    clearTreeFeedback();
    renderBuildTreeList();
    renderFlangePreview();
}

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

    if (localStorage.getItem('compass3d_practice_completed') === 'true') {
        const banner = document.getElementById('practice-completion-banner');
        if (banner) banner.style.display = 'block';
    }

    document.querySelectorAll('#cad-available-ops .cad-op-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            addCompassOp(this.getAttribute('data-op'));
        });
    });

    document.getElementById('btn-check-tree')?.addEventListener('click', checkCompassTree);
    document.getElementById('btn-undo-op')?.addEventListener('click', undoCompassOp);
    document.getElementById('btn-reset-tree')?.addEventListener('click', resetCompassTree);

    ['param-extrude-depth', 'param-center-hole', 'param-bolt-count', 'param-fillet-radius'].forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('input', function() {
                compassTask1Passed = false;
                renderFlangePreview();
            });
            input.addEventListener('change', function() {
                compassTask1Passed = false;
                renderFlangePreview();
            });
        }
    });

    document.getElementById('btn-check-sketch')?.addEventListener('click', checkCompassSketch);
    document.getElementById('btn-reset-sketch')?.addEventListener('click', resetCompassSketch);

    ['constraint-horizontal', 'constraint-parallel', 'constraint-concentric', 'dim-base-length', 'dim-slot-width', 'dim-hole-diam'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function() {
                compassTask2Passed = false;
                clearSketchFeedback();
                renderSketchPreview();
            });
            el.addEventListener('change', function() {
                compassTask2Passed = false;
                clearSketchFeedback();
                renderSketchPreview();
            });
        }
    });

    renderBuildTreeList();
    renderFlangePreview();
    renderSketchPreview();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>