<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = isset($root) ? $root : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Training Institute</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold fs-5" href="<?php echo $base; ?>index.php">
            Smart Training Institute
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base; ?>courses.php">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base; ?>instructors.php">Instructors</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base; ?>schedule.php">Schedule</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base; ?>about.php">About</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base; ?>dashboard.php">Dashboard</a>
                    </li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="<?php echo $base; ?>admin/index.php">Admin</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base; ?>logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base; ?>login.php">Login</a>
                    </li>
                    <li class="nav-item ms-1">
                        <a class="btn btn-primary btn-sm px-3" href="<?php echo $base; ?>register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>