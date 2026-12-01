<?php $pageTitle = 'Геометрические зависимости'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Геометрические зависимости</h2>
        
        <h3>Что такое геометрические зависимости?</h3>
        <p>Геометрические зависимости (связи) – это правила, которые накладываются на элементы эскиза для определения их взаимного расположения. Они делают эскиз «умным» и устойчивым к изменениям.</p>
        
        <div class="info-block">
            <h4>Зачем нужны зависимости?</h4>
            <p>Без зависимостей эскиз может «развалиться» при изменении размеров. Зависимости фиксируют взаимное положение элементов: параллельность, перпендикулярность, касание, симметрию и другие отношения.</p>
        </div>

        <h3>Основные типы зависимостей</h3>
        <ul>
            <li><strong>Горизонтальность</strong> – отрезок или линия становятся строго горизонтальными.</li>
            <li><strong>Вертикальность</strong> – отрезок или линия становятся строго вертикальными.</li>
            <li><strong>Параллельность</strong> – две линии становятся параллельными друг другу.</li>
            <li><strong>Перпендикулярность</strong> – две линии становятся перпендикулярными (угол 90 градусов).</li>
            <li><strong>Касание</strong> – две кривые (окружность и отрезок, две окружности) касаются друг друга.</li>
            <li><strong>Концентричность</strong> – две окружности имеют общий центр.</li>
            <li><strong>Симметрия</strong> – две точки или элементы симметричны относительно оси.</li>
            <li><strong>Равенство</strong> – два элемента (отрезка, окружности) имеют одинаковый размер.</li>
        </ul>
        <h3>Применение геометрических зависимостей</h3>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_constraints.png" alt="Применение геометрических зависимостей" class="content-img">
            <p class="img-caption">Рис. 10. Пример применения зависимостей: параллельность, перпендикулярность, касание</p>
        </div>
        
        <h3>Пошаговое наложение зависимости</h3>
        <ol>
            <li>Войдите в режим редактирования эскиза.</li>
            <li>На панели инструментов выберите нужную зависимость (например, «Параллельность»).</li>
            <li>Укажите первый элемент (линию, окружность).</li>
            <li>Укажите второй элемент.</li>
            <li>Зависимость будет наложена автоматически (появится специальный значок).</li>
        </ol>

        <h3>Автоматические зависимости</h3>
        <p>КОМПАС-3D может автоматически накладывать некоторые зависимости при рисовании. Например, если вы рисуете отрезок почти горизонтально, система сама предложит сделать его строго горизонтальным. Эта функция называется «Автозависимости» и включается в настройках.</p>

        <div class="media-block video-block">
            <h3>Видеоурок: Работа с геометрическими зависимостями</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/e66d47be2ed2c1c0c70e8a8686846024/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 6. Практика наложения зависимостей на элементы эскиза</p>
        </div>

        <h3>Статусы эскиза</h3>
        <p>После наложения всех необходимых зависимостей и размеров эскиз получает один из статусов:</p>
        
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Статус</th>
                    <th>Обозначение</th>
                    <th>Что означает</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Не определен</td><td>Синий цвет линий</td><td>Эскиз можно перемещать и изменять</td></tr>
                <tr><td>Эскиз определен</td><td>Черный цвет линий</td><td>Все степени свободы зафиксированы, эскиз готов к операции</td></tr>
                <tr><td>Переопределен</td><td>Красный цвет линий</td><td>Конфликт зависимостей или размеров, нужно исправить</td></tr>
            </tbody>
        </table>
    </section>
    <section class="content-section">
        <h3>Мини-тест-1: Проверь знания о зависимостях</h3>
        <div class="quiz-block" id="quiz-constraints-1">
            <div class="quiz-question">
                <p><strong>1. Какая зависимость делает две линии параллельными?</strong></p>
                <label><input type="radio" name="q1" value="a"> Перпендикулярность</label>
                <label><input type="radio" name="q1" value="b"> Параллельность</label>
                <label><input type="radio" name="q1" value="c"> Касание</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>2. Что означает черный цвет линий эскиза?</strong></p>
                <label><input type="radio" name="q2" value="a"> Эскиз не определен</label>
                <label><input type="radio" name="q2" value="b"> Эскиз определен (готов к операции)</label>
                <label><input type="radio" name="q2" value="c"> Ошибка в эскизе</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какая зависимость нужна, чтобы две окружности имели общий центр?</strong></p>
                <label><input type="radio" name="q3" value="a"> Концентричность</label>
                <label><input type="radio" name="q3" value="b"> Равенство</label>
                <label><input type="radio" name="q3" value="c"> Симметрия</label>
            </div>

            <button class="btn quiz-check" onclick="checkConstraintsQuiz1()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-constraints-1"></div>
        </div>
    </section>
    <section class="content-section">
        <h3>Мини-тест-2: Геометрические зависимости</h3>
        <p>Ответьте на вопросы, чтобы закрепить материал и разблокировать переход к следующей теме:</p>
        
        <div class="quiz-block" id="quiz-constraints">
            <div class="quiz-question">
                <p><strong>1. Какого цвета отображается полностью определенный эскиз в КОМПАС-3D?</strong></p>
                <label><input type="radio" name="q1" value="a"> Синий</label>
                <label><input type="radio" name="q1" value="b"> Черный</label>
                <label><input type="radio" name="q1" value="c"> Красный</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>2. Какая связь заставляет два отрезка лежать на одной прямой?</strong></p>
                <label><input type="radio" name="q2" value="a"> Коллинеарность</label>
                <label><input type="radio" name="q2" value="b"> Касательность</label>
                <label><input type="radio" name="q2" value="c"> Симметрия</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что произойдет, если наложить связь «Параллельность» на два пересекающихся отрезка?</strong></p>
                <label><input type="radio" name="q3" value="a"> Они станут параллельными</label>
                <label><input type="radio" name="q3" value="b"> Система выдаст ошибку</label>
                <label><input type="radio" name="q3" value="c"> Один из отрезков удалится</label>
            </div>

            <button class="btn quiz-check" onclick="checkConstraintsQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-constraints"></div>
        </div>
    </section>
    <nav class="section-nav">
        <a href="dimensions.php" class="btn">← Размеры и допуски</a>
        <a href="#" id="next-btn-constraints" class="btn disabled">Операция выдавливания →</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>