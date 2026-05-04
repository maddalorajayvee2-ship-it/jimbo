<h2 class="page-title">Create Schedule</h2>
<p class="page-subtitle">Set a new appointment for a patient.</p>

<form method="post" action="<?= htmlspecialchars($basePath) ?>/schedules/store">
    <label>Patient</label>
    <select name="patient_id" required>
        <?php foreach ($patients as $patient): ?>
            <option value="<?= (int) $patient['id'] ?>"><?= htmlspecialchars($patient['full_name']) ?></option>
        <?php endforeach; ?>
    </select>

    <div class="grid-2">
        <div>
            <label>Date</label>
            <input type="date" name="schedule_date" required>
        </div>
        <div>
            <label>Time</label>
            <input type="time" name="schedule_time" required>
        </div>
    </div>

    <label>Purpose</label>
    <textarea name="purpose" rows="3" placeholder="Vaccination, wound check-up, follow-up, etc."></textarea>

    <label>Status</label>
    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select>

    <div class="actions">
        <button class="btn btn-primary" type="submit">Save Schedule</button>
        <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/schedules">Cancel</a>
    </div>
</form>
