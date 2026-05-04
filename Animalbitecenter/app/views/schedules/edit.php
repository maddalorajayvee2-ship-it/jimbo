<h2 class="page-title">Edit Schedule</h2>
<p class="page-subtitle">Update an existing appointment record.</p>

<form method="post" action="<?= htmlspecialchars($basePath) ?>/schedules/update">
    <input type="hidden" name="id" value="<?= (int) $schedule['id'] ?>">

    <label>Patient</label>
    <select name="patient_id" required>
        <?php foreach ($patients as $patient): ?>
            <option value="<?= (int) $patient['id'] ?>" <?= (int) $schedule['patient_id'] === (int) $patient['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($patient['full_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div class="grid-2">
        <div>
            <label>Date</label>
            <input type="date" name="schedule_date" value="<?= htmlspecialchars($schedule['schedule_date']) ?>" required>
        </div>
        <div>
            <label>Time</label>
            <input type="time" name="schedule_time" value="<?= htmlspecialchars(substr($schedule['schedule_time'], 0, 5)) ?>" required>
        </div>
    </div>

    <label>Purpose</label>
    <textarea name="purpose" rows="3"><?= htmlspecialchars($schedule['purpose']) ?></textarea>

    <label>Status</label>
    <select name="status" required>
        <option value="Pending" <?= $schedule['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Completed" <?= $schedule['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
        <option value="Cancelled" <?= $schedule['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
    </select>

    <div class="actions">
        <button class="btn btn-primary" type="submit">Update Schedule</button>
        <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/schedules">Cancel</a>
    </div>
</form>
