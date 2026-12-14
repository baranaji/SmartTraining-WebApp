<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$days       = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$time_slots = ['09:00-11:00','11:30-13:30','14:00-16:00','16:30-18:30','19:00-21:00'];

$schedule_data = [];
$result = mysqli_query($conn, "SELECT * FROM schedule");
while ($row = mysqli_fetch_assoc($result)) {
    $schedule_data[$row['time_slot']][$row['day']] = $row['course_name'];
}
?>

<div class="page-header">
    <div class="container">
        <h1>Weekly Schedule</h1>
        <p>Today's column is highlighted in blue.</p>
    </div>
</div>

<div class="container my-5">
    <div class="table-responsive">
        <table class="table table-bordered table-schedule align-middle">
            <thead>
                <tr>
                    <th style="min-width:110px;">Time</th>
                    <?php foreach ($days as $index => $day): ?>
                    <th class="schedule-header text-center" data-col="<?php echo $index; ?>"><?php echo $day; ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($time_slots as $slot): ?>
                <tr>
                    <td class="fw-semibold text-muted small"><?php echo $slot; ?></td>
                    <?php foreach ($days as $index => $day): ?>
                    <td class="text-center small schedule-col-<?php echo $index; ?>">
                        <?php echo isset($schedule_data[$slot][$day]) ? $schedule_data[$slot][$day] : '<span class="text-muted">—</span>'; ?>
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="alert alert-secondary mt-3 small">
        <strong>Private Training</strong> sessions are available by appointment. Contact us at info@smarttraining.jo to book a slot.
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>