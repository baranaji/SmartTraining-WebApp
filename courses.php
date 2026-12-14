<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    $course_id = (int)$_POST['course_id'];
    $user_id   = (int)$_SESSION['user_id'];
    $check = mysqli_query($conn, "SELECT id FROM enrollments WHERE user_id=$user_id AND course_id=$course_id");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO enrollments (user_id, course_id) VALUES ($user_id, $course_id)");
        $success = "Successfully enrolled!";
    } else {
        $error = "You are already enrolled in this course.";
    }
}

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY category");
?>

<div class="page-header">
    <div class="container">
        <h1>Our Courses</h1>
        <p>Browse all available training programs and packages.</p>
    </div>
</div>

<div class="container my-5">

    <?php if (isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="mb-4 d-flex flex-wrap gap-2">
        <button class="btn btn-primary filter-btn active" onclick="filterCourses('all', this)">All</button>
        <button class="btn btn-outline-primary filter-btn" onclick="filterCourses('Web Development', this)">Web Development</button>
        <button class="btn btn-outline-primary filter-btn" onclick="filterCourses('Data Science', this)">Data Science</button>
        <button class="btn btn-outline-primary filter-btn" onclick="filterCourses('Cybersecurity', this)">Cybersecurity</button>
        <button class="btn btn-outline-primary filter-btn" onclick="filterCourses('Cloud Computing', this)">Cloud Computing</button>
        <button class="btn btn-outline-primary filter-btn" onclick="filterCourses('Programming', this)">Programming</button>
    </div>

    <div class="row g-4 mb-5" id="courses-grid">
        <?php while ($course = mysqli_fetch_assoc($courses)): ?>
        <div class="col-md-4 course-card" data-category="<?php echo $course['category']; ?>">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-primary mb-2"><?php echo $course['category']; ?></span>
                    <h5 class="card-title fw-bold"><?php echo $course['name']; ?></h5>
                    <p class="card-text text-muted small"><?php echo $course['description']; ?></p>
                    <p class="small text-muted mb-0">
                        Duration: <strong><?php echo $course['duration']; ?></strong>
                    </p>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-primary fs-5"><?php echo $course['price']; ?> JOD</span>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        <button type="submit" name="enroll" class="btn btn-sm btn-primary">Enroll</button>
                    </form>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline-primary">Login to Enroll</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <h3 class="fw-bold mb-4">Training Packages</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Package</th>
                    <th>Details</th>
                    <th>Price (JOD)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">Basic Training</td>
                    <td class="text-muted">1 course – 2 sessions per week</td>
                    <td class="fw-bold">120</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Standard Training</td>
                    <td class="text-muted">2 courses – 3 sessions per week</td>
                    <td class="fw-bold">180</td>
                </tr>
                <tr class="table-primary">
                    <td class="fw-semibold">Professional </td>
                    <td class="text-muted">3 courses – 5 sessions per week</td>
                    <td class="fw-bold">250</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Premium</td>
                    <td class="text-muted">Unlimited course access</td>
                    <td class="fw-bold">320</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Student Package<span class="badge bg-primary ms-1">Popular</span></td>
                    <td class="text-muted">Discounted access for university students</td>
                    <td class="fw-bold">100</td>
                </tr>
                <tr>
                    <td class="fw-semibold">Private Session</td>
                    <td class="text-muted">One-to-one instructor training (per hour)</td>
                    <td class="fw-bold">40</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>