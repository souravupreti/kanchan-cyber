<?php
/**
 * Cyber Threats Page
 * Displays list of cyber threats from database with severity badges
 */

session_start();
include 'config.php';

// Fetch all threats from database
$threats_query = "SELECT id, title, description, severity, category, icon_emoji FROM threats ORDER BY severity DESC";
$result = execute_query($threats_query);
$threats = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $threats[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Threats - CyberGuard</title>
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
            <li><a href="threats.php" class="active">Threats</a></li>
            <li><a href="tips.php">Tips</a></li>
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <section>
            <h1 style="text-align: center; margin: 2rem 0;">🔓 Cyber Threats Database</h1>
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">
                Understand the threats targeting individuals and organizations in today's digital landscape.
            </p>

            <?php if (empty($threats)): ?>
                <div class="message warning" style="text-align: center;">
                    ⚠️ No threats found in database
                </div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($threats as $threat): ?>
                        <div class="card">
                            <!-- Icon -->
                            <span class="card-icon">
                                <?php echo $threat['icon_emoji'] ?? '⚡'; ?>
                            </span>

                            <!-- Title -->
                            <h3><?php echo htmlspecialchars($threat['title']); ?></h3>

                            <!-- Category Badge -->
                            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: rgba(0, 255, 255, 0.2); border: 1px solid var(--accent-cyan); border-radius: 20px; font-size: 0.75rem; color: var(--accent-cyan); margin-bottom: 1rem;">
                                📂 <?php echo htmlspecialchars($threat['category']); ?>
                            </span>

                            <!-- Description -->
                            <p><?php echo htmlspecialchars($threat['description']); ?></p>

                            <!-- Severity Badge -->
                            <span class="severity-badge severity-<?php echo strtolower($threat['severity']); ?>">
                                🎯 Severity: <?php echo htmlspecialchars($threat['severity']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Additional Resources Section -->
            <section style="margin: 4rem 0; padding: 2rem; background: rgba(26, 31, 58, 0.5); border-left: 4px solid var(--accent-purple); border-radius: 8px;">
                <h2>How to Stay Protected</h2>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin: 1rem 0; padding-left: 2rem; position: relative;">
                        <span style="position: absolute; left: 0;">✓</span>
                        Keep your software and operating system updated with the latest security patches
                    </li>
                    <li style="margin: 1rem 0; padding-left: 2rem; position: relative;">
                        <span style="position: absolute; left: 0;">✓</span>
                        Use strong, unique passwords and enable two-factor authentication
                    </li>
                    <li style="margin: 1rem 0; padding-left: 2rem; position: relative;">
                        <span style="position: absolute; left: 0;">✓</span>
                        Be cautious of suspicious emails, links, and attachments
                    </li>
                    <li style="margin: 1rem 0; padding-left: 2rem; position: relative;">
                        <span style="position: absolute; left: 0;">✓</span>
                        Regular backups of critical data to protect against ransomware
                    </li>
                    <li style="margin: 1rem 0; padding-left: 2rem; position: relative;">
                        <span style="position: absolute; left: 0;">✓</span>
                        Stay informed about new threats through cybersecurity training and awareness programs
                    </li>
                </ul>
            </section>

            <!-- Related Actions -->
            <section style="margin: 3rem 0; text-align: center;">
                <h2>Learn More</h2>
                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                    <a href="tips.php" class="btn">View Safety Tips</a>
                    <a href="quiz.php" class="btn btn-secondary">Test Your Knowledge</a>
                    <a href="report.php" class="btn">Report an Incident</a>
                </div>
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
