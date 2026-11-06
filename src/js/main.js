// Блокировка кнопки при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    const nextBtn = document.getElementById('next-btn');
    if (nextBtn) {
        nextBtn.classList.add('disabled');
        nextBtn.href = '#';
    }
});

// Проверка теста на странице interface.php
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
        resultDiv.className = 'quiz-result show success';
        
        // Разблокируем кнопку
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'sketch-basics.php';
        }
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Нужно 100% для перехода. Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка теста на странице sketch-basics.php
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

// Проверка теста на странице primitives.php
function checkPrimitivesQuiz() {
    const answers = {
        q1: 'b', // Прямоугольник
        q2: 'b', // Центр и радиус
        q3: 'c'  // Многоугольник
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

// Проверка теста на странице dimensions.php
function checkDimensionsQuiz() {
    const answers = {
        q1: 'b', // ⌀ (диаметр)
        q2: 'b', // Модель автоматически обновляется
        q3: 'b'  // Диаметр может быть от 49.9 до 50.1 мм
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

// Проверка первого теста (проверочный, без разблокировки)
function checkConstraintsQuiz1() {
    const answers = {
        q1: 'b', // Параллельность
        q2: 'b', // Эскиз определен
        q3: 'a'  // Концентричность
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
        resultDiv.className = 'quiz-result show success';
    } else {
        resultDiv.textContent = `Правильных ответов: ${score} из ${total} (${percent}%). Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

// Проверка второго теста (основной, с разблокировкой перехода)
function checkConstraintsQuiz() {
    const answers = {
        q1: 'b', // Черный
        q2: 'a', // Коллинеарность
        q3: 'b'  // Ошибка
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

// Проверка теста на странице extrude.php
function checkExtrudeQuiz() {
    const answers = {
        q1: 'b', // Замкнутый контур
        q2: 'b', // Полое тело
        q3: 'b'  // Симметричное выдавливание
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

// Проверка теста на странице revolve.php
function checkRevolveQuiz() {
    const answers = {
        q1: 'b', // Осевая линия
        q2: 'b', // Строго по одну сторону от оси
        q3: 'c'  // 360 градусов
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

// Проверка теста на странице cuts_holes.php
function checkCutsQuiz() {
    const answers = {
        q1: 'b', // Вырез проходит через всю деталь
        q2: 'b', // Вычесть
        q3: 'c'  // Стандартные крепежные отверстия по ЕСКД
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

// Логика аккордеона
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

// Проверка теста на странице fillets_chamfers.php
function checkFilletsQuiz() {
    const answers = {
        q1: 'b', // Два параметра
        q2: 'c', // В самом конце
        q3: 'a'  // Обрезает соседние грани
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

// Проверка теста на странице patterns.php
function checkPatternsQuiz() {
    const answers = {
        q1: 'b', // Концентрическая окружность
        q2: 'b', // Все копии автоматически обновятся
        q3: 'a'  // Угол 360 градусов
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

// Интерактивность для SVG-схемы сборки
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

// Проверка теста на странице assemblies.php
function checkAssembliesQuiz() {
    const answers = {
        q1: 'b', // Деталь или подсборка
        q2: 'b', // 6 степеней свободы
        q3: 'c'  // Соосность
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