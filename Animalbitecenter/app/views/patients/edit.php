<h2 class="page-title">Edit Patient Record</h2>
<p class="page-subtitle">Update patient information and save changes.</p>

<form method="post" action="<?= htmlspecialchars($basePath) ?>/patients/update">
    <input type="hidden" name="id" value="<?= (int) $patient['id'] ?>">

    <label>Full Name</label>
    <input type="text" name="full_name" value="<?= htmlspecialchars($patient['full_name']) ?>" required>

    <div class="grid-2">
        <div>
            <label>Age</label>
            <input type="number" name="age" value="<?= (int) $patient['age'] ?>" required>
        </div>
        <div>
            <label>Sex</label>
            <select name="sex" required>
                <option value="Male" <?= $patient['sex'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $patient['sex'] === 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
        </div>
    </div>

    <label>Contact Number</label>
    <input type="text" name="contact_number" value="<?= htmlspecialchars($patient['contact_number']) ?>" required>

    <label>Address</label>
    <textarea name="address" rows="3"><?= htmlspecialchars($patient['address']) ?></textarea>

    <label>Bite Details</label>
    <textarea name="bite_details" rows="3"><?= htmlspecialchars($patient['bite_details']) ?></textarea>

    <label>Medical Notes</label>
    <textarea name="medical_notes" rows="3"><?= htmlspecialchars($patient['medical_notes']) ?></textarea>

    <label>Patient File / Document Path</label>
    <input type="text" name="document_path" value="<?= htmlspecialchars($patient['document_path']) ?>">

    <div class="actions">
        <button class="btn btn-primary" type="submit">Update Patient</button>
        <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/patients">Cancel</a>
    </div>
</form>
