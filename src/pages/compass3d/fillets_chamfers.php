<?php $pageTitle = 'Скругления и фаски'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Скругления и фаски</h2>
        
        <h3>Зачем нужны скругления и фаски?</h3>
        <p>В реальном производстве детали почти никогда не имеют идеально острых кромок. Скругления и фаски выполняют несколько важных функций: снижают концентрацию напряжений (повышают прочность), облегчают сборку (например, ввод вала в отверстие), улучшают внешний вид и безопасность изделия.</p>
        
        <div class="info-block">
            <h4>Инженерное правило</h4>
            <p>На чертежах обязательно указывают радиусы скруглений и размеры фасок. Если на чертеже не указано иное, по ГОСТу принимаются радиусы скруглений 1-3 мм для литья и 0.5-1 мм для механической обработки.</p>
        </div>

        <h3>Типы скруглений</h3>
        
        <div class="accordion">
            <div class="accordion-item">
                <button class="accordion-header">Постоянное скругление</button>
                <div class="accordion-content">
                    <p>Классический вариант: ребро скругляется с одинаковым радиусом по всей длине. Задается одним параметром – радиусом R.</p>
                    <p><strong>Применение:</strong> большинство деталей общего машиностроения.</p>
                </div>
            </div>
            
            <div class="accordion-item">
                <button class="accordion-header">Переменное скругление</button>
                <div class="accordion-content">
                    <p>Радиус скругления меняется вдоль ребра (например, от R2 в начале до R5 в конце). Используется для плавных переходов в сложных поверхностях.</p>
                    <p><strong>Применение:</strong> кузовные детали автомобилей, лопасти турбин.</p>
                </div>
            </div>
            
            <div class="accordion-item">
                <button class="accordion-header">Скругление по касательной</button>
                <div class="accordion-content">
                    <p>Создает плавный переход между двумя гранями без резкого излома. Радиус подбирается автоматически так, чтобы обеспечить касательность.</p>
                    <p><strong>Применение:</strong> эргономичные рукоятки, корпуса потребительской электроники.</p>
                </div>
            </div>

            <div class="media-block video-block">
                <h3>Видеоурок: Скругления на практике</h3>
                <div class="video-container">
                    <iframe src="https://rutube.ru/play/embed/1454f281371ff72b89e0e54ab2e8cfe2/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
                </div>
                <p class="img-caption">Видео 10. Применение скруглений к 3D-модели</p>
            </div>
            
            <div class="accordion-item">
                <button class="accordion-header">Фаска под углом 45 градусов</button>
                <div class="accordion-content">
                    <p>Самый распространенный тип фаски. Задается одним параметром – длиной катета (например, 2x45°).</p>
                    <p><strong>Применение:</strong> снятие заусенцев, облегчение ввода деталей в сборку.</p>
                </div>
            </div>
            
            <div class="accordion-item">
                <button class="accordion-header">Фаска под произвольным углом</button>
                <div class="accordion-content">
                    <p>Задается двумя параметрами: длиной катета и углом (например, 3x30°). Используется для специфических технологических требований.</p>
                    <p><strong>Применение:</strong> литейные уклоны, специфические посадочные места.</p>
                </div>
            </div>

            <div class="media-block video-block">
                <h3>Видеоурок: Фаска на практике</h3>
                <div class="video-container">
                    <iframe src="https://rutube.ru/play/embed/ae7ac6398ee6afa7d70a8b1280b1c3df/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
                </div>
                <p class="img-caption">Видео 11. Применение фаски к 3D-модели</p>
            </div>
        </div>
            
        <h3>Пошаговое применение скругления или фаски</h3>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_fillets_panel.png" alt="Панель операции скругления" class="content-img">
            <p class="img-caption">Рис. 15. Панель свойств операции «Скругление»</p>
        </div>
        <ol>
            <li>На панели инструментов выберите команду «Скругление» или «Фаска».</li>
            <li>В панели свойств укажите параметры: радиус (для скругления) или длину катета и угол (для фаски).</li>
            <li>В графической области выберите ребра или грани, к которым нужно применить операцию. Можно выбрать несколько ребер одновременно, зажав клавишу Ctrl.</li>
            <li>При необходимости включите опцию «Усечение», чтобы скругление обрезало соседние грани.</li>
            <li>Нажмите «Создать объект» для применения операции.</li>
        </ol>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Старайтесь применять скругления и фаски в самом конце построения детали. Это ускоряет работу системы, так как ей не нужно пересчитывать сложную геометрию на каждом шаге, и делает дерево построения более логичным и понятным.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Скругления и фаски</h3>
        <p>Ответьте на вопросы, чтобы закрепить материал и разблокировать переход к следующей теме:</p>
        
        <div class="quiz-block" id="quiz-fillets">
            <div class="quiz-question">
                <p><strong>1. Сколько параметров нужно для задания фаски под произвольным углом?</strong></p>
                <label><input type="radio" name="q1" value="a"> Один (только угол)</label>
                <label><input type="radio" name="q1" value="b"> Два (длина катета и угол)</label>
                <label><input type="radio" name="q1" value="c"> Три (два катета и гипотенуза)</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>2. Когда рекомендуется применять скругления и фаски при моделировании?</strong></p>
                <label><input type="radio" name="q2" value="a"> В самом начале, до создания базового тела</label>
                <label><input type="radio" name="q2" value="b"> В середине процесса, после каждого эскиза</label>
                <label><input type="radio" name="q2" value="c"> В самом конце построения детали</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что делает опция «Усечение» при скруглении?</strong></p>
                <label><input type="radio" name="q3" value="a"> Обрезает соседние грани для чистого перехода</label>
                <label><input type="radio" name="q3" value="b"> Удаляет всю деталь</label>
                <label><input type="radio" name="q3" value="c"> Превращает скругление в фаску</label>
            </div>

            <button class="btn quiz-check" onclick="checkFilletsQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-fillets"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="cuts_holes.php" class="btn">Вырезание и отверстия</a>
        <a href="#" id="next-btn-fillets" class="btn disabled">Массивы элементов</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>