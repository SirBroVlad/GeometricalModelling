<?php
$pageTitle = 'Geometry Nodes в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 9: Узлы геометрии (Geometry Nodes)</h2>

        <h3>Что такое Geometry Nodes?</h3>
        <p><strong>Geometry Nodes</strong> – это система процедурного моделирования на основе узлов (нодов). Вместо ручного редактирования каждого полигона вы собираете логику генерации и изменения геометрии из связанных узлов, получая гибкий, настраиваемый результат.</p>
        <ul>
            <li><strong>Group Input и Group Output</strong> – входная и выходная точки геометрии; всё, что соединяет эти узлы, формирует итоговый результат модификатора Geometry Nodes.</li>
            <li><strong>Атрибуты (Attributes)</strong> – числовые, векторные или булевы данные, привязанные к элементам сетки (точкам, рёбрам, граням или экземплярам).</li>
            <li><strong>Инстансинг (Instance on Points)</strong> – быстрое размещение копий объектов или геометрии в точках другой сетки, кривой или линии.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/geometry_nodes_tree.png" alt="Дерево узлов Geometry Nodes в редакторе Blender">
            <p class="img-caption">Рисунок 1. Связь узлов геометрии, параметров и экземпляров в Geometry Nodes</p>
        </div>

        <div class="info-block">
            <h4>Параметрический контроль без ручной переделки</h4>
            <p>Выходной сокет узла <strong>Group Input</strong> автоматически превращается в параметр прямо в стеке модификаторов объекта – удобно менять шаг расстановки, высоту, плотность или поворот на лету.</p>
        </div>
    </section>
</div>

<?php include '../../includes/footer.php'; ?>