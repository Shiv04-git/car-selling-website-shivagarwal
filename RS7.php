<?php
    $car_name = "Audi RS7";
    $car_price = "$299,999";
    $installment = "Starting at $3,599/month for 36 months";
    $description = "The Audi RS 7 performance features an RS-specific exhaust, complete with twin oval tailpipes...";
    $features = [
        [
            "icon" => "fas fa-tachometer-alt",
            "title" => "Performance",
            "detail" => "0-60 mph in 3.3 sec (Always obey speed and traffic laws)"
        ],
        [
            "icon" => "fas fa-horse-head",
            "title" => "Power",
            "detail" => "621 HP Torque"
        ],
        [
            "icon" => "engine-image",
            "title" => "Engine",
            "detail" => "3996 cc Petrol Engine"
        ],
        [
            "icon" => "fas fa-cogs",
            "title" => "Type",
            "detail" => "4.0L TFSI quattro Engine"
        ]
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $car_name; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; }
        .navbar-brand img { height: 100px; width: 100px; margin-right: 60px; }
        .container { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; padding: 50px; margin: 20px; background-color: #f5f5f5; gap: 20px; margin-left:105px; }
        .car-details { max-width: 500px; text-align: center; }
        .car-name { font-size: 24px; font-weight: bold; color: #333; }
        .car-price, .installment { font-size: 20px; color: #333; margin-top: 10px; }
        .buy-now-button, .test-drive-button { font-size: 18px; color: #ac0d0d; text-decoration: none; cursor: pointer; margin-top: 10px; }
        footer { text-align: center; padding: 15px; background-color: #fff; font-size: 14px; color: #333; }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<!-- Video Section -->
<div class="hi">
    <nav class="custom-nav">
        <img src="images/removed-background.png" class="logo" alt="Logo">
        <ul>
            <li><a href="index1.php">Home</a></li>
            <li><a href="about.php#aboutUs">About</a></li>
            <li><a href="contact.php#contactSection">Contact</a></li>
            <li><a href="book_test_drive.php#testDriveSection">Book Test Drive Now!</a></li>
            <li><a href="collection2.php#carCollection">Explore Our Premium Cars</a></li>
        </ul>
        <div class="nav-toggle d-lg-none">
            <i class="fas fa-bars"></i>
        </div>
    </nav>
    <div class="hero-content">
        <h1 class="car-title"><?php echo $car_name; ?></h1>
        <p class="car-tagline">Experience Pure Performance</p>
    </div>
    <video autoplay loop muted playsinline>
        <source src="images/m3.mp4" type="video/mp4"> 
    </video>
</div>

<!-- Car Details Section -->
<section class="car-showcase py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <div class="car-image-gallery">
                    <div class="main-image">
                        <img src="audi rs7.png" alt="<?php echo $car_name; ?>" class="img-fluid rounded shadow">
                    </div>
                    <div class="thumbnail-grid mt-3">
                        <img src="rs7int.jpg" alt="Interior" class="thumbnail active" onclick="changeMainImage(this.src)">
                        <img src="rs7int1.jpeg" alt="Interior Side" class="thumbnail" onclick="changeMainImage(this.src)">
                        <img src="rs7int2.jpg" alt="Interior Back" class="thumbnail" onclick="changeMainImage(this.src)">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="car-details">
                    <div class="price-tag mb-4">
                        <h2 class="price"><?php echo $car_price; ?></h2>
                        <p class="installment"><?php echo $installment; ?></p>
                    </div>
                    <p class="description"><?php echo $description; ?></p>
                    <div class="features-grid">
                        <?php foreach ($features as $feature): ?>
                            <div class="feature-card" data-feature="<?php echo strtolower($feature['title']); ?>">
                                <?php if ($feature['icon'] === 'engine-image'): ?>
                                    <img width="40" height="40" src="https://img.icons8.com/ultraviolet/40/engine.png" alt="engine" class="engine-icon"/>
                                <?php else: ?>
                                    <i class="<?php echo $feature['icon']; ?>"></i>
                                <?php endif; ?>
                                <h3><?php echo $feature['title']; ?></h3>
                                <p><?php echo $feature['detail']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="action-buttons mt-4">
                        <a href="buy_now.php?car=<?php echo urlencode($car_name); ?>&price=<?php echo urlencode($car_price); ?>&installment=<?php echo urlencode($installment); ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-shopping-cart me-2"></i>Buy Now
                        </a>
                        <a href="book_test_drive.php#testDriveSection" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-car me-2"></i>Book Test Drive
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 360 View Section -->


<style>
/* Hero Content */
.hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    z-index: 2;
}

.car-title {
    font-size: 4rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    margin-bottom: 20px;
}

.car-tagline {
    font-size: 1.5rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Car Showcase */
.car-showcase {
    background: white;
}

.car-image-gallery {
    position: relative;
}

.main-image {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.main-image img {
    width: 100%;
    transition: transform 0.3s ease;
}

.main-image:hover img {
    transform: scale(1.05);
}

.thumbnail-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-top: 20px;
}

.thumbnail {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.thumbnail:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.thumbnail.active {
    border: 3px solid #007bff;
}

/* Car Details */
.car-details {
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.price-tag {
    text-align: center;
    padding: 20px;
    background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
}

.price {
    font-size: 2.5rem;
    font-weight: 700;
    color: #007bff;
    margin: 0;
}

.installment {
    font-size: 1.1rem;
    color: #6c757d;
    margin: 10px 0 0 0;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin: 30px 0;
}

.feature-card {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    text-align: center;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.feature-card i {
    font-size: 2rem;
    color: #007bff;
    margin-bottom: 10px;
}

.feature-card h3 {
    font-size: 1.1rem;
    margin-bottom: 5px;
}

.feature-card p {
    font-size: 0.9rem;
    color: #6c757d;
    margin: 0;
}

.action-buttons {
    display: flex;
    gap: 15px;
}

.action-buttons .btn {
    flex: 1;
    padding: 15px 30px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.action-buttons .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

@media (max-width: 768px) {
    .car-title {
        font-size: 2.5rem;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}

/* Engine icon animation */
.feature-card[data-feature="engine"] i {
    animation: enginePulse 2s infinite;
    color: #ff6b00;
    text-shadow: 0 0 10px rgba(255, 107, 0, 0.5);
}

.feature-card[data-feature="engine"] .engine-icon {
    width: 40px;
    height: 40px;
    margin-bottom: 10px;
    animation: enginePulse 2s infinite;
    filter: drop-shadow(0 0 5px rgba(255, 107, 0, 0.5));
}

@keyframes enginePulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}
</style>

<script>
function changeMainImage(src) {
    const mainImage = document.querySelector('.main-image img');
    const thumbnails = document.querySelectorAll('.thumbnail');
    
    mainImage.src = src;
    thumbnails.forEach(thumb => {
        thumb.classList.remove('active');
        if(thumb.src === src) {
            thumb.classList.add('active');
        }
    });
}

// Add animation on scroll
document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('.car-details, .feature-card, .thumbnail');
    
    function checkScroll() {
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementTop < windowHeight - 50) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }
    
    window.addEventListener('scroll', checkScroll);
    checkScroll();
});
</script>


</body>
</html>
