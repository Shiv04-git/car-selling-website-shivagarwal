<?php
$car_name = isset($_GET['car']) ? htmlspecialchars($_GET['car']) : 'Audi RS7';
$car_price = isset($_GET['price']) ? htmlspecialchars($_GET['price']) : '$299,999';
$installment = isset($_GET['installment']) ? htmlspecialchars($_GET['installment']) : 'Starting at $3,599/month for 36 months';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process form submission
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($_POST['phone']);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Thank you for your purchase! Our team will contact you shortly.');</script>";
    }
}
?>

<?php include 'header.php'; ?>

<!-- Hero Section -->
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
        <h1 class="purchase-title">Complete Your Purchase</h1>
        <p class="purchase-subtitle">You're just moments away from owning your dream car</p>
    </div>
    <video autoplay loop muted playsinline>
        <source src="images/m3.mp4" type="video/mp4">
    </video>
</div>

<!-- Purchase Process Section -->
<section class="purchase-process py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Progress Steps -->
                <div class="progress-steps mb-5">
                    <div class="step active" data-step="1">
                        <div class="step-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <span>Personal Details</span>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <span>Payment Method</span>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <span>Confirmation</span>
                    </div>
                </div>

                <!-- Car Summary Card -->
                <div class="car-summary-card mb-4">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <img src="audi rs7.png" alt="<?php echo $car_name; ?>" class="img-fluid rounded">
                        </div>
                        <div class="col-md-8">
                            <div class="car-info">
                                <h2 class="car-title"><?php echo $car_name; ?></h2>
                                <div class="price-badge">
                                    <span class="amount"><?php echo $car_price; ?></span>
                                    <span class="installment"><?php echo $installment; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Purchase Form -->
                <form id="purchaseForm" method="POST" class="purchase-form">
                    <!-- Step 1: Personal Details -->
                    <div class="form-step active" data-step="1">
                        <div class="form-section">
                            <h3 class="section-title">Personal Information</h3>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required pattern="[A-Za-z\s]{3,}" title="Please enter a valid name (minimum 3 characters, letters and spaces only)">
                                        <label for="name">Full Name</label>
                                        <div class="invalid-feedback">Please enter a valid name (minimum 3 characters, letters and spaces only)</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address">
                                        <label for="email">Email Address</label>
                                        <div class="invalid-feedback">Please enter a valid email address</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
                                        <label for="phone">Phone Number</label>
                                        <div class="invalid-feedback">Please enter a valid 10-digit phone number</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="address" name="address" placeholder="Address" required minlength="3" title="Please enter a complete address (minimum 3 characters)">
                                        <label for="address">Address</label>
                                        <div class="invalid-feedback">Please enter a complete address (minimum 3 characters)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Payment Method -->
                    <div class="form-step" data-step="2">
                        <div class="form-section">
                            <h3 class="section-title">Choose Payment Method</h3>
                            
                            <!-- Payment Tabs -->
                            <ul class="nav nav-tabs mb-4" id="paymentTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#fullPayment">Full Payment</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="paymentTabContent">
                                <!-- Full Payment Options -->
                                <div class="tab-pane fade show active" id="fullPayment">
                                    <div class="payment-methods">
                                        <!-- UPI Payment -->
                                        <div class="payment-method-item">
                                            <input type="radio" name="payment_method" id="upi" value="upi" required>
                                            <label for="upi" class="payment-label">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-mobile-alt payment-icon"></i>
                                                    <div>
                                                        <h5>UPI Payment <span class="badge bg-success">Instant</span></h5>
                                                        <div class="upi-apps-container">
                                                            <div class="upi-apps">
                                                                <div class="upi-app-item">
                                                                    <i class="fa-brands fa-google-pay upi-icon-fa"></i>
                                                                    <span>Google Pay</span>
                                                                </div>
                                                                
                                                                <div class="upi-app-item">
                                                                <img width="50" height="50" src="https://img.icons8.com/ios/50/paytm.png" alt="paytm"/>
                                                                    <span>Paytm</span>
                                                                </div>
                                                                <div class="upi-app-item">
                                                                <img width="50" height="50" src="https://img.icons8.com/ios-filled/50/bhim-upi.png" alt="bhim-upi"/>
                                                                    <span>BHIM</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="upi-input mt-3" style="display: none;">
                                                    <div class="input-group mb-3">
                                                        <input type="text" class="form-control" placeholder="Enter UPI ID (example@upi)">
                                                        <button class="btn btn-outline-primary" type="button" onclick="verifyUPI()">Verify</button>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Card Payment -->
                                        <div class="payment-method-item">
                                            <input type="radio" name="payment_method" id="card" value="card">
                                            <label for="card" class="payment-label">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-credit-card payment-icon"></i>
                                                    <div>
                                                        <h5>Credit/Debit Card <span class="badge bg-info">Secure</span></h5>
                                                        <div class="card-types">
                                                            <i class="fab fa-cc-visa" style="color: #1a1f71;"></i>
                                                            <i class="fab fa-cc-mastercard" style="color: #eb001b;"></i>
                                                            <i class="fab fa-cc-amex" style="color: #006fcf;"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-input mt-3" style="display: none;">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="cardNumber" placeholder="Card Number" 
                                                               maxlength="19" required pattern="[0-9\s]{13,19}" 
                                                               oninput="formatCardNumber(this)" 
                                                               title="Please enter a valid card number">
                                                        <label for="cardNumber">Card Number</label>
                                                        <div class="invalid-feedback">Please enter a valid card number</div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="form-floating mb-3">
                                                                <input type="text" class="form-control" id="expiry" placeholder="MM/YY" 
                                                                       maxlength="5" required pattern="(0[1-9]|1[0-2])\/([0-9]{2})" 
                                                                       oninput="formatExpiry(this)"
                                                                       title="Please enter a valid expiry date (MM/YY)">
                                                                <label for="expiry">Expiry Date</label>
                                                                <div class="invalid-feedback">Please enter a valid expiry date (MM/YY)</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-floating mb-3">
                                                                <input type="password" class="form-control" id="cvv" placeholder="CVV" 
                                                                       maxlength="4" required pattern="[0-9]{3,4}" 
                                                                       oninput="formatCVV(this)"
                                                                       title="Please enter a valid CVV">
                                                                <label for="cvv">CVV</label>
                                                                <div class="invalid-feedback">Please enter a valid CVV</div>
                                                                <div class="cvv-hint">
                                                                    <i class="fas fa-info-circle"></i>
                                                                    <span>3 or 4 digit security code</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>

                                        <!-- Net Banking -->
                                        <div class="payment-method-item">
                                            <input type="radio" name="payment_method" id="netbanking" value="netbanking">
                                            <label for="netbanking" class="payment-label">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-university payment-icon"></i>
                                                    <div>
                                                        <h5>Net Banking <span class="badge bg-primary">Trusted</span></h5>
                                                        <p>Pay using your preferred bank</p>
                                                    </div>
                                                </div>
                                                <div class="netbanking-input mt-3" style="display: none;">
                                                    <select class="form-select form-select-lg">
                                                        <option selected disabled>Select your bank</option>
                                                        <option value="sbi">State Bank of India</option>
                                                        <option value="hdfc">HDFC Bank</option>
                                                        <option value="icici">ICICI Bank</option>
                                                        <option value="axis">Axis Bank</option>
                                                        <option value="other">Other Banks</option>
                                                    </select>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Confirmation -->
                    <div class="form-step" data-step="3">
                        <div class="form-section text-center" id="confirmationSection" style="display: none;">
                            <i class="fas fa-check-circle confirmation-icon"></i>
                            <h3>Review Your Purchase</h3>
                            <div class="purchase-summary">
                                <!-- Will be filled via JavaScript -->
                            </div>
                            <div class="mt-4" id="downloadButtonContainer" style="display: none;">
                                <button type="button" class="btn btn-primary" id="downloadPdfBtn">
                                    <i class="fas fa-download"></i> Download Details as PDF
                                </button>
                            </div>
                        </div>
                        <div class="form-section text-center" id="initialConfirmationSection">
                            <h3>Complete Your Purchase</h3>
                            <p>Please fill out all the required information and click the submit button to review your purchase details.</p>
                        </div>
                    </div>

                    <!-- Form Navigation -->
                    <div class="form-navigation">
                        <button type="button" class="btn btn-outline-primary btn-prev" style="display: none;">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary btn-next">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="btn btn-success btn-submit" style="display: none;">
                            Complete Purchase <i class="fas fa-check"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
/* Progress Steps */
.progress-steps {
    display: flex;
    justify-content: space-between;
    margin-bottom: 3rem;
    position: relative;
}

.progress-steps::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 0;
    right: 0;
    height: 2px;
    background: #e9ecef;
    z-index: 1;
}

.step {
    position: relative;
    z-index: 2;
    text-align: center;
    width: 33.333%;
}

.step-icon {
    width: 50px;
    height: 50px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    transition: all 0.3s ease;
}

.step.active .step-icon {
    background: #007bff;
    border-color: #007bff;
    color: white;
}

.step span {
    font-size: 0.9rem;
    color: #6c757d;
}

.step.active span {
    color: #007bff;
    font-weight: 600;
}

/* Car Summary Card */
.car-summary-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.car-info {
    padding: 20px;
}

.car-title {
    font-size: 2rem;
    margin-bottom: 1rem;
}

.price-badge {
    background: linear-gradient(45deg, #007bff, #00bfff);
    color: white;
    padding: 15px;
    border-radius: 10px;
    display: inline-block;
}

.price-badge .amount {
    font-size: 1.5rem;
    font-weight: 700;
    display: block;
}

.price-badge .installment {
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Form Styling */
.form-section {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.section-title {
    margin-bottom: 2rem;
    color: #333;
    font-weight: 600;
}

.form-floating > .form-control {
    height: calc(3.5rem + 2px);
    padding: 1rem 0.75rem;
}

.form-floating > label {
    padding: 1rem 0.75rem;
}

.payment-options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 2rem;
}

.payment-option {
    position: relative;
}

.payment-option input[type="radio"] {
    display: none;
}

.payment-option label {
    display: block;
    padding: 20px;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option input[type="radio"]:checked + label {
    border-color: #007bff;
    box-shadow: 0 5px 15px rgba(0,123,255,0.2);
}

.option-icon {
    font-size: 2rem;
    color: #007bff;
    margin-bottom: 1rem;
}

.option-details h4 {
    margin-bottom: 0.5rem;
}

.option-details .price {
    display: block;
    margin-top: 1rem;
    font-size: 1.2rem;
    color: #007bff;
    font-weight: 600;
}

/* Form Navigation */
.form-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
}

.btn {
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Confirmation Step */
.confirmation-icon {
    font-size: 5rem;
    color: #28a745;
    margin-bottom: 2rem;
}

.purchase-summary {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 2rem;
}

/* Payment Methods Styling */
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.payment-method-item {
    position: relative;
}

.payment-method-item input[type="radio"] {
    display: none;
}

.payment-label {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: block;
}

.payment-label:hover {
    border-color: #007bff;
}

.payment-method-item input[type="radio"]:checked + .payment-label {
    border-color: #007bff;
    background-color: #f8f9ff;
}

.payment-icon {
    font-size: 2rem;
    color: #007bff;
    margin-right: 1rem;
}

.upi-icon {
    height: 30px;
    margin-right: 10px;
}

.card-types {
    margin: 15px 0;
}

.card-types i {
    font-size: 2.5rem;
    margin-right: 15px;
    transition: transform 0.3s ease;
}

.card-types i:hover {
    transform: scale(1.1);
}

/* Specific brand colors with hover effects */
.fa-cc-visa {
    color: #1a1f71 !important;
}

.fa-cc-mastercard {
    color: #eb001b !important;
}

.fa-cc-amex {
    color: #006fcf !important;
}

/* Hover effects */
.fa-cc-visa:hover {
    color: #2a2f81 !important;
}

.fa-cc-mastercard:hover {
    color: #fb102b !important;
}

.fa-cc-amex:hover {
    color: #107fdf !important;
}

/* UPI Payment Styling */
.upi-apps-container {
    margin-top: 15px;
}

.upi-apps {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-top: 10px;
}

.upi-app-item {
    text-align: center;
    transition: transform 0.3s ease;
    background: #fff;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.upi-app-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.upi-icon {
    width: 60px;
    height: 60px;
    object-fit: contain;
    margin-bottom: 8px;
    border-radius: 12px;
    padding: 8px;
}

.upi-app-item span {
    display: block;
    font-size: 0.85rem;
    color: #495057;
    font-weight: 500;
}

.qr-code-image {
    width: 150px;
    height: 150px;
    margin: 0 auto;
    border: 1px solid #dee2e6;
    padding: 10px;
    border-radius: 10px;
}

@media (max-width: 768px) {
    .upi-apps {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .upi-icon {
        width: 50px;
        height: 50px;
    }
}
.hi{
    background-color: black;
}
/* UPI Icon Styling */
.upi-icon-fa {
    font-size: 2.5rem;
    color: #1a73e8;
    margin-bottom: 8px;
}

.upi-app-item {
    text-align: center;
    transition: transform 0.3s ease;
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100px;
}

.upi-app-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    background: #f8f9ff;
}

.upi-app-item span {
    display: block;
    font-size: 0.85rem;
    color: #495057;
    font-weight: 500;
    margin-top: 5px;
}

/* Hero Section Styles */
.hi {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
}

.hi video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
}

.hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    z-index: 2;
    width: 100%;
    padding: 0 20px;
    animation: fadeInUp 1s ease-out;
}

.purchase-title {
    font-size: 3.5rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    margin-bottom: 20px;
    background: linear-gradient(45deg, #ffffff, #f8f9fa);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.purchase-subtitle {
    font-size: 1.5rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    color: #ffffff;
    font-weight: 300;
    max-width: 600px;
    margin: 0 auto;
    opacity: 0.9;
}

/* Overlay for better text readability */
.hi::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    z-index: 1;
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translate(-50%, 20px);
    }
    to {
        opacity: 1;
        transform: translate(-50%, -50%);
    }
}

/* Responsive Styles */
@media (max-width: 768px) {
    .purchase-title {
        font-size: 2.5rem;
    }
    
    .purchase-subtitle {
        font-size: 1.2rem;
    }
}

@media (max-width: 480px) {
    .purchase-title {
        font-size: 2rem;
    }
    
    .purchase-subtitle {
        font-size: 1rem;
    }
}

/* Enhanced Card Input Styling */
.card-input {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.form-floating > .form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-size: 1.1rem;
    letter-spacing: 1px;
}

.form-floating > .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    transform: translateY(-2px);
}

.form-floating > .form-control.is-invalid {
    border-color: #dc3545;
    background-image: none;
}

.form-floating > .form-control.is-valid {
    border-color: #198754;
    background-image: none;
}

.form-floating > label {
    color: #6c757d;
    font-weight: 500;
}

.invalid-feedback {
    font-size: 0.85rem;
    margin-top: 0.25rem;
}

/* CVV Hint Styling */
.cvv-hint {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 5px;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.cvv-hint:hover {
    opacity: 1;
}

/* Input Animation */
@keyframes inputFocus {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}

.form-control:focus {
    animation: inputFocus 0.3s ease;
}

/* Card Type Indicator */
.card-type-indicator {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.5rem;
    opacity: 0.5;
    transition: all 0.3s ease;
}

.card-type-indicator.active {
    opacity: 1;
    transform: translateY(-50%) scale(1.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('purchaseForm');
    const steps = document.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.step');
    const nextBtn = document.querySelector('.btn-next');
    const prevBtn = document.querySelector('.btn-prev');
    const submitBtn = document.querySelector('.btn-submit');
    const downloadPdfBtn = document.getElementById('downloadPdfBtn');
    const downloadButtonContainer = document.getElementById('downloadButtonContainer');
    const confirmationSection = document.getElementById('confirmationSection');
    const initialConfirmationSection = document.getElementById('initialConfirmationSection');
    let currentStep = 0;
    let formSubmitted = false;

    // Add real-time validation for form fields
    const formInputs = form.querySelectorAll('input[required]');
    formInputs.forEach(input => {
        input.addEventListener('input', function() {
            validateField(this);
        });
        
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });

    function validateField(field) {
        if (field.validity.valid) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            return true;
        } else {
            field.classList.remove('is-valid');
            field.classList.add('is-invalid');
            return false;
        }
    }

    function showStep(step) {
        steps.forEach(s => s.classList.remove('active'));
        progressSteps.forEach(s => s.classList.remove('active'));
        
        steps[step].classList.add('active');
        progressSteps[step].classList.add('active');
        
        // Show/hide navigation buttons
        prevBtn.style.display = step === 0 ? 'none' : 'block';
        nextBtn.style.display = step === steps.length - 1 ? 'none' : 'block';
        submitBtn.style.display = step === steps.length - 1 ? 'block' : 'none';
        
        // Handle confirmation section visibility
        if (step === steps.length - 1) {
            if (formSubmitted) {
                confirmationSection.style.display = 'block';
                initialConfirmationSection.style.display = 'none';
                
                // Only show download button if form has been submitted
                if (formSubmitted) {
                    downloadButtonContainer.style.display = 'block';
                } else {
                    downloadButtonContainer.style.display = 'none';
                }
            } else {
                confirmationSection.style.display = 'none';
                initialConfirmationSection.style.display = 'block';
                downloadButtonContainer.style.display = 'none';
            }
        }
    }

    nextBtn.addEventListener('click', function() {
        if (validateStep(currentStep)) {
            currentStep++;
            showStep(currentStep);
            if (currentStep === steps.length - 1) {
                // Don't update purchase summary yet, wait for form submission
                if (formSubmitted) {
                    updatePurchaseSummary();
                }
            }
        }
    });

    prevBtn.addEventListener('click', function() {
        currentStep--;
        showStep(currentStep);
    });

    // Add form submission handler
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate the current step
        if (validateStep(currentStep)) {
            // Mark form as submitted
            formSubmitted = true;
            
            // Update the purchase summary
            updatePurchaseSummary();
            
            // Show the confirmation section
            confirmationSection.style.display = 'block';
            initialConfirmationSection.style.display = 'none';
            
            // Show success message
            const summary = document.querySelector('.purchase-summary');
            summary.innerHTML += `
                <div class="alert alert-success mt-3">
                    <i class="fas fa-check-circle"></i> Your purchase has been successfully processed!
                </div>
            `;
            
            // Show the download button
            downloadButtonContainer.style.display = 'block';
            
            // Disable the submit button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-check"></i> Purchase Completed';
            
            // You can add AJAX call here to send data to server
            // For now, we'll just simulate success
            setTimeout(function() {
                // This is where you would typically redirect or show a success page
                // For now, we'll just keep the user on this page with the download option
            }, 1000);
        }
    });

    function validateStep(step) {
        const currentStepEl = steps[step];
        const inputs = currentStepEl.querySelectorAll('input[required]');
        let valid = true;
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                valid = false;
            }
        });
        
        return valid;
    }

    function updatePurchaseSummary() {
        const summary = document.querySelector('.purchase-summary');
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;
        
        // Get selected payment method
        let paymentMethod = 'Not selected';
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (selectedPaymentMethod) {
            paymentMethod = selectedPaymentMethod.nextElementSibling.querySelector('h5').textContent.trim();
        }
        
        summary.innerHTML = `
            <div class="purchase-details">
                <h4 class="mb-4">Purchase Details</h4>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> ${name}</p>
                        <p><strong>Email:</strong> ${email}</p>
                        <p><strong>Phone:</strong> ${phone}</p>
                        <p><strong>Address:</strong> ${address}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Car:</strong> ${<?php echo json_encode($car_name); ?>}</p>
                        <p><strong>Price:</strong> ${<?php echo json_encode($car_price); ?>}</p>
                        <p><strong>Payment Method:</strong> ${paymentMethod}</p>
                    </div>
                </div>
                <div class="purchase-date mt-3">
                    <p><strong>Purchase Date:</strong> ${new Date().toLocaleDateString()}</p>
                </div>
            </div>
        `;
    }

    // Add animation for step transitions
    steps.forEach(step => {
        step.addEventListener('transitionend', function() {
            if (this.classList.contains('active')) {
                this.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Show/hide payment input fields based on selection
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Hide all input sections first
            document.querySelectorAll('.upi-input, .card-input, .netbanking-input').forEach(el => {
                el.style.display = 'none';
            });
            
            // Show selected input section
            if (this.checked) {
                const inputSection = this.nextElementSibling.querySelector(`.${this.value}-input`);
                if (inputSection) {
                    inputSection.style.display = 'block';
                }
            }
        });
    });

    // UPI Verification placeholder function
    function verifyUPI() {
        const upiInput = document.querySelector('.upi-input input');
        const upiPattern = /^[\w\.\-_]{3,}@[a-zA-Z]{3,}$/;
        
        if (upiPattern.test(upiInput.value)) {
            alert('Valid UPI ID! Proceeding with verification...');
            // Add your UPI verification logic here
        } else {
            alert('Please enter a valid UPI ID (e.g., username@upi)');
        }
    }
    
    // Download PDF functionality
    downloadPdfBtn.addEventListener('click', function() {
        // Create a new window for the PDF
        const printWindow = window.open('', '_blank');
        
        // Get the purchase details
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;
        const carName = <?php echo json_encode($car_name); ?>;
        const carPrice = <?php echo json_encode($car_price); ?>;
        
        // Get selected payment method
        let paymentMethod = 'Not selected';
        const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (selectedPaymentMethod) {
            paymentMethod = selectedPaymentMethod.nextElementSibling.querySelector('h5').textContent.trim();
        }
        
        // Create the PDF content with watermark
        const pdfContent = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Purchase Details - ${carName}</title>
                <style>
                    body {
                        font-family: 'Arial', sans-serif;
                        line-height: 1.6;
                        color: #333;
                        margin: 0;
                        padding: 20px;
                        position: relative;
                    }
                    .watermark {
                        position: fixed;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%) rotate(-45deg);
                        font-size: 100px;
                        opacity: 0.1;
                        z-index: 0;
                        white-space: nowrap;
                        color: #000;
                        font-weight: bold;
                    }
                    .content {
                        position: relative;
                        z-index: 1;
                    }
                    .header {
                        text-align: center;
                        margin-bottom: 30px;
                        border-bottom: 2px solid #007bff;
                        padding-bottom: 10px;
                    }
                    .logo {
                        max-width: 200px;
                        margin-bottom: 10px;
                    }
                    .details {
                        display: flex;
                        flex-wrap: wrap;
                    }
                    .details-section {
                        flex: 1;
                        min-width: 300px;
                        margin-bottom: 20px;
                    }
                    .footer {
                        margin-top: 30px;
                        text-align: center;
                        font-size: 12px;
                        color: #666;
                        border-top: 1px solid #ddd;
                        padding-top: 10px;
                    }
                    @media print {
                        body {
                            padding: 0;
                        }
                        .no-print {
                            display: none;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="watermark">JSK MOTORS</div>
                <div class="content">
                    <div class="header">
                        <img src="images/removed-background.png" alt="Premium Cars Logo" class="logo">
                        <h1>Purchase Confirmation</h1>
                        <p>Thank you for your purchase!</p>
                    </div>
                    
                    <div class="details">
                        <div class="details-section">
                            <h2>Personal Information</h2>
                            <p><strong>Name:</strong> ${name}</p>
                            <p><strong>Email:</strong> ${email}</p>
                            <p><strong>Phone:</strong> ${phone}</p>
                            <p><strong>Address:</strong> ${address}</p>
                        </div>
                        <div class="details-section">
                            <h2>Vehicle Information</h2>
                            <p><strong>Car Model:</strong> ${carName}</p>
                            <p><strong>Price:</strong> ${carPrice}</p>
                            <p><strong>Payment Method:</strong> ${paymentMethod}</p>
                        </div>
                    </div>
                    <div class="footer">
                        <p>Thank you for choosing JSK MOTORS</p>
                        <p>This is a computer-generated document.</p>
                    </div>
                </div>
                
                <div class="no-print" style="text-align: center; margin-top: 20px;">
                    <button onclick="window.print()">Print PDF</button>
                </div>
            </body>
            </html>
        `;
        
        // Write the content to the new window
        printWindow.document.write(pdfContent);
        printWindow.document.close();
        
        // Wait for content to load then print
        printWindow.onload = function() {
            printWindow.print();
        };
    });

    // Add these functions to your existing JavaScript
    function formatCardNumber(input) {
        // Remove any non-digit characters
        let value = input.value.replace(/\D/g, '');
        
        // Format with spaces every 4 digits
        let formattedValue = '';
        for(let i = 0; i < value.length; i++) {
            if(i > 0 && i % 4 === 0) {
                formattedValue += ' ';
            }
            formattedValue += value[i];
        }
        
        // Update input value
        input.value = formattedValue;
        
        // Validate card number
        validateCardNumber(input);
        
        // Show card type indicator
        updateCardTypeIndicator(value);
    }

    function formatExpiry(input) {
        // Remove any non-digit characters
        let value = input.value.replace(/\D/g, '');
        
        // Format as MM/YY
        if (value.length >= 2) {
            value = value.slice(0,2) + '/' + value.slice(2);
        }
        
        // Update input value
        input.value = value;
        
        // Validate expiry date
        validateExpiryDate(input);
    }

    function formatCVV(input) {
        // Remove any non-digit characters
        input.value = input.value.replace(/\D/g, '');
        
        // Validate CVV
        validateCVV(input);
    }

    function validateCardNumber(input) {
        const value = input.value.replace(/\s/g, '');
        const isValid = value.length >= 13 && value.length <= 19;
        
        input.classList.toggle('is-invalid', !isValid);
        input.classList.toggle('is-valid', isValid);
    }

    function validateExpiryDate(input) {
        const value = input.value;
        const [month, year] = value.split('/');
        
        if (!month || !year) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            return;
        }
        
        const currentDate = new Date();
        const currentYear = currentDate.getFullYear() % 100;
        const currentMonth = currentDate.getMonth() + 1;
        
        const isValid = 
            month >= 1 && month <= 12 &&
            (parseInt(year) > currentYear || 
             (parseInt(year) === currentYear && parseInt(month) >= currentMonth));
        
        input.classList.toggle('is-invalid', !isValid);
        input.classList.toggle('is-valid', isValid);
    }

    function validateCVV(input) {
        const value = input.value;
        const isValid = value.length >= 3 && value.length <= 4;
        
        input.classList.toggle('is-invalid', !isValid);
        input.classList.toggle('is-valid', isValid);
    }

    function updateCardTypeIndicator(cardNumber) {
        const indicators = {
            visa: document.querySelector('.fa-cc-visa'),
            mastercard: document.querySelector('.fa-cc-mastercard'),
            amex: document.querySelector('.fa-cc-amex'),
            discover: document.querySelector('.fa-cc-discover'),
            jcb: document.querySelector('.fa-cc-jcb'),
            diners: document.querySelector('.fa-cc-diners-club'),
            rupay: document.querySelector('.fa-cc-rupay')
        };
        
        // Reset all indicators
        Object.values(indicators).forEach(indicator => {
            if (indicator) {
                indicator.classList.remove('active');
                indicator.style.opacity = '0.5';
            }
        });
        
        // Set active indicator based on card number
        if (cardNumber.startsWith('4')) {
            indicators.visa?.classList.add('active');
        } else if (cardNumber.startsWith('5')) {
            indicators.mastercard?.classList.add('active');
        } else if (cardNumber.startsWith('3')) {
            indicators.amex?.classList.add('active');
        } else if (cardNumber.startsWith('6')) {
            indicators.discover?.classList.add('active');
        } else if (cardNumber.startsWith('35')) {
            indicators.jcb?.classList.add('active');
        } else if (cardNumber.startsWith('36') || cardNumber.startsWith('38') || cardNumber.startsWith('39')) {
            indicators.diners?.classList.add('active');
        } else if (cardNumber.startsWith('60') || cardNumber.startsWith('65') || cardNumber.startsWith('81') || cardNumber.startsWith('82') || cardNumber.startsWith('508')) {
            indicators.rupay?.classList.add('active');
        }
    }
});
</script>

<?php include 'footer.php'; ?>

<!-- Save these images with these exact names -->


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 