<?php
/**
 * Contact & About Page
 * Contact form for general inquiries - saves to database
 */

session_start();
include 'config.php';

$form_submitted = false;
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    // Validate inputs
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email) || !validate_email($email)) {
        $errors[] = 'Valid email is required';
    }

    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }

    if (empty($message) || strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters';
    }

    if (empty($errors)) {
        // Insert into database
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $result = execute_query($insert_query, [$name, $email, $subject, $message], 'ssss');

        if ($result !== false || $conn->affected_rows > 0) {
            $form_submitted = true;
            $success_message = "✓ Thank you for reaching out! We've received your message and will respond within 48 hours.";
        } else {
            $errors[] = 'Failed to send message. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & About - CyberGuard</title>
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
            <li><a href="quiz.php">Quiz</a></li>
            <li><a href="report.php">Report</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <!-- About Section -->
        <section style="margin: 3rem 0;">
            <h1 style="text-align: center; color: var(--accent-green); margin-bottom: 2rem;">About CyberGuard</h1>

            <div style="max-width: 900px; margin: 0 auto;">
                <div style="padding: 2rem; background: rgba(26, 31, 58, 0.6); border-left: 4px solid var(--accent-cyan); border-radius: 8px; margin-bottom: 2rem;">
                    <h2>Our Mission</h2>
                    <p>
                        CyberGuard is a comprehensive cybersecurity awareness portal dedicated to educating individuals
                        and organizations about digital security threats and best practices. We believe that informed users
                        are the first line of defense against cyber attacks.
                    </p>
                </div>

                <div style="padding: 2rem; background: rgba(26, 31, 58, 0.6); border-left: 4px solid var(--accent-green); border-radius: 8px; margin-bottom: 2rem;">
                    <h2>What We Provide</h2>
                    <ul style="margin: 1rem 0; margin-left: 1.5rem;">
                        <li><strong>Threat Database:</strong> Current information on common cyber threats</li>
                        <li><strong>Safety Tips:</strong> Practical cybersecurity best practices</li>
                        <li><strong>Interactive Quiz:</strong> Test your security knowledge</li>
                        <li><strong>Incident Reporting:</strong> Share your security experiences</li>
                        <li><strong>Community Support:</strong> Connect with security-conscious individuals</li>
                    </ul>
                </div>

                <div style="padding: 2rem; background: rgba(26, 31, 58, 0.6); border-left: 4px solid var(--accent-purple); border-radius: 8px;">
                    <h2>Our Team</h2>
                    <p style="margin-bottom: 1rem;">
                        CyberGuard is a college project developed by cybersecurity enthusiasts dedicated to making digital
                        security accessible to everyone. Our team combines expertise in network security, application development,
                        and cybersecurity awareness.
                    </p>
                    <p>
                        <strong>Contact Email:</strong> <a href="mailto:team@cyberguard.edu" style="color: var(--accent-cyan);">team@cyberguard.edu</a>
                    </p>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section style="margin: 4rem 0;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Get In Touch</h2>

            <div style="max-width: 600px; margin: 0 auto;">
                <?php if ($form_submitted): ?>
                    <div class="message success">
                        <?php echo $success_message; ?>
                    </div>

                    <div style="padding: 2rem; background: rgba(26, 31, 58, 0.6); border-left: 4px solid var(--accent-green); border-radius: 8px; text-align: center; margin-top: 2rem;">
                        <h3>Thank You!</h3>
                        <p style="margin: 1rem 0;">
                            We appreciate your message and will get back to you as soon as possible.
                        </p>
                        <a href="index.php" class="btn">Back to Home</a>
                    </div>

                <?php else: ?>

                    <?php if (!empty($errors)): ?>
                        <?php foreach ($errors as $error): ?>
                            <div class="message error">
                                ❌ <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <form id="contactForm" method="POST" style="padding: 2rem; background: rgba(26, 31, 58, 0.6); border-radius: 8px;">

                        <!-- Name Field -->
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   placeholder="Your full name"
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                   required>
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   placeholder="your.email@example.com"
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   required>
                        </div>

                        <!-- Subject Field -->
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text"
                                   id="subject"
                                   name="subject"
                                   placeholder="What is your message about?"
                                   value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"
                                   required>
                        </div>

                        <!-- Message Field -->
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message"
                                      name="message"
                                      placeholder="Your message here... (minimum 10 characters)"
                                      required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div style="text-align: center;">
                            <button type="submit" name="submit_contact" class="btn" style="padding: 0.75rem 2rem; font-size: 1rem;">
                                ✉️ Send Message
                            </button>
                        </div>
                    </form>

                    <!-- Contact Info Box -->
                    <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(0, 255, 65, 0.05); border-left: 3px solid var(--accent-green); border-radius: 4px;">
                        <small style="color: var(--text-secondary);">
                            <strong>Response Time:</strong> We typically respond to all messages within 48 hours during
                            business days. For urgent security issues, please use the Report Incident form instead.
                        </small>
                    </div>

                <?php endif; ?>
            </div>
        </section>

        <!-- Additional Contact Methods -->
        <section style="margin: 4rem 0;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Other Ways to Reach Us</h2>

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); max-width: 900px; margin: 0 auto;">
                <div class="card">
                    <div style="font-size: 2rem; margin-bottom: 1rem;">📧</div>
                    <h3>Email</h3>
                    <p>General inquiries</p>
                    <a href="mailto:info@cyberguard.edu" style="color: var(--accent-cyan); font-weight: bold;">
                        info@cyberguard.edu
                    </a>
                </div>

                <div class="card">
                    <div style="font-size: 2rem; margin-bottom: 1rem;">🚨</div>
                    <h3>Security Issues</h3>
                    <p>Report vulnerabilities</p>
                    <a href="report.php" style="color: var(--accent-cyan); font-weight: bold;">
                        Report Incident →
                    </a>
                </div>

                <div class="card">
                    <div style="font-size: 2rem; margin-bottom: 1rem;">💬</div>
                    <h3>Social Media</h3>
                    <p>Follow us for updates</p>
                    <p style="margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">
                        @CyberGuard2024
                    </p>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section style="margin: 4rem 0; max-width: 700px; margin-left: auto; margin-right: auto;">
            <h2 style="text-align: center; margin-bottom: 2rem;">Frequently Asked Questions</h2>

            <div class="expandable">
                <div class="expandable-header">
                    <span>What is CyberGuard?</span>
                    <span class="expandable-icon">▼</span>
                </div>
                <div class="expandable-content">
                    <p>CyberGuard is an educational cybersecurity awareness portal designed to help individuals and
                    organizations understand and protect against cyber threats. It provides information about current
                    threats, security best practices, and an interactive learning platform.</p>
                </div>
            </div>

            <div class="expandable">
                <div class="expandable-header">
                    <span>Is my personal information safe?</span>
                    <span class="expandable-icon">▼</span>
                </div>
                <div class="expandable-content">
                    <p>Yes, we take your privacy seriously. All submitted information is stored securely and will not
                    be shared with third parties. We use industry-standard encryption and security practices to protect
                    your data.</p>
                </div>
            </div>

            <div class="expandable">
                <div class="expandable-header">
                    <span>How can I report a security issue?</span>
                    <span class="expandable-icon">▼</span>
                </div>
                <div class="expandable-content">
                    <p>Use our <a href="report.php" style="color: var(--accent-cyan);">Report Incident</a> form to share
                    your experiences with cyber attacks or security vulnerabilities. Your reports help us improve our
                    threat awareness and protect others.</p>
                </div>
            </div>

            <div class="expandable">
                <div class="expandable-header">
                    <span>Can I use CyberGuard for my organization?</span>
                    <span class="expandable-icon">▼</span>
                </div>
                <div class="expandable-content">
                    <p>Absolutely! CyberGuard is designed for both individuals and organizations. We encourage sharing
                    our resources within your team for improved security awareness and training purposes.</p>
                </div>
            </div>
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
