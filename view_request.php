 <?php
// DATABASE CONNECTION

include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Needs - Blood Requests</title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
  
    <style>
        body {
            background-color: #fdf8f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .page-header h2 {
            color: #8b0000;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .request-card {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.08);
            border-left: 6px solid #8b0000;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .request-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(139, 0, 0, 0.18);
        }

        .blood-badge {
            background-color: #dc3545;
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: bold;
            padding: 6px 14px;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.3);
        }

        .btn-call {
            background-color: #8b0000;
            color: #ffffff !important;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 15px;
            transition: background 0.3s ease;
        }

        .btn-call:hover {
            background-color: #a71d2a;
        }
    </style>
</head>
<body>

    <div class="container py-4">
        
        <!-- Back Button -->
        <div class="mb-3">
            <a href="index.php" class="btn btn-outline-danger rounded-pill fw-bold">&larr; Back to Home</a>
        </div>

        <!-- Header -->
        <div class="text-center my-4 page-header">
            <h2>Emergency Blood Needs</h2>
            <p class="text-muted">Urgent blood requirements are listed below. please contact if you can donate.</p>
        </div>

        <!-- Requests Grid -->
        <div class="row">
            <?php
            // MySQL QUARY
            $sql = "SELECT * FROM blood_requests ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // solve the Warning
                    $patient_name = $row['full_name'] ?? $row['name'] ?? $row['patient_name'] ?? 'Not Provided';
                    $blood_group  = $row['blood_group'] ?? $row['bgroup'] ?? 'N/A';
                    $city_loc     = $row['city'] ?? $row['location'] ?? 'N/A';
                    $phone_num    = $row['phone'] ?? $row['mobile'] ?? '';
                    $units_req    = $row['units'] ?? '1';
                    $hospital_det = $row['hospital'] ?? $city_loc;
                    ?>
                    
                    <div class="col-md-6 col-lg-4">
                        <div class="request-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <small class="text-muted d-block">Patient Name</small>
                                    <h5 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($patient_name); ?></h5>
                                </div>
                                <span class="blood-badge"><?php echo htmlspecialchars($blood_group); ?></span>
                            </div><hr class="my-2" style="border-top: 1px dashed #ccc;">

                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">City/Location:</small>
                                    <span class="fw-semibold"><?php echo htmlspecialchars($city_loc); ?></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Units Needed:</small>
                                    <span class="fw-semibold"><?php echo htmlspecialchars($units_req); ?> Unit(s)</span>
                                </div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block">Hospital / Details:</small>
                                    <span class="fw-semibold"><?php echo htmlspecialchars($hospital_det); ?></span>
                                </div>
                            </div>

                            <a href="tel:<?php echo htmlspecialchars($phone_num); ?>" class="btn-call">
                                📞 Call Now (<?php echo htmlspecialchars($phone_num); ?>)
                            </a>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo "
                <div class='col-12 text-center my-5'>
                    <div class='alert alert-warning border p-4 rounded shadow-sm d-inline-block'>
                        <h5 class='mb-0 text-dark'>നിലവിൽ എമർജൻസി റിക്വസ്റ്റുകൾ ഒന്നും ഡാറ്റാബേസിൽ ലഭ്യമല്ല.</h5>
                    </div>
                </div>";
            }
            ?>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>