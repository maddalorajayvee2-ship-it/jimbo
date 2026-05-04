<h2 class="page-title">Create Patient Record</h2>
<p class="page-subtitle">Fill in the patient details below.</p>

<form method="post" action="<?= htmlspecialchars($basePath) ?>/patients/store">
    <label>Full Name</label>
    <input type="text" name="full_name" required>

    <div class="grid-2">
        <div>
            <label>Age</label>
            <input type="number" name="age" required>
        </div>
        <div>
            <label>Sex</label>
            <select name="sex" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
    </div>

    <label>Contact Number</label>
    <input type="text" name="contact_number" required>

    <label>Address</label>
    <textarea name="address" rows="3"></textarea>

    <label>Bite Details</label>
    <textarea name="bite_details" rows="3"></textarea>

    <label>Medical Notes</label>
    <textarea name="medical_notes" rows="3"></textarea>

    <label>Patient File / Document Path</label>
    <input type="text" name="document_path" placeholder="e.g. uploads/patients/john_doe.pdf">

    <div class="actions">
        <button class="btn btn-primary" type="submit">Save Patient</button>
        <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/patients">Cancel</a>
    </div>
</form>
