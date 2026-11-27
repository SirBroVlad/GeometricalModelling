<?php
$pageTitle = 'UV-развёртка и текстуры в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 8: UV-развёртка и текстуры (UV & Textures)</h2>

        <h3>Зачем нужна UV-развёртка?</h3>
        <p>Двумерные растровые текстуры (координаты <code>U</code> и <code>V</code>) имеют плоскую систему координат, а 3D-модель существует в трёхмерном пространстве. <strong>UV-развёртка</strong> разворачивает грани меша на плоскость <code>0..1</code>, чтобы текстура легла на поверхность без искажений и разрывов.</p>
        <ul>
            <li><strong>UV-острова (UV Islands)</strong> – отдельные плоские фрагменты сетки на UV-карте, получаемые после разрезания модели по швам.</li>
            <li><strong>Швы развёртки (Seams)</strong> – рёбра, отмеченные в <strong>Edit Mode</strong> (<em>Mark Seam</em>), по которым «разрезается» 3D-оболочка при разворачивании.</li>
            <li><strong>Рабочее пространство UV Editing</strong> – объединяет 3D-вьюпорт и окно <strong>UV Editor</strong> для проверки пропорций и компоновки островов.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/uv_editor_unwrapped.png" alt="UV-развёртка модели в окне UV Editor Blender">
            <p class="img-caption">Рисунок 1. Развёрнутые UV-острова на сетке координат в окне UV Editor</p>
        </div>

        <h3>Базовый процесс UV-развёртки</h3>
        <ul>
            <li><strong>Отметка швов (Mark Seam)</strong> – в <strong>Edit Mode</strong> выделите рёбра по скрытым или естественным границам деталей и отметьте их как швы (<em>Edge → Mark Seam</em>).</li>
            <li><strong>Разворачивание (Unwrap, <kbd>U</kbd>)</strong> – выделите сетку (<kbd>A</kbd>) и нажмите <kbd>U → Unwrap</kbd> для получения развёртки по отмеченным швам.</li>
            <li><strong>Упаковка островов (Pack Islands)</strong> – размещает UV-острова внутри квадрата UV с заданным отступом (<em>Margin</em>), чтобы плотность пикселей была равномерной.</li>
        </ul>

        <div class="info-block">
            <h4>Масштаб объекта влияет на плотность текстуры</h4>
            <p>Перед развёрткой (<strong>Unwrap</strong>) всегда применяйте масштаб объекта через <kbd>Ctrl + A → Scale</kbd> – иначе UV-острова растянутся по одной из осей и текстура исказится.</p>
        </div>

        <h3>Проверка текстур и искажений</h3>
        <p>Чтобы вовремя заметить растяжение полигонов или перекос рисунка, на этапе развёртки удобно использовать тестовую текстуру в клетку (<em>Color Grid / UV Grid</em>), а затем подключить готовые растровые карты через узел <strong>Image Texture</strong>.</p>
        <ul>
            <li><strong>Smart UV Project</strong> – быстрая автоматическая развёртка для сложных деталей или черновых моделей, когда ручная расстановка швов не требуется.</li>
            <li><strong>Отображение растяжения (Stretching)</strong> – в боковом меню <strong>UV Editor</strong> (<kbd>N</kbd> → <em>View → Overlays → Stretching</em>) подсвечивает зоны сильного растяжения или сжатия.</li>
            <li><strong>Текстуры в материале</strong> – узел <em>Texture Coordinate (UV)</em> передаёт координаты развёртки в <em>Image Texture</em>, а при экспорте модели растры важно хранить в папке проекта или упаковать в <code>.blend</code>.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/uv_checker_distortion.png" alt="Проверка UV-развёртки тестовой сеткой в Blender">
            <p class="img-caption">Рисунок 2. Проверка равномерности развёртки с помощью тестовой сетки</p>
        </div>

        <h3>Основные команды UV-развёртки</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Операция</th>
                    <th>Команда / клавиши</th>
                    <th>Назначение</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Меню развёртки в Edit Mode</td>
                    <td><kbd>U</kbd></td>
                    <td>Вызов Unwrap, Smart UV Project и других способов проецирования</td>
                </tr>
                <tr>
                    <td>Пометить / снять UV-шов</td>
                    <td><kbd>ПКМ → Mark Seam / Clear Seam</kbd></td>
                    <td>Задаёт границу разделения сетки на UV-острова</td>
                </tr>
                <tr>
                    <td>Масштабирование / поворот / сдвиг в UV Editor</td>
                    <td><kbd>S</kbd> / <kbd>R</kbd> / <kbd>G</kbd></td>
                    <td>Подгонка положения и размера UV-островов на карте</td>
                </tr>
                <tr>
                    <td>Упаковка всех островов</td>
                    <td><kbd>UV → Pack Islands</kbd></td>
                    <td>Компактная раскладка островов в пределах UV-квадрата с отступами</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: UV-развёртка и наложение текстур</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/8ab567c0bc3a49ebcdc37053939b7674/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 7. Расстановка швов, Unwrap, упаковка островов и подключение текстур</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Прячьте UV-швы (<strong>Mark Seam</strong>) на внутренних гранях, нижних плоскостях и стыках деталей – там разрыв текстуры не будет бросаться в глаза на рендере.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: UV-развёртка и текстуры</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-uv-textures">
            <div class="quiz-question">
                <p><strong>1. Как называются рёбра, по которым 3D-сетка разрезается при создании UV-развёртки?</strong></p>
                <label><input type="radio" name="q1" value="a"> Нормали (Normals)</label>
                <label><input type="radio" name="q1" value="b"> Швы (Seams)</label>
                <label><input type="radio" name="q1" value="c"> Фаски (Bevels)</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какая клавиша в Edit Mode открывает меню операций UV-развёртки (Unwrap, Smart UV Project)?</strong></p>
                <label><input type="radio" name="q2" value="a"> U</label>
                <label><input type="radio" name="q2" value="b"> M</label>
                <label><input type="radio" name="q2" value="c"> E</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что нужно сделать с масштабом объекта перед выполнением Unwrap, чтобы текстура не растянулась?</strong></p>
                <label><input type="radio" name="q3" value="a"> Удалить все модификаторы</label>
                <label><input type="radio" name="q3" value="b"> Переключить движок рендера на Cycles</label>
                <label><input type="radio" name="q3" value="c"> Применить масштаб через Ctrl + A → Scale</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderUvTexturesQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-uv-textures"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="materials_shading.php" class="btn">Материалы и шейдеры</a>
        <a href="#" id="next-btn-blender-uv-textures" class="btn disabled">Geometry Nodes</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>