<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$courses = mysqli_query($conn, "SELECT * FROM courses LIMIT 3");
?>

<section class="hero">
    <div class="container">
        <h1>Build Your Career with<br>Professional IT Training</h1>
        <p class="mt-3 mb-4">Expert-led programs in web development, cybersecurity, data science, and cloud computing — designed for students and professionals.</p>
        <a href="courses.php" class="btn btn-primary me-2">Browse Courses</a>
        <a href="register.php" class="btn btn-outline-light">Create Account</a>
    </div>
</section>

<section class="section-light">
    <div class="container">
        <h2 class="section-title">Why Choose Us?</h2>
        <p class="section-sub">We focus on practical skills that get results.</p>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card p-4 h-100">
                    <div class="feature-icon">👨‍🏫</div>
                    <h6 class="fw-bold">Expert Instructors</h6>
                    <p class="text-muted small mb-0">Certified professionals with real industry experience leading every course.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-4 h-100">
                    <div class="feature-icon">💻</div>
                    <h6 class="fw-bold">Computer Labs</h6>
                    <p class="text-muted small mb-0">Fully equipped labs with high-performance machines, open during lab hours.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-4 h-100">
                    <div class="feature-icon">📜</div>
                    <h6 class="fw-bold">Certification Prep</h6>
                    <p class="text-muted small mb-0">Structured programs to prepare you for industry-recognized certifications.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-4 h-100">
                    <div class="feature-icon">🗓️</div>
                    <h6 class="fw-bold">Flexible Schedule</h6>
                    <p class="text-muted small mb-0">Morning, afternoon, and evening sessions available throughout the week.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Featured Courses</h2>
        <p class="section-sub">A few of our most popular training programs.</p>
        <div class="row g-4">
            <?php while ($course = mysqli_fetch_assoc($courses)): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo $course['category']; ?></span>
                        <h5 class="card-title fw-bold"><?php echo $course['name']; ?></h5>
                        <p class="card-text text-muted small"><?php echo $course['description']; ?></p>
                        <p class="small mb-0 text-muted">Duration: <strong><?php echo $course['duration']; ?></strong></p>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-primary"><?php echo $course['price']; ?> JOD</span>
                        <a href="courses.php" class="btn btn-sm btn-outline-primary">Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-4">
            <a href="courses.php" class="btn btn-primary px-4">View All Courses</a>
        </div>
    </div>
</section>

<section class="packages-section">
    <div class="container">
        <h2 class="fw-bold text-center mb-2">Training Packages</h2>
        <p class="text-center mb-5" style="color:#94a3b8;">Choose the plan that fits your goals and budget.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-3 col-sm-6">
                <div class="package-card">
                    <p class="text-muted small mb-1">Basic</p>
                    <div class="package-price">120 JOD</div>
                    <p class="text-muted small mt-2 mb-3">1 course · 2 sessions/week</p>
                    <a href="register.php" class="btn btn-outline-primary btn-sm w-100">Get Started</a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="package-card">
                    <p class="text-muted small mb-1">Standard</p>
                    <div class="package-price">180 JOD</div>
                    <p class="text-muted small mt-2 mb-3">2 courses · 3 sessions/week</p>
                    <a href="register.php" class="btn btn-outline-primary btn-sm w-100">Get Started</a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="package-card featured">
                    <span class="badge bg-primary mb-2">Most Popular</span>
                    <p class="text-muted small mb-1">Professional</p>
                    <div class="package-price">250 JOD</div>
                    <p class="text-muted small mt-2 mb-3">3 courses · 5 sessions/week</p>
                    <a href="register.php" class="btn btn-primary btn-sm w-100">Get Started</a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="package-card">
                    <p class="text-muted small mb-1">Premium</p>
                    <div class="package-price">320 JOD</div>
                    <p class="text-muted small mt-2 mb-3">Unlimited course access</p>
                    <a href="register.php" class="btn btn-outline-primary btn-sm w-100">Get Started</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>