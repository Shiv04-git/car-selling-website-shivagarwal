<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['message']);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $to = "chapegadikarjay@outlook.com";
        $subject = "New Contact Message from $name";
        $body = "Name: $name\nEmail: $email\nMessage: $message";
        $headers = "From: $email\r\nReply-To: $email";
        
        if (mail($to, $subject, $body, $headers)) {
            // Success message will be shown via JavaScript
            $success = true;
        } else {
            // Error message will be shown via JavaScript
            $success = false;
        }
    } else {
        // Invalid email message will be shown via JavaScript
        $success = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Luxury Car Dealership</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Enhanced Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }

        .hi {
            position: relative;
            height: 60vh;
            overflow: hidden;
        }

        .hi video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }

        .custom-nav {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 0;
        }

        .contact-hero {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            z-index: 2;
        }

        .contact-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            margin-bottom: 20px;
        }

        .contact-section {
            margin-top: -50px;
            position: relative;
            z-index: 3;
        }

        .contact-form-wrapper {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .form-control {
            padding: 15px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 15px rgba(0,123,255,0.1);
        }

        .contact-info-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .contact-info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .contact-info-card i {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #007bff;
            transition: all 0.3s ease;
        }

        .contact-info-card:hover i {
            transform: scale(1.1);
        }

        .submit-btn {
            background: linear-gradient(45deg, #007bff, #00bfff);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,123,255,0.2);
            background: linear-gradient(45deg, #0056b3, #0098cc);
        }

        /* Social Media Links */
        .social-links {
            margin-top: 30px;
            text-align: center;
        }

        .social-links a {
            display: inline-block;
            width: 45px;
            height: 45px;
            line-height: 45px;
            border-radius: 50%;
            background: #f8f9fa;
            color: #007bff;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #007bff;
            color: white;
            transform: translateY(-3px);
        }

        /* Animation Classes */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-up.active {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Auto Response Card Styles */
        .auto-response-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    padding: 30px;
            margin-top: 30px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease;
            display: none;
            border-left: 5px solid #28a745;
            position: relative;
            overflow: hidden;
        }
        
        .auto-response-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #28a745, #20c997);
        }
        
        .response-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
    margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .response-header h3 {
            margin: 0;
            color: #333;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .response-icon {
            color: #28a745;
            font-size: 2.5rem;
            animation: pulse 2s infinite;
        }
        
        .response-content {
    color: #555;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        
        .response-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid #e9ecef;
        }
        
        .message-preview {
            max-height: 120px;
            overflow-y: auto;
            padding: 15px;
            background: white;
    border-radius: 8px;
            margin-top: 10px;
            font-style: italic;
            border: 1px solid #e9ecef;
        }
        
        .response-footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .response-footer p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .response-actions {
            display: flex;
            gap: 10px;
        }
        
        .response-btn {
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .response-btn.primary {
            background: #007bff;
    color: white;
    border: none;
        }
        
        .response-btn.secondary {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
        
        .response-btn:hover {
    transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f00;
            opacity: 0.7;
            animation: confetti-fall 3s linear infinite;
        }
        
        @keyframes confetti-fall {
            0% { transform: translateY(-100px) rotate(0deg); }
            100% { transform: translateY(100vh) rotate(360deg); }
        }
    </style>
</head>
<body>
    
<?php include 'header.php'; ?>

<!-- Video Section with Hero Text -->
<div class="hi">
    <nav class="custom-nav">
        <img src="images/removed-background.png" class="logo" alt="Logo">
        <ul>
            <li><a href="index1.php">Home</a></li>
            <li><a href="about.php#aboutUs">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="book_test_drive.php">Book Test Drive Now!</a></li>
            <li><a href="collection2.php">Explore Our Premium Cars</a></li>
        </ul>
        <div class="nav-toggle d-lg-none">
            <i class="fas fa-bars"></i>
        </div>
    </nav>
    <div class="contact-hero">
        <h1>Get In Touch</h1>
        <p class="lead text-white">We'd Love to Hear From You</p>
    </div>
    <video autoplay loop muted playsinline>
        <source src="images/m3.mp4" type="video/mp4">
    </video>
</div>

<!-- Contact Section -->
<section id="contactUs" class="contact-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-form-wrapper fade-up">
                    <h2 class="text-center mb-4">Send Us a Message</h2>
                    <form id="contact-form" method="POST" action="" class="contact-form">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label for="name">Your Name</label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-group">
                                    <label for="email">Your Email</label>
                                    <input type="email" id="email" name="email" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-4">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="submit-btn">Send Message</button>
                        </div>
                    </form>
                </div>
                
                <!-- Auto Response Card -->
                <div class="auto-response-card fade-up" id="autoResponseCard">
                    <div class="response-header">
                        <h3>Thank You for Contacting Us!</h3>
                        <div class="response-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="response-content">
                        <p>Dear <span id="responseName"></span>,</p>
                        <p>Thank you for reaching out to JSK Motors. We have received your message and appreciate your interest in our luxury vehicles.</p>
                        <div class="response-details">
                            <p><strong>Your Email:</strong> <span id="responseEmail"></span></p>
                            <p><strong>Your Message:</strong></p>
                            <div class="message-preview" id="responseMessagePreview"></div>
                        </div>
                        <p>Our team of luxury car specialists will review your inquiry and respond within 24-48 hours. If you have any urgent questions about our vehicles, please don't hesitate to call us directly at <strong>+91 92652 51870</strong>.</p>
                        <p>In the meantime, feel free to explore our premium collection of vehicles on our website or visit our showroom to experience the luxury firsthand.</p>
                    </div>
                    <div class="response-footer">
                        <p>Best regards,<br><strong>JSK Motors Team</strong></p>
                        <div class="response-actions">
                            <button class="response-btn secondary" id="closeResponse">Close</button>
                            <button class="response-btn primary" id="exploreCars">Explore Our Cars</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="contact-info-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="contact-info-card text-center fade-up">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Visit Us</h3>
                    <p>Sindhu Bhawan<br>Ahmedabad, Gujarat, India</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="contact-info-card text-center fade-up">
                    <i class="fas fa-phone-alt"></i>
                    <h3>Call Us</h3>
                    <p>+91 92652 51870<br>+91 75740 33511</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="contact-info-card text-center fade-up">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Us</h3>
                    <p>sales@jskmotors.com<br>info@jskmotors.com</p>
                </div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="social-links fade-up">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
    </div>
    </div>
</section>

<!-- Add this JavaScript before closing body tag -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fade-up animation
    const fadeElements = document.querySelectorAll('.fade-up');
    
    function checkFade() {
        fadeElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementTop < windowHeight - 100) {
                element.classList.add('active');
            }
        });
    }

    // Initial check
    checkFade();
    
    // Check on scroll
    window.addEventListener('scroll', checkFade);

    // Form validation and submission
    const form = document.getElementById('contact-form');
    const autoResponseCard = document.getElementById('autoResponseCard');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (this.checkValidity()) {
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const message = document.getElementById('message').value;
            
            // Update response card with user's information
            document.getElementById('responseName').textContent = name;
            document.getElementById('responseEmail').textContent = email;
            document.getElementById('responseMessagePreview').textContent = message;
            
            // Add loading state to button
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            button.disabled = true;
            
            // Submit the form via AJAX
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(new FormData(this))
            })
            .then(response => {
                // Create confetti effect
                createConfetti();
                
                // Show the auto response card
                autoResponseCard.style.display = 'block';
                
                // Scroll to the response card
                autoResponseCard.scrollIntoView({ behavior: 'smooth' });
                
                // Reset the form
                form.reset();
                
                // Reset button
                button.innerHTML = originalText;
                button.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    });
    
    // Close response card
    document.getElementById('closeResponse').addEventListener('click', function() {
        autoResponseCard.style.display = 'none';
    });
    
    // Explore cars button
    document.getElementById('exploreCars').addEventListener('click', function() {
        window.location.href = 'collection2.php';
    });
    
    // Create confetti effect
    function createConfetti() {
        const colors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8'];
        const card = document.getElementById('autoResponseCard');
        
        for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.width = Math.random() * 10 + 5 + 'px';
            confetti.style.height = Math.random() * 10 + 5 + 'px';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.animationDuration = Math.random() * 3 + 2 + 's';
            confetti.style.animationDelay = Math.random() * 2 + 's';
            card.appendChild(confetti);
            
            // Remove confetti after animation
            setTimeout(() => {
                confetti.remove();
            }, 5000);
        }
    }
});
</script>

    <?php include 'footer.php'; ?>

</body>
</html>
