<?php
$pageTitle = 'Камера и рендер в Blender';
$moduleName = 'blender';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 11: Камера и рендер (Camera & Render)</h2>

        <h3>Настройка камеры и кадрирование</h3>
        <p><strong>Камера</strong> определяет итоговую точку обзора и композицию финального изображения. Переключиться в вид из активной камеры можно клавишей <kbd>Numpad 0</kbd>, а быстро подстроить ракурс под текущий вид вьюпорта – через <kbd>Ctrl + Alt + Numpad 0</kbd>.</p>
        <ul>
            <li><strong>Фокусное расстояние (Focal Length, мм)</strong> – управляет углом обзора: широкие значения (18–28 мм) расширяют пространство, а портретные/теле (50–85+ мм) сжимают перспективу и уменьшают искажения.</li>
            <li><strong>Глубина резкости (Depth of Field)</strong> – позволяет размыть передний или задний план, задав точку фокуса (<em>Focus Distance</em> или объект в поле <em>Focus on Object</em>) и диафрагму (<em>F-Stop</em>).</li>
            <li><strong>Паспарту (Passepartout) и направляющие</strong> – во вкладке <em>Camera Properties → Viewport Display</em> удобно затемнять область вне кадра и включать сетку композиции.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/camera_render_setup.png" alt="Настройка камеры и кадрирования в сцене Blender">
            <p class="img-caption">Рисунок 1. Работа с камерой, глубиной резкости и кадрированием в Blender</p>
        </div>

        <div class="info-block">
            <h4>Быстрая навигация камерой во вьюпорте</h4>
            <p>Включите в боковой панели (<kbd>N</kbd> → <em>View → View Lock</em>) галочку <strong>Camera to View</strong>, чтобы двигать камеру обычной навигацией вьюпорта, а после выбора ракурса снимите её, чтобы случайно не сбить кадр.</p>
        </div>

        <h3>Движки рендера и параметры качества</h3>
        <p>Во вкладке <strong>Render Properties</strong> выбирается движок расчёта финального кадра и задаются параметры качества:</p>
        <ul>
            <li><strong>Eevee</strong> – быстрый движок рендера в реальном времени; отлично подходит для предпросмотра, стилистики, анимаций и быстрых итераций.</li>
            <li><strong>Cycles</strong> – физически корректный движок трассировки лучей (<em>Path Tracing</em>) с реалистичными отражениями, преломлениями, тенями и рассеянным светом; требует больше сэмплов (<em>Samples</em>) и времени.</li>
            <li><strong>Шумоподавление (Denoising)</strong> – очищает зернистость в Cycles при умеренном числе сэмплов, сохраняя четкость деталей.</li>
        </ul>

        <h3>Разрешение и сохранение результата</h3>
        <p>Во вкладке <strong>Output Properties</strong> настраиваются размер кадра и формат сохранения:</p>
        <ul>
            <li><strong>Resolution (X × Y и Percentage)</strong> – базовый Full HD (1920×1080); для черновых тестов удобно снижать масштаб до 50%.</li>
            <li><strong>Формат вывода и путь</strong> – для статичных кадров используют <em>PNG</em> (с возможностью прозрачного фона через <em>RGBA</em>) или <em>JPEG</em>, а для анимации чаще рендерят последовательность кадров в PNG перед сборкой в видео.</li>
        </ul>

        <div class="media-block">
            <img src="/images/blender/render_engines_comparison.png" alt="Сравнение качества и шумоподавления в рендере Blender">
            <p class="img-caption">Рисунок 2. Настройки рендера, сэмплов, шумоподавления и итогового кадра в Blender</p>
        </div>

        <h3>Сравнение подходов к рендеру</h3>
        <table class="hotkeys-table">
            <thead>
                <tr>
                    <th>Режим / параметр</th>
                    <th>Особенности</th>
                    <th>Когда использовать</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Eevee</td>
                    <td>Высокая скорость в реальном времени, быстрый отклик</td>
                    <td>Черновые проверки, стилизованная графика, быстрые анимации</td>
                </tr>
                <tr>
                    <td>Cycles</td>
                    <td>Трассировка лучей, точный свет, стекло и отражения</td>
                    <td>Финальные реалистичные кадры, сложные материалы и тени</td>
                </tr>
                <tr>
                    <td>Samples + Denoising</td>
                    <td>Баланс времени расчёта и чистоты картинки</td>
                    <td>Ускорение Cycles без лишнего шума на финальном изображении</td>
                </tr>
                <tr>
                    <td>PNG (RGBA)</td>
                    <td>Сохранение качества без потерь и поддержка альфа-канала</td>
                    <td>Финальные картинки, постобработка и кадры с прозрачным фоном</td>
                </tr>
            </tbody>
        </table>

        <div class="media-block video-block">
            <h3>Видеоурок: Настройка камеры, Eevee/Cycles и вывод кадра</h3>
            <div class="video-container">
                <iframe src="https://rutube.ru/play/embed/22b3436dce75729841dd8560a0e8a8b1/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
            </div>
            <p class="img-caption">Видео 10. Кадрирование, глубина резкости, движки рендера и сохранение изображения</p>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Сначала проверьте ракурс, свет и композицию на пониженном проценте разрешения (например, 50%) или в <em>Eevee</em>, а на финальный рендер в <em>Cycles</em> с нужным числом сэмплов и <em>Denoising</em> переходите только когда сцена уже собрана.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Камера и рендер</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-blender-render">
            <div class="quiz-question">
                <p><strong>1. Какая клавиша переключает вид вьюпорта в вид из активной камеры?</strong></p>
                <label><input type="radio" name="q1" value="a"> Numpad 0</label>
                <label><input type="radio" name="q1" value="b"> Numpad 5</label>
                <label><input type="radio" name="q1" value="c"> Tab</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Какой движок рендера использует трассировку лучей для физически точных отражений, преломлений и теней?</strong></p>
                <label><input type="radio" name="q2" value="a"> Eevee</label>
                <label><input type="radio" name="q2" value="b"> Cycles</label>
                <label><input type="radio" name="q2" value="c"> Grease Pencil</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что позволяет сохранить картинку с прозрачным фоном без потери качества?</strong></p>
                <label><input type="radio" name="q3" value="a"> Формат PNG с каналом RGBA</label>
                <label><input type="radio" name="q3" value="b"> Увеличение Passepartout до 1.0</label>
                <label><input type="radio" name="q3" value="c"> Отключение Denoising</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkBlenderRenderSectionQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-blender-render"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="lighting_world.php" class="btn">Освещение и мир</a>
        <a href="#" id="next-btn-blender-render" class="btn disabled">Финальный тест</a>
    </nav>
</div>

<script>
function checkBlenderRenderSectionQuiz() {
    const answers = {
        q1: 'a',
        q2: 'b',
        q3: 'a'
    };

    let score = 0;
    const total = Object.keys(answers).length;
    let allAnswered = true;

    for (const question in answers) {
        const selected = document.querySelector(`#quiz-blender-render input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }

    const resultDiv = document.getElementById('quiz-result-blender-render');
    const nextBtn = document.getElementById('next-btn-blender-render');

    if (!resultDiv) return;

    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }

    const percent = Math.round((score / total) * 100);

    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('blender_render_passed', 'true');
        resultDiv.className = 'quiz-result show success';

        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'final_test.php';
        }

        if (typeof updateSidebarProgress === 'function') {
            updateSidebarProgress();
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}
</script>

<?php include '../../includes/footer.php'; ?>