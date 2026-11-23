<?php
$pageTitle = 'Введение в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 1: Введение в Blender</h2>

        <h3>Что такое Blender?</h3>
        <p>Blender — это бесплатный пакет с открытым исходным кодом для 3D-моделирования, создания сцен, анимации, симуляции, работы с материалами и рендеринга.</p>
        <p>Модуль по Blender можно проходить с нуля — предварительные навыки работы в других 3D-программах не требуются.</p>

        <div class="info-block">
            <h4>Зачем изучать Blender?</h4>
            <p>Blender объединяет весь цикл создания трёхмерной графики в одном приложении: от построения геометрии и настройки материалов до освещения и финального рендера. В этом модуле мы разберём базовые инструменты и пошагово соберём полноценную комнату.</p>
        </div>

        <h3>Основные этапы работы в Blender</h3>
        <ul>
            <li><strong>Моделирование (Modeling)</strong> — создание объёмных форм из примитивов, редактирование сетки (вершины, рёбра, грани) и применение модификаторов.</li>
            <li><strong>Организация сцены</strong> — управление объектами, коллекциями, опорными точками (Origin) и 3D-курсором.</li>
            <li><strong>Материалы и шейдеры (Shading)</strong> — настройка цвета, шероховатости, отражений, стекла и текстур.</li>
            <li><strong>Освещение и рендер (Lighting & Render)</strong> — настройка источников света, окружения, камеры и получение итогового изображения.</li>
        </ul>

        <h3>Как устроен модуль по Blender</h3>
        <div class="sections-grid">
            <div class="section-card">
                <h4>Теория и инструменты</h4>
                <p>Познакомимся с интерфейсом, трансформациями, режимом редактирования, модификаторами, материалами, светом и рендером.</p>
            </div>
            <div class="section-card">
                <h4>Практика: «Комната»</h4>
                <p>Поэтапно соберём комнату: коробку со стенами и проёмами, мебель и детали интерьера, материалы, свет и камеру.</p>
            </div>
            <div class="section-card">
                <h4>Тесты и прогресс</h4>
                <p>После каждой темы проходит мини-тест для закрепления материала и открытия следующего шага, а в конце — итоговый тест.</p>
            </div>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Введение в Blender</h3>
        <p>Ответьте на все вопросы, чтобы разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-intro">
            <div class="quiz-question">
                <p><strong>1. Какой лицензией распространяется Blender?</strong></p>
                <label><input type="radio" name="q1" value="a"> Только платной коммерческой лицензией</label>
                <label><input type="radio" name="q1" value="b"> Бесплатно, с открытым исходным кодом</label>
                <label><input type="radio" name="q1" value="c"> Только в виде браузерной подписки</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какие задачи можно решать в Blender?</strong></p>
                <label><input type="radio" name="q2" value="a"> 3D-моделирование, работу с материалами, освещение, анимацию и рендеринг</label>
                <label><input type="radio" name="q2" value="b"> Только разработку конструкторских чертежей по ЕСКД</label>
                <label><input type="radio" name="q2" value="c"> Только редактирование растровых фотографий</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что станет практическим итогом в завершающих уроках этого модуля?</strong></p>
                <label><input type="radio" name="q3" value="a"> Модель автомобиля с ДВС</label>
                <label><input type="radio" name="q3" value="b"> Печатная плата</label>
                <label><input type="radio" name="q3" value="c"> Трёхмерная комната с мебелью, материалами, светом и рендером</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderIntroQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-intro"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="/" class="btn">На главную</a>
        <a href="#" id="next-btn-blender-intro" class="btn disabled">Интерфейс и навигация</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>