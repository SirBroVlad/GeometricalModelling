<?php
$pageTitle = 'Режим редактирования меша в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 4: Режим редактирования меша (Edit Mode)</h2>

        <h3>Объектный режим и режим редактирования</h3>
        <p>В объектовом режиме (<strong>Object Mode</strong>) вы работаете с объектом целиком – двигаете, вращаете и масштабируете его. Чтобы изменить саму форму сетки, нажмите <kbd>Tab</kbd> и перейдите в <strong>Edit Mode</strong>.</p>
        <p>В режиме редактирования сетка состоит из трёх базовых элементов, между которыми удобно переключаться клавишами верхнего ряда <kbd>1</kbd>, <kbd>2</kbd> и <kbd>3</kbd>:</p>
        <ul>
            <li><strong>Вершины (Vertex, клавиша <kbd>1</kbd>)</strong> – точки в пространстве, задающие положение углов и контуров сетки.</li>
            <li><strong>Рёбра (Edge, клавиша <kbd>2</kbd>)</strong> – отрезки между двумя вершинами, формирующие каркас и границы граней.</li>
            <li><strong>Грани (Face, клавиша <kbd>3</kbd>)</strong> – замкнутые плоскости (обычно четырёхугольники – квады), образующие видимую поверхность модели.</li>
        </ul>

        <div class="info-block">
            <h4>Квады и чистая топология</h4>
            <p>При моделировании в Blender старайтесь опираться на четырёхугольные полигоны (<strong>Quads</strong>) – по ним корректно работают петли выделения (<kbd>Alt + ЛКМ</kbd>), разрезы (<kbd>Ctrl + R</kbd>), фаски (<kbd>Ctrl + B</kbd>) и сглаживающие модификаторы.</p>
        </div>

        <h3>Ключевые инструменты редактирования сетки</h3>
        <ul>
            <li><strong>Экструдирование (Extrude, <kbd>E</kbd>)</strong> – выдавливает выбранные вершины, рёбра или грани вдоль нормали (или выбранной оси <kbd>X</kbd> / <kbd>Y</kbd> / <kbd>Z</kbd>), создавая новую геометрию. Отлично подходит для стенок шкафов, ниш, рамок и ножек мебели.</li>
            <li><strong>Фаска (Bevel, <kbd>Ctrl + B</kbd>)</strong> – скашивает или скругляет выбранные рёбра; колёсиком мыши во время операции можно добавлять сегменты для более плавного скругления.</li>
            <li><strong>Петлевой разрез (Loop Cut, <kbd>Ctrl + R</kbd>)</strong> – добавляет замкнутый ряд рёбер по кольцу квадов; колёсиком мыши задаётся количество разрезов, а движением мыши или <kbd>ПКМ</kbd> – положение вдоль сетки.</li>
            <li><strong>Вставка грани (Inset Faces, <kbd>I</kbd>)</strong> – создаёт внутреннюю грань внутри выделенной грани с отступом от краёв; удобно для столешниц, оконных рам, панелей и углублений.</li>
            <li><strong>Объединение вершин (Merge, <kbd>M</kbd>)</strong> – стягивает выделенные вершины в центр, курсор или по дистанции (<em>By Distance</em>), помогая убирать дубликаты и лишние точки.</li>
        </ul>

        <h3>Интерактивная схема элементов полигональной сетки</h3>
        <p>Наведите курсор на элементы схемы, чтобы посмотреть описание каждого компонента меша в режиме редактирования:</p>

        <div class="assembly-diagram">
            <svg viewBox="0 0 420 300" class="assembly-svg">
                <g class="assembly-part" data-part="Грань (Face – клавиша 3)" data-info="Плоскость между рёбрами сетки. Выделение граней удобно для экструзии (E), вставки грани (I) и назначения отдельных материалов.">
                    <polygon points="100,85 250,55 320,165 170,205" fill="#ea7600" fill-opacity="0.28" stroke="#1d2026" stroke-width="2"/>
                    <text x="210" y="135" text-anchor="middle" fill="#1f242d" font-size="14" font-weight="bold">Грань (Face)</text>
                </g>

                <g class="assembly-part" data-part="Петлевой разрез / Loop (Ctrl + R / Alt + ЛКМ)" data-info="Непрерывная цепочка рёбер или полигонов по кольцу квадов. Создаётся через Ctrl + R и выделяется целиком по Alt + ЛКМ.">
                    <line x1="175" y1="70" x2="245" y2="185" stroke="#2ea043" stroke-width="4" stroke-dasharray="6,4"/>
                    <text x="275" y="100" fill="#2ea043" font-size="12" font-weight="bold">Loop cut</text>
                </g>

                <g class="assembly-part" data-part="Ребро (Edge – клавиша 2)" data-info="Отрезок между двумя вершинами. По рёбрам строятся фаски (Ctrl + B), петлевые разрезы (Ctrl + R) и отмечаются швы (Seams).">
                    <line x1="100" y1="85" x2="250" y2="55" stroke="#1d2026" stroke-width="5"/>
                    <text x="165" y="45" text-anchor="middle" fill="#1f242d" font-size="13" font-weight="bold">Ребро (Edge)</text>
                </g>

                <g class="assembly-part" data-part="Вершина (Vertex – клавиша 1)" data-info="Узловая точка сетки в 3D-пространстве. Перемещение вершин меняет контур модели, а через M можно объединять близкие точки.">
                    <circle cx="100" cy="85" r="7" fill="#ea7600" stroke="#1d2026" stroke-width="2"/>
                    <circle cx="250" cy="55" r="7" fill="#ea7600" stroke="#1d2026" stroke-width="2"/>
                    <circle cx="320" cy="165" r="7" fill="#ea7600" stroke="#1d2026" stroke-width="2"/>
                    <circle cx="170" cy="205" r="7" fill="#ea7600" stroke="#1d2026" stroke-width="2"/>
                    <text x="115" y="240" fill="#1f242d" font-size="13" font-weight="bold">Вершины (Vertices)</text>
                </g>
            </svg>

            <div class="assembly-tooltip" id="assembly-tooltip">
                <h4 id="tooltip-title">Наведите на элемент сетки</h4>
                <p id="tooltip-info">Наведите курсор на вершину, ребро, грань или линию разреза на схеме, чтобы увидеть подсказку.</p>
            </div>
        </div>

        <h3>Горячие клавиши режима редактирования</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Действие</th>
                    <th>Клавиши</th>
                    <th>Назначение</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Переключение Object / Edit Mode</td>
                    <td><kbd>Tab</kbd></td>
                    <td>Вход в редактирование сетки и возврат к объекту</td>
                </tr>
                <tr>
                    <td>Выбор вершин / рёбер / граней</td>
                    <td><kbd>1</kbd> / <kbd>2</kbd> / <kbd>3</kbd></td>
                    <td>Быстрое переключение режима выделения элементов сетки</td>
                </tr>
                <tr>
                    <td>Выделение петли рёбер или граней</td>
                    <td><kbd>Alt + ЛКМ</kbd></td>
                    <td>Выбор целого ряда квадов или контура по сетке</td>
                </tr>
                <tr>
                    <td>Экструдирование / фаска / разрез</td>
                    <td><kbd>E</kbd> / <kbd>Ctrl + B</kbd> / <kbd>Ctrl + R</kbd></td>
                    <td>Выдавливание, скругление рёбер и добавление петель</td>
                </tr>
                <tr>
                    <td>Вставка грани / слияние вершин</td>
                    <td><kbd>I</kbd> / <kbd>M</kbd></td>
                    <td>Отступ внутри грани и объединение точек (в том числе By Distance)</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: Режим редактирования меша и инструменты сетки</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/985c081ad5979eeda524f10b1fc35c5a/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 3. Работа с вершинами, рёбрами, гранями, экструзией, фасками и петлевыми разрезами</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Если после выдавливания или ручной правки сетки появились «лишние» наложенные друг на друга вершины, выделите всё (<kbd>A</kbd> в <strong>Edit Mode</strong>), нажмите <kbd>M → By Distance</kbd> и проверьте количество удалённых дублей в нижней строке статуса – это избавит от артефактов при сглаживании и рендере.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Режим редактирования меша</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-mesh">
            <div class="quiz-question">
                <p><strong>1. Какая клавиша переключает выделение элементов сетки на грани (Face) в Edit Mode?</strong></p>
                <label><input type="radio" name="q1" value="a"> Клавиша 1</label>
                <label><input type="radio" name="q1" value="b"> Клавиша 2</label>
                <label><input type="radio" name="q1" value="c"> Клавиша 3</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какое сочетание клавиш создаёт петлевой разрез (Loop Cut) по кольцу квадов?</strong></p>
                <label><input type="radio" name="q2" value="a"> Ctrl + B</label>
                <label><input type="radio" name="q2" value="b"> Ctrl + R</label>
                <label><input type="radio" name="q2" value="c"> Alt + G</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какая клавиша запускает экструдирование (выдавливание) выбранных элементов сетки?</strong></p>
                <label><input type="radio" name="q3" value="a"> E</label>
                <label><input type="radio" name="q3" value="b"> I</label>
                <label><input type="radio" name="q3" value="c"> M</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderMeshQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-mesh"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="objects_transforms.php" class="btn">Объекты и трансформации</a>
        <a href="#" id="next-btn-blender-mesh" class="btn disabled">Модификаторы</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>