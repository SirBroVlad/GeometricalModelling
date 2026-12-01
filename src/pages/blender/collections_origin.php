<?php
$pageTitle = 'Коллекции и Origin в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 6: Коллекции и опорная точка (Origin)</h2>

        <h3>Коллекции и организация сцены</h3>
        <p>По мере роста сцены количество объектов быстро увеличивается. Чтобы не запутаться в десятках мешей, источников света и камер, в Blender используются <strong>Коллекции (Collections)</strong> – логические контейнеры в окне <strong>Outliner</strong>.</p>
        <ul>
            <li><strong>Создание и перемещение в коллекцию (<kbd>M</kbd>)</strong> – выделите один или несколько объектов в 3D-вьюпорте и нажмите <kbd>M</kbd>, чтобы перенести их в существующую или новую коллекцию.</li>
            <li><strong>Управление видимостью</strong> – иконка глаза скрывает коллекцию во вьюпорте, иконка камеры отключает её на финальном рендере, а галочка слева полностью исключает коллекцию из расчёта сцены.</li>
            <li><strong>Вложенность и порядок</strong> – коллекции можно вкладывать друг в друга, задавать им цветовые метки и быстро выделять все объекты внутри через контекстное меню Outliner (<em>Select Objects</em>).</li>
        </ul>

        <div class="media-block">
            <img src="/assets/img/blender/collections_outliner.png" alt="Структура коллекций в окне Outliner Blender">
            <p class="img-caption">Рисунок 1. Организация объектов по коллекциям и управление их видимостью в Outliner</p>
        </div>

        <div class="info-block">
            <h4>Зачем держать сцену в коллекциях?</h4>
            <p>Грамотная структура коллекций позволяет одним кликом скрывать тяжёлые группы объектов, изолировать нужные узлы при настройке света и переиспользовать целые группы через <strong>Collection Instance</strong>.</p>
        </div>

        <h3>Опорная точка (Origin) и 3D-курсор</h3>
        <p><strong>Origin</strong> (оранжевая точка при выделении объекта) – это локальный центр координат объекта. Вокруг этой точки объект вращается, от неё масштабируется и относительно неё строятся зеркальные отражения (<strong>Mirror</strong>).</p>
        <ul>
            <li><strong>Origin to Geometry</strong> – переносит опорную точку в геометрический центр объекта.</li>
            <li><strong>Origin to 3D Cursor</strong> – устанавливает опорную точку точно в позицию 3D-курсора (удобно, когда нужно задать ось вращения у края или петли).</li>
            <li><strong>Меню привязок (<kbd>Shift + S</kbd>)</strong> – позволяет быстро переместить 3D-курсор к выделенной вершине, грани или центру мира, а затем привязать туда Origin.</li>
        </ul>

        <div class="media-block">
            <img src="/assets/img/blender/origin_point_cursor.png" alt="Положение опорной точки Origin и 3D-курсора в Blender">
            <p class="img-caption">Рисунок 2. Опорная точка Origin и работа с 3D-курсором при вращении и привязках</p>
        </div>

        <h3>Горячие клавиши для коллекций и Origin</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Действие</th>
                    <th>Сочетание / команда</th>
                    <th>Назначение</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Переместить объект в коллекцию</td>
                    <td><kbd>M</kbd> (в Object Mode)</td>
                    <td>Быстрая сортировка выделенных объектов по коллекциям</td>
                </tr>
                <tr>
                    <td>Связать объект с дополнительной коллекцией</td>
                    <td><kbd>Shift + M</kbd></td>
                    <td>Объект одновременно присутствует в двух коллекциях без дублирования геометрии</td>
                </tr>
                <tr>
                    <td>Меню привязок курсора и выделения</td>
                    <td><kbd>Shift + S</kbd></td>
                    <td>Перемещение 3D-курсора к выделенному элементу или в центр координат</td>
                </tr>
                <tr>
                    <td>Перенос опорной точки Origin</td>
                    <td><kbd>ПКМ → Set Origin</kbd></td>
                    <td>Смена центра вращения и масштабирования объекта</td>
                </tr>
                <tr>
                    <td>Режим прямого сдвига Origin</td>
                    <td><kbd>Ctrl + .</kbd></td>
                    <td>Позволяет двигать и вращать только опорную точку, не сдвигая саму сетку</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: Коллекции, Origin и 3D-курсор</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/2fccd6c95e0d2962673a7af291043354/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 5. Порядок в Outliner, управление коллекциями и настройка опорной точки Origin</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Если нужно вращать элемент вокруг определённого края или шарнира, перейдите в <strong>Edit Mode</strong>, выделите нужные вершины или ребро, нажмите <kbd>Shift + S → Cursor to Selected</kbd>, вернитесь в <strong>Object Mode</strong> и выберите <kbd>ПКМ → Set Origin → Origin to 3D Cursor</kbd>.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Коллекции и Origin</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-collections">
            <div class="quiz-question">
                <p><strong>1. Какая клавиша в Object Mode открывает меню перемещения выделенных объектов в коллекцию?</strong></p>
                <label><input type="radio" name="q1" value="a"> C</label>
                <label><input type="radio" name="q1" value="b"> M</label>
                <label><input type="radio" name="q1" value="c"> G</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какое сочетание клавиш открывает круговое меню привязок 3D-курсора и выделения?</strong></p>
                <label><input type="radio" name="q2" value="a"> Ctrl + A</label>
                <label><input type="radio" name="q2" value="b"> Alt + R</label>
                <label><input type="radio" name="q2" value="c"> Shift + S</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что определяет опорная точка (Origin) объекта в Blender?</strong></p>
                <label><input type="radio" name="q3" value="a"> Локальный центр координат, вокруг которого объект вращается и масштабируется</label>
                <label><input type="radio" name="q3" value="b"> Максимальное количество полигонов при рендере</label>
                <label><input type="radio" name="q3" value="c"> Направление основного источника освещения сцены</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderCollectionsQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-collections"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="modifiers.php" class="btn">Модификаторы</a>
        <a href="#" id="next-btn-blender-collections" class="btn disabled">Материалы и шейдеры</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>