<?php
$pageTitle = 'Освещение и мир в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 10: Освещение и мир (Lighting & World)</h2>

        <h3>Типы источников света в Blender</h3>
        <p>Грамотный свет задаёт объём, форму, глубину пространства и настроение сцены. В Blender доступно четыре основных типа источников света (<strong>Light</strong>):</p>
        <ul>
            <li><strong>Point (Точечный)</strong> – излучает свет равномерно во всех направлениях от одной точки; удобно для лампочек, свечей и локальных акцентов.</li>
            <li><strong>Sun (Солнце)</strong> – параллельные лучи бесконечной удалённости; интенсивность зависит от угла поворота и параметра <em>Strength / Angle</em>, а не от позиции объекта в сцене.</li>
            <li><strong>Spot (Прожектор)</strong> – направленный конус света с регулировкой угла раскрытия (<em>Spot Size</em>) и мягкости края (<em>Spot Blend</em>).</li>
            <li><strong>Area (Область)</strong> – прямоугольная или круглая светящаяся плоскость, дающая мягкие, реалистичные тени; часто используется для студийного света и оконных проёмов.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/lighting_world_setup.png" alt="Настройка освещения и мира World в сцене Blender">
            <p class="img-caption">Рисунок 1. Работа источников света и фонового окружения World в сцене Blender</p>
        </div>

        <h3>Мир (World) и фоновое освещение</h3>
        <p>Вкладка <strong>World Properties</strong> и узел <strong>Background</strong> в <strong>Shader Editor</strong> (в режиме <em>World</em>) управляют общим светом окружающей среды:</p>
        <ul>
            <li><strong>Цвет или текстура фона</strong> – можно задать ровный цвет, градиент неба (<em>Sky Texture</em>) или панорамную карту окружения (<em>Environment Texture</em> с HDRI).</li>
            <li><strong>Сила освещения (Strength)</strong> – определяет яркость фонового света, который подсвечивает тени и формирует отражения на глянцевых и металлических поверхностях.</li>
        </ul>

        <div class="info-block">
            <h4>Схема трёх источников света</h4>
            <p>Для базового аккуратного кадра используйте схему: <strong>Key Light</strong> (ключевой свет – задаёт основной объём и тени), <strong>Fill Light</strong> (заполняющий – смягчает глубокие тени) и <strong>Rim / Back Light</strong> (контровой – отделяет силуэт объекта от фона).</p>
        </div>
    </section>
</div>

<?php include '../../includes/footer.php'; ?>