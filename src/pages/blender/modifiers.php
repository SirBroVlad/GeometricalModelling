<?php
$pageTitle = 'Модификаторы в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 5: Модификаторы (Modifiers)</h2>

        <h3>Что такое модификаторы и стек модификаторов?</h3>
        <p>Модификаторы – это неразрушающие операции, которые изменяют геометрию объекта в реальном времени, не трогая напрямую базовую сетку в <strong>Edit Mode</strong>.</p>
        <p>Все модификаторы настраиваются во вкладке <strong>Modifier Properties</strong> (иконка гаечного ключа) и выстраиваются в последовательный стек сверху вниз: результат верхнего модификатора передаётся на вход следующему.</p>

        <div class="info-block">
            <h4>Порядок в стеке имеет значение</h4>
            <p>Например, фаска (<strong>Bevel</strong>) или сглаживание (<strong>Subdivision Surface</strong>), стоящие выше или ниже зеркала (<strong>Mirror</strong>) или утолщения (<strong>Solidify</strong>), дадут разную форму. Сначала выстраивайте пропорции и стек, а применять модификаторы (<strong>Apply</strong>) стоит только тогда, когда геометрия полностью готова.</p>
        </div>

        <h3>Основные модификаторы для 3D-моделирования</h3>
        <ul>
            <li><strong>Subdivision Surface</strong> – плавно подразделяет полигоны и сглаживает сетку; ключевые параметры – уровни подразделений во вьюпорте (<em>Levels Viewport</em>) и на рендере (<em>Render</em>).</li>
            <li><strong>Mirror</strong> – зеркально отражает геометрию относительно выбранной оси (обычно <code>X</code>) или зеркального объекта; отлично экономит время на симметричных деталях.</li>
            <li><strong>Bevel</strong> – создаёт аккуратные фаски и скругления по рёбрам или углам с контролем ширины (<em>Width</em>) и числа сегментов (<em>Segments</em>).</li>
            <li><strong>Solidify</strong> – придаёт толщину плоским или однослойным поверхностям, превращая оболочку в объёмную стенку с заданным смещением.</li>
            <li><strong>Array</strong> – создаёт линейный или радиальный массив копий объекта/сетки с настройкой смещения и количества экземпляров.</li>
        </ul>

        <h3>Работа со стеком и быстрые действия</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Операция / элемент</th>
                    <th>Как выполнить</th>
                    <th>Зачем нужно</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Применение модификатора к сетке</td>
                    <td><kbd>Ctrl + A</kbd> над модификатором (в Object Mode)</td>
                    <td>Превращает результат модификатора в реальную геометрию объекта</td>
                </tr>
                <tr>
                    <td>Временное отключение во вьюпорте</td>
                    <td>Иконка монитора в шапке модификатора</td>
                    <td>Позволяет оценить исходную сетку или разгрузить вьюпорт</td>
                </tr>
                <tr>
                    <td>Перемещение по стеку</td>
                    <td>Перетаскивание за «ручки» в шапке модификатора</td>
                    <td>Меняет последовательность расчёта операций сверху вниз</td>
                </tr>
                <tr>
                    <td>Сглаживание сетки с Subdivision Surface</td>
                    <td>Shade Smooth + Subdivision Surface</td>
                    <td>Даёт ровные блики без видимых граней полигонов</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: Модификаторы и стек в Blender</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/4dbf689dafdd69c9d550729e9abcb7e6/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 4. Принцип работы стека модификаторов и базовые модификаторы моделирования</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Перед добавлением <strong>Mirror</strong> или <strong>Bevel</strong> проверьте, что опорная точка (<em>Origin</em>) находится там, где нужно (например, по центру симметрии), а масштаб объекта применён через <kbd>Ctrl + A → Scale</kbd> – так ширина фаски и зеркальное отражение не будут искажены.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Модификаторы</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-modifiers">
            <div class="quiz-question">
                <p><strong>1. Какой модификатор плавно подразделяет полигоны и сглаживает сетку?</strong></p>
                <label><input type="radio" name="q1" value="a"> Solidify</label>
                <label><input type="radio" name="q1" value="b"> Subdivision Surface</label>
                <label><input type="radio" name="q1" value="c"> Array</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какой модификатор придаёт толщину плоским или однослойным поверхностям?</strong></p>
                <label><input type="radio" name="q2" value="a"> Solidify</label>
                <label><input type="radio" name="q2" value="b"> Mirror</label>
                <label><input type="radio" name="q2" value="c"> Bevel</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. В каком порядке вычисляются модификаторы в стеке?</strong></p>
                <label><input type="radio" name="q3" value="a"> Снизу вверх</label>
                <label><input type="radio" name="q3" value="b"> Одновременно без порядка</label>
                <label><input type="radio" name="q3" value="c"> Сверху вниз</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderModifiersQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-modifiers"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="edit_mode_mesh.php" class="btn">Режим редактирования меша</a>
        <a href="#" id="next-btn-blender-modifiers" class="btn disabled">Коллекции и Origin</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>