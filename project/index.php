<?php
include "header.php";
?>

<style>
/* ========================= */
/* Modern Split Hero Layout */
/* ========================= */

.hero-header {
    background: radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 10% 80%, rgba(56, 189, 248, 0.08) 0%, transparent 40%),
                #0b0f19 !important;
    padding-top: 150px !important;
    padding-bottom: 80px !important;
    position: relative;
    overflow: hidden;
}

.badge-hero {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(99, 102, 241, 0.12);
    border: 1px solid rgba(99, 102, 241, 0.25);
    color: #a5b4fc;
    padding: 6px 14px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
}

.hero-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 3.5rem;
    font-weight: 800;
    line-height: 1.15;
    color: #ffffff;
    letter-spacing: -1.5px;
}

.glow-text {
    background: linear-gradient(135deg, #38bdf8, #818cf8, #6366f1);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    position: relative;
    text-shadow: 0 0 30px rgba(99, 102, 241, 0.2);
}

.hero-desc {
    font-size: 16px;
    line-height: 1.8;
    color: #cbd5e1;
    max-width: 90%;
}

.hero-actions .btn {
    padding: 14px 28px !important;
    font-size: 14.5px !important;
    border-radius: 12px !important;
}

/* Stats Row */
.stats-mini-row {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding-top: 30px;
}

.stat-mini-num {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 32px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 2px;
}

.stat-mini-label {
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Slider showcase */
.slider-wrapper {
    background: rgba(21, 31, 50, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 10px;
    border-radius: 24px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(8px);
}

#carouselId {
    border-radius: 18px;
    overflow: hidden;
}

#carouselId .carousel-item {
    height: 420px;
    background: #0f172a;
    position: relative;
}

#carouselId .carousel-item img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
}

#carouselId .carousel-item::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, rgba(11,15,25,0.4) 0%, transparent 60%);
}

#carouselId .carousel-control-prev,
#carouselId .carousel-control-next {
    width: 48px !important;
    height: 48px !important;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(15, 23, 42, 0.8) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 50%;
    opacity: 0.9;
    backdrop-filter: blur(4px);
    transition: all 0.3s ease;
}

#carouselId .carousel-control-prev:hover,
#carouselId .carousel-control-next:hover {
    background: var(--primary) !important;
    border-color: var(--primary) !important;
    transform: translateY(-50%) scale(1.08);
}

/* ========================= */
/* Features Grid Section     */
/* ========================= */

.features-section {
    padding: 80px 0;
    background: var(--bg-main);
    border-top: 1px solid var(--border);
}

.section-tag {
    color: var(--primary);
    font-weight: 700;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    display: block;
    margin-bottom: 10px;
}

.section-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 2.3rem;
    font-weight: 800;
    background: linear-gradient(135deg, #0d6efd 0%, #4f46e5 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 45px;
    display: inline-block;
}

.feature-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    padding: 35px 30px;
    border-radius: 20px;
    transition: var(--transition);
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-5px);
    border-color: rgba(99, 102, 241, 0.3);
    box-shadow: 0 15px 35px rgba(99, 102, 241, 0.1);
}

.feature-icon {
    width: 60px;
    height: 60px;
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 25px;
    border: 1px solid rgba(99, 102, 241, 0.15);
}

.feature-card:hover .feature-icon {
    background: var(--primary);
    color: #ffffff;
    box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
}

.feature-card h4 {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 12px;
}

.feature-card p {
    color: var(--text-body);
    font-size: 13.5px;
    line-height: 1.7;
    margin: 0;
}

@media (max-width: 991px) {
    .hero-title {
        font-size: 2.8rem;
    }
    .hero-desc {
        max-width: 100%;
    }
    #carouselId .carousel-item {
        height: 350px;
    }
}
</style>

<?php
if($_GET['search'] != "yes") {
?>
<!-- Hero Start -->
<div class="container-fluid hero-header">
    <div class="container">
        <div class="row g-5 align-items-center">
            
            <!-- Left Info Block -->
            <div class="col-lg-6 hero-text-col">
                <div class="badge-hero">
                    <i class="fas fa-shield-alt"></i> Cybersecurity Intelligence
                </div>
                <h1 class="hero-title mb-4">
                    Automated Threat <br>
                    <span class="glow-text">Detection & Advice</span>
                </h1>
                <p class="hero-desc mb-4">
                    Monitor device diagnostics, track operational states, analyze network connections, and retrieve clear remediation answers for system safety instantly.
                </p>
                
                <div class="hero-actions mb-5">
                    <?php if(isset($_SESSION['user_type'])) { ?>
                        <a href="pc_info.php" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="fas fa-desktop me-2"></i> Go to Dashboard
                        </a>
                    <?php } else { ?>
                        <a href="signup.php" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="fas fa-user-plus me-2"></i> Create Free Account
                        </a>
                        <a href="signin.php" class="btn btn-outline-primary btn-lg ms-3 px-4 py-3">
                            <i class="fas fa-sign-in-alt me-2"></i> Sign In
                        </a>
                    <?php } ?>
                </div>
                
                <!-- Stats Row -->
                <div class="row stats-mini-row g-3">
                    <div class="col-4">
                        <div class="stat-mini-num">10</div>
                        <div class="stat-mini-label">Security Checks</div>
                    </div>
                    <div class="col-4">
                        <div class="stat-mini-num">100%</div>
                        <div class="stat-mini-label">Device-Agnostic</div>
                    </div>
                    <div class="col-4">
                        <div class="stat-mini-num">Instant</div>
                        <div class="stat-mini-label">Auto-remediation</div>
                    </div>
                </div>
            </div>
            
            <!-- Right Slider Column -->
            <div class="col-lg-6">
                <div class="slider-wrapper">
                    <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">

                            <?php
                            $sql="SELECT * FROM main_slider WHERE 1 ";
                            $query = mysqli_query($connect, $sql);
                            $first='active';

                            while ($row = mysqli_fetch_array($query)) {
                            ?>
                            <div class="carousel-item <?php echo $first; ?>">
                                <img src="uploads/<?php echo $row['img'];?>" alt="Slider Image">
                            </div>
                            <?php
                            $first='';
                            }
                            ?>

                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- Hero End -->

<!-- Features Section -->
<div class="container-fluid features-section text-center">
    <div class="container">
        <span class="section-tag">Key Pillars</span>
        <h2 class="section-title">Core Operations Ecosystem</h2>
        
        <div class="row g-4 text-start">
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-terminal"></i>
                    </div>
                    <h4>Diagnostic Scans</h4>
                    <p>Collect operational system files, local network ports, active services list, and state logs from standard client commands.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h4>AI NLP Engine</h4>
                    <p>Processes raw command output results using keyword matching logic to resolve severity alerts instantly.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h4>Bilingual Remediation</h4>
                    <p>Returns dedicated advice instructions to avoid Warnings, and step-by-step resolve directives to mitigate Risks.</p>
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- Features End -->

<?php
} else {
?>
<div class="container-fluid py-5">
    <div class="container py-5">
        <!-- Search placeholder block -->
    </div>
</div>
<?php
}
?>

<?php
include "footer.php";
?>