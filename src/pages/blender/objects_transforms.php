<?php
$pageTitle = 'Объекты и трансформации в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 3: Объекты и трансформации</h2>

        <h3>Объекты и оси координат в Blender</h3>
        <p>В 3D-вьюпорте каждый элемент сцены – меш, камера, источник света или пустышка (Empty) – является объектом со своим положением, поворотом и масштабом в пространстве.</p>
        <ul>
            <li><strong>Ось X (красная)</strong> – направление влево / вправо по ширине сцены.</li>
            <li><strong>Ось Y (зелёная)</strong> – направление вперёд / назад по глубине сцены.</li>
            <li><strong>Ось Z (синяя)</strong> – направление вверх / вниз по высоте (в Blender вертикальная ось именно Z).</li>
        </ul>

        <div class="info-block">
            <h4>Почему важно применять трансформации (Apply Scale / Rotation)?</h4>
            <p>Если растянуть объект в Object Mode клавишей <kbd>S</kbd>, его масштаб станет неравномерным (например, <code>2.5</code> по оси X). При дальнейшем моделировании или наложении модификаторов это может исказить фаски, скругления и текстуры. Сочетание <kbd>Ctrl + A</kbd> позволяет зафиксировать текущий масштаб или поворот как базовый.</p>
        </div>

        <h3>Основные команды трансформации</h3>
        <ul>
            <li><strong>Перемещение (Grab / Move)</strong> – нажать <kbd>G</kbd>, затем при необходимости указать ось (<kbd>X</kbd>, <kbd>Y</kbd> или <kbd>Z</kbd>) и ввести точное смещение с клавиатуры (например, <code>1.5</code> метра).</li>
            <li><strong>Вращение (Rotate)</strong> – нажать <kbd>R</kbd>, выбрать ось (<kbd>X</kbd>, <kbd>Y</kbd>, <kbd>Z</kbd>) и задать угол поворота (например, <code>90</code> градусов) или подвигать мышью.</li>
            <li><strong>Масштабирование (Scale)</strong> – нажать <kbd>S</kbd>, выбрать ось при необходимости и задать коэффициент масштаба или размер.</li>
            <li><strong>Отмена или сброс</strong> – <kbd>ПКМ</kbd> во время трансформации отменяет текущее действие, а <kbd>Alt + G</kbd>, <kbd>Alt + R</kbd>, <kbd>Alt + S</kbd> сбрасывают перемещение, поворот или масштаб объекта.</li>
        </ul>

        <h3>Горячие клавиши трансформаций и привязок</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Действие</th>
                    <th>Сочетание / клавиша</th>
                    <th>Зачем используется</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Перемещение / вращение / масштаб</td>
                    <td><kbd>G</kbd> / <kbd>R</kbd> / <kbd>S</kbd></td>
                    <td>Базовые операции с объектами и элементами сетки в сцене</td>
                </tr>
                <tr>
                    <td>Фиксация трансформации вдоль оси</td>
                    <td><kbd>X</kbd>, <kbd>Y</kbd>, <kbd>Z</kbd></td>
                    <td>Точное движение или поворот строго по одной координатной оси</td>
                </tr>
                <tr>
                    <td>Применение масштаба и поворота</td>
                    <td><kbd>Ctrl + A</kbd></td>
                    <td>Сброс накопленного масштаба к <code>1.0</code> перед моделированием и модификаторами</td>
                </tr>
                <tr>
                    <td>Временная привязка (Snap)</td>
                    <td><kbd>Ctrl</kbd> во время <kbd>G</kbd> / <kbd>R</kbd> / <kbd>S</kbd></td>
                    <td>Пошаговый поворот, шаг сетки или привязка к элементам сцены</td>
                </tr>
                <tr>
                    <td>Сброс положения / поворота / масштаба</td>
                    <td><kbd>Alt + G</kbd> / <kbd>Alt + R</kbd> / <kbd>Alt + S</kbd></td>
                    <td>Быстрый возврат объекта к исходным параметрам трансформации</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: Объекты, оси и трансформации в Blender</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/985c081ad5979eeda524f10b1fc35c5a/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 2. Практика перемещения, вращения, масштабирования и применения трансформаций</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Перед тем как ставить мебель на пол в практическом проекте комнаты, проверьте значение <strong>Scale</strong> в боковой панели <kbd>N</kbd> (вкладка <em>Item</em>) – если там не единицы, примените <strong>Scale</strong> через <kbd>Ctrl + A</kbd>, чтобы толщина ножек, полок и фасок вела себя предсказуемо.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Объекты и трансформации</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-transforms">
            <div class="quiz-question">
                <p><strong>1. Какая клавиша запускает перемещение объекта в 3D-вьюпорте Blender?</strong></p>
                <label><input type="radio" name="q1" value="a"> G</label>
                <label><input type="radio" name="q1" value="b"> R</label>
                <label><input type="radio" name="q1" value="c"> S</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какое сочетание клавиш применяет масштаб и поворот объекта, возвращая Scale к 1.0?</strong></p>
                <label><input type="radio" name="q2" value="a"> Alt + G</label>
                <label><input type="radio" name="q2" value="b"> Ctrl + A</label>
                <label><input type="radio" name="q2" value="c"> Shift + S</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какая ось в Blender отвечает за высоту (направление вверх / вниз)?</strong></p>
                <label><input type="radio" name="q3" value="a"> Ось X</label>
                <label><input type="radio" name="q3" value="b"> Ось Y</label>
                <label><input type="radio" name="q3" value="c"> Ось Z</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderTransformsQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-transforms"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="interface.php" class="btn">Интерфейс и навигация</a>
        <a href="#" id="next-btn-blender-transforms" class="btn disabled">Режим редактирования меша</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>