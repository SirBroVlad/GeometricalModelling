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
            <img src="/images/blender/shader_editor_nodes.png" alt="Редактор узлов Shader Editor и Principled BSDF в Blender">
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
    </section>
</div>

<?php include '../../includes/footer.php'; ?>