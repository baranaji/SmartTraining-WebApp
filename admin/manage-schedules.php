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
        $time_slot   = trim($_POST['time_slot']);
        $day         = trim($_POST['day']);
        $course_name = trim($_POST['course_name']);

        $stmt = mysqli_prepare($conn, "INSERT INTO schedule (time_slot, day, course_name) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $time_slot, $day, $course_name);
        mysqli_stmt_execute($stmt);
        $success = 'Schedule entry added.';

    } elseif ($action === 'edit') {
        $id          = (int)$_POST['id'];
        $time_slot   = trim($_POST['time_slot']);
        $day         = trim($_POST['day']);
        $course_name = trim($_POST['course_name']);

        $stmt = mysqli_prepare($conn, "UPDATE schedule SET time_slot=?, day=?, course_name=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $time_slot, $day, $course_name, $id);
        mysqli_stmt_execute($stmt);
        $success = 'Schedule entry updated.';

    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM schedule WHERE id = $id");
        $success = 'Schedule entry deleted.';
    }
}

$edit_entry = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM schedule WHERE id = $id");
    $edit_entry = mysqli_fetch_assoc($result);
}

$schedule = mysqli_query($conn, "SELECT * FROM schedule ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), time_slot");

require_once '../includes/header.php';
?>

<div class="container my-5">
    <h2>Manage Schedule</h2>
    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">← Back to Dashboard</a>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card p-3">
                <h5>All Schedule Entries</h5>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr><th>Day</th><th>Time Slot</th><th>Course</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php while ($entry = mysqli_fetch_assoc($schedule)): ?>
                            <tr>
                                <td><?php echo $entry['day']; ?></td>
                                <td><?php echo $entry['time_slot']; ?></td>
                                <td><?php echo $entry['course_name']; ?></td>
                                <td>
                                    <a href="?edit=<?php echo $entry['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this entry?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $entry['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5><?php echo $edit_entry ? 'Edit Entry' : 'Add Entry'; ?></h5>
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_entry ? 'edit' : 'add'; ?>">
                    <?php if ($edit_entry): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_entry['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label">Day</label>
                        <select name="day" class="form-select" required>
                            <?php
                            $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                            foreach ($days as $d) {
                                $selected = ($edit_entry && $edit_entry['day'] === $d) ? 'selected' : '';
                                echo "<option value='$d' $selected>$d</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Time Slot</label>
                        <select name="time_slot" class="form-select" required>
                            <?php
                            $slots = ['09:00-11:00','11:30-13:30','14:00-16:00','16:30-18:30','19:00-21:00'];
                            foreach ($slots as $s) {
                                $selected = ($edit_entry && $edit_entry['time_slot'] === $s) ? 'selected' : '';
                                echo "<option value='$s' $selected>$s</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="course_name" class="form-control" required
                               value="<?php echo $edit_entry ? $edit_entry['course_name'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <?php echo $edit_entry ? 'Update Entry' : 'Add Entry'; ?>
                    </button>
                    <?php if ($edit_entry): ?>
                        <a href="manage-schedules.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>