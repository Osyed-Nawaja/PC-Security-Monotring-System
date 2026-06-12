<!DOCTYPE html>
<?php
include "config.php";

if(isset($_GET['action']) && $_GET['action']=="logout")
{
    session_destroy();
    sleep(1);
    header("Location: index.php");
    exit();
}
?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>PC Security</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Existing CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/font-style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>

body {
    padding-top: 85px;
    font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
}

/* Premium Blue Gradient Glassmorphic Header */
.main-header {
    background: linear-gradient(135deg, #0d6efd 0%, #1e40af 100%) !important; /* Vibrant Blue to Indigo/Navy */
    backdrop-filter: blur(12px) !important;
    -webkit-backdrop-filter: blur(12px) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 4px 25px rgba(13, 110, 253, 0.12) !important;
    transition: all 0.3s ease;
    z-index: 9999;
    padding: 10px 0 !important;
}

.main-header.scrolled {
    background: linear-gradient(135deg, #0b5ed7 0%, #172554 100%) !important; /* Slightly darker on scroll */
    padding: 6px 0 !important;
}

.navbar-brand {
    text-decoration: none;
}

.logo-icon {
    color: #ffffff !important; /* White logo shield */
    font-size: 1.8rem;
}

.logo-text {
    color: #ffffff !important;
    font-weight: 800;
    font-size: 1.45rem;
    letter-spacing: -0.5px;
}

/* Force Transparent Backgrounds on Internal Navbar wrappers */
.main-header .navbar,
.main-header .navbar-dark,
.main-header .navbar-collapse,
.main-header .navbar-nav {
    background: transparent !important;
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

/* Modern Navigation Links (White text on Blue Header) */
.main-header .navbar-nav .nav-link,
.navbar-dark .navbar-nav .nav-link {
    color: rgba(255, 255, 255, 0.85) !important;
    font-weight: 700;
    font-size: 13px; /* Slightly reduced font size to fit more links */
    padding: 6px 8px !important; /* Reduced padding */
    margin: 0 1px; /* Reduced margin */
    background: transparent;
    border: 1px solid transparent;
    transition: all 0.25s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    position: relative;
}

.main-header .navbar-nav .nav-link i,
.navbar-dark .navbar-nav .nav-link i {
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.8);
    transition: color 0.25s ease;
}

/* Hover and Active Underline Indicator */
.main-header .navbar-nav .nav-link::after,
.navbar-dark .navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    bottom: -2px;
    left: 12px;
    right: 12px;
    height: 2px;
    background-color: #ffffff;
    transform: scaleX(0);
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.main-header .navbar-nav .nav-link:hover,
.navbar-dark .navbar-nav .nav-link:hover {
    color: #ffffff !important;
    background: transparent !important;
}

.main-header .navbar-nav .nav-link:hover i,
.navbar-dark .navbar-nav .nav-link:hover i {
    color: #ffffff;
}

.main-header .navbar-nav .nav-link:hover::after,
.navbar-dark .navbar-nav .nav-link:hover::after {
    transform: scaleX(1);
}

/* Active State Underline Highlight */
.main-header .navbar-nav .nav-link.active,
.navbar-dark .navbar-nav .nav-link.active {
    color: #ffffff !important;
    background: transparent !important;
}

.main-header .navbar-nav .nav-link.active i,
.navbar-dark .navbar-nav .nav-link.active i {
    color: #ffffff !important;
}

.main-header .navbar-nav .nav-link.active::after,
.navbar-dark .navbar-nav .nav-link.active::after {
    transform: scaleX(1);
}

/* Logout Button (Slight Outline Pill style for quick scanning) */
.logout-btn,
.navbar-dark .navbar-nav .nav-link.logout-btn {
    background: rgba(255, 255, 255, 0.1) !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    border-radius: 8px;
    padding: 6px 12px !important;
}

.logout-btn:hover,
.navbar-dark .navbar-nav .nav-link.logout-btn:hover {
    background: #ef4444 !important; /* Soft alert red background on hover */
    border-color: #ef4444 !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2) !important;
}

.logout-btn:hover i,
.navbar-dark .navbar-nav .nav-link.logout-btn:hover i {
    color: #ffffff !important;
}

.logout-btn::after,
.navbar-dark .navbar-nav .nav-link.logout-btn::after {
    display: none !important; /* No underline for logout pill button */
}

.navbar-toggler {
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    padding: 6px 10px;
    color: #ffffff;
}

.navbar-toggler-icon {
    filter: invert(1) grayscale(1) brightness(2); /* Make hamburger icon white */
}

.navbar-toggler:focus {
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.25);
}

/* Mobile Adjustments */
@media (max-width: 1199px) {
    #navbarCollapse {
        background: linear-gradient(135deg, #0b5ed7 0%, #172554 100%);
        border: 1px solid rgba(255, 255, 255, 0.15);
        padding: 20px;
        border-radius: 16px;
        margin-top: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .main-header .navbar-collapse .navbar-nav {
        width: 100% !important;
        margin: 4px 0 !important;
        padding: 0 !important;
    }

    .main-header .navbar-nav .nav-link,
    .navbar-dark .navbar-nav .nav-link {
        display: flex;
        justify-content: center;
        margin: 6px 0;
        width: 100%;
    }
    
    .main-header .navbar-nav .nav-link::after,
    .navbar-dark .navbar-nav .nav-link::after {
        display: none !important; /* Disable bottom line under links on mobile */
    }
}

</style>

</head>

<body>

<!-- Navbar Start -->
<div class="container-fluid fixed-top main-header">

    <div class="container-fluid px-4 px-xl-5">

        <nav class="navbar navbar-expand-xl navbar-dark py-1">

            <a href="index.php" class="navbar-brand d-flex align-items-center">
                <i class="fas fa-shield-alt logo-icon me-2"></i>
                <span class="logo-text">PC Security</span>
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">

                <!-- Main Navigation Links (Left side) -->
                <div class="navbar-nav me-auto align-items-center">

                    <a href="index.php" class="nav-link">
                        <i class="fas fa-home me-1"></i> Home
                    </a>

                    <?php if(empty($_SESSION['user_type'])) { ?>

                        <a href="contact_us_home.php" class="nav-link">
                            <i class="fas fa-address-book me-1"></i> Contact Us
                        </a>

                        <a href="signup.php" class="nav-link">
                            <i class="fas fa-user-plus me-1"></i> Signup
                        </a>

                        <a href="signin.php" class="nav-link">
                            <i class="fas fa-sign-in-alt me-1"></i> Signin
                        </a>

                    <?php } ?>

                    <?php if(isset($_SESSION['user_type']) &&
                        ($_SESSION['user_type']==1 || $_SESSION['user_type']==2)) { ?>

                        <a href="my_account.php" class="nav-link">
                            <i class="fas fa-user-circle me-1"></i> My Account
                        </a>

                        <a href="pc_info.php" class="nav-link">
                            <i class="fas fa-desktop me-1"></i> PC Info
                        </a>

                    <?php } ?>

                    <?php if(isset($_SESSION['user_type']) &&
                        $_SESSION['user_type']==2) { ?>

                        <a href="contact_us_home.php" class="nav-link">
                            <i class="fas fa-address-book me-1"></i> Contact Us
                        </a>

                        <a href="site_helper.php" class="nav-link">
                            <i class="fas fa-life-ring me-1"></i> Site Helper
                        </a>

                    <?php } ?>

                    <?php if(isset($_SESSION['user_type']) &&
                        $_SESSION['user_type']==1) { ?>

                        <a href="cmd_Training.php" class="nav-link">
                            <i class="fas fa-graduation-cap me-1"></i> Training
                        </a>

                        <a href="commands.php" class="nav-link">
                            <i class="fas fa-terminal me-1"></i> Commands
                        </a>

                        <a href="main_slider.php" class="nav-link">
                            <i class="fas fa-images me-1"></i> Slider
                        </a>

                        <a href="site_helper.php" class="nav-link">
                            <i class="fas fa-life-ring me-1"></i> Site Helper
                        </a>

                        <a href="contact_us.php" class="nav-link">
                            <i class="fas fa-address-book me-1"></i> Contact Us
                        </a>

                        <a href="country.php" class="nav-link">
                            <i class="fas fa-globe me-1"></i> Countries
                        </a>

                        <a href="users.php" class="nav-link">
                            <i class="fas fa-users me-1"></i> Users
                        </a>

                    <?php } ?>

                </div>

                <!-- Account Actions Links (Far Right side) -->
                <div class="navbar-nav ms-auto align-items-center">

                    <?php if(isset($_SESSION['user_type']) &&
                        $_SESSION['user_type']==1) { ?>

                        <a href="request_forget_password.php" class="nav-link">
                            <i class="fas fa-key me-1"></i> Change Password
                        </a>

                    <?php } ?>

                    <?php if(isset($_SESSION['user_type']) &&
                        ($_SESSION['user_type']==1 || $_SESSION['user_type']==2)) { ?>

                        <a href="?action=logout" class="nav-link logout-btn">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>

                    <?php } ?>

                </div>

            </div>

        </nav>

    </div>

</div>
<!-- Navbar End -->

<script>
$(window).on("scroll", function () {

    if ($(window).scrollTop() > 80) {
        $(".main-header").addClass("scrolled");
    } else {
        $(".main-header").removeClass("scrolled");
    }

});

// Dynamic Active Link handler
$(document).ready(function() {
    var currentUrl = window.location.pathname.split("/").pop();
    if (currentUrl === "") currentUrl = "index.php";
    $(".main-header .navbar-nav .nav-link").each(function() {
        var href = $(this).attr("href");
        if (href && href !== "" && currentUrl.startsWith(href.split(".php")[0])) {
            $(this).addClass("active");
        }
    });
});
</script>

<script src="assets/js/bootstrap.bundle.min.js"></script>


</body>
</html>