<?php
session_start();
include 'db.php';

if (isset($_POST['login_btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // ഇമെയിൽ പരിശോധിക്കുന്നു 🔍
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        // പാസ്‌വേഡ് ശരിയാണോ എന്ന് പരിശോധിക്കുന്നു 🔑
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            // വിജയകരമായി ലോഗിൻ ചെയ്താൽ index.php പേജിലേക്ക് പോകും 🚀
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with this email!');</script>";
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Blood Bank</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS (Untouched) -->
    <link rel="stylesheet" href="login-b.css">
</head>
<body>

<?php if (isset($_GET['success'])): ?>
    <div id="success-alert" style="
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #28a745;
    color: white;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    z-index: 1000;
    font-family: sans-serif;">
    Registration Successful!
</div>

<?php endif; ?>


    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
        <div class="main-container row w-100">
            
            <div class="left-side col-md-6 p-4">
                <h2 class="mb-4">Login</h2>
                
                <!-- Form configured for PHP backend processing -->
                <form action="login-b.php" method="POST">
                    
                    <div class="mb-3">
                        <input type="text" name="full_name" class="form-control" placeholder="Name" required>
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                
                    <div class="forgot-link mb-3 text-end">
                        <a href="forgot-password.php">Forgot password?</a>
                    </div>

                    <div class="options form-check mb-3">
                        <input type="checkbox" name="remember_me" class="form-check-input" id="rememberCheck">
                        <label class="form-check-label" for="rememberCheck">Remember Me</label>
                    </div>

                    <button type="submit" name="login_btn" class="login-btn btn w-100 mb-3">Login</button>

                    <div class="signup-links text-center">
                        Not a member? <a href="sign-b.php[">Sign up now</a>
                    </div>
                </form>
            </div>

            <div class="right-side col-md-6 d-none d-md-block">
                <!-- <div class="Welcome-text">
                    <h1>Hey!</h1>
                    <p>Welcome Back</p>
                </div> -->
            </div>

        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php if (isset($_GET['success'])): ?>
        <script>
            setTimeout(function() {
                var alertBox = document.getElementById('success-alert');
                if (alertBox) {
                    alertBox.style.display = 'none';
                }
            }, 5000);
            </script>
            <?php endif; ?>
</body>
</html>