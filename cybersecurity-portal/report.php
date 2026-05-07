<?php
/**
 * Incident Report Page
 * Form for reporting cyber incidents - saves to database
 */

session_start();
include 'config.php';

$form_submitted = false;
$success_message = '';
$attack_types = [
    'Phishing' => 'Phishing Attack',
    'Malware' => 'Malware/Virus',
    'Ransomware' => 'Ransomware',
    'DDoS' => 'DDoS Attack',
    'Data Breach' => 'Data Breach',
    'Unauthorized Access' => 'Unauthorized Access',
    'Social Engineering' => 'Social Engineering',
    'Credential Theft' => 'Credential Theft',
    'Other' => 'Other'
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $attack_type = sanitize_input($_POST['attackType'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');

    // Validate inputs
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email) || !validate_email($email)) {
        $errors[] = 'Valid email is required';
    }

    if (empty($attack_type) || !array_key_exists($attack_type, $attack_types)) {
        $errors[] = 'Valid attack type is required';
    }

    if (empty($description) || strlen($description) < 20) {
        $errors[] = 'Description must be at least 20 characters';
    }

    if (empty($errors)) {
        // Insert into database
        $insert_query = "INSERT INTO incident_reports (name, email, attack_type, description, status) VALUES (?, ?, ?, ?, 'New')";
        $result = execute_query($insert_query, [$name, $email, $attack_type, $description], 'ssss');

        if ($result !== false || $conn->affected_rows > 0) {
            $form_submitted = true;
            $success_message = "✓ Thank you for reporting! Your incident has been recorded (ID: " . $conn->insert_id . "). Our security team will review it shortly.";
        } else {
            $errors[] = 'Failed to submit report. Please try again.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Incident - CyberGuard</title>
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
            <li><a href="report.php" class="active">Report</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="container">
        <section>
            <h1 style="text-align: center; margin: 2rem 0;">⚠️ Report a Cyber Incident</h1>
            <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">
                Help us understand the threat landscape by reporting security incidents you've experienced.
            </p>

            <?php if ($form_submitted): ?>
                <div class="message success" style="max-width: 600px; margin: 2rem auto;">
                    <?php echo $success_message; ?>
                </div>

                <div style="max-width: 600px; margin: 2rem auto; padding: 2rem; background: rgba(26, 31, 58, 0.6); border-left: 4px solid var(--accent-green); border-radius: 8px;">
                    <h3>What Happens Next?</h3>
                    <ol style="margin-top: 1rem; margin-left: 1.5rem;">
                        <li style="margin: 0.75rem 0;">Our security team will review your report</li>
                        <li style="margin: 0.75rem 0;">We may contact you for additional details if needed</li>
                        <li style="margin: 0.75rem 0;">Your information helps improve our threat awareness</li>
                        <li style="margin: 0.75rem 0;">All reports are treated with confidentiality</li>
                    </ol>

                    <div style="margin-top: 2rem; text-align: center;">
                        <a href="index.php" class="btn">Return Home</a>
                        <a href="threats.php" class="btn btn-secondary">View More Threats</a>
                    </div>
                </div>

            <?php else: ?>

                <?php if (!empty($errors)): ?>
                    <div style="max-width: 600px; margin: 2rem auto;">
                        <?php foreach ($errors as $error): ?>
                            <div class="message error">
                                ❌ <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form id="incidentForm" method="POST" style="max-width: 600px; margin: 0 auto; padding: 2rem; background: rgba(26, 31, 58, 0.6); border-radius: 8px;">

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

                    <!-- Attack Type Field -->
                    <div class="form-group">
                        <label for="attackType">Type of Attack *</label>
                        <select id="attackType" name="attackType" required>
                            <option value="">-- Select Attack Type --</option>
                            <?php foreach ($attack_types as $key => $label): ?>
                                <option value="<?php echo htmlspecialchars($key); ?>"
                                    <?php echo (isset($_POST['attackType']) && $_POST['attackType'] === $key) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Description Field -->
                    <div class="form-group">
                        <label for="description">Incident Description *</label>
                        <textarea id="description"
                                  name="description"
                                  placeholder="Describe the incident in detail (minimum 20 characters)..."
                                  required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        <small style="color: var(--text-secondary); display: block; margin-top: 0.5rem;">
                            Include: when it happened, what you noticed, any actions you took, and the impact.
                        </small>
                    </div>

                    <!-- Privacy Notice -->
                    <div style="padding: 1rem; background: rgba(0, 255, 255, 0.05); border-left: 3px solid var(--accent-cyan); border-radius: 4px; margin: 1.5rem 0;">
                        <small style="color: var(--text-secondary);">
                            <strong>Privacy Notice:</strong> Your information will be kept confidential and used only for
                            improving our security awareness. We will not share your personal details publicly.
                        </small>
                    </div>

                    <!-- Submit Button -->
                    <div style="text-align: center; margin-top: 2rem;">
                        <button type="submit" name="submit_report" class="btn" style="padding: 0.75rem 2rem; font-size: 1rem;">
                            ✉️ Submit Report
                        </button>
                    </div>
                </form>

                <!-- Information Section -->
                <section style="max-width: 600px; margin: 3rem auto; padding: 2rem; background: rgba(26, 31, 58, 0.5); border-left: 4px solid var(--accent-purple); border-radius: 8px;">
                    <h3>Before You Submit</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">✓</span>
                            Provide as much detail as possible about the incident
                        </li>
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">✓</span>
                            Include dates, times, and affected systems if possible
                        </li>
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">✓</span>
                            Mention any immediate actions you took to mitigate damage
                        </li>
                        <li style="margin: 0.75rem 0; padding-left: 2rem; position: relative;">
                            <span style="position: absolute; left: 0; color: var(--accent-green);">✓</span>
                            Your contact information must be valid for follow-up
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
</body>

</html>
