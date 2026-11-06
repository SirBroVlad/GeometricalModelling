<?php $pageTitle = 'Основы работы со сборками'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Основы работы со сборками</h2>
        
        <h3>Что такое сборка?</h3>
        <p>Сборка в КОМПАС-3D – это документ, который объединяет несколько деталей в единое изделие. В отличие от детали, сборка не имеет собственной геометрии, а содержит ссылки на компоненты (детали и подсборки) и информацию об их взаимном расположении.</p>
        
        <div class="info-block">
            <h4>Иерархия сборки</h4>
            <p>Сборки могут быть многоуровневыми: в одну сборку можно входить другие сборки (подсборки). Например, сборка "Автомобиль" содержит подсборки "Двигатель", "Кузов", "Шасси", каждая из которых состоит из отдельных деталей.</p>
        </div>

        <h3>Основные понятия</h3>
        <ul>
            <li><strong>Компонент</strong> – любая деталь или подсборка, входящая в состав сборки.</li>
            <li><strong>Сопряжение</strong> – ограничение, которое определяет взаимное положение компонентов (совпадение, параллельность, перпендикулярность и т.д.).</li>
            <li><strong>Степени свободы</strong> – каждый компонент в сборке имеет 6 степеней свободы (3 перемещения и 3 вращения). Сопряжения ограничивают эти степени свободы.</li>
            <li><strong>Полностью определенная сборка</strong> – все компоненты зафиксированы сопряжениями и не могут двигаться.</li>
        </ul>

        <h3>Типы сопряжений</h3>
        <ul>
            <li><strong>Совпадение</strong> – совмещение граней, осей или точек двух компонентов.</li>
            <li><strong>Параллельность</strong> – грани или оси компонентов параллельны друг другу.</li>
            <li><strong>Перпендикулярность</strong> – грани или оси компонентов перпендикулярны.</li>
            <li><strong>Касательность</strong> – поверхности компонентов касаются друг друга.</li>
            <li><strong>Соосность</strong> – оси цилиндрических поверхностей совпадают.</li>
        </ul>

            <h3>Интерактивная схема болтового соединения</h3>
        <p>Наведите курсор на элементы сборки, чтобы увидеть информацию о них:</p>
        
        <div class="assembly-diagram">
        <svg viewBox="0 0 500 500" class="assembly-svg">
            <!-- Болт (рисуем первым, чтобы был на заднем плане) -->
            <g class="assembly-part" data-part="Болт" data-info="Болт ГОСТ 7798-70, М10х60, класс прочности 8.8">
                <!-- Головка болта -->
                <polygon points="200,20 215,28 215,44 200,52 185,44 185,28" fill="#95a5a6" stroke="#2c3e50" stroke-width="2"/>
                <!-- Стержень болта -->
                <rect x="192" y="52" width="16" height="170" fill="#95a5a6" stroke="#2c3e50" stroke-width="2"/>
                <!-- Резьба -->
                <line x1="194" y1="90" x2="206" y2="90" stroke="#2c3e50" stroke-width="1"/>
                <line x1="194" y1="95" x2="206" y2="95" stroke="#2c3e50" stroke-width="1"/>
                <line x1="194" y1="100" x2="206" y2="100" stroke="#2c3e50" stroke-width="1"/>
                <line x1="194" y1="105" x2="206" y2="105" stroke="#2c3e50" stroke-width="1"/>
                <line x1="194" y1="110" x2="206" y2="110" stroke="#2c3e50" stroke-width="1"/>
                <text x="200" y="38" text-anchor="middle" fill="white" font-size="10">Болт</text>
            </g>
            
            <!-- Верхняя пластина (рисуем поверх болта) -->
            <g class="assembly-part" data-part="Верхняя пластина" data-info="Деталь 1: Стальная пластина 100x60x10 мм">
                <rect x="100" y="50" width="200" height="60" fill="#4a90e2" stroke="#2c3e50" stroke-width="2"/>
                <text x="150" y="85" text-anchor="middle" fill="white" font-size="12">Пластина 1</text>
            </g>
            
            <!-- Нижняя пластина -->
            <g class="assembly-part" data-part="Нижняя пластина" data-info="Деталь 2: Стальная пластина 100x60x10 мм">
                <rect x="100" y="150" width="200" height="60" fill="#4a90e2" stroke="#2c3e50" stroke-width="2"/>
                <text x="150" y="185" text-anchor="middle" fill="white" font-size="12">Пластина 2</text>
            </g>
            
            <!-- Шайба -->
            <g class="assembly-part" data-part="Шайба" data-info="Стандартная шайба ГОСТ 11371-78, диаметр 10 мм">
                <ellipse cx="200" cy="120" rx="25" ry="8" fill="#f5a623" stroke="#2c3e50" stroke-width="2"/>
                <ellipse cx="200" cy="120" rx="10" ry="3" fill="white" stroke="#2c3e50" stroke-width="1"/>
                <text x="200" y="125" text-anchor="middle" fill="#2c3e50" font-size="10">Шайба</text>
            </g>
            
            <!-- Гайка -->
            <g class="assembly-part" data-part="Гайка" data-info="Шестигранная гайка ГОСТ 5915-70, М10">
                <polygon points="200,220 215,228 215,244 200,252 185,244 185,228" fill="#e74c3c" stroke="#2c3e50" stroke-width="2"/>
                <text x="200" y="240" text-anchor="middle" fill="white" font-size="10">Гайка</text>
            </g>
            
            <!-- Размерные линии -->
            <line x1="320" y1="50" x2="320" y2="110" stroke="#27ae60" stroke-width="1" stroke-dasharray="5,5"/>
            <text x="330" y="85" fill="#27ae60" font-size="11">Толщина пакета</text>
        </svg>
            
            <div class="assembly-tooltip" id="assembly-tooltip">
                <h4 id="tooltip-title">Наведите на деталь</h4>
                <p id="tooltip-info">Кликните на любой элемент сборки, чтобы увидеть информацию о нем</p>
            </div>
        </div>

        <div class="info-block">
            <h4>Как читать схему?</h4>
            <p>На схеме показано типовое болтовое соединение двух пластин. Обратите внимание на порядок компонентов: болт проходит через обе пластины, снизу устанавливается шайба (для увеличения площади опоры), затем навинчивается гайка. Все сопряжения (соосность отверстия и болта, совпадение граней гайки и шайбы) накладываются автоматически при вставке стандартных изделий.</p>
        </div>

        <h3>Пошаговое создание сборки</h3>
        <div class="media-block">
            <img src="/assets/img/compass3d_assembly_panel.png" alt="Панель управления сборкой" class="content-img">
            <p class="img-caption">Рис. 17. Дерево построения сборки и панель сопряжений</p>
        </div>
        
        <ol>
            <li>Создайте новый документ типа "Сборка" (Файл -> Создать -> Сборка).</li>
            <li>Добавьте первый компонент. Обычно это базовая деталь, которая фиксируется в пространстве (правый клик по компоненту в дереве -> Зафиксировать).</li>
            <li>Добавьте следующие компоненты через меню "Вставить компонент из файла".</li>
            <li>Наложите сопряжения. Выберите команду "Сопряжение" на панели инструментов, укажите тип (например, Соосность) и выберите соответствующие цилиндрические грани двух деталей.</li>
            <li>Повторяйте наложение сопряжений до тех пор, пока деталь не займет нужное положение (не исчезнут лишние степени свободы).</li>
        </ol>

        <div class="media-block video-block">
            <h3>Видеоурок: Создание простой сборки</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/f42eba53b9f4424a58fa9d1144ce094c/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 13. Практика наложения сопряжений в сборке</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>При создании сложных сборок всегда начинайте с самой крупной и сложной детали и фиксируйте её. Это предотвратит случайное перемещение всей конструкции при добавлении новых компонентов и наложении сопряжений.</p>
        </div>
    </section>
    
    <section class="content-section">
        <h3>Мини-тест: Основы работы со сборками</h3>
        <p>Ответьте на вопросы, чтобы закрепить материал и разблокировать переход к следующей теме:</p>
        
        <div class="quiz-block" id="quiz-assemblies">
            <div class="quiz-question">
                <p><strong>1. Что такое компонент в контексте сборки?</strong></p>
                <label><input type="radio" name="q1" value="a"> Только отдельная деталь</label>
                <label><input type="radio" name="q1" value="b"> Деталь или подсборка, входящая в состав сборки</label>
                <label><input type="radio" name="q1" value="c"> Только стандартное изделие (болт, гайка)</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>2. Сколько степеней свободы имеет любой компонент в трехмерном пространстве до наложения сопряжений?</strong></p>
                <label><input type="radio" name="q2" value="a"> 3 (только перемещения)</label>
                <label><input type="radio" name="q2" value="b"> 6 (3 перемещения и 3 вращения)</label>
                <label><input type="radio" name="q2" value="c"> 12 (по 6 на каждую ось)</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Какой тип сопряжения используется для совмещения осей двух цилиндрических поверхностей (например, вала и отверстия)?</strong></p>
                <label><input type="radio" name="q3" value="a"> Совпадение</label>
                <label><input type="radio" name="q3" value="b"> Касательность</label>
                <label><input type="radio" name="q3" value="c"> Соосность</label>
            </div>

            <button class="btn quiz-check" onclick="checkAssembliesQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-assemblies"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="patterns.php" class="btn">Массивы элементов</a>
        <a href="#" id="next-btn-assemblies" class="btn disabled">Экспорт и импорт форматов</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>