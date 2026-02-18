<?php
session_start();
$isAdmin = (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === 'true');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ClinicCare - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(to right, #e3f2fd, #ffffff); 
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar { box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .hero { 
            background: linear-gradient(135deg, #0d6efd, #0dcaf0); 
            color: white; 
            padding: 80px 20px; 
            border-radius: 15px; 
            margin-bottom: 60px; 
            text-align: center; 
        }
        .hero h1 { font-size: 3rem; }
        .hero p { font-size: 1.3rem; }
        .section-title { margin-bottom: 40px; text-align: center; }
        .card { border: none; border-radius: 15px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .service-icon { font-size: 3rem; margin-bottom: 20px; color: #0d6efd; }
        .footer { margin-top: 60px; padding: 20px; background: #212529; color: white; text-align: center; }
    </style>
</head>
<body>
<?php
if($isAdmin){
	include_once('admin_nav.php');
}else{ ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="home.php">ClinicCare</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="home.php">Home</a>
                <a class="nav-link" href="doctors.php">Doctors</a>
                <a class="nav-link" href="appointments.php">Appointments</a>
                <a class="nav-link text-warning" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>

<?php } ?>


<div class="container mt-5">

    <!-- Hero Section -->
    <div class="hero">
        <h1>Welcome to ClinicCare</h1>
        <p>Your health is our priority. Quality care in a modern facility.</p>
        <a href="doctors.php" class="btn btn-primary btn-lg me-2">Meet Our Doctors</a>
        <a href="appointments.php" class="btn btn-outline-light btn-lg">Book Appointment</a>
    </div>

    <!-- About Section -->
    <section id="about" class="mb-5">
        <h2 class="section-title">About Our Clinic</h2>
        <p class="text-center">ClinicCare is a state-of-the-art hospital offering a full range of healthcare services. We provide expert care with compassion and professionalism. Our mission is to improve the health and wellbeing of our patients with the latest medical technology and a caring team.</p>
    </section>

    <!-- Services Section -->
    <section id="services" class="mb-5">
        <h2 class="section-title">Our Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm">
                    <i class="bi bi-heart-fill service-icon"></i>
                    <h5>Cardiology</h5>
                    <p>Heart check-ups, ECG, and heart surgeries for optimal cardiovascular care.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm">
                    <i class="bi bi-person-badge-fill service-icon"></i>
                    <h5>Pediatrics</h5>
                    <p>Child healthcare, vaccinations, and wellness consultations for your little ones.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm">
                    <i class="bi bi-file-medical-fill service-icon"></i>
                    <h5>Laboratory Diagnostics</h5>
                    <p>Blood tests, pathology, and advanced diagnostic services with accurate results.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm">
                    <i class="bi bi-thermometer-half service-icon"></i>
                    <h5>General Surgery</h5>
                    <p>Minor and major surgical procedures performed by experienced surgeons.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm">
                    <i class="bi bi-earbuds service-icon"></i>
                    <h5>ENT Care</h5>
                    <p>Ear, nose, and throat treatments for children and adults.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center shadow-sm">
                    <i class="bi bi-moon-stars service-icon"></i>
                    <h5>Psychiatry & Counseling</h5>
                    <p>Mental health support, counseling, and therapy sessions for wellbeing.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="mb-5">
        <h2 class="section-title">Our Facilities</h2>
        <ul class="list-group list-group-flush text-center">
            <li class="list-group-item">24/7 Emergency Room</li>
            <li class="list-group-item">Advanced Diagnostic Labs</li>
            <li class="list-group-item">Modern Operating Theaters</li>
            <li class="list-group-item">Specialized Departments: Cardiology, Dermatology, Pediatrics, Neurology, etc.</li>
            <li class="list-group-item">Comfortable Patient Rooms</li>
        </ul>
    </section>

    <!-- Call To Action -->
    <section id="cta" class="text-center mb-5">
        <a href="doctors.php" class="btn btn-primary btn-lg">Meet Our Doctors</a>
        <a href="appointments.php" class="btn btn-outline-primary btn-lg">Book Appointment</a>
    </section>

</div>

<div class="footer">
    © <?= date("Y") ?> ClinicCare | Healthcare System
</div>

</body>
</html>
