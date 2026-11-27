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
    </section>
</div>

<?php include '../../includes/footer.php'; ?>