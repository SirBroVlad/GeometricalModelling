<?php $pageTitle = 'Введение в КОМПАС-3D'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <h2>Раздел 1: Работа с КОМПАС-3D</h2>
    
    <section class="content-section">
        <h3>Что такое КОМПАС-3D?</h3>
        <p>КОМПАС-3D – это российская система автоматизированного проектирования (САПР), 
        разработанная компанией АСКОН.</p>
        <h3>Основные возможности:</h3>
        <ul>
            <li>3D-моделирование деталей и сборок</li>
            <li>Создание чертежей по ЕСКД</li>
            <li>Параметрическое проектирование</li>
        </ul>
        <div class="media-block">
            <img src="/assets/img/compass3d_interface.png" alt="Интерфейс КОМПАС-3D" class="content-img">
            <p class="img-caption">Рис. 1. Общий вид интерфейса КОМПАС-3D</p>
        </div>
        <div class="media-block video-block">
            <h3>Видеоурок: Знакомство с программой</h3>
            <div class="video-container">
                <iframe width="720" height="405" src="https://rutube.ru/play/embed/9f6adff714388f2f461e012b22b2db0e/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 1. Базовый обзор программы (замените ID видео на нужный)</p>
        </div>
    </section>
    <nav class="section-nav">
        <a href="/" class="btn">← На главную</a>
        <a href="sketch.php" class="btn">Создание эскизов →</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>