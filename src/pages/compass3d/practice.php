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
const COMPASS_OP_META = {
    sketch_base: {
        title: 'Эскиз фланца (Ø120 мм)',
        shortTitle: 'Эскиз фланца Ø120'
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

let compassTreeOps = [];

function getCompassParams() {
    const depthRaw = parseFloat(document.getElementById('param-extrude-depth')?.value);
    const holeRaw = parseFloat(document.getElementById('param-center-hole')?.value);
    const boltRaw = parseInt(document.getElementById('param-bolt-count')?.value, 10);
    const filletRaw = parseFloat(document.getElementById('param-fillet-radius')?.value);

    return {
        depth: Number.isFinite(depthRaw) ? depthRaw : 16,
        centerHole: Number.isFinite(holeRaw) ? holeRaw : 36,
        boltCount: Number.isFinite(boltRaw) ? boltRaw : 4,
        filletRadius: Number.isFinite(filletRaw) ? filletRaw : 3
    };
}

function renderBuildTreeList() {
    const listEl = document.getElementById('cad-build-tree');
    if (!listEl) return;

    if (compassTreeOps.length === 0) {
        listEl.innerHTML = '<li class="cad-tree-empty">Операции пока не добавлены</li>';
        return;
    }

    listEl.innerHTML = compassTreeOps.map((opKey, idx) => {
        const meta = COMPASS_OP_META[opKey] || { title: opKey };
        return `<li class="cad-tree-item"><span class="cad-tree-num">${idx + 1}.</span> ${meta.title}</li>`;
    }).join('');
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

    // Осевые линии
    parts.push(`
        <line x1="28" y1="160" x2="292" y2="160" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="5 3" />
        <line x1="160" y1="28" x2="160" y2="292" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="5 3" />
    `);

    if (hasExtrude) {
        // Лёгкая тень объёма под толщину выдавливания
        const depthShift = Math.max(3, Math.min(14, Math.round(params.depth * 0.45)));
        parts.push(`
            <circle cx="${160 + depthShift}" cy="${160 + depthShift}" r="${outerRadius}" fill="#cbd5e1" opacity="0.65" />
        `);
    }

    // Основной контур фланца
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
        // Окружность центров крепёжных отверстий Ø84 мм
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

    // Подпись текущих параметров внизу схемы
    parts.push(`
        <text x="160" y="306" text-anchor="middle" fill="#334155" font-size="11.5" font-weight="600">
            S = ${params.depth} мм | Ø отв. = ${params.centerHole} мм | Отв. = ${params.boltCount} шт | R = ${params.filletRadius} мм
        </text>
    `);

    svg.innerHTML = parts.join('');
}

function addCompassOp(opKey) {
    if (!COMPASS_OP_META[opKey]) return;
    if (compassTreeOps.includes(opKey)) return;
    compassTreeOps.push(opKey);
    renderBuildTreeList();
    renderFlangePreview();
}

function undoCompassOp() {
    if (compassTreeOps.length === 0) return;
    compassTreeOps.pop();
    renderBuildTreeList();
    renderFlangePreview();
}

function resetCompassTree() {
    compassTreeOps = [];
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

    document.querySelectorAll('#cad-available-ops .cad-op-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            addCompassOp(this.getAttribute('data-op'));
        });
    });

    document.getElementById('btn-undo-op')?.addEventListener('click', undoCompassOp);
    document.getElementById('btn-reset-tree')?.addEventListener('click', resetCompassTree);

    ['param-extrude-depth', 'param-center-hole', 'param-bolt-count', 'param-fillet-radius'].forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('input', renderFlangePreview);
            input.addEventListener('change', renderFlangePreview);
        }
    });

    renderBuildTreeList();
    renderFlangePreview();
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>