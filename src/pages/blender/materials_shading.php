<?php
$pageTitle = 'Материалы и шейдеры в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 7: Материалы и шейдеры (Materials & Shading)</h2>

        <h3>Как устроены материалы в Blender</h3>
        <p>Материал в Blender – это блок данных, который определяет, как поверхность объекта отражает, пропускает и рассеивает свет. Один и тот же материал можно назначить сразу нескольким объектам или разным граням одного меша.</p>
        <ul>
            <li><strong>Вкладка Material Properties</strong> – быстрый выбор слотов материалов, создание нового материала, клонирование и привязка к граням в <strong>Edit Mode</strong> (<em>Assign / Select</em>).</li>
            <li><strong>Рабочее пространство Shading</strong> – включает редактор узлов (<strong>Shader Editor</strong>), где строятся связи между текстурами, математическими нодами и шейдером поверхности.</li>
            <li><strong>Назначение отдельным граням</strong> – в <strong>Edit Mode</strong> выделите нужные грани, выберите слот материала во вкладке материалов и нажмите <strong>Assign</strong>.</li>
        </ul>

        <div class="media-block">
            <img src="/assets/img/blender/materials_principled_bsdf.png" alt="Редактор узлов Shader Editor и Principled BSDF в Blender">
            <p class="img-caption">Рисунок 1. Связь текстурных узлов и Principled BSDF в окне Shader Editor</p>
        </div>

        <h3>Шейдер Principled BSDF</h3>
        <p>Базовый универсальный шейдер <strong>Principled BSDF</strong> объединяет основные физически корректные (PBR) свойства поверхности в одном узле:</p>
        <ul>
            <li><strong>Base Color</strong> – базовый цвет или цветная текстура (<em>Albedo / Color</em>) поверхности.</li>
            <li><strong>Metallic</strong> – степень металличности (<code>0.0</code> для диэлектриков вроде пластика, дерева, камня; <code>1.0</code> для чистых металлов).</li>
            <li><strong>Roughness</strong> – шероховатость поверхности: малые значения дают чёткие зеркальные блики, высокие – мягкое рассеивание.</li>
            <li><strong>Normal</strong> – имитация микрорельефа через карту нормалей (<em>Normal Map</em>) или узел <em>Bump</em> без добавления лишних полигонов.</li>
        </ul>

        <div class="info-block">
            <h4>Правка одного материала меняет все связанные объекты</h4>
            <p>Если два объекта используют один материал, изменение параметров в <strong>Shader Editor</strong> обновит оба. Чтобы настроить один объект независимо, нажмите кнопку создания копии блока данных (иконка двух листков рядом с именем материала).</p>
        </div>

        <h3>Ключевые входы Principled BSDF и их влияние</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Параметр / узел</th>
                    <th>Типичный диапазон</th>
                    <th>На что влияет</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Base Color</td>
                    <td>Цвет / Image Texture (sRGB)</td>
                    <td>Основной оттенок поверхности без учёта бликов освещения</td>
                </tr>
                <tr>
                    <td>Metallic</td>
                    <td><code>0.0</code> – <code>1.0</code></td>
                    <td>Отражения приобретают цвет металла и усиливается зеркальность</td>
                </tr>
                <tr>
                    <td>Roughness</td>
                    <td><code>0.05</code> – <code>0.9</code> (Non-Color при подключении карты)</td>
                    <td>Резкость и ширина бликов на поверхности</td>
                </tr>
                <tr>
                    <td>Normal Map + Bump</td>
                    <td>Color Space: Non-Color</td>
                    <td>Видимый микрорельеф, царапины и фактура без усложнения меша</td>
                </tr>
                <tr>
                    <td>Transmission Weight</td>
                    <td><code>0.0</code> – <code>1.0</code></td>
                    <td>Прохождение света сквозь прозрачные материалы (стекло, вода)</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block">
            <img src="/assets/img/blender/materials_roughness_metallic.png" alt="Сравнение шероховатости и металличности на материалах в Blender">
            <p class="img-caption">Рисунок 2. Влияние Roughness и Metallic на блики и отражения материала</p>
        </div>

        <div class="media-block video-block">
            <h3>Видеоурок: Материалы, узлы и Principled BSDF</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/eb831357523bda66b6f0b807ff6c33e9/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 6. Настройка материалов в Shader Editor и работа с Principled BSDF</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>При подключении карт шероховатости (<em>Roughness</em>), нормалей (<em>Normal Map</em>) или высоты (<em>Bump</em>) всегда выставляйте в узле <strong>Image Texture</strong> цветовое пространство <strong>Non-Color</strong> – так данные будут считываться как числовые значения, а не как цвет.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Материалы и шейдеры</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-materials">
            <div class="quiz-question">
                <p><strong>1. Какой универсальный шейдер используется в Blender для настройки базовых PBR-свойств поверхности?</strong></p>
                <label><input type="radio" name="q1" value="a"> Principled BSDF</label>
                <label><input type="radio" name="q1" value="b"> Subsurf</label>
                <label><input type="radio" name="q1" value="c"> Solidify</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. За что отвечает параметр Roughness в материале?</strong></p>
                <label><input type="radio" name="q2" value="a"> За количество полигонов меша</label>
                <label><input type="radio" name="q2" value="b"> За шероховатость поверхности и чёткость бликов/отражений</label>
                <label><input type="radio" name="q2" value="c"> За положение камеры в сцене</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какое цветовое пространство (Color Space) обычно задают в Image Texture для карт Roughness и Normal Map?</strong></p>
                <label><input type="radio" name="q3" value="a"> sRGB</label>
                <label><input type="radio" name="q3" value="b"> CMYK</label>
                <label><input type="radio" name="q3" value="c"> Non-Color</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderMaterialsQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-materials"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="collections_origin.php" class="btn">Коллекции и Origin</a>
        <a href="#" id="next-btn-blender-materials" class="btn disabled">UV-развёртка и текстуры</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>