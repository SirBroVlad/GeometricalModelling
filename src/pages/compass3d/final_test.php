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

            <div class="final-quiz-question">
                <p><strong>6. Какое расширение файла имеет документ "Сборка" в КОМПАС-3D?</strong></p>
                <label><input type="radio" name="q6" value="a"> .m3d</label>
                <label><input type="radio" name="q6" value="b"> .a3d</label>
                <label><input type="radio" name="q6" value="c"> .cdw</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>7. Для чего используются вспомогательные (конструктивные) линии в эскизе?</strong></p>
                <label><input type="radio" name="q7" value="a"> Для создания ребер жесткости</label>
                <label><input type="radio" name="q7" value="b"> Для построения геометрии, которая не войдет в контур выдавливания</label>
                <label><input type="radio" name="q7" value="c"> Для автоматического проставления размеров</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>8. Как визуально отличить справочный размер от управляющего на чертеже или в эскизе?</strong></p>
                <label><input type="radio" name="q8" value="a"> Он отображается красным цветом</label>
                <label><input type="radio" name="q8" value="b"> Его числовое значение берется в круглые скобки</label>
                <label><input type="radio" name="q8" value="c"> Рядом с ним ставится звездочка (*)</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>9. Какая зависимость объединяет две точки в одну?</strong></p>
                <label><input type="radio" name="q9" value="a"> Совпадение</label>
                <label><input type="radio" name="q9" value="b"> Касательность</label>
                <label><input type="radio" name="q9" value="c"> Равенство</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>10. Что произойдет, если при операции выдавливания выбрать тип операции "Новое тело"?</strong></p>
                <label><input type="radio" name="q10" value="a"> Система создаст многодетальную модель без объединения с существующей геометрией</label>
                <label><input type="radio" name="q10" value="b"> Старое тело будет удалено</label>
                <label><input type="radio" name="q10" value="c"> Операция будет отменена с ошибкой</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>11. Можно ли выполнить операцию вращения, если профиль эскиза пересекает ось вращения?</strong></p>
                <label><input type="radio" name="q11" value="a"> Да, система автоматически разделит его</label>
                <label><input type="radio" name="q11" value="b"> Нет, это вызовет ошибку самопересечения тела</label>
                <label><input type="radio" name="q11" value="c"> Да, но только под углом 90 градусов</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>12. Для чего предназначена зенковка (цилиндрическая лунка) в отверстии под крепеж?</strong></p>
                <label><input type="radio" name="q12" value="a"> Для уменьшения веса детали</label>
                <label><input type="radio" name="q12" value="b"> Для размещения головки винта или болта заподлицо с поверхностью</label>
                <label><input type="radio" name="q12" value="c"> Для улучшения эстетики детали</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>13. Какова главная инженерная цель скруглений (галтелей) на металлических деталях?</strong></p>
                <label><input type="radio" name="q13" value="a"> Снижение концентрации напряжений и повышение усталостной прочности</label>
                <label><input type="radio" name="q13" value="b"> Упрощение процесса литья</label>
                <label><input type="radio" name="q13" value="c"> Уменьшение массы изделия</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>14. Что определяет параметр "Шаг" при создании прямоугольного массива?</strong></p>
                <label><input type="radio" name="q14" value="a"> Общее количество копий в ряду</label>
                <label><input type="radio" name="q14" value="b"> Расстояние между центрами соседних копий</label>
                <label><input type="radio" name="q14" value="c"> Угол наклона всего массива</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>15. Какое действие рекомендуется выполнить с первым (базовым) компонентом при начале работы над новой сборкой?</strong></p>
                <label><input type="radio" name="q15" value="a"> Зафиксировать его в пространстве</label>
                <label><input type="radio" name="q15" value="b"> Сделать его полупрозрачным</label>
                <label><input type="radio" name="q15" value="c"> Наложить на него сопряжение "Соосность"</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>16. Какой тип файла является отраслевым стандартом для передачи модели на 3D-печать?</strong></p>
                <label><input type="radio" name="q16" value="a"> .dwg</label>
                <label><input type="radio" name="q16" value="b"> .stl</label>
                <label><input type="radio" name="q16" value="c"> .pdf</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>17. Если экспортировать параметрическую модель КОМПАС-3D в формат STEP, а затем открыть её обратно в КОМПАС, что будет в дереве построения?</strong></p>
                <label><input type="radio" name="q17" value="a"> Полная история эскизов и операций</label>
                <label><input type="radio" name="q17" value="b"> Одна операция "Импортированное тело" без истории редактирования</label>
                <label><input type="radio" name="q17" value="c"> Дерево построения будет полностью пустым</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>18. Какая единица измерения по умолчанию используется для линейных размеров в КОМПАС-3D?</strong></p>
                <label><input type="radio" name="q18" value="a"> Сантиметры</label>
                <label><input type="radio" name="q18" value="b"> Миллиметры</label>
                <label><input type="radio" name="q18" value="c"> Метры</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>19. В чем ключевое преимущество использования массива вместо ручного копирования элемента?</strong></p>
                <label><input type="radio" name="q19" value="a"> Массив занимает меньше места на жестком диске</label>
                <label><input type="radio" name="q19" value="b"> При изменении исходного элемента все копии в массиве обновляются автоматически</label>
                <label><input type="radio" name="q19" value="c"> Массив позволяет менять цвет копий</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>20. Что такое "Подсборка" в контексте работы с большими проектами?</strong></p>
                <label><input type="radio" name="q20" value="a"> Черновик сборки, который еще не сохранен</label>
                <label><input type="radio" name="q20" value="b"> Самостоятельная сборка, которая вставляется в другую сборку как единый компонент</label>
                <label><input type="radio" name="q20" value="c"> Список стандартных изделий (болтов, гаек)</label>
            </div>

            <div style="margin-top: 2rem; text-align: center;">
                <button class="btn" onclick="checkFinalTest()" style="background: #3498db; color: white; padding: 15px 30px; font-size: 1.2rem; font-weight: bold;">Завершить тестирование</button>
            </div>
            
            <div id="final-test-result" style="margin-top: 2rem; padding: 1.5rem; border-radius: 8px; display: none; text-align: center; font-size: 1.1rem;"></div>
        </form>
    </section>

    <nav class="section-nav">
        <a href="export_import.php" class="btn">← Экспорт и импорт</a>
        <a href="practice.php" class="btn disabled">Перейти к тестированию</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>