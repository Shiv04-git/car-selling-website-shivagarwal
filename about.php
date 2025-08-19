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

<!-- About Section -->
<section id="aboutUs" class="about-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 buxton-font mb-4">ABOUT US</h1>
                <div class="about-content">
                    <p class="lead mb-4">Welcome to Luxury Car Dealership, where passion meets performance. We are dedicated to providing an unparalleled selection of the world's finest vehicles.</p>
                    
                    <div class="feature-item mb-4">
                        <i class="fas fa-star feature-icon mb-3"></i>
                        <h3 class="h4 mb-3">Our Mission</h3>
                        <p>To deliver an extraordinary experience to our clients, from the moment they step through our doors to the moment they drive away in their dream car.</p>
                    </div>

                    <div class="feature-item mb-4">
                        <i class="fas fa-award feature-icon mb-3"></i>
                        <h3 class="h4 mb-3">Our Expertise</h3>
                        <p>With years of expertise in the luxury car market, we pride ourselves on offering not just cars, but a lifestyle.</p>
                    </div>

                    <div class="feature-item">
                        <i class="fas fa-gem feature-icon mb-3"></i>
                        <h3 class="h4 mb-3">Our Values</h3>
                        <p>At Luxury Car Dealership, we believe in excellence, quality, and service. Join the elite community of luxury car enthusiasts.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-images">
                    <img src="images/BMW i5 M60 xDRIVE black front.png" alt="Luxury Car Showroom" class="img-fluid rounded shadow-lg mb-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="https://via.placeholder.com/400x300/007bff/ffffff?text=Car+Service" alt="Car Service" class="img-fluid rounded shadow">
                        </div>
                        <div class="col-6">
                            <img src="https://via.placeholder.com/400x300/0056b3/ffffff?text=Customer+Service" alt="Customer Service" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section py-5 bg-light fade-in">
    <div class="container">
        <h2 class="text-center mb-5">Our Expert Team</h2>
        <div class="row">
            <?php
            $team_members = [
                [
                    'name' => 'John Doe',
                    'position' => 'Sales Director',
                    'image' => 'https://via.placeholder.com/300x400/007bff/ffffff?text=Sales+Director'
                ],
                [
                    'name' => 'Jane Smith',
                    'position' => 'Customer Relations',
                    'image' => 'https://via.placeholder.com/300x400/0056b3/ffffff?text=Customer+Relations'
                ],
                [
                    'name' => 'Mike Johnson',
                    'position' => 'Technical Expert',
                    'image' => 'https://via.placeholder.com/300x400/004085/ffffff?text=Technical+Expert'
                ]
            ];

            foreach ($team_members as $member) {
                echo '<div class="col-md-4 mb-4">
                    <div class="card team-card">
                        <img src="' . $member['image'] . '" class="card-img-top" alt="' . $member['name'] . '">
                        <div class="card-body text-center">
                            <h4 class="card-title">' . $member['name'] . '</h4>
                            <p class="card-text">' . $member['position'] . '</p>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Add this CSS to your style.css file -->
<style>
.about-section {
    background-color: #f0f0f0;
}

.feature-icon {
    color: #007bff;
    font-size: 2.5rem;
}

.team-card {
    transition: transform 0.3s ease;
    height: 100%;
}

.team-card:hover {
    transform: translateY(-10px);
}

.about-images img {
    transition: transform 0.3s ease;
}

.about-images img:hover {
    transform: scale(1.05);
}

@media (max-width: 992px) {
    .about-section {
        text-align: center;
    }
    
    .feature-item {
        margin-bottom: 2rem;
    }
    
    .about-images {
        margin-top: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if URL has a hash
    if(window.location.hash === '#aboutUs') {
        // Wait for video to load
        setTimeout(function() {
            document.getElementById('aboutUs').scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }, 1000); // Wait 1 second for video to load
    }

    // Handle navigation click
    document.querySelector('nav ul li a[href="about.php"]').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('aboutUs').scrollIntoView({ 
            behavior: 'smooth',
            block: 'start'
        });
    });
});
</script>

<?php include 'footer.php'; ?>
