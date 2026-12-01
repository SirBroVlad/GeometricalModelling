<?php
$pageTitle = 'Geometry Nodes в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 9: Узлы геометрии (Geometry Nodes)</h2>

        <h3>Что такое Geometry Nodes?</h3>
        <p><strong>Geometry Nodes</strong> – это система процедурного моделирования на основе узлов (нодов). Вместо ручного редактирования каждого полигона вы собираете логику генерации и изменения геометрии из связанных узлов, получая гибкий, настраиваемый результат.</p>
        <ul>
            <li><strong>Group Input и Group Output</strong> – входная и выходная точки геометрии; всё, что соединяет эти узлы, формирует итоговый результат модификатора Geometry Nodes.</li>
            <li><strong>Атрибуты (Attributes)</strong> – числовые, векторные или булевы данные, привязанные к элементам сетки (точкам, рёбрам, граням или экземплярам).</li>
            <li><strong>Инстансинг (Instance on Points)</strong> – быстрое размещение копий объектов или геометрии в точках другой сетки, кривой или линии.</li>
        </ul>

        <div class="media-block">
            <img src="/assets/img/blender/uv_pbr_nodes.png" alt="Дерево узлов Geometry Nodes в редакторе Blender">
            <p class="img-caption">Рисунок 1. Связь узлов геометрии, параметров и экземпляров в Geometry Nodes</p>
        </div>

        <div class="info-block">
            <h4>Параметрический контроль без ручной переделки</h4>
            <p>Выходной сокет узла <strong>Group Input</strong> автоматически превращается в параметр прямо в стеке модификаторов объекта – удобно менять шаг расстановки, высоту, плотность или поворот на лету.</p>
        </div>

        <h3>Ключевые узлы для базовых сценариев</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Узел</th>
                    <th>Что делает</th>
                    <th>Типичный пример</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Distribute Points on Faces</td>
                    <td>Распределяет точки по поверхности граней с заданной плотностью или числом</td>
                    <td>Точки под камни, траву, заклёпки или элементы декора</td>
                </tr>
                <tr>
                    <td>Instance on Points</td>
                    <td>Подставляет выбранную геометрию или объект в каждую точку</td>
                    <td>Расстановка столбиков, модулей ограждения или деталей вдоль линии</td>
                </tr>
                <tr>
                    <td>Realize Instances</td>
                    <td>Превращает экземпляры в единую реальную сетку (меш)</td>
                    <td>Подготовка геометрии к экспорту или модификаторам уровня меша</td>
                </tr>
                <tr>
                    <td>Join Geometry</td>
                    <td>Объединяет несколько потоков геометрии в один выход</td>
                    <td>Соединение исходного основания и расставленных на нём элементов</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block">
            <img src="/assets/img/blender/geometry_nodes_instances.png" alt="Расстановка экземпляров через Instance on Points в Blender">
            <p class="img-caption">Рисунок 2. Процедурная расстановка экземпляров по точкам с помощью Geometry Nodes</p>
        </div>

        <h3>Интерактивный тренажёр цепочки узлов</h3>
        <p>Переключайте этапы цепочки узлов и двигайте ползунки параметров, чтобы увидеть, как меняется логика генерации и расчёт элементов:</p>

        <div class="info-block" id="gn-interactive-lab">
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px;">
                <button type="button" class="btn gn-step-btn" data-step="0">1. Base Mesh</button>
                <button type="button" class="btn gn-step-btn" data-step="1">2. Distribute Points</button>
                <button type="button" class="btn gn-step-btn" data-step="2">3. Instance on Points</button>
                <button type="button" class="btn gn-step-btn" data-step="3">4. Join + Realize</button>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
                <label style="display: block;">
                    <strong>Количество точек / экземпляров: <span id="gn-count-val">8</span></strong><br>
                    <input type="range" id="gn-count-slider" min="2" max="16" value="8" style="width: 100%; margin-top: 6px;">
                </label>
                <label style="display: block;">
                    <strong>Шаг поворота (град.): <span id="gn-rot-val">30</span>°</strong><br>
                    <input type="range" id="gn-rot-slider" min="0" max="90" step="5" value="30" style="width: 100%; margin-top: 6px;">
                </label>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center;">
                <svg id="gn-preview-svg" viewBox="0 0 280 120" width="280" height="120" style="background: #1b1f26; border: 1px solid #3c4352; border-radius: 8px; flex: 0 0 auto;">
                    <line x1="24" y1="88" x2="256" y2="88" stroke="#6c788e" stroke-width="2.5" stroke-linecap="round"/>
                    <g id="gn-preview-layer"></g>
                </svg>

                <div style="flex: 1 1 240px;">
                    <h4 id="gn-stage-title" style="margin-top: 0;">Этап 1: Базовая геометрия (Group Input)</h4>
                    <p id="gn-stage-desc" style="margin-bottom: 6px;">Исходный меш или кривая поступает в дерево узлов как база для дальнейших операций.</p>
                    <p id="gn-stage-stats" style="margin: 0; font-size: 0.95em;">Активных экземпляров: 0 | Суммарный поворот: 0°</p>
                </div>
            </div>
        </div>

        <div class="media-block video-block">
            <h3>Видеоурок: Основы Geometry Nodes и расстановка экземпляров</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/b2b850a61d01295c9eb63d6bb18838cf/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 8. Дерево узлов Geometry Nodes, точки и работа с экземплярами</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Пока вы настраиваете расстановку и параметры, не спешите подключать <strong>Realize Instances</strong> – экземпляры экономят память, а переводить их в реальную сетку стоит только перед экспортом или модификаторами, которым нужна цельная геометрия.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Geometry Nodes</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-geometry-nodes">
            <div class="quiz-question">
                <p><strong>1. Какой узел размещает копии выбранного объекта или геометрии в каждой точке?</strong></p>
                <label><input type="radio" name="q1" value="a"> Instance on Points</label>
                <label><input type="radio" name="q1" value="b"> Subsurf</label>
                <label><input type="radio" name="q1" value="c"> Mark Seam</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Зачем нужен узел Realize Instances?</strong></p>
                <label><input type="radio" name="q2" value="a"> Чтобы задать цвет мира (World)</label>
                <label><input type="radio" name="q2" value="b"> Чтобы превратить экземпляры в единую реальную сетку (меш)</label>
                <label><input type="radio" name="q2" value="c"> Чтобы скрыть объект во вьюпорте</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что происходит, когда сокет геометрии/параметров выводится на Group Input?</strong></p>
                <label><input type="radio" name="q3" value="a"> Удаляется материал с объекта</label>
                <label><input type="radio" name="q3" value="b"> Параметр становится доступным прямо в интерфейсе модификатора Geometry Nodes</label>
                <label><input type="radio" name="q3" value="c"> Отключается рендер в Cycles</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderGeometryNodesQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-geometry-nodes"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="uv_textures.php" class="btn">UV-развёртка и текстуры</a>
        <a href="#" id="next-btn-blender-geometry-nodes" class="btn disabled">Освещение и мир</a>
    </nav>
</div>

<script>
(function() {
    const stepButtons = document.querySelectorAll('.gn-step-btn');
    const countSlider = document.getElementById('gn-count-slider');
    const rotSlider = document.getElementById('gn-rot-slider');
    const countVal = document.getElementById('gn-count-val');
    const rotVal = document.getElementById('gn-rot-val');
    const layer = document.getElementById('gn-preview-layer');
    const stageTitle = document.getElementById('gn-stage-title');
    const stageDesc = document.getElementById('gn-stage-desc');
    const stageStats = document.getElementById('gn-stage-stats');

    if (!stepButtons.length || !countSlider || !rotSlider || !layer) return;

    let currentStep = 2;

    const stages = [
        {
            title: 'Этап 1: Базовая геометрия (Group Input)',
            desc: 'Берётся исходная линия/грань базы. Точки расстановки и экземпляры ещё не созданы.'
        },
        {
            title: 'Этап 2: Распределение точек (Distribute Points)',
            desc: 'Вдоль базы формируются точки с равномерным шагом – по ним позже будут ставиться копии.'
        },
        {
            title: 'Этап 3: Экземпляры в точках (Instance on Points)',
            desc: 'В каждую точку подставляется экземпляр геометрии с заданным углом поворота и масштабом.'
        },
        {
            title: 'Этап 4: Объединение и фиксация (Join + Realize Instances)',
            desc: 'База и экземпляры объединяются через Join Geometry и переводятся в единую сетку для экспорта/модификаторов.'
        }
    ];

    function renderGnPreview() {
        const count = parseInt(countSlider.value, 10);
        const rot = parseInt(rotSlider.value, 10);

        countVal.textContent = count;
        rotVal.textContent = rot;

        stageTitle.textContent = stages[currentStep].title;
        stageDesc.textContent = stages[currentStep].desc;

        const activeInstances = currentStep >= 2 ? count : 0;
        const totalAngle = activeInstances * rot;
        stageStats.textContent = 'Активных экземпляров: ' + activeInstances + ' | Суммарный угол шага: ' + totalAngle + '°';

        stepButtons.forEach((btn, idx) => {
            btn.style.opacity = idx === currentStep ? '1' : '0.7';
            btn.style.outline = idx === currentStep ? '2px solid #ff9900' : 'none';
        });

        let svgContent = '';
        const startX = 32;
        const endX = 248;
        const baseY = 88;

        if (currentStep === 3) {
            svgContent += '<rect x="' + startX + '" y="' + (baseY - 4) + '" width="' + (endX - startX) + '" height="8" rx="2" fill="#4c566a" stroke="#8fa1c2" stroke-width="1"/>';
        }

        for (let i = 0; i < count; i++) {
            const t = count > 1 ? i / (count - 1) : 0.5;
            const x = startX + t * (endX - startX);

            if (currentStep >= 1) {
                svgContent += '<circle cx="' + x.toFixed(1) + '" cy="' + baseY + '" r="3.5" fill="#ff9900"/>';
            }

            if (currentStep >= 2) {
                const angle = i * rot;
                const strokeColor = currentStep === 3 ? '#56e36e' : '#ff9900';
                const fillColor = currentStep === 3 ? 'rgba(86, 227, 110, 0.25)' : 'rgba(255, 153, 0, 0.25)';
                svgContent += '<g transform="translate(' + x.toFixed(1) + ', ' + (baseY - 22) + ') rotate(' + angle + ')">' +
                    '<polygon points="0,-11 10,6 -10,6" fill="' + fillColor + '" stroke="' + strokeColor + '" stroke-width="1.6"/>' +
                    '</g>';
            }
        }

        layer.innerHTML = svgContent;
    }

    stepButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            currentStep = parseInt(this.getAttribute('data-step'), 10);
            renderGnPreview();
        });
    });

    countSlider.addEventListener('input', renderGnPreview);
    rotSlider.addEventListener('input', renderGnPreview);

    renderGnPreview();
})();
</script>

<?php include '../../includes/footer.php'; ?>