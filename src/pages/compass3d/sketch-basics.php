<?php $pageTitle = 'Основы эскизов в КОМПАС-3D'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Основы создания эскизов</h2>
        
        <h3>Что такое эскиз?</h3>
        <p>Эскиз в КОМПАС-3D – это плоское двумерное изображение, на базе которого строятся трехмерные операции (выдавливание, вращение и др.). Любой сложный 3D-объект начинается с простого эскиза.</p>
        
        <div class="info-block">
            <h4>Золотое правило моделирования</h4>
            <p>«Сначала построй эскиз, затем примени к нему операцию». Без эскиза большинство 3D-операций в КОМПАС-3D просто недоступны.</p>
        </div>

        <h3>Выбор плоскости для эскиза</h3>
        <p>Перед началом рисования система попросит указать плоскость. В КОМПАС-3D есть три базовые плоскости:</p>
        <ul>
            <li><strong>XY (Горизонтальная)</strong> – вид сверху.</li>
            <li><strong>XZ (Фронтальная)</strong> – вид спереди (используется чаще всего).</li>
            <li><strong>YZ (Профильная)</strong> – вид слева.</li>
        </ul>

        <h3>Пошаговое создание первого эскиза</h3>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_new_sketch.png" alt="Создание нового эскиза" class="content-img">
            <p class="img-caption">Рис. 7. Кнопка создания нового эскиза на панели инструментов</p>
        </div>
        <ol>
            <li>Нажмите кнопку <strong>«Создать эскиз»</strong> на панели инструментов или в дереве модели.</li>
            <li>Укажите одну из базовых плоскостей (например, XY).</li>
            <li>Интерфейс переключится в режим редактирования эскиза: дерево модели скроется, а панель свойств покажет инструменты рисования.</li>
            <li>Используйте инструменты <strong>«Отрезок»</strong>, <strong>«Окружность»</strong> или <strong>«Прямоугольник»</strong> для создания геометрии.</li>
            <li>Нажмите кнопку <strong>«Выйти из режима редактирования эскиза»</strong> (зеленая галочка), чтобы завершить работу.</li>
        </ol>

        <div class="media-block video-block">
            <h3>Видеоурок: Создание и редактирование эскиза</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/b76168ac4bedaf96ab909ae2042746fe/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 3. Практический пример создания эскиза с нуля</p>
        </div>

    </section>
    <section class="content-section">
        <h3> Мини-тест: Проверь свои знания об эскизах</h3>
            <div class="quiz-block" id="quiz-sketch">
                <div class="quiz-question">
                    <p><strong>1. Что необходимо создать перед операцией выдавливания?</strong></p>
                    <label><input type="radio" name="q1" value="a"> Сборку</label>
                    <label><input type="radio" name="q1" value="b"> Эскиз</label>
                    <label><input type="radio" name="q1" value="c"> Чертеж</label>
                </div>
                
                <div class="quiz-question">
                    <p><strong>2. Сколько базовых плоскостей по умолчанию есть в новой детали?</strong></p>
                    <label><input type="radio" name="q2" value="a"> Одна</label>
                    <label><input type="radio" name="q2" value="b"> Две</label>
                    <label><input type="radio" name="q2" value="c"> Три</label>
                </div>

                <button class="btn quiz-check" onclick="checkSketchQuiz()">Проверить ответы</button>
                <div class="quiz-result" id="quiz-result-sketch"></div>
            </div>
    </section>

    <nav class="section-nav">
        <a href="interface.php" class="btn">← Интерфейс программы</a>
        <a href="#" id="next-btn-sketch" class="btn disabled">Геометрические примитивы →</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>