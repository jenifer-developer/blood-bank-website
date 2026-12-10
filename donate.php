<?php
session_start();
include 'db.php';

if (isset($_POST['submit_donation'])) {
    $donation_type    = $_POST['donation_type'];
    $full_name        = $_POST['full_name'];
    $age              = $_POST['age'];
    $gender           = $_POST['gender'];
    $phone            = $_POST['phone'];
    $email            = $_POST['email'];
    $blood_group      = $_POST['blood_group'];
    $last_donation    = !empty($_POST['last_donation']) ? $_POST['last_donation'] : NULL;
    $first_time_donor = $_POST['first_time_donor'];
    $appointment_date = !empty($_POST['appointment_date']) ? $_POST['appointment_date'] : NULL;
    $appointment_time = !empty($_POST['appointment_time'])? $_POST['appointment_date'] : NULL;

    $sql = "INSERT INTO donors (donation_type, full_name, age, gender, phone, email, blood_group, last_donation, first_time_donor, appointment_date, appointment_time) 
            VALUES ('$donation_type', '$full_name', '$age', '$gender', '$phone', '$email', '$blood_group', '$last_donation', '$first_time_donor', '$appointment_date', '$appointment_time')";

    if (mysqli_query($conn, $sql)) {
        header("location: bfind.php?status=success");
        exit();

}else{
    echo "error: " . mysqli_error($conn);
}}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Blood - Blood Bank</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS (Untouched) -->
    <link rel="stylesheet" href="donate.css?v=2">
</head>

<body>

<!-- HEADER -->
<section class="donate-header">
    <h1>Donate Blood, Save Lives ❤️</h1>
    <p>Your small help can save someone's life</p>
</section>

<!-- FORM -->
<div class="container my-5">
    <div class="form-section shadow p-4 p-md-5">

        <!-- Form configured for PHP backend processing -->
        <form action="donate.php" method="POST">
            <div class="row">

                <!-- Donate Type -->
                <h3 class="mb-3">Donation Type</h3>
                <div class="col-12 mb-4 d-flex align-items-center flex-wrap">
                    <div class="form-check me-4">
                        <input type="radio" name="donation_type" value="Donate Blood" id="typeBlood" class="form-check-input" checked required>
                        <label class="form-check-label" for="typeBlood">Donate Blood</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="donation_type" value="Emergency Donor" id="typeEmergency" class="form-check-input" required>
                        <label class="form-check-label" for="typeEmergency">Emergency Donor</label>
                    </div>
                </div>

                <!-- Personal Details -->
                <h3 class="mb-3">Personal Details</h3>
                <div class="col-md-4 mb-3">
                    <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="col-md-4 mb-3">
                    <input type="number" name="age" class="form-control" placeholder="Age" min="18" max="65" required>
                </div>
                <div class="col-md-4 mb-3">
                    <select name="gender" class="form-select" required>
                        <option value="" disabled selected>Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Contact Details -->
                <h3 class="mb-3">Contact Details</h3>
                <div class="col-md-6 mb-3">
                    <input type="tel" name="phone" class="form-control" placeholder="Phone" required>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <!-- Blood Details -->
                <h3 class="mb-3">Blood Details</h3>
                <div class="col-md-4 mb-3">
                    <select name="blood_group" class="form-select" required>
                        <option value="" disabled selected>Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted small mb-1">Last Donation Date</label>
                    <input type="date" name="last_donation" class="form-control">
                </div><div class="col-md-4 mb-3">
                    <label class="form-label text-muted small mb-1">First Time Donor?</label>
                    <select name="first_time_donor" class="form-select" required>
                        <option value="" disabled selected>Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>

                <!-- Appointment -->
                <h3 class="mb-3">Appointment</h3>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted small mb-1">Preferred Date</label>
                    <input type="date" name="appointment_date" class="form-control" >
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted small mb-1">Preferred Time</label>
                    <input type="time" name="appointment_time" class="form-control" >
                </div>

                <!-- Health Check -->
                <h3 class="mb-3">Health Check</h3>
                <div class="col-12 mb-4">
                    <div class="form-check mb-2">
                        <input type="checkbox" name="health_declaration[]" value="Healthy" id="health1" class="form-check-input" required>
                        <label class="form-check-label" for="health1">I am healthy</label>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="health_declaration[]" value="No recent illness" id="health2" class="form-check-input" required>
                        <label class="form-check-label" for="health2">No recent illness</label>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="health_declaration[]" value="Not donated in last 3 months" id="health3" class="form-check-input" required>
                        <label class="form-check-label" for="health3">Not donated in last 3 months</label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="col-12">
                    <button type="submit" name="submit_donation" class="btn btn-donate w-100">Become a Donor ❤️</button>
                </div>

            </div>
        </form>

        <div class="donate-image-section text-center mt-4">
            <img src="hand.jpeg" alt="donor image" class="img-fluid">
        </div>

    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>