<?php
session_start();
include 'db.php';
 
$sql = "SELECT 
            full_name as name,
            blood_group as blood,
            city,
            area,
            state,
            status,
            phone
        FROM donors";

$result = mysqli_query($conn, $sql);

$dbDonors = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $dbDonors[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Blood Donors - Blood Bank</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="bfind.css?v=2">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg custom-nav">
    <div class="container">

        <a class="navbar-brand fw-bold text-white">Find Donor</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="donate.php">Donate</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#contact-section">Contact</a>
                </li>

                <!-- Navigation Action Buttons -->
                <li class="nav-item ms-lg-2 my-1 my-lg-0">
                   <a href="login-b.php" class="login-btn">Login</a>
                </li>

                <li class="nav-item ms-lg-2 my-1 my-lg-0">
                    <a href="sign-b.php" class="signup-btn">Sign up</a>
                </li>

                <li class="nav-item ms-lg-2 my-1 my-lg-0">
                     <a href="request.php" class="request-btn">Create Request</a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<!-- HERO -->
<section class="hero text-center text-white py-5">
    <div class="container">
        <h1>Find Blood Donors</h1>
        <p>Connect with donors near you quickly</p>
    </div>
</section>

<!-- SEARCH SECTION -->
<section class="search-box py-4">
    <div class="container">
        <form id="searchForm" onsubmit="searchDonors(event)">
            <div class="row g-3">

                <div class="col-md-2">
                    <select id="blood_group" class="form-select">
                        <option value="" selected>Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="text" id="city" class="form-control" placeholder="City">
                </div>

                <div class="col-md-2">
                    <input type="text" id="area" class="form-control" placeholder="Area">
                </div>

                <div class="col-md-2">
                    <select id="state" class="form-select">
                        <option value="" selected>State</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                    </select>
                </div><div class="col-md-2">
                    <select id="availability" class="form-select">
                        <option value="" selected>Availability</option>
                        <option value="Available">Available</option>
                        <option value="Busy">Busy</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn search-btn w-100">Search</button>
                </div>

            </div>
        </form>
    </div>
</section>

<!-- RESULT SECTION -->
<section class="result text-center py-5">
    <div class="container">
       
        <div id="donor-results" class="row g-4 justify-content-center">
            <h4 class="text-muted">Please select search criteria to find donors</h4>
        </div>
    </div>
</section>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JAVASCRIPT LOGIC FOR DYNAMIC SEARCH -->
<script>
// sample donors
const dummyDonors = [
    { name: "Rahul Sharma", blood: "A+", city: "Kochi", area: "Aluva", state: "Kerala", status: "Available", phone: "9876543210" },
    { name: "Anjali Nair", blood: "O+", city: "Kochi", area: "Edappally", state: "Kerala", status: "Available", phone: "9876543211" },
    { name: "Muhammed Fayiz", blood: "B+", city: "Calicut", area: "Mavoor", state: "Kerala", status: "Available", phone: "9876543212" },
    { name: "Suresh Kumar", blood: "AB+", city: "Trivandrum", area: "Kazhakkoottam", state: "Kerala", status: "Busy", phone: "9876543213" },
    { name: "Deepak V", blood: "O-", city: "Kochi", area: "Vytilla", state: "Kerala", status: "Available", phone: "9876543214" }
];
const dbDonors = <?php echo json_encode($dbDonors); ?>;
const allDonors = [...dummyDonors, ...dbDonors];

function searchDonors(event) {
    event.preventDefault(); // reloard the page

    const selectedBlood = document.getElementById('blood_group').value.toLowerCase();
    const enteredCity = document.getElementById('city').value.toLowerCase().trim();
    const enteredArea = document.getElementById('area').value.toLowerCase().trim();
    const selectedState = document.getElementById('state').value.toLowerCase();
    const selectedStatus = document.getElementById('availability').value.toLowerCase();

    const resultsContainer = document.getElementById('donor-results');
    resultsContainer.innerHTML = ""; 

    // search filtering
    const filtered = allDonors.filter(donor => {
const matchBlood = !selectedBlood || String(donor.blood || '').toLowerCase() === selectedBlood;

const matchCity = !enteredCity || String(donor.city || '').toLowerCase().includes(enteredCity);

const matchArea = !enteredArea || String(donor.area || '').toLowerCase().includes(enteredArea);

const matchState = !selectedState || String(donor.state || '').toLowerCase() === selectedState;

const matchStatus = !selectedStatus || String(donor.status || '').toLowerCase() === selectedStatus;

        return matchBlood && matchCity && matchArea && matchState && matchStatus;
    });

    // showing as a result cards
    if (filtered.length > 0) {
        filtered.forEach(donor => {
            const badgeClass = donor.status === 'Available' ? 'bg-success' : 'bg-secondary';
            
            const cardHTML = `
                <div class="col-md-4">
                    <div class="donor-card text-start">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0 text-dark">${donor.name}</h5>
                            <span class="blood-badge">${donor.blood}</span>
                        </div>
                        <p class="mb-1 text-muted"><strong>Location:</strong> ${donor.area}, ${donor.city} (${donor.state})</p><p class="mb-3"><strong>Status:</strong> <span class="badge ${badgeClass}">${donor.status}</span></p>
                        <a href="tel:${donor.phone}" class="btn call-btn btn-sm w-100">Call Donor (${donor.phone})</a>
                    </div>
                </div>
            `;
            resultsContainer.innerHTML += cardHTML;
        });
    } else {
        resultsContainer.innerHTML = `<h4 class="text-danger fw-bold">No Blood Donors Found for this criteria</h4>`;
    }
}
document.querySelectorAll(
    '#blood_group, #city, #area, #state, #availability'
).forEach(input => {
    input.addEventListener('change', function () {
        searchDonors({
            preventDefault: function () {}
        });
    });
});
</script>

</body>
</html>