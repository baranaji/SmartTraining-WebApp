<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$instructors = mysqli_query($conn, "SELECT * FROM instructors");
?>

<div class="page-header">
    <div class="container">
        <h1>Our Instructors</h1>
        <p>Meet the certified professionals leading our training programs.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <?php while ($inst = mysqli_fetch_assoc($instructors)): ?>
        <div class="col-md-4 col-sm-6">
            <div class="card h-100 p-4 instructor-card">
                <div class="avatar">👤</div>
                <div class="text-center">
                    <h5 class="fw-bold mb-1"><?php echo $inst['full_name']; ?></h5>
                    <span class="badge bg-primary mb-3"><?php echo $inst['role']; ?></span>
                    <p class="text-muted small mb-2"><?php echo $inst['bio']; ?></p>
                    <p class="small text-secondary mb-0">
                        <strong>Qualifications:</strong> <?php echo $inst['details']; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>