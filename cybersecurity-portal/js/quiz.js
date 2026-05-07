/**
 * Quiz JavaScript - Cybersecurity Portal
 * Handles quiz interactivity and answer submission
 */

document.addEventListener('DOMContentLoaded', () => {
    const quizForm = document.getElementById('quizForm');
    if (quizForm) {
        quizForm.addEventListener('submit', handleQuizSubmit);
    }
});

/**
 * Handle quiz form submission
 * @param event - Form submit event
 */
function handleQuizSubmit(event) {
    event.preventDefault();

    // Validate that all questions are answered
    const questions = document.querySelectorAll('.question-card');
    let unansweredCount = 0;

    questions.forEach((card, index) => {
        const checked = card.querySelector('input[type="radio"]:checked');
        if (!checked) {
            unansweredCount++;
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            highlightUnansweredQuestion(card);
        }
    });

    if (unansweredCount > 0) {
        showMessage(`Please answer all ${unansweredCount} unanswered question(s)`, 'warning', 3000);
        return;
    }

    // If all questions answered, submit the form
    event.target.submit();
}

/**
 * Highlight unanswered question
 * @param card - Question card element
 */
function highlightUnansweredQuestion(card) {
    card.style.borderLeftColor = '#ff006e';
    card.style.boxShadow = '0 0 15px rgba(255, 0, 110, 0.4)';

    setTimeout(() => {
        card.style.borderLeftColor = '';
        card.style.boxShadow = '';
    }, 2000);
}

/**
 * Clear quiz validation to allow changes
 */
function clearQuizValidation() {
    const cards = document.querySelectorAll('.question-card');
    cards.forEach(card => {
        card.style.borderLeftColor = '';
        card.style.boxShadow = '';
    });
}

/**
 * Calculate and display quiz results
 * Called server-side to dynamically show score
 * @param score - Total score
 * @param total - Total questions
 */
function displayQuizResult(score, total) {
    const percentage = Math.round((score / total) * 100);
    const resultBox = document.getElementById('quizResult');

    if (resultBox) {
        resultBox.style.animation = 'slideInUp 0.5s ease-out';

        // Update result visualization
        const scoreElement = resultBox.querySelector('.result-score');
        if (scoreElement) {
            animateScore(scoreElement, score, total);
        }
    }
}

/**
 * Animate score counting up
 * @param element - Score display element
 * @param final - Final score value
 * @param total - Total questions
 */
function animateScore(element, final, total) {
    let current = 0;
    const increment = Math.ceil(final / 20);
    const interval = setInterval(() => {
        current += increment;
        if (current >= final) {
            current = final;
            clearInterval(interval);
        }
        element.textContent = `${current}/${total}`;
    }, 50);
}
