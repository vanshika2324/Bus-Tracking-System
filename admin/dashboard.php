<?php
require_once __DIR__ . '/../includes/db.php';

$page_title = 'Dashboard';
$active_page = 'dashboard';

$total_drivers = (int) $pdo->query('SELECT COUNT(*) FROM drivers')->fetchColumn();
$total_routes = (int) $pdo->query('SELECT COUNT(*) FROM routes')->fetchColumn();
$total_buses = (int) $pdo->query('SELECT COUNT(*) FROM buses')->fetchColumn();
$active_buses = (int) $pdo->query("SELECT COUNT(*) FROM buses WHERE status = 'Active'")->fetchColumn();

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon"><i class="bi bi-person-badge"></i></div>
            <strong><?php echo $total_drivers; ?></strong>
            <span>Total Drivers</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon" style="background: var(--accent);"><i class="bi bi-bus-front"></i></div>
            <strong><?php echo $total_buses; ?></strong>
            <span>Total Buses</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon" style="background: var(--warning);"><i class="bi bi-signpost-2"></i></div>
            <strong><?php echo $total_routes; ?></strong>
            <span>Total Routes</span>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <section class="content-card h-100">
            <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <h2 class="h5 fw-bold mb-1">Quick Workflow</h2>
                    <p class="text-secondary mb-0">Keep the college transport list ready for students.</p>
                </div>
                <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/admin/buses.php"><i class="bi bi-plus-lg me-1"></i> Add Bus</a>
            </div>
            <div class="row g-3">
                <div class="col-sm-4">
                    <div class="p-3 border rounded-3 h-100">
                        <i class="bi bi-person-plus fs-3 text-primary"></i>
                        <h3 class="h6 fw-bold mt-2">Create Drivers</h3>
                        <p class="small text-secondary mb-0">Save driver phone, license, and address.</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-3 border rounded-3 h-100">
                        <i class="bi bi-map fs-3 text-success"></i>
                        <h3 class="h6 fw-bold mt-2">Create Routes</h3>
                        <p class="small text-secondary mb-0">Add start, end, and stops for each route.</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="p-3 border rounded-3 h-100">
                        <i class="bi bi-link-45deg fs-3 text-warning"></i>
                        <h3 class="h6 fw-bold mt-2">Paste Map Links</h3>
                        <p class="small text-secondary mb-0">Students open the saved Google Maps link.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="content-card h-100">
            <h2 class="h5 fw-bold mb-3">Bus Availability</h2>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span>Active buses</span>
                <strong><?php echo $active_buses; ?></strong>
            </div>
            <div class="progress mb-3" style="height: 10px;">
                <div class="progress-bar" style="width: <?php echo $total_buses ? round(($active_buses / $total_buses) * 100) : 0; ?>%;"></div>
            </div>
            <a class="btn btn-outline-primary w-100" href="<?php echo BASE_URL; ?>/student/index.php" target="_blank"><i class="bi bi-eye me-1"></i> Open Student View</a>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
