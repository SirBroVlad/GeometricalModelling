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
    </section>
</div>

<?php include '../../includes/footer.php'; ?>