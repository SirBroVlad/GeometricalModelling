<?php
$pageTitle = 'Основы сборок в КОМПАС-3D';
$moduleName = 'compass3d';
include '../../includes/header.php';
?>

<div class="container">
    <section class="content-section">
        <h2>Раздел 11: Основы сборок в КОМПАС-3D</h2>

        <h3>Что такое сборочная модель?</h3>
        <p>Сборочная модель (файл <code>.a3d</code>) объединяет несколько деталей и подсборок в единое изделие с помощью сопряжений и позиционирования компонентов в пространстве.</p>
        <ul>
            <li><strong>Компоненты сборки</strong> – отдельные детали (<code>.m3d</code>) или вложенные сборки (<code>.a3d</code>), добавленные в окно сборки.</li>
            <li><strong>Сопряжения</strong> – правила взаимного положения элементов (совпадение, соосность, параллельность, перпендикулярность, расстояние и угол).</li>
            <li><strong>Дерево конструирования</strong> – иерархия компонентов, сопряжений и вспомогательных объектов сборки.</li>
        </ul>

        <div class="info-block">
            <h4>Степени свободы и фиксация</h4>
            <p>Первый базовый компонент обычно фиксируют в пространстве, а последующие детали привязывают сопряжениями так, чтобы убрать лишние степени свободы и исключить перекосы при изменении размеров.</p>
        </div>

        <h3>Интерактивная схема узлов сборки</h3>
        <p>Наведите курсор на элементы схемы, чтобы увидеть описание каждого узла сборки:</p>

        <div class="assembly-diagram">
            <svg viewBox="0 0 460 320" class="assembly-svg">
                <defs>
                    <linearGradient id="compassCadBg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#232a34"/>
                        <stop offset="100%" stop-color="#181d24"/>
                    </linearGradient>
                    <linearGradient id="basePlateGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#5d728c"/>
                        <stop offset="100%" stop-color="#3c4b5e"/>
                    </linearGradient>
                    <linearGradient id="shaftMetalGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#eef4fb"/>
                        <stop offset="50%" stop-color="#b6c5d6"/>
                        <stop offset="100%" stop-color="#7c8da3"/>
                    </linearGradient>
                    <linearGradient id="fastenerGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#ff9d3b"/>
                        <stop offset="100%" stop-color="#d96400"/>
                    </linearGradient>
                    <filter id="cadShadow" x="-20%" y="-20%" width="140%" height="140%">
                        <feDropShadow dx="0" dy="4" stdDeviation="4" flood-color="#0a0d12" flood-opacity="0.55"/>
                    </filter>
                </defs>

                <rect x="8" y="8" width="444" height="304" rx="12" fill="url(#compassCadBg)" stroke="#384454" stroke-width="1.5"/>

                <g stroke="#2d3746" stroke-width="1" opacity="0.55">
                    <line x1="25" y1="265" x2="435" y2="265"/>
                    <line x1="45" y1="245" x2="415" y2="245"/>
                    <line x1="65" y1="225" x2="395" y2="225"/>
                </g>

                <line x1="230" y1="32" x2="230" y2="255" stroke="#58a6ff" stroke-width="1.3" stroke-dasharray="10,4,2,4" opacity="0.8"/>

                <g class="assembly-part" data-part="Базовая деталь (плита)" data-info="Опорный компонент сборки, задающий систему координат и базу для установки остальных деталей и сопряжений.">
                    <polygon points="85,185 230,135 375,185 230,235" fill="url(#basePlateGrad)" stroke="#9ab0c9" stroke-width="1.8" filter="url(#cadShadow)"/>
                    <polygon points="85,185 230,235 230,252 85,202" fill="#313d4d" stroke="#7d93ad" stroke-width="1.3"/>
                    <polygon points="230,235 375,185 375,202 230,252" fill="#252f3c" stroke="#6a7f99" stroke-width="1.3"/>
                    <ellipse cx="230" cy="185" rx="34" ry="15" fill="#181e26" stroke="#8ba2bd" stroke-width="1.5"/>

                    <line x1="115" y1="196" x2="72" y2="244" stroke="#8ba2bd" stroke-width="1.2" stroke-dasharray="3,3"/>
                    <rect x="18" y="246" width="118" height="26" rx="6" fill="#202732" stroke="#6d84a0" stroke-width="1.2"/>
                    <text x="77" y="263" text-anchor="middle" fill="#c9daf0" font-size="11.5" font-weight="bold">Базовая деталь</text>
                </g>

                <g class="assembly-part" data-part="Соединяемый компонент (вал / втулка)" data-info="Присоединяемая деталь, которая позиционируется относительно базовой детали с помощью сопряжений совпадения и соосности.">
                    <rect x="206" y="72" width="48" height="112" rx="4" fill="url(#shaftMetalGrad)" stroke="#5b6c82" stroke-width="1.5" filter="url(#cadShadow)"/>
                    <ellipse cx="230" cy="72" rx="24" ry="9" fill="#f5f9fe" stroke="#5b6c82" stroke-width="1.5"/>
                    <ellipse cx="230" cy="122" rx="24" ry="9" fill="none" stroke="#6d7e94" stroke-width="1.2"/>
                    <ellipse cx="230" cy="184" rx="24" ry="9" fill="#9fb0c4" stroke="#5b6c82" stroke-width="1.5"/>

                    <line x1="254" y1="105" x2="322" y2="74" stroke="#9ecbff" stroke-width="1.2" stroke-dasharray="3,3"/>
                    <rect x="324" y="56" width="118" height="34" rx="6" fill="#202732" stroke="#58a6ff" stroke-width="1.2"/>
                    <text x="383" y="71" text-anchor="middle" fill="#9ecbff" font-size="11" font-weight="bold">Присоединяемый</text>
                    <text x="383" y="84" text-anchor="middle" fill="#9ecbff" font-size="11" font-weight="bold">компонент</text>
                </g>

                <g class="assembly-part" data-part="Сопряжение (ось соосности)" data-info="Зависимость между элементами деталей (например, соосность отверстий и вала или совпадение плоскостей), фиксирующая положение в сборке.">
                    <line x1="175" y1="130" x2="285" y2="130" stroke="#39d353" stroke-width="2.5" stroke-dasharray="5,3"/>
                    <circle cx="230" cy="130" r="9" fill="#18261c" stroke="#39d353" stroke-width="2"/>
                    <circle cx="230" cy="130" r="3" fill="#56e36e"/>

                    <line x1="175" y1="130" x2="128" y2="96" stroke="#39d353" stroke-width="1.2" stroke-dasharray="3,3"/>
                    <rect x="18" y="74" width="112" height="26" rx="6" fill="#1b261f" stroke="#39d353" stroke-width="1.2"/>
                    <text x="74" y="91" text-anchor="middle" fill="#56e36e" font-size="11.5" font-weight="bold">Сопряжение</text>
                </g>

                <g class="assembly-part" data-part="Крепёжный элемент" data-info="Стандартное изделие или крепёж (болт, винт, шпилька), устанавливаемый по соосности и опорной плоскости для фиксации узла.">
                    <polygon points="315,152 332,146 349,152 349,164 332,170 315,164" fill="url(#fastenerGrad)" stroke="#ffbe73" stroke-width="1.4" filter="url(#cadShadow)"/>
                    <rect x="325" y="166" width="14" height="18" rx="2" fill="#e87a14" stroke="#7d3c00" stroke-width="1.2"/>

                    <line x1="349" y1="158" x2="368" y2="148" stroke="#ff9d3b" stroke-width="1.2" stroke-dasharray="3,3"/>
                    <rect x="364" y="130" width="78" height="26" rx="6" fill="#2b2117" stroke="#ea7600" stroke-width="1.2"/>
                    <text x="403" y="147" text-anchor="middle" fill="#ffb86c" font-size="11.5" font-weight="bold">Крепёж</text>
                </g>
            </svg>

            <div class="assembly-tooltip" id="assembly-tooltip">
                <h4 id="tooltip-title">Наведите на элемент сборки</h4>
                <p id="tooltip-info">Наведите курсор на любую деталь или элемент сопряжения на схеме, чтобы увидеть описание.</p>
            </div>
        </div>

        <div class="info-block">
            <h4>Практический совет</h4>
            <p>Перед добавлением деталей в сборку проверьте их положение относительно начала координат в исходных файлах <code>.m3d</code> – это упростит первичную расстановку и уменьшит число лишних сопряжений.</p>
        </div>
    </section>

    <section class="content-section">
        <h3>Мини-тест: Основы сборок</h3>
        <p>Ответьте на все вопросы, чтобы закрепить материал и разблокировать переход к следующему разделу:</p>

        <div class="quiz-block" id="quiz-assemblies">
            <div class="quiz-question">
                <p><strong>1. Какое расширение имеет файл сборочной модели в КОМПАС-3D?</strong></p>
                <label><input type="radio" name="q1" value="a"> .m3d</label>
                <label><input type="radio" name="q1" value="b"> .a3d</label>
                <label><input type="radio" name="q1" value="c"> .cdw</label>
            </div>

            <div class="quiz-question">
                <p><strong>2. Для чего используются сопряжения в сборочной модели?</strong></p>
                <label><input type="radio" name="q2" value="a"> Только для раскрашивания деталей</label>
                <label><input type="radio" name="q2" value="b"> Для задания взаимного положения и ограничений между компонентами</label>
                <label><input type="radio" name="q2" value="c"> Для создания текстовых спецификаций без геометрии</label>
            </div>

            <div class="quiz-question">
                <p><strong>3. Что обычно делают с первым базовым компонентом при создании сборки?</strong></p>
                <label><input type="radio" name="q3" value="a"> Удаляют его после добавления остальных деталей</label>
                <label><input type="radio" name="q3" value="b"> Превращают в чертёж</label>
                <label><input type="radio" name="q3" value="c"> Фиксируют в пространстве как базу для последующих привязок</label>
            </div>

            <button type="button" class="btn quiz-check" onclick="checkAssembliesQuiz()">Проверить ответы</button>
            <div class="quiz-result" id="quiz-result-assemblies"></div>
        </div>
    </section>

    <nav class="section-nav">
        <a href="patterns.php" class="btn">Массивы элементов</a>
        <a href="#" id="next-btn-assemblies" class="btn disabled">Экспорт и импорт</a>
    </nav>
</div>

<?php include '../../includes/footer.php'; ?>