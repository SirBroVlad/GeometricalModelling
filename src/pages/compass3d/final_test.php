<?php $pageTitle = 'Итоговое тестирование: КОМПАС-3D'; ?>
<?php include '../../includes/header.php'; ?>

<div class="container">
    <section class="content-section">
        <h2>Итоговое тестирование по модулю "КОМПАС-3D"</h2>
        
        <p>Этот тест проверит ваши знания по всем темам модуля: от интерфейса и эскизов до сборок и экспорта. Тест состоит из 10 вопросов. Для успешного завершения модуля необходимо набрать минимум 80% правильных ответов.</p>
        
        <div class="info-block">
            <h4>Инструкция</h4>
            <p>Внимательно читайте каждый вопрос. Выберите один правильный вариант ответа. После нажатия кнопки "Завершить тест" система покажет ваш результат и укажет на ошибки, если они есть.</p>
        </div>

        <form id="final-test-form" onsubmit="return false;">
            <div class="final-quiz-question">
                <p><strong>1. Где в интерфейсе КОМПАС-3D по умолчанию отображается дерево построения модели?</strong></p>
                <label><input type="radio" name="q1" value="a"> Справа</label>
                <label><input type="radio" name="q1" value="b"> Слева</label>
                <label><input type="radio" name="q1" value="c"> Снизу</label>
            </div>
            
            <div class="final-quiz-question">
                <p><strong>2. Какого цвета отображается полностью определенный эскиз в системе?</strong></p>
                <label><input type="radio" name="q2" value="a"> Синий</label>
                <label><input type="radio" name="q2" value="b"> Черный</label>
                <label><input type="radio" name="q2" value="c"> Зеленый</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>3. Какой символ используется для обозначения диаметра на чертежах и в размерах?</strong></p>
                <label><input type="radio" name="q3" value="a"> R</label>
                <label><input type="radio" name="q3" value="b"> D</label>
                <label><input type="radio" name="q3" value="c"> Символ диаметра (перечеркнутая окружность)</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>4. Какая геометрическая зависимость заставляет два отрезка лежать на одной прямой?</strong></p>
                <label><input type="radio" name="q4" value="a"> Коллинеарность</label>
                <label><input type="radio" name="q4" value="b"> Параллельность</label>
                <label><input type="radio" name="q4" value="c"> Симметрия</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>5. Что обязательно должно быть в эскизе для выполнения операции "Вращение"?</strong></p>
                <label><input type="radio" name="q5" value="a"> Замкнутый контур из дуг</label>
                <label><input type="radio" name="q5" value="b"> Осевая линия</label>
                <label><input type="radio" name="q5" value="c"> Размерная линия с углом</label>
            </div>

