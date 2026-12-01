<?php $pageTitle = 'Интерфейс КОМПАС-3D'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Интерфейс программы КОМПАС-3D</h2>
        
        <h3>Общий вид рабочего пространства</h3>
        <p>После запуска КОМПАС-3D и создания нового документа (Файл → Создать → Деталь) перед вами откроется главное окно программы. Понимание расположения базовых элементов интерфейса – первый шаг к эффективному моделированию.</p>
        
        <h3>Основные зоны интерфейса</h3>
        <ul>
            <li><strong>Панель быстрого доступа</strong> – верхняя строка с кнопками «Создать», «Открыть», «Сохранить» и «Отменить действие».</li>
            <li><strong>Главное меню</strong> – классическое меню (Файл, Правка, Вид, Операции, Сервис и т.д.), содержащее все команды системы.</li>
            <li><strong>Панель инструментов</strong> – набор иконок для быстрого вызова самых часто используемых команд рисования и редактирования.</li>
            <li><strong>Дерево модели</strong> – панель слева, где отображается история создания всех элементов детали.</li>
        </ul>
        
        <h3>1. Панель быстрого доступа и Главное меню</h3>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_top_menu.png" alt="Верхняя панель КОМПАС-3D" class="content-img">
            <p class="img-caption">Рис. 4. Панель быстрого доступа и строка главного меню</p>
        </div>
        <p>Здесь сосредоточены базовые операции с файлами. Особое внимание уделите кнопке <strong>«Новый документ»</strong> – она открывает библиотеку шаблонов (Деталь, Сборка, Чертеж, Фрагмент).</p>

        <h3>2. Дерево построения модели</h3>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_model_tree.png" alt="Дерево модели КОМПАС-3D" class="content-img">
            <p class="img-caption">Рис. 5. Панель дерева построения (расположена слева)</p>
        </div>
        <p>Это «скелет» вашей детали. Каждый эскиз, каждая операция выдавливания или вращения записывается сюда в виде списка. Вы можете в любой момент вернуться в историю, дважды кликнуть по элементу и изменить его параметры. Это и есть суть параметрического моделирования.</p>

        <h3>3. Панель свойств и параметров</h3>
        <div class="media-block">
            <img src="/assets/img/compas3d/compass3d_properties.png" alt="Панель свойств КОМПАС-3D" class="content-img">
            <p class="img-caption">Рис. 6. Панель свойств (расположена справа)</p>
        </div>
        <p>Когда вы выбираете любой инструмент или объект, справа открывается контекстная панель. Именно здесь вводятся точные размеры, углы и расстояния. В КОМПАС-3D работает главное правило: <em>«Сначала выбрал команду – потом ввел параметры на панели свойств»</em>.</p>
                <h3>4. Настройка рабочего пространства</h3>
        <p>КОМПАС-3D позволяет гибко настраивать интерфейс под себя. Перейдите в меню <strong>Сервис → Настройка интерфейса</strong>. Здесь вы можете:</p>
        <ul>
            <li>Включить или скрыть любую панель инструментов</li>
            <li>Изменить расположение панелей (закрепить, сделать плавающими)</li>
            <li>Настроить цветовую схему и размер шрифта</li>
            <li>Сохранить свой профиль настроек и экспортировать его</li>
        </ul>

        <div class="info-block">
            <h4>🔥 Горячие клавиши для навигации в 3D-пространстве</h4>
            <p>Запомните эти комбинации — они ускорят работу в разы:</p>
        </div>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Действие</th>
                    <th>Клавиши</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Вращение модели</td><td><kbd>Зажать СКМ</kbd> + движение мыши</td></tr>
                <tr><td>Панорамирование (сдвиг)</td><td><kbd>Shift</kbd> + <kbd>СКМ</kbd></td></tr>
                <tr><td>Приближение / отдаление</td><td><kbd>Колёсико мыши</kbd></td></tr>
                <tr><td>Показать всё (вписать в экран)</td><td><kbd>F5</kbd></td></tr>
                <tr><td>Вид спереди / сверху / слева</td><td><kbd>Ctrl+1</kbd> / <kbd>Ctrl+2</kbd> / <kbd>Ctrl+3</kbd></td></tr>
                <tr><td>Отменить последнее действие</td><td><kbd>Ctrl+Z</kbd></td></tr>
            </tbody>
        </table>
    </section>
    <section class="content-section">
        
        <h3>Мини-опрос: Проверь себя</h3>
        <p>Ответьте на вопросы, чтобы закрепить материал об интерфейсе и перейти на следующий пункт:</p>
        
        <div class="quiz-block" id="quiz-interface">
            <div class="quiz-question">
                <p><strong>1. Где отображается история создания элементов детали?</strong></p>
                <label><input type="radio" name="q1" value="a"> В главном меню</label>
                <label><input type="radio" name="q1" value="b"> В дереве модели</label>
                <label><input type="radio" name="q1" value="c"> В панели свойств</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>2. Какая клавиша используется для вращения модели?</strong></p>
                <label><input type="radio" name="q2" value="a"> Средняя кнопка мыши (СКМ)</label>
                <label><input type="radio" name="q2" value="b"> Пробел</label>
                <label><input type="radio" name="q2" value="c"> F5</label>
            </div>
            
            <div class="quiz-question">
                <p><strong>3. Где вводятся точные размеры при создании операции?</strong></p>
                <label><input type="radio" name="q3" value="a"> В главном меню</label>
                <label><input type="radio" name="q3" value="b"> В дереве модели</label>
                <label><input type="radio" name="q3" value="c"> На панели свойств</label>
            </div>
            
            <button class="btn quiz-check" onclick="checkQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result"></div>
        </div>
    </section>
    <nav class="section-nav">
        <a href="installation.php" class="btn">← Установка КОМПАС-3D</a>
        <a href="#" id="next-btn" class="btn disabled">Основы эскизов →</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>