<?php
// ഡാറ്റാബേസ് കണക്ഷൻ
$conn = new mysqli("localhost", "root", "", "blood_bank");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ഫൂട്ടറിലെ ഫോം സബ്മിറ്റ് ആയാൽ മാത്രം പ്രവർത്തിക്കാൻ
if (isset($_POST['submit_contact'])) {
    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $city      = $_POST['city'];
    $message   = isset($_POST['message']) ? $_POST['message'] : '';

    $sql = "INSERT INTO contact_messages (full_name, email, phone, city, message) 
            VALUES ('$full_name', '$email', '$phone', '$city', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Your Message has been sent successfully!');
                window.location.href = 'index.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS (Untouched) -->
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
    <header>
        <h4>hejfje</h4>
        <!-- Fully Responsive Bootstrap Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand logo d-flex align-items-center" href="#hero">
                    <img src="logo blood.jpeg" alt="blood bank logo" class="logo-img me-2">
                    <span class="logo-text">Blood Bank</span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto nav-links align-items-lg-center">
                        <li class="nav-item nav-items"><a class="nav-link" href="#hero">Home</a></li>
                        <li class="nav-item nav-items"><a class="nav-link" href="#about">About us</a></li>
                        <li class="nav-item nav-items"><a class="nav-link" href="#contact-section">Contact</a></li>
                        <li class="nav-item nav-btn"><a class="nav-link" href="login-b.php">Login</a></li>
                        <li class="nav-item nav-btn"><a class="nav-link" href="sign-b.php">Sign Up</a></li>
                        <li class="nav-btn">
                            <a href="request.php" class="request-btn">Create Request</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="mt-4">
        <!-- Hero Section -->
        <section id="hero">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <div class="hero-content">
                            <h1 class="header">
                                <span class="main-line">Give The Gift of Life</span>
                            </h1>
                            <p class="hero-p">
                                Every single drop of blood has the power to write a new chapter
                                in someone's life. At our Blood Bank, we bridge the gap between 
                                selfless donors and those in urgent need, ensuring that life-saving resources are always just 
                                a click away. Whether it is an emergency surgery, ongoing medical treatment, or an unexpected crisis.
                            </p>
                            <div class="hero-btns">
                                <a href="donate.php" class="btn donate-btn">Donate</a>
                                <a href="bfind.php" class="find-btn">Find Donor</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 text-center">
                        <div class="hero-img">
                            <img src="real background remove.png" alt="blood bank" class="img-fluid">
                        </div>
                    </div>
                </div> 
            </div> 
        </section>
        <!-- Features & Blood Stock Section -->
        <section id="features-section" class="container my-5">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="section-heading mb-4">How It Works</h2>
                    <p class="sub-text mb-5">Simple steps to request blood or become a life-saving donor.</p>
                </div>
            </div>

            <div class="row text-center mb-5">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-box">1</div>
                        <h3>Register</h3>
                        <p>Create your account, enter your details, and become a part of our life-saving community within minutes.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-box">2</div>
                        <h3>Request / Donate</h3>
                        <p>Post an urgent blood requirement or search for available donation camps and donors in your area.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="icon-box">3</div>
                        <h3>Save Lives</h3>
                        <p>Connect instantly, fulfill the blood requirement, and feel the proud joy of saving a precious human life.</p>
                    </div>
                </div>
            </div>

            <div class="row text-center mt-5 mb-4">
                <div class="col-12">
                    <h2 class="section-heading mb-4">Blood Stock Availability</h2>
                    <p class="sub-text mb-4">sample blood stock levels</p>
                </div>
            </div>
            
            <div class="row text-center mb-2">
                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card critical">
                        <div class="blood-drop">A+</div>
                        <div class="stock-status">Critical Status</div>
                        <div class="stock-count">12 Units Available</div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card critical">
                        <div class="blood-drop">A-</div>
                        <div class="stock-status">Critical Status</div>
                        <div class="stock-count">05 Units Available</div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card available">
                        <div class="blood-drop">B+</div>
                        <div class="stock-status">Available</div>
                        <div class="stock-count">45 Units Available</div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card normal">
                        <div class="blood-drop">B-</div>
                        <div class="stock-status">Normal Stock</div>
                        <div class="stock-count">18 Units Available</div>
                    </div>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card available">
                        <div class="blood-drop">O+</div>
                        <div class="stock-status">Available</div>
                        <div class="stock-count">68 Units Available</div>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card critical">
                        <div class="blood-drop">O-</div>
                        <div class="stock-status">Critical Status</div>
                        <div class="stock-count">03 Units Available</div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card available">
                        <div class="blood-drop">AB+</div>
                        <div class="stock-status">Normal Stock</div>
                        <div class="stock-count">24 Units Available</div>
                    </div>
                </div>

                <div class="col-lg-3 col-6 mb-4">
                    <div class="stock-card normal">
                        <div class="blood-drop">AB-</div>
                        <div class="stock-status">Critical Status</div>
                        <div class="stock-count">11 Units Available</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section (Enhanced with Bootstrap Grid) -->
        
                    <section id="about" class="container">
    <div class="text-center mb-5">
        <h2 class="about-title">About Our Blood Bank</h2>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="about-box h-100">
                <div class="about-icon"><i class="fa-solid fa-bullseye"></i></div>
                <h3>Our Mission</h3>
                <p>
                    Our mission is to save lives by making blood available to everyone in need.
                    We work to connect donors and patients quickly and safely, ensuring that
                    no emergency goes unanswered. Through awareness and technology, we aim to
                    build a reliable blood donation system.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="about-box h-100">
                <div class="about-icon"><i class="fa-solid fa-eye"></i></div>
                <h3>Our Vision</h3>
                <p>
                    Our vision is to create a world where no life is lost due to blood shortage.
                    We believe in building a strong community of voluntary donors who are always
                    ready to help. By encouraging regular donations, we aim for a healthier and
                    safer society.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="about-box h-100">
                <div class="about-icon"><i class="fa-solid fa-users"></i></div>
                <h3>Our Team</h3>
                <p>
                    Our team consists of dedicated volunteers, medical staff, and developers
                    who work together to manage the platform efficiently. We are committed to
                    providing quick support during emergencies and ensuring a smooth experience
                    for both donors and patients.
                </p>
            </div>
        </div>
    </div>

    <div class="about-history">
        <h3><i class="fa-solid fa-clock-rotate-left"></i>Our History</h3>
        <p>
            Our Blood Bank initiative started as a small effort to help local hospitals
            during emergencies. Over time, it has grown into a trusted platform that
            connects donors and patients across different locations. With the support of
            volunteers and the community, we have been able to save many lives by ensuring timely blood availability.
        </p>
        <p>
            Today, we continue to expand our network and improve our system to make blood
            donation easier and faster. Our goal is to reach more people and build a strong
            culture of helping others through donation.
        </p>
    </div>
</section>

        <!-- Review Section -->
        

            <!-- REVIEW SECTION (Infinite Loop Scroll with Red Theme) -->
<section class="review-section py-5">
    <div class="container-fluid text-center">
        <h2 class="mb-4 fw-bold text-danger">What People Say About Us</h2>
        <p class="text-muted mb-4">sample feedback from donors and recipients</p>
        
        <div class="review-scroll-wrapper">
            <div class="review-track">
                
                <!-- Card 1 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Michael J</h5>
                    <p class="text-muted small mb-2">Regular Donor</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Very Professional</h6>
                    <p class="text-secondary small mb-0">Friendly staff, clean environment, and a very easy donation process every single time.</p>
                </div>

                <!-- Card 2 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Sarah K</h5>
                    <p class="text-muted small mb-2">Patient Family</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Life Saving Service</h6>
                    <p class="text-secondary small mb-0">We urgently needed blood and this platform helped us connect with donors very quickly.</p>
                </div>

                <!-- Card 3 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Rahul V</h5>
                    <p class="text-muted small mb-2">Emergency Recipient</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Fast Connection</h6>
                    <p class="text-secondary small mb-0">Found a donor within 15 minutes! Truly a life-saving application for emergency cases.</p>
                </div>

                <!-- Card 4 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Anita P</h5>
                    <p class="text-muted small mb-2">Volunteer Donor</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Great Initiative</h6>
                    <p class="text-secondary small mb-0">Smooth process to list as a donor and very transparent notification system.</p>
                </div>

                <!-- Card 5 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">David R</h5>
                    <p class="text-muted small mb-2">First-time Donor</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Wonderful Experience</h6>
                    <p class="text-secondary small mb-0">I was nervous at first, but the team made me comfortable. Happy to save lives!</p>
                </div>

                <!-- Card 6 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Priya Nair</h5>
                    <p class="text-muted small mb-2">Hospital Coordinator</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Highly Reliable</h6>
                    <p class="text-secondary small mb-0">Helps our hospital manage urgent blood requests seamlessly without delays.</p>
                </div>

                <!-- DUPLICATED CARDS FOR SEAMLESS INFINITE LOOP -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Michael J</h5>
                    <p class="text-muted small mb-2">Regular Donor</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Very Professional</h6>
                    <p class="text-secondary small mb-0">Friendly staff, clean environment, and a very easy donation process every single time.</p>
                </div><div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Sarah K</h5>
                    <p class="text-muted small mb-2">Patient Family</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Life Saving Service</h6>
                    <p class="text-secondary small mb-0">We urgently needed blood and this platform helped us connect with donors very quickly.</p>
                </div>

                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Rahul V</h5>
                    <p class="text-muted small mb-2">Emergency Recipient</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Fast Connection</h6>
                    <p class="text-secondary small mb-0">Found a donor within 15 minutes! Truly a life-saving application for emergency cases.</p>
                </div>
                                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Michael J</h5>
                    <p class="text-muted small mb-2">Regular Donor</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Very Professional</h6>
                    <p class="text-secondary small mb-0">Friendly staff, clean environment, and a very easy donation process every single time.</p>
                </div>

                <!-- Card 2 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Sarah K</h5>
                    <p class="text-muted small mb-2">Patient Family</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Life Saving Service</h6>
                    <p class="text-secondary small mb-0">We urgently needed blood and this platform helped us connect with donors very quickly.</p>
                </div>

                <!-- Card 3 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Rahul V</h5>
                    <p class="text-muted small mb-2">Emergency Recipient</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Fast Connection</h6>
                    <p class="text-secondary small mb-0">Found a donor within 15 minutes! Truly a life-saving application for emergency cases.</p>
                </div>

                <!-- Card 4 -->
                <div class="review-card">
                    <h5 class="fw-bold text-danger mb-1">Anita P</h5>
                    <p class="text-muted small mb-2">Volunteer Donor</p>
                    <div class="stars mb-2">★★★★★</div>
                    <h6 class="fw-bold text-dark">Great Initiative</h6>
                    <p class="text-secondary small mb-0">Smooth process to list as a donor and very transparent notification system.</p>
                </div>

            </div>
        </div>
    </div>
</section>

        <!-- CONTACT FORM (Updated for PHP submission with POST method & input names) -->
        <section id="contact-section" class="py-5">
            <div class="container">
                <div class="contact-box">
                    <h3 class="text-center form-title mb-4">Contact Us</h3>

                    <form action="index.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="text" name="city" class="form-control" placeholder="City" required>
                            </div>

                            <div class="col-12 mb-3">
                                <textarea name="message" class="form-control" rows="4" placeholder="Message" required></textarea>
                            </div><div class="col-12">
                                <button type="submit" name="submit_contact" class="btn btn-custom w-100">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="blood-footer">
            <div class="container py-5">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <h5>Blood Bank</h5>
                        <p>Donate Blood, Save Lives ❤️</p>
                        <p>📞 +91 98765 43210</p>
                        <p>📧 support@bloodbank.com</p>
                    </div>

                    <div class="col-md-4 mb-3">
                        <h5>Quick Links</h5>
                        <p><a href="#hero">Home</a></p>
                        <p><a href="donate.php">Donate</a></p>
                        <p><a href="request.php">Request</a></p>
                    </div>

                    <div class="col-md-4 mb-3">
                        <h5>Emergency</h5>
                        <p>24/7 Blood Support Available</p>
                        <p>Contact nearest hospital in emergency</p>
                    </div>
                </div>
                <hr>
                <p class="text-center mb-0">© 2026 Blood Bank | All Rights Reserved | Demo project</p>
            </div>
        </footer>
    </main>
    <!-- Floating Emergency Button (JavaScript Navigation) -->
<a href="view_request.php"  class="emergency-float-btn" text-decoration-none id="emergencyFloatingBtn">
    <span class="pulse-icon">🚨</span> Emergency Need
</a>

<!-- JavaScript File Reference -->
<script src="script.js"></script>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>