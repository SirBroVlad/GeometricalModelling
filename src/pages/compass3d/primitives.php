<?php $pageTitle = 'Геометрические примитивы'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Геометрические примитивы</h2>
        
        <h3>Что такое примитивы?</h3>
        <p>Геометрические примитивы – это базовые фигуры, из которых строится любой эскиз в КОМПАС-3D. Умение быстро и точно рисовать примитивы – ключ к эффективному моделированию.</p>
        
        <div class="info-block">
            <h4>Основные примитивы в КОМПАС-3D</h4>
            <p>Программа предлагает широкий набор инструментов: отрезок, окружность, прямоугольник, многоугольник, эллипс, дуга и другие. Все они находятся на панели «Геометрия».</p>
        </div>

        <h3>1. Отрезок</h3>
        <p>Самый простой и часто используемый примитив. Для построения нужно указать две точки – начало и конец. Отрезок может быть горизонтальным, вертикальным или под любым углом.</p>
        <ul>
            <li><strong>Горизонтальный отрезок</strong> – строится параллельно оси X.</li>
            <li><strong>Вертикальный отрезок</strong> – строится параллельно оси Y.</li>
            <li><strong>Отрезок под углом</strong> – задается длина и угол наклона.</li>
        </ul>
        <h3>3. Прямоугольник</h3>
        <p>Строится по двум противоположным углам. Прямоугольники используются для создания базовых контуров деталей, пазов и выступов.</p>
        
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_primitives.png" alt="Панель геометрических примитивов" class="content-img">
            <p class="img-caption">Рис. 8. Панель инструментов «Геометрия» с основными примитивами</p>
        </div>

        <h3>4. Многоугольник</h3>
        <p>Правильный многоугольник (треугольник, пятиугольник, шестиугольник и т.д.). Задается количество сторон, радиус описанной или вписанной окружности.</p>

        <h3>5. Эллипс</h3>
        <p>Строится по центру и полуосям. Используется для создания овальных отверстий и декоративных элементов.</p>

        <h3>Пошаговое создание примитива</h3>
        <ol>
            <li>Войдите в режим редактирования эскиза.</li>
            <li>На панели инструментов выберите нужный примитив (например, «Отрезок»).</li>
            <li>На панели свойств задайте параметры (длину, угол, стиль линии).</li>
            <li>Укажите первую точку на чертеже (можно ввести координаты вручную).</li>
            <li>Укажите вторую точку (или нажмите Enter для завершения).</li>
            <li>Повторите для других примитивов.</li>
        </ol>

        <div class="media-block video-block">
            <h3>Видеоурок: Рисование геометрических примитивов</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/7df0b486e40e96ce5e5da66cf402223d/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 4. Практика построения примитивов в эскизе</p>
        </div>
        <h3>2. Окружность</h3>
        <p>Строится по центру и радиусу (или диаметру). Окружности часто используются для создания отверстий, валов и других цилиндрических элементов.</p>
    </section>
    <section class="content-section">
        <h3>Мини-тест: Проверь знания о примитивах</h3>
            <div class="quiz-block" id="quiz-primitives">
                <div class="quiz-question">
                    <p><strong>1. Какой примитив строится по двум противоположным углам?</strong></p>
                    <label><input type="radio" name="q1" value="a"> Окружность</label>
                    <label><input type="radio" name="q1" value="b"> Прямоугольник</label>
                    <label><input type="radio" name="q1" value="c"> Эллипс</label>
                </div>
                
                <div class="quiz-question">
                    <p><strong>2. Что нужно указать для построения окружности?</strong></p>
                    <label><input type="radio" name="q2" value="a"> Две точки</label>
                    <label><input type="radio" name="q2" value="b"> Центр и радиус</label>
                    <label><input type="radio" name="q2" value="c"> Три точки</label>
                </div>

                <div class="quiz-question">
                    <p><strong>3. Какой примитив используется для создания правильных многоугольников (шестиугольник, пятиугольник)?</strong></p>
                    <label><input type="radio" name="q3" value="a"> Отрезок</label>
                    <label><input type="radio" name="q3" value="b"> Прямоугольник</label>
                    <label><input type="radio" name="q3" value="c"> Многоугольник</label>
                </div>

                <button class="btn quiz-check" onclick="checkPrimitivesQuiz()">Проверить ответы</button>
                <div class="quiz-result" id="quiz-result-primitives"></div>
            </div>
    </section>

    <nav class="section-nav">
        <a href="sketch-basics.php" class="btn">← Основы эскизов</a>
        <a href="#" id="next-btn-primitives" class="btn disabled">Размеры и допуски →</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>