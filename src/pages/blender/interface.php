<?php
$pageTitle = 'Интерфейс и навигация в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 2: Интерфейс и навигация</h2>

        <h3>Основные области интерфейса Blender</h3>
        <p>Окно Blender гибко настраивается и разбивается на отдельные редакторы, каждый из которых отвечает за свою задачу в сцене.</p>
        <ul>
            <li><strong>3D Viewport (3D-вьюпорт)</strong> – центральная рабочая область для просмотра сцены, выделения объектов, трансформаций и моделирования.</li>
            <li><strong>Outliner (Аутлайнер)</strong> – древовидный список всех объектов, коллекций, камер и источников света в сцене.</li>
            <li><strong>Properties (Свойства)</strong> – панель настроек выбранного объекта, модификаторов, материалов, мира и параметров рендера.</li>
            <li><strong>Timeline / Asset / Shader редакторы</strong> – дополнительные окна, которые открываются по мере необходимости или переключаются через рабочие пространства.</li>
        </ul>

        <div class="info-block">
            <h4>Рабочие пространства (Workspaces)</h4>
            <p>В верхней панели расположены готовые вкладки рабочих пространств: <strong>Layout</strong> (компоновка сцены), <strong>Modeling</strong> (редактирование сетки), <strong>Sculpting</strong> (скульптинг), <strong>UV Editing</strong> (развёртка), <strong>Shading</strong> (материалы и ноды) и <strong>Rendering</strong> (просмотр рендера).</p>
        </div>

        <h3>Навигация в 3D-вьюпорте</h3>
        <p>Уверенное перемещение по сцене экономит больше всего времени при моделировании и сборке интерьера:</p>
        <ul>
            <li><strong>Вращение (Orbit)</strong> – зажать среднюю кнопку мыши (СКМ) и двигать курсор.</li>
            <li><strong>Панорамирование (Pan)</strong> – зажать <code>Shift + СКМ</code> и двигать курсор.</li>
            <li><strong>Приближение / отдаление (Zoom)</strong> – крутить колёсико мыши или нажать <code>Ctrl + СКМ</code> и вести мышь вверх/вниз.</li>
            <li><strong>Вид с осей и ортографический режим</strong> – клавиши Numpad (<code>1</code> – спереди, <code>3</code> – справа, <code>7</code> – сверху, <code>5</code> – перспективный/ортографический режим) или гизмо осей в правом верхнем углу вьюпорта.</li>
        </ul>

        <h3>Горячие клавиши навигации и отображения</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Действие</th>
                    <th>Сочетание / клавиша</th>
                    <th>Когда пригождается</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Вращение камеры вокруг сцены</td>
                    <td><kbd>СКМ</kbd></td>
                    <td>Быстрый осмотр объекта или комнаты со всех сторон</td>
                </tr>
                <tr>
                    <td>Смещение камеры вбок / вверх-вниз</td>
                    <td><kbd>Shift + СКМ</kbd></td>
                    <td>Переход к нужному участку без потери угла обзора</td>
                </tr>
                <tr>
                    <td>Центрирование на выделенном объекте</td>
                    <td><kbd>Numpad .</kbd></td>
                    <td>Возврат камеры к объекту, если потерял его в сцене</td>
                </tr>
                <tr>
                    <td>Переключение режимов отображения вьюпорта</td>
                    <td><kbd>Z</kbd></td>
                    <td>Быстрый переход между каркасом, солидом, материалами и рендером</td>
                </tr>
                <tr>
                    <td>Скрыть / показать боковые панели вьюпорта</td>
                    <td><kbd>N</kbd> и <kbd>T</kbd></td>
                    <td>Освобождение места на экране при работе с объектом</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: Знакомство с интерфейсом Blender</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/c87e7a309cd27f760e97d24d5491000a/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 1. Обзор окон, панелей и навигации в 3D-вьюпорте Blender</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Если на клавиатуре нет цифрового блока (Numpad), откройте <strong>Edit → Preferences → Input</strong> и включите опцию <strong>Emulate Numpad</strong> – тогда переключать виды спереди, сбоку и сверху можно обычными верхними цифрами.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Интерфейс и навигация</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-interface">
            <div class="quiz-question">
                <p><strong>1. Какое редакторное окно отвечает за древовидный список всех объектов и коллекций в сцене?</strong></p>
                <label><input type="radio" name="q1" value="a"> Properties</label>
                <label><input type="radio" name="q1" value="b"> Outliner</label>
                <label><input type="radio" name="q1" value="c"> Timeline</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какое сочетание клавиш смещает камеру вбок / вверх-вниз (панорамирование) в 3D-вьюпорте?</strong></p>
                <label><input type="radio" name="q2" value="a"> Ctrl + СКМ</label>
                <label><input type="radio" name="q2" value="b"> Alt + СКМ</label>
                <label><input type="radio" name="q2" value="c"> Shift + СКМ</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какая клавиша позволяет быстро сменить режим отображения вьюпорта (например, каркас или солид)?</strong></p>
                <label><input type="radio" name="q3" value="a"> Z</label>
                <label><input type="radio" name="q3" value="b"> G</label>
                <label><input type="radio" name="q3" value="c"> R</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderInterfaceQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-interface"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="intro.php" class="btn">Введение в Blender</a>
        <a href="#" id="next-btn-blender-interface" class="btn disabled">Объекты и трансформации</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>