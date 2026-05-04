<h2 class="page-title">Dashboard</h2>
<p class="page-subtitle">Welcome to your landing page dashboard for patient and schedule operations.</p>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Patient Records</h3>
        <p>View, create, and update patient files quickly.</p>
    </div>
    <div class="dashboard-card">
        <h3>Scheduling</h3>
        <p>Manage appointment dates, times, and visit status.</p>
    </div>
    <div class="dashboard-card">
        <h3>System Overview</h3>
        <p>Use the sidebar to navigate each module easily.</p>
    </div>
</div>

<div class="actions">
    <a class="btn btn-primary" href="<?= htmlspecialchars($basePath) ?>/patients">Manage Patients</a>
    <a class="btn btn-secondary" href="<?= htmlspecialchars($basePath) ?>/schedules">Manage Schedules</a>
</div>

<section class="facade" aria-label="Welcome facade">
    <div class="facade-copy">
        <div class="facade-kicker">Front desk view</div>
        <h3 class="facade-title">Welcome to the center</h3>
        <p class="facade-text">
            This area is your quick orientation space—use it like a clinic “facade” so visitors immediately
            understand what the system is for, while you jump into patients or scheduling on the right.
        </p>
    </div>
    <div class="facade-visual">
        <div class="facade-stripes" aria-hidden="true"></div>
        <div class="facade-card">
            <h4>Today at a glance</h4>
            <div class="facade-metrics">
                <div class="facade-metric">
                    <div class="label">Patient care</div>
                    <div class="value">Records</div>
                </div>
                <div class="facade-metric">
                    <div class="label">Clinic flow</div>
                    <div class="value">Schedules</div>
                </div>
            </div>
        </div>
    </div>
</section>
