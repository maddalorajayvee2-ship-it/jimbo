<h2 class="page-title">Patient File Management</h2>
<p class="page-subtitle">Create, edit, and monitor patient records.</p>
<?php $patients = $patients ?? []; ?>

<div class="toolbar">
    <a class="btn btn-primary" href="<?= htmlspecialchars($basePath) ?>/patients/create">Add Patient</a>
    <input class="search-input" type="search" data-table-search placeholder="Search patient table...">
</div>

<table data-table>
    <thead>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Sex</th>
        <th>Contact</th>
        <th>Document/File Path</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($patients)): ?>
        <tr>
            <td class="empty-state" colspan="6">No patient records found.</td>
        </tr>
    <?php endif; ?>
    <?php foreach ($patients as $patient): ?>
        <tr>
            <td><?= htmlspecialchars($patient['full_name']) ?></td>
            <td><?= (int) $patient['age'] ?></td>
            <td><?= htmlspecialchars($patient['sex']) ?></td>
            <td><?= htmlspecialchars($patient['contact_number']) ?></td>
            <td><?= htmlspecialchars($patient['document_path']) ?></td>
            <td>
                <div class="actions">
                    <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/patients/edit?id=<?= (int) $patient['id'] ?>">Edit</a>
                    <form class="inline" method="post" action="<?= htmlspecialchars($basePath) ?>/patients/delete" data-confirm="Delete this patient record?">
                        <input type="hidden" name="id" value="<?= (int) $patient['id'] ?>">
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
