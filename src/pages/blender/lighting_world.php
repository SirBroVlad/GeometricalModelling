<?php
$pageTitle = 'Освещение и мир в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 10: Освещение и мир (Lighting & World)</h2>

        <h3>Типы источников света в Blender</h3>
        <p>Грамотный свет задаёт объём, форму, глубину пространства и настроение сцены. В Blender доступно четыре основных типа источников света (<strong>Light</strong>):</p>
        <ul>
            <li><strong>Point (Точечный)</strong> – излучает свет равномерно во всех направлениях от одной точки; удобно для лампочек, свечей и локальных акцентов.</li>
            <li><strong>Sun (Солнце)</strong> – параллельные лучи бесконечной удалённости; интенсивность зависит от угла поворота и параметра <em>Strength / Angle</em>, а не от позиции объекта в сцене.</li>
            <li><strong>Spot (Прожектор)</strong> – направленный конус света с регулировкой угла раскрытия (<em>Spot Size</em>) и мягкости края (<em>Spot Blend</em>).</li>
            <li><strong>Area (Область)</strong> – прямоугольная или круглая светящаяся плоскость, дающая мягкие, реалистичные тени; часто используется для студийного света и оконных проёмов.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/lighting_world_setup.png" alt="Настройка освещения и мира World в сцене Blender">
            <p class="img-caption">Рисунок 1. Работа источников света и фонового окружения World в сцене Blender</p>
        </div>

        <h3>Мир (World) и фоновое освещение</h3>
        <p>Вкладка <strong>World Properties</strong> и узел <strong>Background</strong> в <strong>Shader Editor</strong> (в режиме <em>World</em>) управляют общим светом окружающей среды:</p>
        <ul>
            <li><strong>Цвет или текстура фона</strong> – можно задать ровный цвет, градиент неба (<em>Sky Texture</em>) или панорамную карту окружения (<em>Environment Texture</em> с HDRI).</li>
            <li><strong>Сила освещения (Strength)</strong> – определяет яркость фонового света, который подсвечивает тени и формирует отражения на глянцевых и металлических поверхностях.</li>
        </ul>

        <div class="info-block">
            <h4>Схема трёх источников света</h4>
            <p>Для базового аккуратного кадра используйте схему: <strong>Key Light</strong> (ключевой свет – задаёт основной объём и тени), <strong>Fill Light</strong> (заполняющий – смягчает глубокие тени) и <strong>Rim / Back Light</strong> (контровой – отделяет силуэт объекта от фона).</p>
        </div>

        <h3>Сравнение источников света и окружения</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Источник / режим</th>
                    <th>Характер лучей и тени</th>
                    <th>Когда применять</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Area</td>
                    <td>Широкий световой поток, плавные мягкие тени</td>
                    <td>Студийный свет, софтбоксы, свет из окна</td>
                </tr>
                <tr>
                    <td>Sun</td>
                    <td>Параллельные лучи, тени зависят от угла и размера солнца</td>
                    <td>Дневной уличный свет и открытые сцены</td>
                </tr>
                <tr>
                    <td>Spot</td>
                    <td>Сфокусированный пучок с настраиваемым краем пятна</td>
                    <td>Акценты на деталях, витринах или сценических объектах</td>
                </tr>
                <tr>
                    <td>Point / World HDRI</td>
                    <td>Локальный радиальный свет либо равномерное окружение</td>
                    <td>Лампы внутри помещений и реалистичные блики на металле/стекле</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block">
            <img src="/images/blender/hdri_shadows_comparison.png" alt="Сравнение мягкости теней и освещения HDRI в Blender">
            <p class="img-caption">Рисунок 2. Влияние размера источника света и окружения World на тени и блики</p>
        </div>

        <h3>Интерактивный стенд: тип света и тени</h3>
        <div id="light-preset-stand" style="background: #1d2128; border: 1px solid #353b47; border-radius: 8px; padding: 14px 16px; margin-top: 12px; color: #e6ecf5;">
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
                <button type="button" class="btn light-mode-btn" data-mode="area">Area</button>
                <button type="button" class="btn light-mode-btn" data-mode="sun">Sun</button>
                <button type="button" class="btn light-mode-btn" data-mode="spot">Spot</button>
                <button type="button" class="btn light-mode-btn" data-mode="point">Point</button>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 12px; font-size: 0.92em;">
                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    <span style="color: #b8c2d4;">Тень:</span>
                    <button type="button" class="btn light-soft-btn" data-soft="20" style="padding: 4px 10px; font-size: 0.9em;">Жёсткая</button>
                    <button type="button" class="btn light-soft-btn" data-soft="55" style="padding: 4px 10px; font-size: 0.9em;">Средняя</button>
                    <button type="button" class="btn light-soft-btn" data-soft="90" style="padding: 4px 10px; font-size: 0.9em;">Мягкая</button>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                    <span style="color: #b8c2d4;">Сила:</span>
                    <button type="button" class="btn light-pow-btn" data-pow="40" style="padding: 4px 10px; font-size: 0.9em;">Тихий</button>
                    <button type="button" class="btn light-pow-btn" data-pow="75" style="padding: 4px 10px; font-size: 0.9em;">Средний</button>
                    <button type="button" class="btn light-pow-btn" data-pow="100" style="padding: 4px 10px; font-size: 0.9em;">Яркий</button>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center;">
                <svg viewBox="0 0 280 120" width="280" height="120" style="background: #151920; border: 1px solid #323844; border-radius: 6px; flex: 0 0 auto;">
                    <defs>
                        <linearGradient id="presetBeamGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#ffb84d" stop-opacity="0.48"/>
                            <stop offset="100%" stop-color="#ffb84d" stop-opacity="0.02"/>
                        </linearGradient>
                    </defs>
                    <rect x="16" y="96" width="248" height="5" rx="2.5" fill="#3a4252"/>
                    <g id="preset-beam-layer"></g>
                    <polygon points="122,96 140,66 158,96" fill="#5b677d" stroke="#9aa8c2" stroke-width="1.4"/>
                    <ellipse id="preset-shadow-el" cx="184" cy="98" rx="28" ry="3.5" fill="#080a0e"/>
                </svg>

                <div style="flex: 1 1 220px;">
                    <h4 id="preset-title" style="margin: 0 0 6px 0; color: #ffb84d;">Area (Область)</h4>
                    <p id="preset-desc" style="margin: 0 0 6px 0; color: #e6ecf5;">Светящаяся плоскость создаёт объём и плавную тень – базовый выбор для студии и окон.</p>
                    <p id="preset-state" style="margin: 0; font-size: 0.92em; color: #b8c2d4;">Тень: Средняя (55%) | Сила: Средний (75%)</p>
                </div>
            </div>
        </div>

        <div class="media-block video-block">
            <h3>Видеоурок: Источники света, тени и настройка World</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/a5c7c35f8ab0c58a3f7db73f6c9f7034/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 9. Работа со светом Area, Sun, Spot, Point и фоновым окружением World</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Настраивайте свет по очереди: сначала выключите лишние источники и поставьте один <strong>Key Light</strong>, затем добавьте заполнение и контровой свет – так проще контролировать контраст и не получить плоскую картинку от множества случайных ламп.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Освещение и мир</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-lighting-world">
            <div class="quiz-question">
                <p><strong>1. Какой тип источника света даёт параллельные лучи и имитирует удалённый дневной свет?</strong></p>
                <label><input type="radio" name="lw_q1" value="a" data-correct="1"> Sun</label>
                <label><input type="radio" name="lw_q1" value="b"> Point</label>
                <label><input type="radio" name="lw_q1" value="c"> Spot</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Где настраивается фоновое освещение окружения и карты HDRI?</strong></p>
                <label><input type="radio" name="lw_q2" value="a"> Во вкладке Modifiers</label>
                <label><input type="radio" name="lw_q2" value="b" data-correct="1"> Во вкладке World Properties и узле Background (World)</label>
                <label><input type="radio" name="lw_q2" value="c"> В редакторе UV Editor</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какая роль в схеме трёх источников света отвечает за отделение силуэта объекта от фона?</strong></p>
                <label><input type="radio" name="lw_q3" value="a" data-correct="1"> Rim / Back Light (контровой свет)</label>
                <label><input type="radio" name="lw_q3" value="b"> Fill Light (заполняющий свет)</label>
                <label><input type="radio" name="lw_q3" value="c"> Bevel Weight</label>
            </div>

            <button type="button" class="btn quiz-check" id="btn-check-lighting-world">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-lighting-world" style="display: block; min-height: 24px; margin-top: 12px; padding: 8px 12px; border-radius: 6px; background: #1d2128; color: #e6ecf5;"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="geometry_nodes.php" class="btn">Geometry Nodes</a>
        <a href="#" id="next-btn-blender-lighting-world" class="btn disabled">Камера и рендер</a>
    </nav>
</div>

<script>
document.addEventListener('click', function(e) {
    const btn = e.target.closest('#btn-check-lighting-world');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();

    const quizEl = document.getElementById('quiz-blender-lighting-world');
    const resultEl = document.getElementById('quiz-result-blender-lighting-world');
    const nextBtn = document.getElementById('next-btn-blender-lighting-world');
    if (!quizEl || !resultEl) return;

    const questions = quizEl.querySelectorAll('.quiz-question');
    let score = 0;
    let answered = 0;

    questions.forEach(function(q) {
        const checked = q.querySelector('input[type="radio"]:checked');
        if (checked) {
            answered++;
            if (checked.getAttribute('data-correct') === '1') {
                score++;
            }
        }
    });

    if (answered < questions.length) {
        resultEl.style.color = '#ffb84d';
        resultEl.textContent = 'Ответьте на все вопросы (отвечено ' + answered + ' из ' + questions.length + ').';
        return;
    }

    if (score === questions.length) {
        resultEl.style.color = '#56e36e';
        resultEl.textContent = 'Отлично! Правильных ответов: ' + score + ' из ' + questions.length + '. Раздел пройден.';
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.style.pointerEvents = 'auto';
            nextBtn.style.opacity = '1';
            nextBtn.href = 'camera_render.php';
        }
    } else {
        resultEl.style.color = '#ff8c66';
        resultEl.textContent = 'Правильных ответов: ' + score + ' из ' + questions.length + '. Проверьте ответы и попробуйте ещё раз.';
    }
}, true);

document.addEventListener('DOMContentLoaded', function() {
    const modeBtns = document.querySelectorAll('.light-mode-btn');
    const softBtns = document.querySelectorAll('.light-soft-btn');
    const powBtns = document.querySelectorAll('.light-pow-btn');
    const beamLayer = document.getElementById('preset-beam-layer');
    const shadowEl = document.getElementById('preset-shadow-el');
    const titleEl = document.getElementById('preset-title');
    const descEl = document.getElementById('preset-desc');
    const stateEl = document.getElementById('preset-state');

    if (!modeBtns.length || !beamLayer || !shadowEl) return;

    let mode = 'area';
    let soft = 55;
    let pow = 75;

    const infoMap = {
        area: {
            title: 'Area (Область)',
            desc: 'Светящаяся плоскость создаёт объём и плавную тень – базовый выбор для студии и окон.'
        },
        sun: {
            title: 'Sun (Солнце)',
            desc: 'Параллельные лучи имитируют удалённый дневной свет; резкость тени зависит от угла солнца.'
        },
        spot: {
            title: 'Spot (Прожектор)',
            desc: 'Направленный конус выделяет нужную деталь или зону с регулировкой края пятна.'
        },
        point: {
            title: 'Point (Точка)',
            desc: 'Равномерно расходится во все стороны от точки – удобно для ламп и локальных акцентов.'
        }
    };

    function markGroup(btns, matchAttr, val) {
        btns.forEach(btn => {
            const active = btn.getAttribute(matchAttr) === String(val);
            btn.style.opacity = active ? '1' : '0.65';
            btn.style.outline = active ? '2px solid #ff9900' : 'none';
        });
    }

    function getSoftName(v) {
        if (v <= 30) return 'Жёсткая';
        if (v >= 80) return 'Мягкая';
        return 'Средняя';
    }

    function getPowName(v) {
        if (v <= 50) return 'Тихий';
        if (v >= 95) return 'Яркий';
        return 'Средний';
    }

    function renderStand() {
        markGroup(modeBtns, 'data-mode', mode);
        markGroup(softBtns, 'data-soft', soft);
        markGroup(powBtns, 'data-pow', pow);

        const sf = soft / 100;
        const pf = pow / 100;

        titleEl.textContent = infoMap[mode].title;
        descEl.textContent = infoMap[mode].desc;
        stateEl.textContent = 'Тень: ' + getSoftName(soft) + ' (' + soft + '%) | Сила: ' + getPowName(pow) + ' (' + pow + '%)';

        let svg = '';
        const op = (0.25 + pf * 0.72).toFixed(2);

        if (mode === 'area') {
            const hw = 14 + sf * 18;
            svg += '<polygon points="' + (82 - hw) + ',20 ' + (82 + hw) + ',20 185,96 105,96" fill="url(#presetBeamGrad)" opacity="' + op + '"/>';
            svg += '<line x1="' + (82 - hw) + '" y1="20" x2="' + (82 + hw) + '" y2="20" stroke="#ffb84d" stroke-width="4" stroke-linecap="round"/>';
        } else if (mode === 'sun') {
            for (let k = -2; k <= 2; k++) {
                const x1 = 76 + k * 14;
                const x2 = x1 + 56 + k * sf * 4;
                svg += '<line x1="' + x1 + '" y1="16" x2="' + x2.toFixed(1) + '" y2="96" stroke="#ffd27d" stroke-width="1.8" stroke-dasharray="5,4" opacity="' + op + '"/>';
            }
            svg += '<circle cx="86" cy="18" r="7.5" fill="#ffb84d"/>';
        } else if (mode === 'spot') {
            const ch = 22 + sf * 26;
            svg += '<polygon points="84,20 110,96 ' + (110 + ch * 2).toFixed(1) + ',96" fill="url(#presetBeamGrad)" opacity="' + op + '"/>';
            svg += '<circle cx="84" cy="20" r="6" fill="#ffb84d"/>';
        } else {
            const r = 24 + sf * 28;
            svg += '<circle cx="92" cy="32" r="' + r.toFixed(1) + '" fill="url(#presetBeamGrad)" opacity="' + op + '"/>';
            svg += '<circle cx="92" cy="32" r="6" fill="#ffb84d"/>';
        }

        beamLayer.innerHTML = svg;

        const rx = 20 + sf * 22;
        const ry = 2.5 + sf * 3.5;
        const shOp = Math.max(0.22, (1 - sf * 0.55) * (0.4 + pf * 0.6));
        shadowEl.setAttribute('rx', rx.toFixed(1));
        shadowEl.setAttribute('ry', ry.toFixed(1));
        shadowEl.setAttribute('opacity', shOp.toFixed(2));
    }

    modeBtns.forEach(btn => btn.addEventListener('click', function() {
        mode = this.getAttribute('data-mode');
        renderStand();
    }));

    softBtns.forEach(btn => btn.addEventListener('click', function() {
        soft = parseInt(this.getAttribute('data-soft'), 10);
        renderStand();
    }));

    powBtns.forEach(btn => btn.addEventListener('click', function() {
        pow = parseInt(this.getAttribute('data-pow'), 10);
        renderStand();
    }));

    renderStand();
});
</script>

<?php include '../../includes/footer.php'; ?>