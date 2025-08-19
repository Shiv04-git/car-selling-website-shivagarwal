<!-- Footer Section -->
<footer class="main-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget about-widget">
                        <div class="footer-logo">
                            <a href="index1.php">
                                <img src="images/removed-background.png" alt="Luxury Cars Logo" class="img-fluid">
                            </a>
                        </div>
                        <div class="widget-content">
                            <p>Experience luxury and performance with our exclusive collection of premium vehicles. Your dream car awaits.</p>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget quick-links">
                        <h4 class="widget-title">Quick Links</h4>
                        <ul class="widget-list">
                            <li><a href="index1.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <li><a href="about.php#aboutUs"><i class="fas fa-chevron-right"></i> About Us</a></li>
                            <li><a href="collection2.php#carCollection"><i class="fas fa-chevron-right"></i> Our Collection</a></li>
                            <li><a href="contact.php#contactSection"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                            <li><a href="book_test_drive.php#testDriveSection"><i class="fas fa-chevron-right"></i> Book Test Drive</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget contact-widget">
                        <h4 class="widget-title">Contact Info</h4>
                        <div class="widget-content">
                            <div class="contact-info">
                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <p>Sindhu Bhawan, PRL Colony<br>Bodakdev, Ahmedabad, 380059</p>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-phone-alt"></i>
                                    <p>
                                        <a href="tel:+91 92652 51870">+91 92652 51870</a><br>
                                        <a href="tel:+91 75740 3351">+91 75740 33511</a>
                                    </p>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-envelope"></i>
                                    <p>
                                        <a href="mailto:info@jskmotors.com">info@jskmotors.com</a><br>
                                        <a href="mailto:support@jskmotors.com">support@jskmotors.com</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="copyright-text text-center">
                        <p>&copy; <?php echo date('Y'); ?> JSK MOTORS. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.main-footer {
    background: linear-gradient(45deg, #1a1a1a, #2c2c2c);
    color: #ffffff;
    position: relative;
}

.footer-top {
    padding: 80px 0 50px;
}

.footer-widget {
    margin-bottom: 30px;
}

.footer-logo {
    margin-bottom: 25px;
}

.footer-logo img {
    max-width: 150px;
    padding: 10px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.footer-logo img:hover {
    transform: scale(1.05);
    background: rgba(255, 255, 255, 0.2);
}

.widget-content p {
    color: #cccccc;
    line-height: 1.8;
    margin-bottom: 25px;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-links a {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: #ffffff;
    font-size: 16px;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: #007bff;
    transform: translateY(-3px);
}

.widget-title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 25px;
    padding-bottom: 15px;
    position: relative;
    color: #ffffff;
}

.widget-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 2px;
    background: #007bff;
}

.widget-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.widget-list li {
    margin-bottom: 12px;
}

.widget-list li a {
    color: #cccccc;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.widget-list li a i {
    margin-right: 10px;
    font-size: 12px;
    color: #007bff;
}

.widget-list li a:hover {
    color: #007bff;
    padding-left: 5px;
}

.contact-info .info-item {
    display: flex;
    margin-bottom: 20px;
}

.contact-info .info-item i {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: #007bff;
}

.contact-info .info-item p {
    margin: 0;
}

.contact-info .info-item a {
    color: #cccccc;
    text-decoration: none;
    transition: all 0.3s ease;
}

.contact-info .info-item a:hover {
    color: #007bff;
}

.footer-bottom {
    padding: 20px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.copyright-text p {
    margin: 0;
    color: #cccccc;
}

@media (max-width: 991px) {
    .footer-top {
        padding: 60px 0 30px;
    }
    
    .footer-widget {
        margin-bottom: 40px;
    }
}

@media (max-width: 767px) {
    .footer-bottom .copyright-text {
        text-align: center;
    }
}
</style>