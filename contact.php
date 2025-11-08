<?php
/**
 * Contact & About Us Page
 * Inmate360 - Community Safety Platform
 */

// Handle form submission
$messageSent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    $userType = htmlspecialchars($_POST['user_type'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Store in database (optional)
        try {
            require_once 'config.php';
            $db = new PDO('sqlite:' . DB_PATH);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt = $db->prepare("
                INSERT INTO user_activity_log 
                (email, activity_type, description, ip_address, user_agent)
                VALUES (?, 'contact_form', ?, ?, ?)
            ");
            
            $description = "Name: $name\nSubject: $subject\nType: $userType\nMessage: $message";
            $stmt->execute([
                $email,
                $description,
                $_SERVER['REMOTE_ADDR'],
                $_SERVER['HTTP_USER_AGENT']
            ]);
            
            $messageSent = true;
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again later.';
        }
        
        // Send email notification (optional - configure your mail settings)
        // mail('your@email.com', "Inmate360 Contact: $subject", $description, "From: $email");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us & Contact - Inmate360</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .container {
            max-width: 900px;
            width: 100%;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .tagline {
            color: #666;
            font-size: 1rem;
            font-weight: 500;
        }

        .mission-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-left: 4px solid #667eea;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .mission-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .mission-text {
            color: #555;
            line-height: 1.8;
            font-size: 1rem;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        input, textarea, select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 150px;
        }

        .btn {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn:active {
            transform: translateY(0);
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .key-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .feature-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .feature-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .feature-desc {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .back-link {
            text-align: center;
            margin-top: 2rem;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link a:hover {
            color: #764ba2;
        }

        .required {
            color: #e74c3c;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .card {
                padding: 2rem 1.5rem;
            }

            .logo {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .mission-section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo">🛡️ Inmate360</div>
                <div class="tagline">Empowering Communities Through Data & Compassion</div>
            </div>

            <!-- Mission Statement -->
            <div class="mission-section">
                <div class="mission-title">
                    <span>❤️</span> Our Mission
                </div>
                <div class="mission-text">
                    Inmate360 is driven by one simple mission: to <strong>empower victims of domestic violence and sexual abuse</strong>—and protect our entire community—through data, transparency, and support. Our platform gives survivors, advocates, and law enforcement real-time insights into who is in custody, their risk profiles, and patterns of repeat offenses for the most serious crimes.
                    <br><br>
                    We believe that <strong>information saves lives</strong>. By shining a light on the cycle of abuse and recidivism, Inmate360 helps victims stay informed and safe, equips service providers for rapid intervention, and holds repeat offenders accountable.
                    <br><br>
                    Most importantly, we offer more than just numbers: we connect victims to resources, prevention programs, legal support, and community allies that can help break the cycle of violence. Together, we can use technology and compassion to deliver real safety and hope to all those affected by abuse.
                </div>
            </div>

            <!-- Key Features -->
            <div class="key-features">
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <div class="feature-title">Real-Time Data</div>
                    <div class="feature-desc">Live updates on custody status and booking information</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <div class="feature-title">Risk Analytics</div>
                    <div class="feature-desc">Evidence-based recidivism scoring and prevention insights</div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🤝</div>
                    <div class="feature-title">Victim Support</div>
                    <div class="feature-desc">Direct connections to resources, shelters, and legal aid</div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if ($messageSent): ?>
                <div class="alert alert-success">
                    ✓ Thank you! Your message has been sent successfully. We'll get back to you soon.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    ✗ <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Contact Form -->
            <div class="section-title">📧 Get In Touch</div>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required 
                        placeholder="Enter your full name"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        placeholder="your.email@example.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="user_type">I am a... <span class="required">*</span></label>
                    <select id="user_type" name="user_type" required>
                        <option value="">-- Please Select --</option>
                        <option value="victim">Victim/Survivor</option>
                        <option value="advocate">Victim Advocate</option>
                        <option value="law_enforcement">Law Enforcement</option>
                        <option value="service_provider">Service Provider</option>
                        <option value="community_member">Community Member</option>
                        <option value="media">Media/Press</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="subject">Subject <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        required 
                        placeholder="What is this regarding?"
                        value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="message">Message <span class="required">*</span></label>
                    <textarea 
                        id="message" 
                        name="message" 
                        required 
                        placeholder="Tell us how we can help..."
                    ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn">
                    Send Message
                </button>
            </form>

            <!-- Additional Information -->
            <div class="mission-section" style="margin-top: 2rem; background: linear-gradient(135deg, rgba(231, 76, 60, 0.1) 0%, rgba(192, 57, 43, 0.1) 100%); border-left-color: #e74c3c;">
                <div class="mission-title" style="color: #c0392b;">
                    <span>🚨</span> Emergency Resources
                </div>
                <div class="mission-text">
                    <strong>If you are in immediate danger, call 911.</strong>
                    <br><br>
                    <strong>National Domestic Violence Hotline:</strong> 1-800-799-7233 (Available 24/7)<br>
                    <strong>National Sexual Assault Hotline:</strong> 1-800-656-4673 (RAINN)<br>
                    <strong>Crisis Text Line:</strong> Text HOME to 741741
                </div>
            </div>

            <div class="back-link">
                <a href="index.php">← Back to Dashboard</a> | 
                <a href="beta_access.php">Beta Access</a>
            </div>
        </div>
    </div>
</body>
</html>