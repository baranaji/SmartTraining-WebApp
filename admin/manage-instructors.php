<?php
$root = '../';
require_once '../config/db.php';
require_once '../includes/auth.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'add') {
        $full_name = trim($_POST['full_name']);
        $role      = trim($_POST['role']);
        $bio       = trim($_POST['bio']);
        $details   = trim($_POST['details']);

        $stmt = mysqli_prepare($conn, "INSERT INTO instructors (full_name, role, bio, details) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $full_name, $role, $bio, $details);
        mysqli_stmt_execute($stmt);
        $success = 'Instructor added successfully.';

    } elseif ($action === 'edit') {
        $id        = (int)$_POST['id'];
        $full_name = trim($_POST['full_name']);
        $role      = trim($_POST['role']);
        $bio       = trim($_POST['bio']);
        $details   = trim($_POST['details']);

        $stmt = mysqli_prepare($conn, "UPDATE instructors SET full_name=?, role=?, bio=?, details=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $role, $bio, $details, $id);
        mysqli_stmt_execute($stmt);
        $success = 'Instructor updated successfully.';

    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM instructors WHERE id = $id");
        $success = 'Instructor deleted.';
    }
}

$edit_instructor = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM instructors WHERE id = $id");
    $edit_instructor = mysqli_fetch_assoc($result);
}

$instructors = mysqli_query($conn, "SELECT * FROM instructors ORDER BY id");

require_once '../includes/header.php';
?>

<div class="container my-5">
    <h2>Manage Instructors</h2>
    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">← Back to Dashboard</a>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card p-3">
                <h5>All Instructors</h5>
                <table class="table table-hover table-bordered">
                    <thead class="table-dark">
                        <tr><th>Name</th><th>Role</th><th>Details</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($inst = mysqli_fetch_assoc($instructors)): ?>
                        <tr>
                            <td><?php echo $inst['full_name']; ?></td>
                            <td><?php echo $inst['role']; ?></td>
                            <td><?php echo $inst['details']; ?></td>
                            <td>
                                <a href="?edit=<?php echo $inst['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this instructor?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $inst['id']; ?>">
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
                <h5><?php echo $edit_instructor ? 'Edit Instructor' : 'Add Instructor'; ?></h5>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_instructor ? 'edit' : 'add'; ?>">
                    <?php if ($edit_instructor): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_instructor['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required
                               value="<?php echo $edit_instructor ? $edit_instructor['full_name'] : ''; ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Role / Title</label>
                        <input type="text" name="role" class="form-control" required
                               value="<?php echo $edit_instructor ? $edit_instructor['role'] : ''; ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="2"><?php echo $edit_instructor ? $edit_instructor['bio'] : ''; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Qualifications</label>
                        <input type="text" name="details" class="form-control"
                               value="<?php echo $edit_instructor ? $edit_instructor['details'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <?php echo $edit_instructor ? 'Update Instructor' : 'Add Instructor'; ?>
                    </button>
                    <?php if ($edit_instructor): ?>
                        <a href="manage-instructors.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>