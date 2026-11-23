// Блокировка кнопки при загрузке страницы[cite: 4]
document.addEventListener('DOMContentLoaded', function() {
    const nextBtn = document.getElementById('next-btn');
    if (nextBtn) {
        nextBtn.classList.add('disabled');
        nextBtn.href = '#';
    }

    document.querySelectorAll('[id^="next-btn-"]').forEach(function(btn) {
        btn.classList.add('disabled');
        btn.href = '#';
    });
});

// Универсальная проверка мини-теста с разблокировкой перехода при 100%
function evaluateMiniQuiz(options) {
    const {
        containerId,
        resultId,
        nextBtnId,
        nextHref,
        storageKey,
        answers
    } = options;

    const scope = containerId ? document.getElementById(containerId) : document;
    let score = 0;
    const total = Object.keys(answers).length;
    let allAnswered = true;

    for (let question in answers) {
        const selector = scope
            ? `#${containerId} input[name="${question}"]:checked`
            : `input[name="${question}"]:checked`;
        const selected = document.querySelector(selector);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }

    const resultDiv = document.getElementById(resultId);
    const nextBtn = nextBtnId ? document.getElementById(nextBtnId) : null;

    if (!resultDiv) return;

    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }

    const percent = Math.round((score / total) * 100);

    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        if (storageKey) {
            localStorage.setItem(storageKey, 'true');
        }
        resultDiv.className = 'quiz-result show success';

        if (nextBtn && nextHref) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = nextHref;
        }

        if (typeof updateSidebarProgress === 'function') {
            updateSidebarProgress();
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице interface.php[cite: 4]
function checkQuiz() {
    const answers = {
        q1: 'b',
        q2: 'a',
        q3: 'c'
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result');
    const nextBtn = document.getElementById('next-btn');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_interface_passed', 'true');
        
        resultDiv.className = 'quiz-result show success';
        
        // Разблокируем кнопку[cite: 4]
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'sketch-basics.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице sketch-basics.php[cite: 4]
function checkSketchQuiz() {
    const answers = {
        q1: 'b',
        q2: 'c'
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-sketch');
    const nextBtn = document.getElementById('next-btn-sketch');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_sketch_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'primitives.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице primitives.php[cite: 4]
function checkPrimitivesQuiz() {
    const answers = {
        q1: 'b', // Прямоугольник[cite: 4]
        q2: 'b', // Центр и радиус[cite: 4]
        q3: 'c'  // Многоугольник[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-primitives');
    const nextBtn = document.getElementById('next-btn-primitives');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_primitives_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'dimensions.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице dimensions.php[cite: 4]
function checkDimensionsQuiz() {
    const answers = {
        q1: 'b', // ⌀ (диаметр)[cite: 4]
        q2: 'b', // Модель автоматически обновляется[cite: 4]
        q3: 'b'  // Диаметр может быть от 49.9 до 50.1 мм[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-dimensions');
    const nextBtn = document.getElementById('next-btn-dimensions');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_dimensions_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'constraints.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка первого теста (проверочный, без разблокировки)[cite: 4]
function checkConstraintsQuiz1() {
    const answers = {
        q1: 'b', // Параллельность[cite: 4]
        q2: 'b', // Эскиз определен[cite: 4]
        q3: 'a'  // Концентричность[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-constraints-1 input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-constraints-1');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%).`;
        localStorage.setItem('quiz_constraints_passed', 'true');
        resultDiv.className = 'quiz-result show success';
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка второго теста (основной, с разблокировкой перехода)[cite: 4]
function checkConstraintsQuiz() {
    const answers = {
        q1: 'b', // Черный[cite: 4]
        q2: 'a', // Коллинеарность[cite: 4]
        q3: 'b'  // Ошибка[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-constraints input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-constraints');
    const nextBtn = document.getElementById('next-btn-constraints');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_constraints_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'extrude.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице extrude.php[cite: 4]
function checkExtrudeQuiz() {
    const answers = {
        q1: 'b', // Замкнутый контур[cite: 4]
        q2: 'b', // Полое тело[cite: 4]
        q3: 'b'  // Симметричное выдавливание[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-extrude input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-extrude');
    const nextBtn = document.getElementById('next-btn-extrude');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_extrude_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'revolve.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице revolve.php[cite: 4]
function checkRevolveQuiz() {
    const answers = {
        q1: 'b', // Осевая линия[cite: 4]
        q2: 'b', // Строго по одну сторону от оси[cite: 4]
        q3: 'c'  // 360 градусов[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-revolve input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-revolve');
    const nextBtn = document.getElementById('next-btn-revolve');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_revolve_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'cuts_holes.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице cuts_holes.php[cite: 4]
function checkCutsQuiz() {
    const answers = {
        q1: 'b', // Вырез проходит через всю деталь[cite: 4]
        q2: 'b', // Вычесть[cite: 4]
        q3: 'c'  // Стандартные крепежные отверстия по ЕСКД[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-cuts input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-cuts');
    const nextBtn = document.getElementById('next-btn-cuts');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_cuts_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'fillets_chamfers.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Логика аккордеона[cite: 4]
document.querySelectorAll('.accordion-header').forEach(button => {
    button.addEventListener('click', () => {
        const content = button.nextElementSibling;
        button.classList.toggle('active');
        if (button.classList.contains('active')) {
            content.style.maxHeight = content.scrollHeight + "px";
        } else {
            content.style.maxHeight = 0;
        }
    });
});

// Проверка теста на странице fillets_chamfers.php[cite: 4]
function checkFilletsQuiz() {
    const answers = {
        q1: 'b', // Два параметра[cite: 4]
        q2: 'c', // В самом конце[cite: 4]
        q3: 'a'  // Обрезает соседние грани[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-fillets input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-fillets');
    const nextBtn = document.getElementById('next-btn-fillets');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_fillets_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'patterns.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице patterns.php[cite: 4]
function checkPatternsQuiz() {
    const answers = {
        q1: 'b', // Концентрическая окружность[cite: 4]
        q2: 'b', // Все копии автоматически обновятся[cite: 4]
        q3: 'a'  // Угол 360 градусов[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-patterns input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-patterns');
    const nextBtn = document.getElementById('next-btn-patterns');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_patterns_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'assemblies.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Интерактивность для SVG-схемы сборки[cite: 4]
document.querySelectorAll('.assembly-part').forEach(part => {
    part.addEventListener('mouseenter', function() {
        const title = this.getAttribute('data-part');
        const info = this.getAttribute('data-info');
        const tooltip = document.getElementById('assembly-tooltip');
        const tooltipTitle = document.getElementById('tooltip-title');
        const tooltipInfo = document.getElementById('tooltip-info');
        
        if (tooltip && tooltipTitle && tooltipInfo) {
            tooltipTitle.textContent = title;
            tooltipInfo.textContent = info;
        }
    });
});

// Проверка теста на странице assemblies.php[cite: 4]
function checkAssembliesQuiz() {
    const answers = {
        q1: 'b', // Деталь или подсборка[cite: 4]
        q2: 'b', // 6 степеней свободы[cite: 4]
        q3: 'c'  // Соосность[cite: 4]
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    
    for (let question in answers) {
        const selected = document.querySelector(`#quiz-assemblies input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
        }
    }
    
    const resultDiv = document.getElementById('quiz-result-assemblies');
    const nextBtn = document.getElementById('next-btn-assemblies');
    
    if (!allAnswered) {
        resultDiv.textContent = 'Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = `Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        localStorage.setItem('quiz_assemblies_passed', 'true');
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'export_import.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Обработчики мини-тестов модуля Blender
function checkBlenderIntroQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-intro',
        resultId: 'quiz-result-blender-intro',
        nextBtnId: 'next-btn-blender-intro',
        nextHref: 'interface.php',
        storageKey: 'blender_intro_passed',
        answers: { q1: 'b', q2: 'a', q3: 'c' }
    });
}

function checkBlenderInterfaceQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-interface',
        resultId: 'quiz-result-blender-interface',
        nextBtnId: 'next-btn-blender-interface',
        nextHref: 'objects_transforms.php',
        storageKey: 'blender_interface_passed',
        answers: { q1: 'b', q2: 'c', q3: 'a' }
    });
}

function checkBlenderTransformsQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-transforms',
        resultId: 'quiz-result-blender-transforms',
        nextBtnId: 'next-btn-blender-transforms',
        nextHref: 'edit_mode_mesh.php',
        storageKey: 'blender_transforms_passed',
        answers: { q1: 'a', q2: 'b', q3: 'c' }
    });
}

function checkBlenderMeshQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-mesh',
        resultId: 'quiz-result-blender-mesh',
        nextBtnId: 'next-btn-blender-mesh',
        nextHref: 'modifiers.php',
        storageKey: 'blender_mesh_passed',
        answers: { q1: 'c', q2: 'b', q3: 'a' }
    });
}

function checkBlenderModifiersQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-modifiers',
        resultId: 'quiz-result-blender-modifiers',
        nextBtnId: 'next-btn-blender-modifiers',
        nextHref: 'collections_origin.php',
        storageKey: 'blender_modifiers_passed',
        answers: { q1: 'b', q2: 'a', q3: 'c' }
    });
}

function checkBlenderCollectionsQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-collections',
        resultId: 'quiz-result-blender-collections',
        nextBtnId: 'next-btn-blender-collections',
        nextHref: 'materials_shading.php',
        storageKey: 'blender_collections_passed',
        answers: { q1: 'b', q2: 'c', q3: 'a' }
    });
}

function checkBlenderMaterialsQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-materials',
        resultId: 'quiz-result-blender-materials',
        nextBtnId: 'next-btn-blender-materials',
        nextHref: 'lighting_world.php',
        storageKey: 'blender_materials_passed',
        answers: { q1: 'a', q2: 'b', q3: 'c' }
    });
}

function checkBlenderLightingQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-lighting',
        resultId: 'quiz-result-blender-lighting',
        nextBtnId: 'next-btn-blender-lighting',
        nextHref: 'camera_render.php',
        storageKey: 'blender_lighting_passed',
        answers: { q1: 'b', q2: 'a', q3: 'c' }
    });
}

function checkBlenderRenderQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-render',
        resultId: 'quiz-result-blender-render',
        nextBtnId: 'next-btn-blender-render',
        nextHref: 'room_stage_1_shell.php',
        storageKey: 'blender_render_passed',
        answers: { q1: 'c', q2: 'b', q3: 'a' }
    });
}

function checkBlenderRoomShellQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-room-shell',
        resultId: 'quiz-result-blender-room-shell',
        nextBtnId: 'next-btn-blender-room-shell',
        nextHref: 'room_stage_2_furniture.php',
        storageKey: 'blender_room_shell_passed',
        answers: { q1: 'b', q2: 'a', q3: 'c' }
    });
}

function checkBlenderRoomFurnitureQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-room-furniture',
        resultId: 'quiz-result-blender-room-furniture',
        nextBtnId: 'next-btn-blender-room-furniture',
        nextHref: 'room_stage_3_materials_light.php',
        storageKey: 'blender_room_furniture_passed',
        answers: { q1: 'a', q2: 'c', q3: 'b' }
    });
}

function checkBlenderRoomLightQuiz() {
    evaluateMiniQuiz({
        containerId: 'quiz-blender-room-light',
        resultId: 'quiz-result-blender-room-light',
        nextBtnId: 'next-btn-blender-room-light',
        nextHref: 'final_test.php',
        storageKey: 'blender_room_light_passed',
        answers: { q1: 'b', q2: 'a', q3: 'c' }
    });
}

// Проверка итогового теста[cite: 4]
function checkFinalTest() {
    const isBlender = document.body.getAttribute('data-module') === 'blender' ||
        window.location.pathname.includes('/pages/blender/');

    const answers = isBlender ? {
        q1: 'b', q2: 'a', q3: 'c', q4: 'b', q5: 'a',
        q6: 'c', q7: 'b', q8: 'a', q9: 'c', q10: 'b',
        q11: 'a', q12: 'c', q13: 'b', q14: 'a', q15: 'c',
        q16: 'b', q17: 'a', q18: 'c', q19: 'b', q20: 'a'
    } : {
        q1: 'b', q2: 'b', q3: 'c', q4: 'a', q5: 'b',
        q6: 'b', q7: 'b', q8: 'b', q9: 'a', q10: 'a',
        q11: 'b', q12: 'b', q13: 'a', q14: 'b', q15: 'a',
        q16: 'b', q17: 'b', q18: 'b', q19: 'b', q20: 'b'
    };
    
    let score = 0;
    let total = Object.keys(answers).length;
    let allAnswered = true;
    let errors = [];
    
    for (let question in answers) {
        const selected = document.querySelector(`input[name="${question}"]:checked`);
        if (!selected) {
            allAnswered = false;
            break;
        }
        if (selected.value === answers[question]) {
            score++;
            selected.closest('.final-quiz-question').classList.add('correct');
        } else {
            selected.closest('.final-quiz-question').classList.add('incorrect');
            errors.push({
                question: question,
                yourAnswer: selected.value,
                correctAnswer: answers[question]
            });
        }
    }
    
    const resultDiv = document.getElementById('final-test-result');
    
    if (!allAnswered) {
        resultDiv.innerHTML = '<h3>Внимание!</h3><p class="message">Пожалуйста, ответьте на все 20 вопросов перед завершением теста.</p>';
        resultDiv.className = 'fail';
        resultDiv.style.display = 'block';
        resultDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    const passed = percent >= 80;
    
    let resultHTML = '';
    
    if (passed) {
        const moduleTitle = isBlender ? 'Blender' : 'КОМПАС-3D';
        resultHTML = '<h3>Поздравляем! Тест успешно пройден!</h3>' +
            '<div class="score">' + score + ' из ' + total + ' (' + percent + '%)</div>' +
            '<p class="message">Вы отлично усвоили материал модуля "' + moduleTitle + '" и готовы переходить к следующему разделу.</p>';
        resultDiv.className = 'success';
        
        if (isBlender) {
            localStorage.setItem('blender_module_completed', 'true');
            localStorage.setItem('blender_test_score', percent);
        } else {
            localStorage.setItem('compass3d_module_completed', 'true');
            localStorage.setItem('compass3d_test_score', percent);
        }
        
        // Разблокируем кнопку "На главную"[cite: 4]
        const homeBtn = document.getElementById('home-btn-test');
        if (homeBtn) {
            homeBtn.classList.remove('disabled');
            homeBtn.href = '../../index.php';
        }

        updateSidebarProgress();
    } else {
        resultHTML = '<h3>Тест не пройден</h3>' +
            '<div class="score">' + score + ' из ' + total + ' (' + percent + '%)</div>' +
            '<p class="message">Для успешного завершения модуля необходимо набрать минимум 80% (16 из 20 правильных ответов). Рекомендуем повторить материал и пройти тест снова.</p>';
        resultDiv.className = 'fail';
    }
    
    if (errors.length > 0) {
        resultHTML += '<div class="error-review"><h4>Разбор ошибок (' + errors.length + ' неправильных ответов):</h4>';
        errors.forEach(function(error) {
            const questionDiv = document.querySelector('input[name="' + error.question + '"]').closest('.final-quiz-question');
            const questionText = questionDiv.querySelector('p').textContent;
            resultHTML += '<div class="error-item">' +
                '<div class="question-text">' + questionText + '</div>' +
                '<div class="your-answer">Ваш ответ: ' + getAnswerText(error.question, error.yourAnswer) + '</div>' +
                '<div class="correct-answer">Правильный ответ: ' + getAnswerText(error.question, error.correctAnswer) + '</div>' +
                '</div>';
        });
        resultHTML += '</div>';
    }
    
    resultDiv.innerHTML = resultHTML;
    resultDiv.style.display = 'block';
    resultDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    
    const submitBtn = document.querySelector('button[onclick="checkFinalTest()"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
        submitBtn.style.cursor = 'not-allowed';
    }
}

function getAnswerText(question, value) {
    const label = document.querySelector('input[name="' + question + '"][value="' + value + '"]').parentElement;
    return label.textContent.trim();
}

// Боковая панель навигации[cite: 4]

// Сворачивание/разворачивание панели[cite: 4]
const sidebarToggle = document.getElementById('sidebar-toggle');
const sidebar = document.getElementById('sidebar-nav');

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        const span = this.querySelector('span');
        span.textContent = sidebar.classList.contains('collapsed') ? '>' : '<';
    });
}

// Отслеживание прогресса и подсветка ссылок[cite: 4]
function updateSidebarProgress() {
    const navLinks = document.querySelectorAll('.nav-link');
    if (navLinks.length === 0) return;

    const isBlender = document.body.getAttribute('data-module') === 'blender' ||
        window.location.pathname.includes('/pages/blender/');
    
    const pages = isBlender ? [
        'intro', 'interface', 'transforms', 'mesh', 'modifiers',
        'collections', 'materials', 'lighting', 'render',
        'room_shell', 'room_furniture', 'room_light', 'final_test'
    ] : [
        'interface', 'sketch', 'primitives', 'dimensions',
        'constraints', 'extrude', 'revolve', 'cuts',
        'fillets', 'patterns', 'assemblies', 'export', 'final_test'
    ];
    
    const progressKeys = isBlender ? {
        'intro': 'blender_intro_passed',
        'interface': 'blender_interface_passed',
        'transforms': 'blender_transforms_passed',
        'mesh': 'blender_mesh_passed',
        'modifiers': 'blender_modifiers_passed',
        'collections': 'blender_collections_passed',
        'materials': 'blender_materials_passed',
        'lighting': 'blender_lighting_passed',
        'render': 'blender_render_passed',
        'room_shell': 'blender_room_shell_passed',
        'room_furniture': 'blender_room_furniture_passed',
        'room_light': 'blender_room_light_passed',
        'final_test': 'blender_module_completed'
    } : {
        'interface': 'quiz_interface_passed',
        'sketch': 'quiz_sketch_passed',
        'primitives': 'quiz_primitives_passed',
        'dimensions': 'quiz_dimensions_passed',
        'constraints': 'quiz_constraints_passed',
        'extrude': 'quiz_extrude_passed',
        'revolve': 'quiz_revolve_passed',
        'cuts': 'quiz_cuts_passed',
        'fillets': 'quiz_fillets_passed',
        'patterns': 'quiz_patterns_passed',
        'assemblies': 'quiz_assemblies_passed',
        'export': null,
        'final_test': 'compass3d_module_completed'
    };
    
    const currentPath = window.location.pathname;
    
    // 1. Находим индекс текущей страницы[cite: 4]
    let currentIndex = -1;
    navLinks.forEach((link, index) => {
        const href = link.getAttribute('data-href') || link.getAttribute('href');
        link.classList.remove('active', 'locked', 'completed');
        if (href && href !== '#' && currentPath.includes(href)) {
            currentIndex = index;
            link.classList.add('active');
        }
    });
    
    // 2. Разблокируем всё до текущей страницы включительно[cite: 4]
    // 3. Блокируем всё после текущей, если предыдущая не пройдена[cite: 4]
    let completedCount = 0;
    
    pages.forEach((pageKey, index) => {
        const link = document.querySelector(`.nav-link[data-page="${pageKey}"]`);
        if (!link) return;

        const targetHref = link.getAttribute('data-href') || link.getAttribute('href');
        const storageKey = progressKeys[pageKey];
        const isPassed = storageKey ? localStorage.getItem(storageKey) === 'true' : false;
        
        if (isPassed) {
            link.classList.add('completed');
            completedCount++;
        }
        
        // Разблокируем: если индекс <= текущего ИЛИ страница пройдена[cite: 4]
        if (index <= currentIndex || isPassed) {
            link.classList.remove('locked');
            if (targetHref && targetHref !== '#') {
                link.href = targetHref;
            }
        } else {
            // Блокируем только если предыдущая не пройдена[cite: 4]
            const prevKey = pages[index - 1];
            const prevPassed = prevKey && progressKeys[prevKey] 
                ? localStorage.getItem(progressKeys[prevKey]) === 'true' 
                : false;
            
            if (!prevPassed && index > 0) {
                link.classList.add('locked');
                link.href = '#';
            } else {
                link.classList.remove('locked');
                if (targetHref && targetHref !== '#') {
                    link.href = targetHref;
                }
            }
        }
    });
    
    // 4. Обновляем прогресс-бар[cite: 4]
    const progressBar = document.getElementById('module-progress-bar');
    const progressText = document.getElementById('module-progress-text');
    
    if (progressBar && progressText) {
        const percent = Math.round((completedCount / pages.length) * 100);
        progressBar.style.width = percent + '%';
        progressText.textContent = percent + '% пройдено';
    }
}

// Запускаем при загрузке страницы[cite: 4]
document.addEventListener('DOMContentLoaded', updateSidebarProgress);