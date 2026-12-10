<?php
session_start();
include 'db.php';

if (isset($_POST['submit_request'])) {
    $patient_name = $_POST['patient_name'];
    $age  = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $alt_phone = $_POST['alt_phone'];
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $urgency = $_POST['urgency'];
    $hospital_name = $_POST['hospital_name'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $reason = $_POST['reason'];
    $required_data= $_POST['required_date'];

    $sql = "INSERT INTO blood_requests (patient_name,age,gender, phone,
     alt_phone, blood_group, units, urgency ,hospital_name, city, address, reason, required_data)
     VALUES ('$patient_name', '$age', '$gender', '$phone', '$alt_phone', '$blood_group',
      '$units', '$urgency', '$hospital_name', '$city', '$address', '$reason', '$required_data')";

      if (mysqli_query($conn, $sql)){
        echo "<script>alert('blood request submitted successfully!'); window.location.href='index.php';</script>";
      }else {
        echo "error: " . mysqli_error($conn);
      }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blood Request - Blood Bank</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS (Untouched) -->
    <link rel="stylesheet" href="request.css?v=5">
</head>

<body>

<div class="container py-4">
    <h2 class="title text-center mb-4">Create Blood Request</h2>

    <div class="card-box mx-auto">
        <!-- Form configured for PHP backend processing -->
        <form action="request.php" method="POST">

            <!-- PATIENT DETAILS -->
            <div class="section-title">Patient Details</div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <input type="text" name="patient_name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <input type="number" name="age" class="form-control" placeholder="Age" min="1" required>
                </div>
                <div class="col-md-3">
                    <select name="gender" class="form-select" required>
                        <option value="" disabled selected>Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                </div>
                <div class="col-md-6">
                    <input type="tel" name="alt_phone" class="form-control" placeholder="Alternate Number">
                </div>
            </div>

            <!-- BLOOD REQUIREMENT -->
            <div class="section-title">Blood Requirement</div>

            <div class="row mb-3">
                <div class="col-md-4 mb-3 mb-md-0">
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

                <div class="col-md-4 mb-3 mb-md-0">
                    <input type="number" name="units" class="form-control" placeholder="Units Required" min="1" required>
                </div>

                <div class="col-md-4">
                    <select name="urgency" class="form-select" required>
                        <option value="" disabled selected>Urgency Level</option>
                        <option value="Normal">Normal</option>
                        <option value="Urgent">Urgent</option>
                        <option value="Emergency">Emergency 🔴</option>
                    </select>
                </div>
            </div>

            <!-- HOSPITAL DETAILS -->
            <div class="section-title">Hospital Details</div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <input type="text" name="hospital_name" class="form-control" placeholder="Hospital Name" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="city" class="form-control" placeholder="City / District" required>
                </div>
            </div>
            <textarea name="address" class="form-control mb-3" rows="3" placeholder="Full Address" required></textarea>

            <!-- ADDITIONAL INFO -->
            <div class="section-title">Additional Info</div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <select name="reason" class="form-select" required>
                        <option value="" disabled selected>Reason</option>
                        <option value="Accident">Accident</option>
                        <option value="Surgery">Surgery</option>
                        <option value="Delivery">Delivery</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <input type="date" name="required_date" class="form-control" required>
                </div>
            </div>

            <!-- BUTTON -->
            <button type="submit" name="submit_request" class="btn-request w-100 mt-2">
                Submit Blood Request
            </button>

        </form>

        <div class="text-center mt-3">
            <img src="Blood donation-pana.png" class="create img-fluid" alt="Blood Donation Vector">
        </div>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>