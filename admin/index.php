<?php
$root = '../';
require_once '../config/db.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

require_once '../includes/header.php';

$total_students = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role = 'student'"));
$total_courses  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM courses"));
$total_enrolled = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM enrollments"));
?>

<div class="container my-5">
    <h2>Admin Dashboard</h2>
    <p class="text-muted">Manage the Smart Training Institute website</p>

    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="card p-4 text-center border-primary">
                <h1 class="text-primary"><?php echo $total_students; ?></h1>
                <p class="text-muted">Registered Students</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center border-success">
                <h1 class="text-success"><?php echo $total_courses; ?></h1>
                <p class="text-muted">Available Courses</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center border-warning">
                <h1 class="text-warning"><?php echo $total_enrolled; ?></h1>
                <p class="text-muted">Total Enrollments</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="card p-4">
                <h5>📚 Manage Courses</h5>
                <p class="text-muted small">Add, edit, or remove courses from the site.</p>
                <a href="manage-courses.php" class="btn btn-primary btn-sm">Go to Courses</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <h5>👨‍🏫 Manage Instructors</h5>
                <p class="text-muted small">Update instructor profiles and information.</p>
                <a href="manage-instructors.php" class="btn btn-primary btn-sm">Go to Instructors</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <h5>🗓️ Manage Schedule</h5>
                <p class="text-muted small">Edit the weekly training schedule.</p>
                <a href="manage-schedules.php" class="btn btn-primary btn-sm">Go to Schedule</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>