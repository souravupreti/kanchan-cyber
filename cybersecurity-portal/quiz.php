<?php
/**
 * Quiz Page
 * 5-question multiple choice quiz with score calculation
 */

session_start();
include 'config.php';

$results_shown = false;
$score = 0;
$total_questions = 0;
$result_message = '';

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    // Fetch all quiz questions with options
    $quiz_query = "SELECT id, question FROM quiz_questions LIMIT 5";
    $quiz_result = execute_query($quiz_query);
    $questions = $quiz_result->fetch_all(MYSQLI_ASSOC);
    $total_questions = count($questions);

    // Check each answer
    foreach ($questions as $question) {
        $question_id = $question['id'];

        if (isset($_POST["question_$question_id"])) {
            $selected_option_id = sanitize_input($_POST["question_$question_id"]);

            // Find the correct answer
            $check_query = "SELECT is_correct FROM quiz_options WHERE id = ? LIMIT 1";
            $result = execute_query($check_query, [(int)$selected_option_id], 'i');

            if ($result && $row = $result->fetch_assoc()) {
                if ($row['is_correct']) {
                    $score++;
                }
            }
        }
    }

    $results_shown = true;
    $percentage = ($total_questions > 0) ? round(($score / $total_questions) * 100) : 0;

    // Determine result message based on score
    if ($percentage >= 80) {
        $result_message = "🎉 Excellent! You have strong cybersecurity knowledge!";
    } elseif ($percentage >= 60) {
        $result_message = "👍 Good job! You understand key security concepts.";
    } elseif ($percentage >= 40) {
        $result_message = "📚 Not bad! Review the tips to strengthen your knowledge.";
    } else {
        $result_message = "⚠️ Keep learning! Check out our tips and threats sections.";
    }
}

// Fetch quiz questions if not submitted yet
$questions = [];
if (!$results_shown) {
    $quiz_query = "SELECT qq.id, qq.question, qq.category FROM quiz_questions LIMIT 5";
    $quiz_result = execute_query($quiz_query);

    if ($quiz_result) {
        while ($row = $quiz_result->fetch_assoc()) {
            // Fetch options for each question
            $options_query = "SELECT id, option_text FROM quiz_options WHERE question_id = ? ORDER BY RAND()";
            $options_result = execute_query($options_query, [$row['id']], 'i');
            $row['options'] = $options_result->fetch_all(MYSQLI_ASSOC);
            $questions[] = $row;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cybersecurity Quiz - CyberGuard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- Navigation Bar -->
    <nav>
        <div class="logo">🛡️ CyberGuard</div>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="threats.php">Threats</a></li>
            <li><a href="tips.php">Tips</a></li>
            <li><a href="quiz.php" class="active">Quiz</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <section>
            <h1 style="text-align: center; margin: 2rem 0;">📋 Cybersecurity Quiz</h1>

            <?php if (!$results_shown): ?>
                <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">
                    Test your cybersecurity knowledge with 5 carefully crafted questions.
                </p>

                <?php if (empty($questions)): ?>
                    <div class="message warning" style="text-align: center;">
                        ⚠️ No quiz questions found in database
                    </div>
                <?php else: ?>
                    <form id="quizForm" method="POST" class="quiz-container">
                        <?php foreach ($questions as $q_index => $question): ?>
                            <div class="question-card">
                                <div class="question-title">
                                    Question <?php echo $q_index + 1; ?> of <?php echo count($questions); ?>
                                    <span style="color: var(--text-secondary); font-size: 0.9rem;">
                                        (<?php echo htmlspecialchars($question['category']); ?>)
                                    </span>
                                </div>

                                <p style="margin: 1rem 0; font-size: 1.1rem;">
                                    <?php echo htmlspecialchars($question['question']); ?>
                                </p>

                                <div class="options">
                                    <?php foreach ($question['options'] as $option): ?>
                                        <label class="option-label">
                                            <input type="radio"
                                                   name="question_<?php echo $question['id']; ?>"
                                                   value="<?php echo $option['id']; ?>"
                                                   required>
                                            <span><?php echo htmlspecialchars($option['option_text']); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div style="text-align: center; margin: 2rem 0;">
                            <button type="submit" name="submit_quiz" class="btn" style="padding: 1rem 2rem; font-size: 1.1rem;">
                                ✓ Submit Quiz
                            </button>
                        </div>
                    </form>
                <?php endif; ?>

            <?php else: ?>
                <!-- Quiz Results -->
                <div class="result-box" id="quizResult">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🏆</div>
                    <div class="result-score">
                        <?php echo $score; ?> / <?php echo $total_questions; ?>
                    </div>
                    <div style="font-size: 1.5rem; color: var(--accent-green); margin-bottom: 1rem;">
                        <?php echo $percentage; ?>%
                    </div>
                    <div class="result-message">
                        <?php echo $result_message; ?>
                    </div>

                    <!-- Performance Breakdown -->
                    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(0, 255, 65, 0.3);">
                        <h3>Performance Breakdown</h3>
                        <div style="margin: 1rem 0; font-size: 1.1rem;">
                            <p>Correct Answers: <strong style="color: var(--accent-green);"><?php echo $score; ?></strong></p>
                            <p>Incorrect Answers: <strong style="color: #ff006e;"><?php echo $total_questions - $score; ?></strong></p>
                        </div>

                        <?php if ($percentage < 80): ?>
                            <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(255, 193, 7, 0.1); border-left: 3px solid #ffc107; border-radius: 4px;">
                                <strong>💡 Recommendations:</strong>
                                <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                                    <li>Review our <a href="tips.php" style="color: var(--accent-cyan);">Safety Tips</a> section</li>
                                    <li>Read about <a href="threats.php" style="color: var(--accent-cyan);">Common Threats</a></li>
                                    <li>Retake the quiz after learning more</li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                        <form method="POST" style="display: inline;">
                            <button type="submit" class="btn">
                                🔄 Retake Quiz
                            </button>
                        </form>
                        <a href="index.php" class="btn btn-secondary">
                            🏠 Back to Home
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Quiz Tips -->
            <?php if (!$results_shown): ?>
                <section style="margin: 4rem 0; padding: 2rem; background: rgba(26, 31, 58, 0.5); border-left: 4px solid var(--accent-cyan); border-radius: 8px;">
                    <h2>Quiz Tips</h2>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">→</span>
                            Read each question carefully before selecting your answer
                        </li>
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">→</span>
                            You must answer all questions to submit the quiz
                        </li>
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">→</span>
                            Apply the knowledge from our Tips and Threats sections
                        </li>
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">→</span>
                            Your score will be calculated immediately upon submission
                        </li>
                    </ul>
                </section>
            <?php endif; ?>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 CyberGuard - Cybersecurity Awareness Portal | College Project</p>
        <p>
            <a href="contact.php" style="color: var(--accent-cyan);">Contact Us</a> |
            <a href="#" style="color: var(--accent-cyan);">Privacy Policy</a> |
            <a href="#" style="color: var(--accent-cyan);">Terms of Service</a>
        </p>
    </footer>

    <script src="js/main.js"></script>
    <script src="js/quiz.js"></script>
</body>

</html>
