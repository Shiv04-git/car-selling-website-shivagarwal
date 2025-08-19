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

<!-- Brand Showcase Section -->
<section id="brandShowcase" class="brand-section py-5">
    <div class="container">
        <h2 class="text-center mb-5 display-4">Our Premium Brands</h2>
        <div class="brand-logos-container">
            <div class="brand-logo">
                <img src="po.png" alt="Porsche" class="brand-img">
                <div class="brand-overlay">
                    <span>Porsche</span>
                </div>
            </div>
            <div class="brand-logo">
                <img src="BMW_India-Logo.wine.png" alt="BMW" class="brand-img">
                <div class="brand-overlay">
                    <span>BMW</span>
                </div>
                    </div>
            <div class="brand-logo">
                <img src="audi png.png" alt="Audi" class="brand-img">
                <div class="brand-overlay">
                    <span>Audi</span>
                </div>
            </div>
            <div class="brand-logo">
                <img src="images/vo.png" alt="Volvo" class="brand-img">
                <div class="brand-overlay">
                    <span>Volvo</span>
                </div>
                    </div>
            <div class="brand-logo">
                <img src="images/mer.png" alt="Mercedes" class="brand-img">
                <div class="brand-overlay">
                    <span>Mercedes</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Car Collection Section -->
<section id="carCollection" class="collection-section py-5">
    <div class="container">
        <h2 class="text-center mb-5 display-4">Our Exclusive Collection</h2>
        
        <!-- Filters -->
        <div class="filters mb-5">
            <div class="row justify-content-center">
                <div class="col-md-3 mb-3">
                    <select class="form-select" id="brandFilter">
                        <option value="">All Brands</option>
                        <option value="Volvo">Volvo</option>
                        <option value="Lamborghini">Lamborghini</option>
                        <option value="Audi">Audi</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select" id="fuelFilter">
                        <option value="">All Fuel Types</option>
                        <option value="Petrol">Petrol</option>
                        <option value="Diesel">Diesel</option>
                    </select>
                    </div>
                </div>
            </div>

        <!-- Car Grid -->
        <div class="row" id="carGrid">
            <?php
            $cars = [
                [
                    'image' => 'images/volvo xc90_processed.png',
                    'name' => 'Volvo XC60',
                    'engine' => '1969cc, Turbocharged, In-Line 4-Cyl, DOHC',
                    'year' => '2019',
                    'fuel' => 'Diesel',
                    'link' => 'RS7.php'
                ],
                [
                    'image' => 'images/2016-bmw-x1.png',
                    'name' => 'Lamborghini Urus',
                    'engine' => '3996cc, Twin-Turbocharged, V8, DOHC',
                    'year' => '2022',
                    'fuel' => 'Petrol',
                    'link' => 'RS7.php'
                ],
                [
                    'image' => 'images/audi rs7.png',
                    'name' => 'Audi RS7',
                    'engine' => '3996cc, Turbocharged, V8, DOHC',
                    'year' => '2020',
                    'fuel' => 'Petrol',
                    'link' => 'RS7.php'
                ]
            ];

            foreach ($cars as $car) {
                echo '<div class="col-lg-4 col-md-6 mb-4">
                    <div class="car-card">
                        <div class="car-image">
                            <img src="'.$car['image'].'" alt="'.$car['name'].'" class="img-fluid">
                            <div class="car-overlay">
                                <a href="'.$car['link'].'" class="btn btn-primary">View Details</a>
                    </div>
                </div>
                        <div class="car-details">
                            <h3>'.$car['name'].'</h3>
                            <p class="engine-specs">'.$car['engine'].'</p>
                            <div class="car-meta">
                                <span class="year">'.$car['year'].'</span>
                                <span class="fuel-type">'.$car['fuel'].'</span>
                            </div>
                            <a href="book_test_drive.php#testDriveSection" class="btn btn-outline-primary w-100 mt-3">Book Test Drive</a>
            </div>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>

<style>
/* Brand Section Styles */
.brand-section {
    background: linear-gradient(to right, #f8f9fa, #e9ecef);
}

.brand-logos-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
}

.brand-logo {
    position: relative;
    width: 180px;
    height: 180px;
    overflow: hidden;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.brand-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 20px;
    transition: all 0.3s ease;
}

.brand-overlay {
    position: absolute;
    bottom: -50px;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 10px;
    text-align: center;
    transition: all 0.3s ease;
}

.brand-logo:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.brand-logo:hover .brand-overlay {
    bottom: 0;
}

/* Car Card Styles */
.car-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.car-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.car-image {
    position: relative;
    overflow: hidden;
}

.car-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: all 0.3s ease;
}

.car-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
}

.car-card:hover .car-overlay {
    opacity: 1;
}

.car-details {
    padding: 20px;
}

.car-details h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #333;
}

.engine-specs {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 15px;
}

.car-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.year, .fuel-type {
    background: #f8f9fa;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    color: #555;
}

/* Filter Styles */
.filters .form-select {
    border: 2px solid #eee;
    border-radius: 8px;
    padding: 12px;
    transition: all 0.3s ease;
}

.filters .form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const brandFilter = document.getElementById('brandFilter');
    const fuelFilter = document.getElementById('fuelFilter');
    
    function filterCars() {
        const brand = brandFilter.value.toLowerCase();
        const fuel = fuelFilter.value.toLowerCase();
        const cars = document.querySelectorAll('.car-card');
        
        cars.forEach(car => {
            const carName = car.querySelector('h3').textContent.toLowerCase();
            const carFuel = car.querySelector('.fuel-type').textContent.toLowerCase();
            
            const brandMatch = brand === '' || carName.includes(brand);
            const fuelMatch = fuel === '' || carFuel === fuel;
            
            car.closest('.col-lg-4').style.display = 
                brandMatch && fuelMatch ? 'block' : 'none';
        });
    }
    
    brandFilter.addEventListener('change', filterCars);
    fuelFilter.addEventListener('change', filterCars);
    
    // Animation on scroll
    function revealOnScroll() {
        const cards = document.querySelectorAll('.car-card');
        cards.forEach(card => {
            const cardTop = card.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (cardTop < windowHeight - 50) {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }
        });
    }
    
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();
});
</script>

<div class="scroll-indicator">
    <i class="fas fa-arrow-down"></i>
</div>

    <?php include 'footer.php'; ?>
