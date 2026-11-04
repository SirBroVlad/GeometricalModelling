<?php $pageTitle = 'Размеры и допуски в КОМПАС-3D'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Размеры и допуски</h2>
        
        <h3>Зачем нужны размеры?</h3>
        <p>Размеры определяют точные геометрические параметры детали: длину, ширину, высоту, диаметры, углы и расстояния между элементами. Без размеров 3D-модель остается просто «красивой картинкой» — её невозможно изготовить на производстве.</p>
        
        <div class="info-block">
            <h4>Правило ЕСКД</h4>
            <p>Все размеры на чертежах и в 3D-моделях должны соответствовать стандартам Единой системы конструкторской документации (ЕСКД). КОМПАС-3D автоматически соблюдает эти стандарты.</p>
        </div>

        <h3>Типы размеров в КОМПАС-3D</h3>
        <ul>
            <li><strong>Линейные размеры</strong> — определяют расстояния между точками, длину отрезков, ширину и высоту элементов.</li>
            <li><strong>Диаметральные размеры</strong> — обозначают диаметр окружностей и цилиндрических поверхностей (обозначаются символом ⌀).</li>
            <li><strong>Радиальные размеры</strong> — обозначают радиус дуг и скруглений (обозначаются символом R).</li>
            <li><strong>Угловые размеры</strong> — определяют углы между линиями или плоскостями.</li>
        </ul>
        <h3>Простановка размеров в эскизе</h3>
        <div class="media-block">
            <img src="/assets/img/compass3d_dimensions.png" alt="Простановка размеров в КОМПАС-3D" class="content-img">
            <p class="img-caption">Рис. 9. Пример простановки линейных и диаметральных размеров в эскизе</p>
        </div>
        
        <h3>Пошаговое добавление размера</h3>
        <ol>
            <li>Войдите в режим редактирования эскиза.</li>
            <li>На панели инструментов выберите нужный тип размера (например, «Линейный размер»).</li>
            <li>Укажите первую точку (начало размера).</li>
            <li>Укажите вторую точку (конец размера).</li>
            <li>Переместите мышь, чтобы расположить размерную линию, и кликните для фиксации.</li>
            <li>В появившемся окне введите точное значение размера и нажмите Enter.</li>
        </ol>

        <h3>Автоматическое обновление модели</h3>
        <p>КОМПАС-3D — параметрическая система. Это значит, что при изменении любого размера модель автоматически перестраивается. Например, если вы изменили диаметр отверстия с 10 мм на 15 мм, все связанные элементы (стенки, крепления) обновятся мгновенно.</p>

        <div class="media-block video-block">
            <h3>Видеоурок: Простановка размеров и работа с параметрами</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/d0298e616748a8e59ee62f9f0890e92d/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 5. Практика простановки размеров и параметризации</p>
        </div>

        <h3>Допуски и посадки</h3>
        <p>В реальном производстве невозможно изготовить деталь с абсолютной точностью. Поэтому на чертежах указывают <strong>допуски</strong> — допустимые отклонения от номинального размера. Например, размер ⌀50±0.1 мм означает, что диаметр может быть от 49.9 до 50.1 мм.</p>
        
        <div class="info-block">
            <h4>Типы допусков в КОМПАС-3D</h4>
            <ul>
                <li><strong>Симметричный допуск</strong> — ±0.1 мм (отклонение в обе стороны одинаково).</li>
                <li><strong>Несимметричный допуск</strong> — +0.2/-0.1 мм (разные отклонения).</li>
                <li><strong>Квалитет</strong> — стандартный допуск по ГОСТ (например, H7, h6).</li>
            </ul>
        </div>
    </section>
    <section class="content-section">
        <h3>Мини-тест: Проверь знания о размерах</h3>
        <div class="quiz-block" id="quiz-dimensions">
            <div class="quiz-question">
                <p><strong>1. Какой символ используется для обозначения диаметра?</strong></p>
                <label><input type="radio" name="q1" value="a"> R</label>
                <label><input type="radio" name="q1" value="b"> ⌀</label>
                <label><input type="radio" name="q1" value="c"> Ø</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>2. Что происходит с моделью при изменении размера в параметрической системе?</strong></p>
                <label><input type="radio" name="q2" value="a"> Ничего, нужно перестраивать вручную</label>
                <label><input type="radio" name="q2" value="b"> Модель автоматически обновляется</label>
                <label><input type="radio" name="q2" value="c"> Программа выдает ошибку</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что означает запись размера ⌀50±0.1 мм?</strong></p>
                <label><input type="radio" name="q3" value="a"> Диаметр должен быть ровно 50 мм</label>
                <label><input type="radio" name="q3" value="b"> Диаметр может быть от 49.9 до 50.1 мм</label>
                <label><input type="radio" name="q3" value="c"> Диаметр должен быть больше 50 мм</label>
            </div>

            <button class="btn quiz-check" onclick="checkDimensionsQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-dimensions"></div>
        </div>
    </section>
    
    <nav class="section-nav">
        <a href="primitives.php" class="btn">← Геометрические примитивы</a>
        <a href="#" id="next-btn-dimensions" class="btn disabled">Геометрические зависимости →</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>