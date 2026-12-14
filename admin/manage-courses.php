<?php
$root = '../';
require_once '../config/db.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'add') {
        $name        = trim($_POST['name']);
        $category    = trim($_POST['category']);
        $description = trim($_POST['description']);
        $duration    = trim($_POST['duration']);
        $price       = (float)$_POST['price'];

        $stmt = mysqli_prepare($conn, "INSERT INTO courses (name, category, description, duration, price) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssd", $name, $category, $description, $duration, $price);
        mysqli_stmt_execute($stmt);
        $success = 'Course added successfully.';

    } elseif ($action === 'edit') {
        $id          = (int)$_POST['id'];
        $name        = trim($_POST['name']);
        $category    = trim($_POST['category']);
        $description = trim($_POST['description']);
        $duration    = trim($_POST['duration']);
        $price       = (float)$_POST['price'];

        $stmt = mysqli_prepare($conn, "UPDATE courses SET name=?, category=?, description=?, duration=?, price=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssdi", $name, $category, $description, $duration, $price, $id);
        mysqli_stmt_execute($stmt);
        $success = 'Course updated successfully.';

    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM courses WHERE id = $id");
        $success = 'Course deleted.';
    }
}

$edit_course = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE id = $id");
    $edit_course = mysqli_fetch_assoc($result);
}

$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY id");

require_once '../includes/header.php';
?>

<div class="container my-5">
    <h2>Manage Courses</h2>
    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">← Back to Dashboard</a>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-8">
            <div class="card p-3">
                <h5>All Courses</h5>
                <table class="table table-hover table-bordered">
                    <thead class="table-dark">
                        <tr><th>Name</th><th>Category</th><th>Duration</th><th>Price</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($course = mysqli_fetch_assoc($courses)): ?>
                        <tr>
                            <td><?php echo $course['name']; ?></td>
                            <td><?php echo $course['category']; ?></td>
                            <td><?php echo $course['duration']; ?></td>
                            <td><?php echo $course['price']; ?> JOD</td>
                            <td>
                                <a href="?edit=<?php echo $course['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this course?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    
        <div class="col-md-4">
            <div class="card p-3">
                <h5><?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h5>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_course ? 'edit' : 'add'; ?>">
                    <?php if ($edit_course): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_course['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="name" class="form-control" required
                               value="<?php echo $edit_course ? $edit_course['name'] : ''; ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" required
                               value="<?php echo $edit_course ? $edit_course['category'] : ''; ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"><?php echo $edit_course ? $edit_course['description'] : ''; ?></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration" class="form-control"
                               value="<?php echo $edit_course ? $edit_course['duration'] : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (JOD)</label>
                        <input type="number" name="price" class="form-control" step="0.01" required
                               value="<?php echo $edit_course ? $edit_course['price'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <?php echo $edit_course ? 'Update Course' : 'Add Course'; ?>
                    </button>
                    <?php if ($edit_course): ?>
                        <a href="manage-courses.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>