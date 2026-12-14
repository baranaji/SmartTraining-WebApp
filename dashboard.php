<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';

$user_id = (int)$_SESSION['user_id'];

$enrolled = mysqli_query($conn,
    "SELECT courses.name, courses.category, courses.duration, courses.price, enrollments.enrolled_at
     FROM enrollments
     JOIN courses ON enrollments.course_id = courses.id
     WHERE enrollments.user_id = $user_id
     ORDER BY enrollments.enrolled_at DESC"
);

$count = mysqli_num_rows($enrolled);
mysqli_data_seek($enrolled, 0);

require_once 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Student Dashboard</h1>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?></p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        
        <div class="col-md-3">
            <div class="card p-4 text-center">
                <div style="font-size:3rem; margin-bottom:12px;">👤</div>
                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($_SESSION['name']); ?></h6>
                <span class="badge bg-primary mb-3"><?php echo ucfirst($_SESSION['role']); ?></span>
                <hr>
                <div class="text-muted small mb-3">
                    <strong><?php echo $count; ?></strong> course<?php echo $count !== 1 ? 's' : ''; ?> enrolled
                </div>
                <a href="courses.php" class="btn btn-outline-primary btn-sm w-100">Browse Courses</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">My Enrolled Courses</h5>

                <?php if ($count === 0): ?>
                    <div class="text-center py-4">
                        <p class="text-muted mb-3">You haven't enrolled in any courses yet.</p>
                        <a href="courses.php" class="btn btn-primary">Explore Courses</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Course</th>
                                    <th>Category</th>
                                    <th>Duration</th>
                                    <th>Price</th>
                                    <th>Enrolled</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($c = mysqli_fetch_assoc($enrolled)): ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo $c['name']; ?></td>
                                    <td><span class="badge bg-primary"><?php echo $c['category']; ?></span></td>
                                    <td class="text-muted small"><?php echo $c['duration']; ?></td>
                                    <td class="fw-semibold"><?php echo $c['price']; ?> JOD</td>
                                    <td class="text-muted small"><?php echo date('d M Y', strtotime($c['enrolled_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>