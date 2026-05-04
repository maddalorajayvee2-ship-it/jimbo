<h2 class="page-title">Patient Scheduling</h2>
<p class="page-subtitle">Track and manage appointments and follow-ups.</p>
<?php $schedules = $schedules ?? []; ?>

<div class="toolbar">
    <a class="btn btn-primary" href="<?= htmlspecialchars($basePath) ?>/schedules/create">Add Schedule</a>
    <input class="search-input" type="search" data-table-search placeholder="Search schedule table...">
</div>

<table data-table>
    <thead>
    <tr>
        <th>Patient</th>
        <th>Date</th>
        <th>Time</th>
        <th>Purpose</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($schedules)): ?>
        <tr>
            <td class="empty-state" colspan="6">No schedules found.</td>
        </tr>
    <?php endif; ?>
    <?php foreach ($schedules as $schedule): ?>
        <tr>
            <td><?= htmlspecialchars($schedule['full_name']) ?></td>
            <td><?= htmlspecialchars($schedule['schedule_date']) ?></td>
            <td><?= htmlspecialchars($schedule['schedule_time']) ?></td>
            <td><?= htmlspecialchars($schedule['purpose']) ?></td>
            <td><?= htmlspecialchars($schedule['status']) ?></td>
            <td>
                <div class="actions">
                    <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/schedules/edit?id=<?= (int) $schedule['id'] ?>">Edit</a>
                    <form class="inline" method="post" action="<?= htmlspecialchars($basePath) ?>/schedules/delete" data-confirm="Delete this schedule entry?">
                        <input type="hidden" name="id" value="<?= (int) $schedule['id'] ?>">
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
