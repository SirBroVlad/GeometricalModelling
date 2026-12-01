<?php
$pageTitle = 'Итоговое тестирование: Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Итоговое тестирование по модулю «Blender»</h2>

        <p>Этот тест проверит ваши знания по всем темам модуля: от интерфейса и трансформаций до шейдеров, Geometry Nodes, освещения и рендера. Тест состоит из 20 вопросов. Для успешного завершения модуля необходимо набрать минимум 80% правильных ответов.</p>

        <div class="info-block">
            <h4>Инструкция</h4>
            <p>Внимательно читайте каждый вопрос. Выберите один правильный вариант ответа. После нажатия кнопки «Завершить тестирование» система покажет ваш результат и укажет на ошибки, если они есть.</p>
        </div>

        <form id="final-test-form" onsubmit="return false;">
            <div class="final-quiz-question">
                <p><strong>1. Какой основной формат файлов проектов использует Blender для сохранения сцен?</strong></p>
                <label><input type="radio" name="q1" value="a"> .obj</label>
                <label><input type="radio" name="q1" value="b"> .blend</label>
                <label><input type="radio" name="q1" value="c"> .fbx</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>2. Какой клавишей в Blender открывается или скрывается боковая панель свойств (Item / Tool / View) во вьюпорте?</strong></p>
                <label><input type="radio" name="q2" value="a"> N</label>
                <label><input type="radio" name="q2" value="b"> T</label>
                <label><input type="radio" name="q2" value="c"> Tab</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>3. Какая комбинация горячих клавиш соответствует базовым трансформациям: перемещение, вращение, масштабирование?</strong></p>
                <label><input type="radio" name="q3" value="a"> M / R / Z</label>
                <label><input type="radio" name="q3" value="b"> W / E / R</label>
                <label><input type="radio" name="q3" value="c"> G / R / S</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>4. Для чего перед применением модификаторов или экспортом нужно выполнять Apply Scale (Ctrl + A)?</strong></p>
                <label><input type="radio" name="q4" value="a"> Чтобы сбросить текстурные координаты UV</label>
                <label><input type="radio" name="q4" value="b"> Чтобы привести масштаб объекта к (1, 1, 1) и избежать искажений фасок, экструзии и развёртки</label>
                <label><input type="radio" name="q4" value="c"> Чтобы объединить все коллекции сцены в одну</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>5. Какая клавиша переключает режим между Object Mode и Edit Mode для активного меш-объекта?</strong></p>
                <label><input type="radio" name="q5" value="a"> Tab</label>
                <label><input type="radio" name="q5" value="b"> Ctrl + E</label>
                <label><input type="radio" name="q5" value="c"> Shift + A</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>6. Какие клавиши в режиме Edit Mode быстро переключают выбор вершин, рёбер и граней?</strong></p>
                <label><input type="radio" name="q6" value="a"> F1 / F2 / F3</label>
                <label><input type="radio" name="q6" value="b"> Z / X / C</label>
                <label><input type="radio" name="q6" value="c"> 1 / 2 / 3 (на основной клавиатуре)</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>7. Какой модификатор сглаживает поверхность за счёт разбиения сетки (алгоритм Catmull-Clark)?</strong></p>
                <label><input type="radio" name="q7" value="a"> Decimate</label>
                <label><input type="radio" name="q7" value="b"> Subdivision Surface</label>
                <label><input type="radio" name="q7" value="c"> Solidify</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>8. Почему важен порядок модификаторов в стеке (сверху вниз)?</strong></p>
                <label><input type="radio" name="q8" value="a"> Каждый следующий модификатор обрабатывает геометрию, уже изменённую предыдущим</label>
                <label><input type="radio" name="q8" value="b"> Модификаторы выше в списке рендерятся только в Eevee</label>
                <label><input type="radio" name="q8" value="c"> Порядок влияет только на имя объекта в Outliner</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>9. Для чего в Blender используются коллекции (Collections) в Outliner?</strong></p>
                <label><input type="radio" name="q9" value="a"> Только для хранения резервных копий материалов</label>
                <label><input type="radio" name="q9" value="b"> Для автоматического запекания карт нормалей</label>
                <label><input type="radio" name="q9" value="c"> Для логической группировки объектов, управления их видимостью и рендером</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>10. На что влияет положение опорной точки (Origin) объекта?</strong></p>
                <label><input type="radio" name="q10" value="a"> Только на цвет подсветки выделения</label>
                <label><input type="radio" name="q10" value="b"> На центр вращения, масштабирования и привязку модификаторов (например, Mirror)</label>
                <label><input type="radio" name="q10" value="c"> На разрешение итогового рендера</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>11. Какой параметр в шейдере Principled BSDF определяет, является поверхность диэлектриком или металлом?</strong></p>
                <label><input type="radio" name="q11" value="a"> Metallic</label>
                <label><input type="radio" name="q11" value="b"> Subsurface</label>
                <label><input type="radio" name="q11" value="c"> Emission Strength</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>12. За что отвечает параметр Roughness в Principled BSDF?</strong></p>
                <label><input type="radio" name="q12" value="a"> За прозрачность стекла (IOR)</label>
                <label><input type="radio" name="q12" value="b"> За силу рельефа по карте высот</label>
                <label><input type="radio" name="q12" value="c"> За шероховатость поверхности и степень размытия бликов</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>13. Для чего на меш-модели размечают швы (Mark Seam) перед операцией Unwrap?</strong></p>
                <label><input type="radio" name="q13" value="a"> Чтобы выделить только внешние контуры для рендера</label>
                <label><input type="radio" name="q13" value="b"> Чтобы указать линии разреза 3D-поверхности при разворачивании её в плоскую 2D UV-карту</label>
                <label><input type="radio" name="q13" value="c"> Чтобы объединить соседние вершины по дистанции</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>14. Какое цветовое пространство (Color Space) следует выбирать в узле Image Texture для карт Roughness и Normal Map?</strong></p>
                <label><input type="radio" name="q14" value="a"> Non-Color</label>
                <label><input type="radio" name="q14" value="b"> sRGB</label>
                <label><input type="radio" name="q14" value="c"> Filmic Log</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>15. В чём главное преимущество системы Geometry Nodes?</strong></p>
                <label><input type="radio" name="q15" value="a"> Она полностью заменяет настройки камеры и вывода</label>
                <label><input type="radio" name="q15" value="b"> Она автоматически сжимает размер .blend-файла</label>
                <label><input type="radio" name="q15" value="c"> Она позволяет создавать процедурную, недеструктивную геометрию и рассадку объектов с гибкими параметрами</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>16. Какой узел в Geometry Nodes отвечает за размещение экземпляров объектов (инстансов) на сгенерированных точках?</strong></p>
                <label><input type="radio" name="q16" value="a"> Set Shade Smooth</label>
                <label><input type="radio" name="q16" value="b"> Instance on Points</label>
                <label><input type="radio" name="q16" value="c"> Join Geometry</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>17. Какой тип источника света излучает параллельные лучи и имитирует удалённый дневной свет?</strong></p>
                <label><input type="radio" name="q17" value="a"> Sun</label>
                <label><input type="radio" name="q17" value="b"> Point</label>
                <label><input type="radio" name="q17" value="c"> Area</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>18. Где в Blender подключается HDRI-карта окружения для фонового освещения и отражений?</strong></p>
                <label><input type="radio" name="q18" value="a"> Во вкладке Modifiers через Displace</label>
                <label><input type="radio" name="q18" value="b"> В редакторе UV Editor</label>
                <label><input type="radio" name="q18" value="c"> Во вкладке World Properties или в Shader Editor в режиме World (Environment Texture)</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>19. Какая клавиша переключает вид вьюпорта в вид из активной камеры?</strong></p>
                <label><input type="radio" name="q19" value="a"> Tab</label>
                <label><input type="radio" name="q19" value="b"> Numpad 0</label>
                <label><input type="radio" name="q19" value="c"> Numpad 5</label>
            </div>

            <div class="final-quiz-question">
                <p><strong>20. Какой движок рендера использует трассировку лучей (Path Tracing) для физически корректного света, теней и отражений?</strong></p>
                <label><input type="radio" name="q20" value="a"> Cycles</label>
                <label><input type="radio" name="q20" value="b"> Eevee</label>
                <label><input type="radio" name="q20" value="c"> Workbench</label>
            </div>

            <div style="margin-top: 2rem; text-align: center;">
                <button class="btn" onclick="checkFinalTest()" style="padding: 15px 30px; font-size: 1.2rem; font-weight: bold;">Завершить тестирование!</button>
            </div>

            <div id="final-test-result" style="margin-top: 2rem; padding: 1.5rem; border-radius: 8px; display: none; text-align: center; font-size: 1.1rem;"></div>
        </form>
    </section>

    <nav class="section-nav">
        <a href="camera_render.php" class="btn">Камера и рендер</a>
        <a href="../../index.php" id="home-btn-test" class="btn disabled">На главную</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>