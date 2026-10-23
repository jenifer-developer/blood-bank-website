<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

if (isset($_POST['signup_btn'])){
    $name = $_POST['full_name'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $city = $_POST['city'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $check_query = "SELECT * FROM users WHERE email='$email' OR phone='$phone'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>
               alert('email or phone number already exists!');
                 window.history.back();
                 </script>";

    }else {
        $sql = "INSERT INTO users (name, blood_group, phone, city, email, password)
          VALUES ('$name', '$blood_group', '$phone', '$city', '$email', '$password')";

               if (mysqli_query($conn, $sql)) {
                header("Location: login-b.php?success=1");
                exit();
               }

          else {
            echo "Error: " . mysqli_error($conn);
          }
}}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Blood Bank</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS (Untouched) -->
     
    <link rel="stylesheet" href="sign-b.css">
</head>
<body>
    <div class="container py-4">
        <div class="form-wrapper mx-auto">
            <h1 class="text-center">Sign Up</h1><br>
            <p class="subtittle text-center">Enter your details to create an account</p><br>

            <!-- Form configured for PHP processing -->
            <form action="sign-b.php" method="POST">
                
                <div class="input-box mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Your Name" required>
                </div>

                <div class="row">
                    <div class="col-md-6 input-box mb-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select" required>
                            <option value="" disabled selected>Select</option>
                            <option value="A+">A+</option>
                            <option value="B+">B+</option>
                            <option value="O+">O+</option>
                            <option value="A-">A-</option>
                            <option value="B-">B-</option>
                            <option value="O-">O-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                        </select> 
                    </div>

                    <div class="col-md-6 input-box mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="" disabled selected>Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>  
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 input-box mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="Your mobile" required>
                    </div>

                    <div class="col-md-6 input-box mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" placeholder="Your City" required>
                    </div>
                </div>

                <div class="input-box mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                </div>

                <div class="input-box mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create password" required>
                </div>

                <div class="input-box mb-3">
                    <label class="form-label">Last Donation Date (optional)</label>
                    <input type="date" name="last_donation" class="form-control">
                </div>
                    
                <div class="text-center my-3">
                    <img src="blood donation-amico.png" class="signimg img-fluid" alt="Blood Donation">
                </div>

                <button type="submit" name="signup_btn" class="auth-btn btn w-100">CREATE ACCOUNT</button>
            </form><p class="login-prompt text-center mt-3">Already a member? <a href="login-b.html">Login</a></p>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>