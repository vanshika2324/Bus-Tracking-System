<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$page_title = 'Manage Buses';
$active_page = 'buses';
$edit_bus = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM buses WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit_bus = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM buses WHERE id = ?');
    $stmt->execute([(int) $_GET['delete']]);
    flash('success', 'Bus deleted successfully.');
    redirect('/admin/buses.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $bus_number = clean_input($_POST['bus_number'] ?? '');
    $bus_name = clean_input($_POST['bus_name'] ?? '');
    $route_id = (int) ($_POST['route_id'] ?? 0);
    $driver_id = (int) ($_POST['driver_id'] ?? 0);
    $maps_link = clean_input($_POST['maps_link'] ?? '');
    $bus_timing = clean_input($_POST['bus_timing'] ?? '');
    $status = clean_input($_POST['status'] ?? 'Active');

    if ($bus_number === '' || $bus_name === '' || $route_id <= 0 || $driver_id <= 0 || $maps_link === '' || $bus_timing === '') {
        flash('danger', 'Please fill all required bus fields.');
    } elseif (!is_valid_url($maps_link)) {
        flash('danger', 'Please enter a valid Google Maps shared location URL.');
    } elseif (!in_array($status, ['Active', 'Inactive'], true)) {
        flash('danger', 'Invalid bus status selected.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE buses SET bus_number = ?, bus_name = ?, route_id = ?, driver_id = ?, maps_link = ?, bus_timing = ?, status = ? WHERE id = ?');
        $stmt->execute([$bus_number, $bus_name, $route_id, $driver_id, $maps_link, $bus_timing, $status, $id]);
        flash('success', 'Bus updated successfully.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO buses (bus_number, bus_name, route_id, driver_id, maps_link, bus_timing, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$bus_number, $bus_name, $route_id, $driver_id, $maps_link, $bus_timing, $status]);
        flash('success', 'Bus added successfully.');
    }

    redirect('/admin/buses.php');
}

$drivers = $pdo->query('SELECT * FROM drivers ORDER BY driver_name ASC')->fetchAll();
$routes = $pdo->query('SELECT * FROM routes ORDER BY route_name ASC')->fetchAll();

$route_filter = (int) ($_GET['route_filter'] ?? 0);
$search = clean_input($_GET['search'] ?? '');

$sql = 'SELECT buses.*, routes.route_name, drivers.driver_name, drivers.contact_number
        FROM buses
        JOIN routes ON routes.id = buses.route_id
        JOIN drivers ON drivers.id = buses.driver_id';
$conditions = [];
$params = [];

if ($route_filter > 0) {
    $conditions[] = 'buses.route_id = ?';
    $params[] = $route_filter;
}

if ($search !== '') {
    $conditions[] = '(buses.bus_number LIKE ? OR buses.bus_name LIKE ? OR routes.route_name LIKE ? OR drivers.driver_name LIKE ?)';
    $term = '%' . $search . '%';
    array_push($params, $term, $term, $term, $term);
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY buses.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$buses = $stmt->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="row g-3">
    <div class="col-xl-4">
        <section class="content-card">
            <h2 class="h5 fw-bold mb-3"><?php echo $edit_bus ? 'Edit Bus' : 'Add Bus'; ?></h2>
            <?php if (!$drivers || !$routes): ?>
                <div class="alert alert-warning">Add at least one driver and one route before creating a bus.</div>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="id" value="<?php echo e($edit_bus['id'] ?? 0); ?>">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">Bus Number *</label>
                        <input class="form-control" name="bus_number" value="<?php echo e($edit_bus['bus_number'] ?? ''); ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Bus Name *</label>
                        <input class="form-control" name="bus_name" value="<?php echo e($edit_bus['bus_name'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label">Route *</label>
                    <select class="form-select" name="route_id" required>
                        <option value="">Select route</option>
                        <?php foreach ($routes as $route): ?>
                            <option value="<?php echo $route['id']; ?>" <?php echo (($edit_bus['route_id'] ?? '') == $route['id']) ? 'selected' : ''; ?>>
                                <?php echo e($route['route_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mt-3">
                    <label class="form-label">Assigned Driver *</label>
                    <select class="form-select" name="driver_id" required>
                        <option value="">Select driver</option>
                        <?php foreach ($drivers as $driver): ?>
                            <option value="<?php echo $driver['id']; ?>" <?php echo (($edit_bus['driver_id'] ?? '') == $driver['id']) ? 'selected' : ''; ?>>
                                <?php echo e($driver['driver_name'] . ' - ' . $driver['contact_number']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mt-3">
                    <label class="form-label">Google Maps Live Location Link *</label>
                    <input class="form-control" name="maps_link" type="url" value="<?php echo e($edit_bus['maps_link'] ?? ''); ?>" placeholder="https://maps.app.goo.gl/xxxxx" required>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-sm-7">
                        <label class="form-label">Bus Timing *</label>
                        <input class="form-control" name="bus_timing" value="<?php echo e($edit_bus['bus_timing'] ?? ''); ?>" placeholder="8:00 AM - 4:30 PM" required>
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="status">
                            <option value="Active" <?php echo (($edit_bus['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo (($edit_bus['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Save Bus</button>
                    <?php if ($edit_bus): ?>
                        <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/buses.php">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>
    </div>
    <div class="col-xl-8">
        <section class="content-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">All Buses</h2>
                <form class="d-flex flex-wrap gap-2" method="get">
                    <select class="form-select" name="route_filter" style="width: 180px;">
                        <option value="0">All routes</option>
                        <?php foreach ($routes as $route): ?>
                            <option value="<?php echo $route['id']; ?>" <?php echo $route_filter === (int) $route['id'] ? 'selected' : ''; ?>><?php echo e($route['route_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input class="form-control" name="search" value="<?php echo e($search); ?>" placeholder="Search buses">
                    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th>Bus</th>
                        <th>Route</th>
                        <th>Driver</th>
                        <th>Timing</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($buses as $bus): ?>
                        <tr>
                            <td>
                                <strong><?php echo e($bus['bus_number']); ?></strong><br>
                                <span class="text-secondary small"><?php echo e($bus['bus_name']); ?></span>
                            </td>
                            <td><?php echo e($bus['route_name']); ?></td>
                            <td>
                                <?php echo e($bus['driver_name']); ?><br>
                                <span class="text-secondary small"><?php echo e($bus['contact_number']); ?></span>
                            </td>
                            <td><?php echo e($bus['bus_timing']); ?></td>
                            <td><span class="status-badge status-<?php echo strtolower(e($bus['status'])); ?>"><?php echo e($bus['status']); ?></span></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn btn-sm btn-success" href="<?php echo e($bus['maps_link']); ?>" target="_blank" rel="noopener" data-bs-toggle="tooltip" title="Open map"><i class="bi bi-geo-alt"></i></a>
                                    <a class="btn btn-sm btn-outline-primary" href="?edit=<?php echo $bus['id']; ?>" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a class="btn btn-sm btn-outline-danger" href="?delete=<?php echo $bus['id']; ?>" onclick="return confirm('Delete this bus?')" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$buses): ?>
                        <tr><td colspan="6" class="empty-state">No buses found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
