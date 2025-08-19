<?php include 'header.php'; ?>

<!-- Video Section -->
<div class="hi">
    <nav class="custom-nav">
        <img src="images/removed-background.png" class="logo" alt="Logo">
        <ul>
            <li><a href="index1.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="book_test_drive.php">Book Test Drive Now!</a></li>
            <li><a href="collection2.php">Explore Our Premium Cars</a></li>
        </ul>
        <div class="nav-toggle d-lg-none">
            <i class="fas fa-bars"></i>
        </div>
    </nav>
    <video autoplay loop muted playsinline>
        <source src="images/m3.mp4" type="video/mp4"> 
        Your browser does not support the video tag.
    </video>
</div>

<!-- Planning to Buy Section -->
<section class="planning-section">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content (Text & Icons) -->
            <div class="col-lg-6">
                <h1 class="display-4 buxton-font">PLANNING TO BUY?</h1>
                <h2 class="bauhaus-font">EXPLORE OUR COLLECTION, YOU'LL DEFINITELY LIKE IT.</h2>

                <div class="features-container">
                    <div class="feature-item">
                        <img src="images/rental-car.png" alt="Rental Car" class="feature-icon">
                        <h3>Best Marketplace for Ride</h3>
                    </div>

                    <div class="feature-item">
                        <img src="images/clock.png" alt="Clock" class="feature-icon">
                        <h3>Grab your car in just 25 mins</h3>
                    </div>

                    <div class="feature-item">
                        <img src="images/rating.png" alt="Rating" class="feature-icon">
                        <h3>7600+ Satisfied Customers</h3>
                    </div>

                    <div class="feature-item">
                        <img src="images/handshake.png" alt="Handshake" class="feature-icon">
                        <h3>Hustle Free & Easy To Deal</h3>
                    </div>
                </div>
            </div>

            <!-- Right Content (Car Image) -->
            <div class="col-lg-6">
                <img src="images/BMW i5 M60 xDRIVE black front.png" alt="BMW i5" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="services-section">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Services</h2>
        <div class="row">
            <?php
            $services = [
                [
                    'icon' => 'fas fa-car-side',
                    'title' => 'Premium Cars',
                    'description' => 'Explore our collection of luxury vehicles'
                ],
                [
                    'icon' => 'fas fa-car',
                    'title' => 'Test Drive',
                    'description' => 'Experience your dream car firsthand'
                ],
                [
                    'icon' => 'fas fa-tools',
                    'title' => 'Maintenance',
                    'description' => 'Professional service and maintenance'
                ]
            ];

            foreach ($services as $service) {
                echo '<div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body text-center">
                            <i class="' . $service['icon'] . ' service-icon"></i>
                            <h4 class="card-title">' . $service['title'] . '</h4>
                            <p class="card-text">' . $service['description'] . '</p>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>

<style>
/* Services Section Styles */
.services-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 50px;
    position: relative;
}

.section-title:after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: #007bff;
}

.service-card {
    background: white;
    border: none;
    border-radius: 15px;
    transition: all 0.6s ease;
    padding: 30px 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    height: 100%;
    margin-bottom: 20px;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.service-icon {
    font-size: 3rem;
    color: #007bff;
    background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    padding: 20px;
    border-radius: 50%;
    margin-bottom: 20px;
    display: inline-block;
    transition: all 0.8s ease;
}

.service-card:hover .service-icon {
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
    transform: rotate(360deg);
    transition: all 1.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.service-card .card-title {
    color: #333;
    font-size: 1.5rem;
    font-weight: 600;
    margin: 15px 0;
}

.service-card .card-text {
    color: #666;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 0;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .services-section {
        padding: 60px 0;
    }

    .section-title {
        font-size: 2rem;
    }

    .service-card {
        margin-bottom: 20px;
    }
}
</style>

<!-- Contact Section -->
<section id="contact" class="contact-section">
    <div class="container">
        <h2 class="section-title text-center mb-5">Contact Us</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="contact-form-card">
                    <form id="contactForm" action="process_contact.php" method="POST">
                        <div class="mb-4">
                            <input type="text" name="name" id="contactName" class="form-control custom-input" placeholder="Your Name" required>
                        </div>
                        <div class="mb-4">
                            <input type="email" name="email" id="contactEmail" class="form-control custom-input" placeholder="Your Email" required>
                        </div>
                        <div class="mb-4">
                            <textarea name="message" id="contactMessage" class="form-control custom-input" rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="auto-response-card" id="autoResponseCard" style="display: none;">
                    <div class="response-header">
                        <h3>Thank You for Contacting Us!</h3>
                        <div class="response-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="response-content">
                        <p>Dear <span id="responseName"></span>,</p>
                        <p>Thank you for reaching out to us. We have received your message and will get back to you shortly.</p>
                        <div class="response-details">
                            <p><strong>Your Email:</strong> <span id="responseEmail"></span></p>
                            <p><strong>Your Message:</strong></p>
                            <div class="message-preview" id="responseMessagePreview"></div>
                        </div>
                        <p>Our team will review your inquiry and respond within 24-48 hours.</p>
                        <p>Best regards,<br>JSK Motors</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <h3>Get in Touch</h3>
                    <div class="contact-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>Sindhu Bhawan, PRL Colony<br>Bodakdev, Ahmedabad, 380059</p>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-phone"></i>
                        <p>+91 84014 06295</p>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-envelope"></i>
                        <p>info@jskmotors.com</p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Auto Response Card Styles */
.auto-response-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    padding: 25px;
    margin-bottom: 20px;
    animation: fadeIn 0.5s ease;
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
    font-size: 1.5rem;
}

.response-icon {
    color: #28a745;
    font-size: 2rem;
}

.response-content {
    color: #555;
    line-height: 1.6;
}

.response-details {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
}

.message-preview {
    max-height: 100px;
    overflow-y: auto;
    padding: 10px;
    background: white;
    border-radius: 5px;
    margin-top: 10px;
    font-style: italic;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Contact Info Card Styles */
.contact-info-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    padding: 25px;
}

.contact-info-card h3 {
    margin-bottom: 20px;
    color: #333;
    font-size: 1.5rem;
}

.contact-info-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.contact-info-item i {
    width: 30px;
    height: 30px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: #007bff;
}

.contact-info-item p {
    margin: 0;
    color: #555;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-link {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #007bff;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: #007bff;
    color: white;
    transform: translateY(-3px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const autoResponseCard = document.getElementById('autoResponseCard');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const name = document.getElementById('contactName').value;
        const email = document.getElementById('contactEmail').value;
        const message = document.getElementById('contactMessage').value;
        
        // Update response card with user's information
        document.getElementById('responseName').textContent = name;
        document.getElementById('responseEmail').textContent = email;
        document.getElementById('responseMessagePreview').textContent = message;
        
        // Show the auto response card
        autoResponseCard.style.display = 'block';
        
        // Scroll to the response card
        autoResponseCard.scrollIntoView({ behavior: 'smooth' });
        
        // Optional: Reset the form
        contactForm.reset();
        
        // Optional: Send the form data to the server via AJAX
        // This would replace the form's action="process_contact.php"
        /*
        fetch('process_contact.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(new FormData(contactForm))
        })
        .then(response => response.json())
        .then(data => {
            console.log('Success:', data);
        })
        .catch((error) => {
            console.error('Error:', error);
        });
        */
    });
});
</script>

<?php include 'footer.php'; ?> 