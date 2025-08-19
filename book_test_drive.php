<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $model = htmlspecialchars(trim($_POST["model"]));
    $wishes = htmlspecialchars(trim($_POST["wishes"]));
    $date = htmlspecialchars(trim($_POST["date"]));
    $time = htmlspecialchars(trim($_POST["time"]));
    $salutation = htmlspecialchars(trim($_POST["salutation"]));
    $fname = htmlspecialchars(trim($_POST["fname"]));
    $lname = htmlspecialchars(trim($_POST["lname"]));
    $address = htmlspecialchars(trim($_POST["address"]));
    $pcode = htmlspecialchars(trim($_POST["pcode"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $birthday = htmlspecialchars(trim($_POST["birthday"]));
    $contact = htmlspecialchars(trim($_POST["contact"]));

    // Improved email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $success = false;
        $message = "Invalid email format";
    } else {
        $success = true;
        $message = "Test Drive Request Submitted Successfully!";
        
        // Generate a unique reference number
        $reference = "JSK-" . date("Ymd") . "-" . substr(md5(uniqid()), 0, 6);
        
        // Store data in session for receipt generation
        session_start();
        $_SESSION['test_drive_data'] = [
            'reference' => $reference,
            'model' => $model,
            'date' => $date,
            'time' => $time,
            'wishes' => $wishes,
            'salutation' => $salutation,
            'fname' => $fname,
            'lname' => $lname,
            'address' => $address,
            'pcode' => $pcode,
            'email' => $email,
            'phone' => $phone,
            'birthday' => $birthday,
            'contact' => $contact,
            'submission_date' => date("Y-m-d H:i:s")
        ];
    }
}
?>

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

<!-- Test Drive Form Section -->
<section id="testDriveSection" class="test-drive-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-wrapper">
                    <h2 class="text-center mb-5">Request a Test Drive</h2>
                    <form action="" method="post" id="testDriveForm">
                        <!-- Vehicle Details -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title mb-4">Vehicle Details</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="model" class="form-label">Model*</label>
                                        <select id="model" name="model" class="form-select" required>
                <option value="" disabled selected>Choose Model</option>
                <option value="911">911</option>
                <option value="lambo huracan">Lambo Huracan</option>
                <option value="Cayenne">Cayenne</option>
            </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date" class="form-label">Preferred Date*</label>
                                        <input type="date" class="form-control" id="date" name="date" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="time" class="form-label">Preferred Time*</label>
                                        <input type="time" class="form-control" id="time" name="time" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="wishes" class="form-label">Special Requests</label>
                                        <textarea id="wishes" name="wishes" class="form-control" rows="3" placeholder="Any special requirements or preferences?"></textarea>
                                    </div>
                                </div>
                            </div>
            </div>

                        <!-- Personal Details -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title mb-4">Personal Details</h3>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="salutation" class="form-label">Salutation*</label>
                                        <select id="salutation" name="salutation" class="form-select" required>
                                            <option value="" disabled selected>Select</option>
                <option value="Mr.">Mr.</option>
                <option value="Ms.">Ms.</option>
                <option value="Mrs.">Mrs.</option>
            </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="fname" class="form-label">First Name*</label>
                                        <input type="text" class="form-control" id="fname" name="fname" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="lname" class="form-label">Last Name*</label>
                                        <input type="text" class="form-control" id="lname" name="lname" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="address" class="form-label">Address*</label>
                                        <input type="text" class="form-control" id="address" name="address" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="pcode" class="form-label">Postal Code*</label>
                                        <input type="text" class="form-control" id="pcode" name="pcode" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email*</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone*</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="birthday" class="form-label">Birthday</label>
                                        <input type="date" class="form-control" id="birthday" name="birthday">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="contact" class="form-label">Preferred Contact*</label>
                                        <select id="contact" name="contact" class="form-select" required>
                                            <option value="" disabled selected>Select Contact Method</option>
                <option value="phone">Phone</option>
                <option value="email">Email</option>
            </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg px-5">Submit Request</button>
                        </div>
        </form>
    </div>

                <!-- Success Response Card -->
                <div class="response-card success-card" id="successCard">
                    <div class="response-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Test Drive Request Submitted!</h3>
                    <p>Thank you for your interest in our luxury vehicles. We have received your test drive request and will contact you shortly to confirm your appointment.</p>
                    <div class="response-details">
                        <p><strong>Reference Number:</strong> <span id="responseReference"></span></p>
                        <p><strong>Selected Model:</strong> <span id="responseModel"></span></p>
                        <p><strong>Preferred Date:</strong> <span id="responseDate"></span></p>
                        <p><strong>Preferred Time:</strong> <span id="responseTime"></span></p>
                    </div>
                    <div class="response-actions">
                        <button class="btn btn-outline-primary" id="closeResponse">Close</button>
                        <button class="btn btn-primary" id="downloadReceipt">
                            <i class="fas fa-download"></i> Download Receipt
                        </button>
                        <button class="btn btn-primary" id="exploreCars">Explore More Cars</button>
                    </div>
                </div>
                
                <!-- Error Response Card -->
                <div class="response-card error-card" id="errorCard">
                    <div class="response-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3>Oops! Something went wrong</h3>
                    <p>We couldn't process your test drive request. Please check your information and try again.</p>
                    <div class="response-actions">
                        <button class="btn btn-outline-danger" id="closeError">Close</button>
                        <button class="btn btn-danger" id="tryAgain">Try Again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Receipt Template (Hidden) -->
<div id="receiptTemplate" style="display: none;">
    <div class="receipt-container">
        <div class="receipt-header">
            <div class="receipt-logo">
                <img src="images/removed-background.png" alt="JSK Motors Logo">
            </div>
            <div class="receipt-title">
                <h1>JSK Motors</h1>
                <p>Test Drive Request Confirmation</p>
            </div>
        </div>
        <div class="receipt-watermark">
            <img src="images/removed-background.png" alt="JSK Motors Watermark">
        </div>
        <div class="receipt-body">
            <div class="receipt-section">
                <h2>Reference Information</h2>
                <div class="receipt-row">
                    <div class="receipt-label">Reference Number:</div>
                    <div class="receipt-value" id="receiptReference"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Submission Date:</div>
                    <div class="receipt-value" id="receiptSubmissionDate"></div>
                </div>
            </div>
            
            <div class="receipt-section">
                <h2>Vehicle Details</h2>
                <div class="receipt-row">
                    <div class="receipt-label">Selected Model:</div>
                    <div class="receipt-value" id="receiptModel"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Preferred Date:</div>
                    <div class="receipt-value" id="receiptDate"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Preferred Time:</div>
                    <div class="receipt-value" id="receiptTime"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Special Requests:</div>
                    <div class="receipt-value" id="receiptWishes"></div>
                </div>
            </div>
            
            <div class="receipt-section">
                <h2>Personal Information</h2>
                <div class="receipt-row">
                    <div class="receipt-label">Name:</div>
                    <div class="receipt-value" id="receiptName"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Address:</div>
                    <div class="receipt-value" id="receiptAddress"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Postal Code:</div>
                    <div class="receipt-value" id="receiptPcode"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Email:</div>
                    <div class="receipt-value" id="receiptEmail"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Phone:</div>
                    <div class="receipt-value" id="receiptPhone"></div>
                </div>
                <div class="receipt-row">
                    <div class="receipt-label">Preferred Contact:</div>
                    <div class="receipt-value" id="receiptContact"></div>
                </div>
            </div>
            
            <div class="receipt-section">
                <h2>Important Information</h2>
                <p>Thank you for choosing JSK Motors for your test drive experience. Our team will contact you shortly to confirm your appointment.</p>
                <p>Please bring a valid driver's license and proof of insurance to your test drive appointment.</p>
                <p>If you need to reschedule or cancel your test drive, please contact us at least 24 hours in advance.</p>
            </div>
            
            <div class="receipt-footer">
                <p>JSK Motors - Luxury Automotive Excellence</p>
                <p>Sindhu Bhawan, PRL Colony<br>Bodakdev, Ahmedabad, 380059</p>
                <p>Phone: +91 92652 51870 | Email: jskmotors@gmail.com</p>
                <p>www.jskmotors.com</p>
            </div>
        </div>
    </div>
</div>

<!-- Add this CSS -->
<style>
.test-drive-section {
    background-color: #f8f9fa;
    padding-top: 80px;
    position: relative;
}

.form-wrapper {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.form-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, #007bff, #00bfff);
}

.card {
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-radius: 10px;
    transition: all 0.3s ease;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-title {
    color: #333;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
}

.card-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #007bff, #00bfff);
    border-radius: 3px;
}

.form-label {
    font-weight: 500;
    color: #555;
    margin-bottom: 8px;
}

.form-control, .form-select {
    padding: 12px 15px;
    border: 2px solid #eee;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-size: 15px;
}

.form-control:focus, .form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.1);
}

.form-control::placeholder {
    color: #aaa;
}

.btn-primary {
    background: linear-gradient(45deg, #007bff, #00bfff);
    border: none;
    padding: 15px 40px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, #0056b3, #0098cc);
    z-index: -1;
    transition: all 0.3s ease;
    opacity: 0;
}

.btn-primary:hover::before {
    opacity: 1;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,123,255,0.2);
}

.btn-outline-primary {
    border: 2px solid #007bff;
    color: #007bff;
    background: transparent;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background: #007bff;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.2);
}

.btn-outline-danger {
    border: 2px solid #dc3545;
    color: #dc3545;
    background: transparent;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-danger:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220,53,69,0.2);
}

.btn-danger {
    background: linear-gradient(45deg, #dc3545, #ff4d5a);
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220,53,69,0.2);
}

/* Response Card Styles */
.response-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    padding: 30px;
    margin-top: 30px;
    text-align: center;
    display: none;
    animation: fadeIn 0.5s ease;
    position: relative;
    overflow: hidden;
}

.success-card {
    border-left: 5px solid #28a745;
}

.error-card {
    border-left: 5px solid #dc3545;
}

.response-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
}

.success-card::before {
    background: linear-gradient(90deg, #28a745, #20c997);
}

.error-card::before {
    background: linear-gradient(90deg, #dc3545, #ff4d5a);
}

.response-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.success-card .response-icon {
    color: #28a745;
    animation: pulse 2s infinite;
}

.error-card .response-icon {
    color: #dc3545;
}

.response-card h3 {
    font-size: 1.8rem;
    margin-bottom: 15px;
    color: #333;
}

.response-card p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
}

.response-details {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin: 20px 0;
    text-align: left;
}

.response-details p {
    margin-bottom: 10px;
}

.response-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 25px;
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

/* Form Progress Indicator */
.form-progress {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
    position: relative;
}

.form-progress::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    height: 2px;
    background: #eee;
    z-index: 1;
}

.progress-step {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: 2px solid #eee;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #aaa;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
}

.progress-step.active {
    border-color: #007bff;
    color: #007bff;
    background: white;
}

.progress-step.completed {
    background: #007bff;
    border-color: #007bff;
    color: white;
}

/* Receipt Styles */
.receipt-container {
    width: 800px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
    font-family: 'Arial', sans-serif;
}

.receipt-header {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 20px;
}

.receipt-logo {
    width: 120px;
    margin-right: 20px;
}

.receipt-logo img {
    width: 100%;
    height: auto;
}

.receipt-title {
    flex-grow: 1;
}

.receipt-title h1 {
    font-size: 28px;
    color: #333;
    margin: 0 0 5px 0;
}

.receipt-title p {
    font-size: 16px;
    color: #666;
    margin: 0;
}

.receipt-watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    opacity: 0.1;
    z-index: 0;
    width: 400px;
}

.receipt-watermark img {
    width: 100%;
    height: auto;
}

.receipt-body {
    position: relative;
    z-index: 1;
}

.receipt-section {
    margin-bottom: 25px;
}

.receipt-section h2 {
    font-size: 18px;
    color: #007bff;
    margin-bottom: 15px;
    padding-bottom: 5px;
    border-bottom: 1px solid #eee;
}

.receipt-row {
    display: flex;
    margin-bottom: 10px;
}

.receipt-label {
    width: 200px;
    font-weight: 600;
    color: #555;
}

.receipt-value {
    flex-grow: 1;
    color: #333;
}

.receipt-footer {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #f0f0f0;
    text-align: center;
    font-size: 14px;
    color: #666;
}

.receipt-footer p {
    margin: 5px 0;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .form-wrapper {
        padding: 20px;
    }
    
    .response-actions {
        flex-direction: column;
    }
    
    .response-actions button {
        width: 100%;
        margin-bottom: 10px;
    }
    
    .receipt-container {
        width: 100%;
        padding: 20px;
    }
    
    .receipt-row {
        flex-direction: column;
    }
    
    .receipt-label {
        width: 100%;
        margin-bottom: 5px;
    }
}
</style>

<!-- Add this JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Disable past dates
        function disablePastDates() {
            var today = new Date();
            var dd = String(today.getDate()).padStart(2, '0');
            var mm = String(today.getMonth() + 1).padStart(2, '0'); 
            var yyyy = today.getFullYear();
            var minDate = yyyy + '-' + mm + '-' + dd;
            document.getElementById("date").setAttribute("min", minDate);
        }
    disablePastDates();

    // Form validation and submission
    const form = document.getElementById('testDriveForm');
    const successCard = document.getElementById('successCard');
    const errorCard = document.getElementById('errorCard');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (this.checkValidity()) {
            // Get form values for response card
            const model = document.getElementById('model').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const wishes = document.getElementById('wishes').value;
            const salutation = document.getElementById('salutation').value;
            const fname = document.getElementById('fname').value;
            const lname = document.getElementById('lname').value;
            const address = document.getElementById('address').value;
            const pcode = document.getElementById('pcode').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const contact = document.getElementById('contact').value;
            
            // Generate a unique reference number
            const reference = "JSK-" + new Date().toISOString().slice(0,10).replace(/-/g, "") + "-" + Math.random().toString(36).substring(2, 8).toUpperCase();
            
            // Format date for display
            const formattedDate = new Date(date).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            // Format time for display
            const formattedTime = new Date('1970-01-01T' + time).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            
            // Update response card with user's information
            document.getElementById('responseReference').textContent = reference;
            document.getElementById('responseModel').textContent = model;
            document.getElementById('responseDate').textContent = formattedDate;
            document.getElementById('responseTime').textContent = formattedTime;
            
            // Update receipt template with user's information
            document.getElementById('receiptReference').textContent = reference;
            document.getElementById('receiptSubmissionDate').textContent = new Date().toLocaleString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            document.getElementById('receiptModel').textContent = model;
            document.getElementById('receiptDate').textContent = formattedDate;
            document.getElementById('receiptTime').textContent = formattedTime;
            document.getElementById('receiptWishes').textContent = wishes || 'None';
            document.getElementById('receiptName').textContent = `${salutation} ${fname} ${lname}`;
            document.getElementById('receiptAddress').textContent = address;
            document.getElementById('receiptPcode').textContent = pcode;
            document.getElementById('receiptEmail').textContent = email;
            document.getElementById('receiptPhone').textContent = phone;
            document.getElementById('receiptContact').textContent = contact;
            
            // Add loading state to button
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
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
                // Show success card
                successCard.style.display = 'block';
                
                // Scroll to the success card
                successCard.scrollIntoView({ behavior: 'smooth' });
                
                // Reset the form
                form.reset();
                
                // Reset button
                button.innerHTML = originalText;
                button.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                
                // Show error card
                errorCard.style.display = 'block';
                
                // Scroll to the error card
                errorCard.scrollIntoView({ behavior: 'smooth' });
                
                // Reset button
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
    });
    
    // Close success response card
    document.getElementById('closeResponse').addEventListener('click', function() {
        successCard.style.display = 'none';
    });
    
    // Close error response card
    document.getElementById('closeError').addEventListener('click', function() {
        errorCard.style.display = 'none';
    });
    
    // Try again button
    document.getElementById('tryAgain').addEventListener('click', function() {
        errorCard.style.display = 'none';
        form.scrollIntoView({ behavior: 'smooth' });
    });
    
    // Explore cars button
    document.getElementById('exploreCars').addEventListener('click', function() {
        window.location.href = 'collection2.php';
    });
    
    // Download receipt button
    document.getElementById('downloadReceipt').addEventListener('click', function() {
        const receiptTemplate = document.getElementById('receiptTemplate');
        
        // Show the receipt template temporarily
        receiptTemplate.style.display = 'block';
        
        // Use html2canvas to capture the receipt
        html2canvas(receiptTemplate, {
            scale: 2,
            useCORS: true,
            logging: false,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            // Hide the receipt template again
            receiptTemplate.style.display = 'none';
            
            // Create PDF
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');
            
            // Add the image to the PDF
            const imgData = canvas.toDataURL('image/png');
            const imgWidth = 210; // A4 width in mm
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            
            pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
            
            // Save the PDF
            pdf.save('JSK_Motors_Test_Drive_Request.pdf');
        });
    });
    
    // Add input validation feedback
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else if (this.hasAttribute('required')) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        });
    });
});
    </script>

<?php include 'footer.php'; ?>
