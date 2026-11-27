<?php
$pageTitle = 'Камера и рендер в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 11: Камера и рендер (Camera & Render)</h2>

        <h3>Настройка камеры и кадрирование</h3>
        <p><strong>Камера</strong> определяет итоговую точку обзора и композицию финального изображения. Переключиться в вид из активной камеры можно клавишей <kbd>Numpad 0</kbd>, а быстро подстроить ракурс под текущий вид вьюпорта – через <kbd>Ctrl + Alt + Numpad 0</kbd>.</p>
        <ul>
            <li><strong>Фокусное расстояние (Focal Length, мм)</strong> – управляет углом обзора: широкие значения (18–28 мм) расширяют пространство, а портретные/теле (50–85+ мм) сжимают перспективу и уменьшают искажения.</li>
            <li><strong>Глубина резкости (Depth of Field)</strong> – позволяет размыть передний или задний план, задав точку фокуса (<em>Focus Distance</em> или объект в поле <em>Focus on Object</em>) и диафрагму (<em>F-Stop</em>).</li>
            <li><strong>Паспарту (Passepartout) и направляющие</strong> – во вкладке <em>Camera Properties → Viewport Display</em> удобно затемнять область вне кадра и включать сетку композиции.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/camera_render_setup.png" alt="Настройка камеры и кадрирования в сцене Blender">
            <p class="img-caption">Рисунок 1. Работа с камерой, глубиной резкости и кадрированием в Blender</p>
        </div>

        <div class="info-block">
            <h4>Быстрая навигация камерой во вьюпорте</h4>
            <p>Включите в боковой панели (<kbd>N</kbd> → <em>View → View Lock</em>) галочку <strong>Camera to View</strong>, чтобы двигать камеру обычной навигацией вьюпорта, а после выбора ракурса снимите её, чтобы случайно не сбить кадр.</p>
        </div>

        <h3>Движки рендера и параметры качества</h3>
        <p>Во вкладке <strong>Render Properties</strong> выбирается движок расчёта финального кадра и задаются параметры качества:</p>
        <ul>
            <li><strong>Eevee</strong> – быстрый движок рендера в реальном времени; отлично подходит для предпросмотра, стилистики, анимаций и быстрых итераций.</li>
            <li><strong>Cycles</strong> – физически корректный движок трассировки лучей (<em>Path Tracing</em>) с реалистичными отражениями, преломлениями, тенями и рассеянным светом; требует больше сэмплов (<em>Samples</em>) и времени.</li>
            <li><strong>Шумоподавление (Denoising)</strong> – очищает зернистость в Cycles при умеренном числе сэмплов, сохраняя четкость деталей.</li>
        </ul>

        <h3>Разрешение и сохранение результата</h3>
        <p>Во вкладке <strong>Output Properties</strong> настраиваются размер кадра и формат сохранения:</p>
        <ul>
            <li><strong>Resolution (X × Y и Percentage)</strong> – базовый Full HD (1920×1080); для черновых тестов удобно снижать масштаб до 50%.</li>
            <li><strong>Формат вывода и путь</strong> – для статичных кадров используют <em>PNG</em> (с возможностью прозрачного фона через <em>RGBA</em>) или <em>JPEG</em>, а для анимации чаще рендерят последовательность кадров в PNG перед сборкой в видео.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/render_engines_comparison.png" alt="Сравнение качества и шумоподавления в рендере Blender">
            <p class="img-caption">Рисунок 2. Настройки рендера, сэмплов, шумоподавления и итогового кадра в Blender</p>
        </div>
    </section>
</div>

<?php include '../../includes/footer.php'; ?>