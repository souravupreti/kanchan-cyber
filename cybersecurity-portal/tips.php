<?php
/**
 * Safety Tips Page
 * Displays cybersecurity best practices with expand/collapse animation
 */

session_start();
include 'config.php';

// Fetch all tips from database
$tips_query = "SELECT id, title, description, category, icon_emoji FROM tips ORDER BY category, id";
$result = execute_query($tips_query);
$tips = [];
$categories = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $tips[] = $row;
        if (!in_array($row['category'], $categories)) {
            $categories[] = $row['category'];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Tips - CyberGuard</title>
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
            <li><a href="tips.php" class="active">Tips</a></li>
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <section>
            <h1 style="text-align: center; margin: 2rem 0;">💡 Cybersecurity Best Practices</h1>
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">
                Click any tip to expand and learn more about implementing these security practices.
            </p>

            <?php if (empty($tips)): ?>
                <div class="message warning" style="text-align: center;">
                    ⚠️ No tips found in database
                </div>
            <?php else: ?>
                <?php foreach ($categories as $category): ?>
                    <div style="margin: 3rem 0;">
                        <h2 style="color: var(--accent-cyan); margin-bottom: 1.5rem;">
                            📌 <?php echo htmlspecialchars($category); ?>
                        </h2>

                        <?php
                        $tip_number = 0;
                        foreach ($tips as $tip):
                            if ($tip['category'] !== $category) continue;
                            $tip_number++;
                        ?>
                            <div class="expandable" role="button" tabindex="0">
                                <div class="expandable-header">
                                    <div>
                                        <span style="font-weight: bold; color: var(--accent-green); margin-right: 0.5rem;">
                                            #<?php echo $tip_number; ?>
                                        </span>
                                        <span>
                                            <?php echo $tip['icon_emoji'] ?? '💡'; ?>
                                            <?php echo htmlspecialchars($tip['title']); ?>
                                        </span>
                                    </div>
                                    <span class="expandable-icon">▼</span>
                                </div>

                                <div class="expandable-content">
                                    <p style="margin-top: 1rem; color: var(--text-secondary);">
                                        <?php echo htmlspecialchars($tip['description']); ?>
                                    </p>
                                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(0, 255, 65, 0.2);">
                                        <strong>Implementation Tips:</strong>
                                        <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                                            <li>Start by understanding why this practice matters</li>
                                            <li>Integrate it gradually into your daily routine</li>
                                            <li>Set reminders until it becomes habitual</li>
                                            <li>Share this knowledge with colleagues and friends</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Key Principles Section -->
            <section style="margin: 4rem 0; padding: 2rem; background: linear-gradient(135deg, rgba(0, 255, 65, 0.1), rgba(0, 255, 255, 0.1)); border: 2px solid var(--accent-cyan); border-radius: 8px;">
                <h2>Core Security Principles</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
                    <div>
                        <h3 style="color: var(--accent-green);">🔐 Confidentiality</h3>
                        <p>Keep sensitive information private and accessible only to authorized individuals.</p>
                    </div>
                    <div>
                        <h3 style="color: var(--accent-green);">✓ Integrity</h3>
                        <p>Ensure data remains accurate, complete, and unmodified by unauthorized parties.</p>
                    </div>
                    <div>
                        <h3 style="color: var(--accent-green);">🚀 Availability</h3>
                        <p>Maintain systems and data availability for authorized users when needed.</p>
                    </div>
                </div>
            </section>

            <!-- Action Section -->
            <section style="margin: 3rem 0; text-align: center;">
                <h2>Ready to Test Your Knowledge?</h2>
                <p style="margin-bottom: 1.5rem;">
                    You've learned the tips — now see how well you understand cybersecurity best practices!
                </p>
                <a href="quiz.php" class="btn">Take the Quiz</a>
            </section>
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
</body>

</html>
