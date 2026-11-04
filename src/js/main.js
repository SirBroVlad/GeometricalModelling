// Мини-тест для страницы интерфейса КОМПАС-3D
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
    
    if (!allAnswered) {
        resultDiv.textContent = '️ Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = ` Отлично! Все ответы верны! ${score} из ${total} (${percent}%)`;
        resultDiv.className = 'quiz-result show success';
    } else if (score >= total / 2) {
        resultDiv.textContent = `Неплохо! Правильных ответов: ${score} из ${total} (${percent}%). Перечитайте материал.`;
        resultDiv.className = 'quiz-result show success';
    } else {
        resultDiv.textContent = `Пока слабовато. Правильных ответов: ${score} из ${total} (${percent}%). Рекомендуем повторить раздел.`;
        resultDiv.className = 'quiz-result show fail';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const nextBtn = document.getElementById('next-btn');
    if (nextBtn) {
        nextBtn.classList.add('disabled');
        nextBtn.href = '#';
    }
});

// Мини-тест для страницы эскизов
function checkSketchQuiz() {
    const answers = {
        q1: 'b', // Эскиз
        q2: 'c'  // Три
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
        resultDiv.textContent = ' Пожалуйста, ответьте на все вопросы!';
        resultDiv.className = 'quiz-result show fail';
        return;
    }
    
    const percent = Math.round((score / total) * 100);
    
    if (score === total) {
        resultDiv.textContent = ` Отлично! Все ответы верны! ${score} из ${total} (${percent}%). Переход разблокирован!`;
        resultDiv.className = 'quiz-result show success';
        
        if (nextBtn) {
            nextBtn.classList.remove('disabled');
            nextBtn.href = 'primitives.php';
        }
    } else {
        resultDiv.textContent = ` Пока слабовато. Правильных ответов: ${score} из ${total} (${percent}%). Попробуйте ещё раз.`;
        resultDiv.className = 'quiz-result show fail';
    }
}