<?php
/**
 * Home Page - Cybersecurity Awareness Portal
 * Hero section with matrix animation and feature highlights
 */

session_start();
include 'config.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cybersecurity Awareness Portal</title>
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
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="threats.php">Threats</a></li>
            <li><a href="tips.php">Tips</a></li>
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section with Matrix Animation -->
    <section class="hero">
        <canvas id="matrix-canvas"></canvas>
        <div class="hero-content">
            <h1>CyberGuard</h1>
            <p class="hero-tagline">[ Stay Safe. Stay Aware. ]</p>
            <div>
                <a href="threats.php" class="btn">Explore Threats</a>
                <a href="quiz.php" class="btn btn-secondary">Test Your Knowledge</a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container">
        <section>
            <h2 style="text-align: center; margin: 3rem 0;">Core Features</h2>

            <div class="grid">
                <!-- Latest Threats Card -->
                <div class="card">
                    <span class="card-icon">⚠️</span>
                    <h3>Latest Threats</h3>
                    <p>Stay updated on the most current cyber threats affecting organizations and individuals worldwide.</p>
                    <p>From phishing attacks to ransomware, understand what's threatening your digital security today.</p>
                    <a href="threats.php" class="btn" style="display: block; text-align: center; margin-top: 1rem;">View All Threats</a>
                </div>

                <!-- Safety Tips Card -->
                <div class="card">
                    <span class="card-icon">💡</span>
                    <h3>Safety Tips</h3>
                    <p>Learn proven cybersecurity best practices to protect yourself and your organization from attacks.</p>
                    <p>Master essential security habits that significantly reduce your vulnerability to cyber threats.</p>
                    <a href="tips.php" class="btn" style="display: block; text-align: center; margin-top: 1rem;">Read Tips</a>
                </div>

                <!-- Quiz Card -->
                <div class="card">
                    <span class="card-icon">📋</span>
                    <h3>Test Your Knowledge</h3>
                    <p>Challenge yourself with our cybersecurity quiz. Test your understanding of key security concepts.</p>
                    <p>Get instant feedback and learn from your results to improve your security awareness.</p>
                    <a href="quiz.php" class="btn" style="display: block; text-align: center; margin-top: 1rem;">Take Quiz</a>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section style="margin: 4rem 0; padding: 2rem; background: rgba(26, 31, 58, 0.5); border-left: 4px solid var(--accent-cyan); border-radius: 8px;">
            <h2>About CyberGuard</h2>
            <p>
                CyberGuard is a comprehensive cybersecurity awareness portal designed to educate and empower individuals
                and organizations in protecting themselves against cyber threats. Our mission is to provide accessible,
                practical, and up-to-date information about cybersecurity best practices.
            </p>
            <p>
                Through engaging content, interactive quizzes, and real-world threat information, we help you build a
                strong security mindset. Whether you're a beginner or experienced professional, CyberGuard has resources
                to enhance your cybersecurity knowledge.
            </p>
            <p style="margin-top: 2rem;">
                <strong>Remember:</strong> <em>Security is not a destination; it's a continuous journey of awareness and adaptation.</em>
            </p>
        </section>

        <!-- Statistics Section -->
        <section style="margin: 3rem 0;">
            <h2 style="text-align: center;">Quick Stats</h2>
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="card" style="text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--accent-green); margin-bottom: 0.5rem;">10+</div>
                    <p>Documented Threats</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--accent-green); margin-bottom: 0.5rem;">10+</div>
                    <p>Security Tips</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--accent-green); margin-bottom: 0.5rem;">5</div>
                    <p>Quiz Questions</p>
                </div>
                <div class="card" style="text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--accent-green); margin-bottom: 0.5rem;">24/7</div>
                    <p>Support Available</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section style="margin: 4rem 0; padding: 2rem; background: linear-gradient(135deg, rgba(0, 255, 65, 0.1), rgba(0, 255, 255, 0.1)); border: 2px solid var(--accent-green); border-radius: 8px; text-align: center;">
            <h2>Report a Security Incident</h2>
            <p style="margin-bottom: 1.5rem;">
                If you've experienced a cyber attack or security incident, help us understand the threat landscape by reporting it.
            </p>
            <a href="report.php" class="btn">Report Incident</a>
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
        <p style="margin-top: 1rem; color: var(--text-secondary);">
            🔐 Securing Awareness | Empowering Security | Building Resilience
        </p>
    </footer>

    <script src="js/matrix.js"></script>
    <script src="js/main.js"></script>
</body>

</html>
