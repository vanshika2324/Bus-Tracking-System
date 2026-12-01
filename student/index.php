<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Student Bus Tracking';
$search = clean_input($_GET['search'] ?? '');
$route_id = (int) ($_GET['route_id'] ?? 0);

$routes = $pdo->query('SELECT id, route_name FROM routes ORDER BY route_name ASC')->fetchAll();

$sql = 'SELECT buses.*, routes.route_name, routes.start_location, routes.end_location, drivers.driver_name, drivers.contact_number
        FROM buses
        JOIN routes ON routes.id = buses.route_id
        JOIN drivers ON drivers.id = buses.driver_id';
$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = '(buses.bus_number LIKE ? OR buses.bus_name LIKE ? OR routes.route_name LIKE ? OR drivers.driver_name LIKE ?)';
    $term = '%' . $search . '%';
    array_push($params, $term, $term, $term, $term);
}

if ($route_id > 0) {
    $conditions[] = 'buses.route_id = ?';
    $params[] = $route_id;
}

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= " ORDER BY FIELD(buses.status, 'Active', 'Inactive'), buses.bus_number ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$buses = $stmt->fetchAll();

require_once __DIR__ . '/../includes/public_header.php';
?>
<section class="student-hero">
    <div class="container">
        <p class="eyebrow text-white-50 mb-2">Student Bus Tracking</p>
        <h1>Find your college bus and open its live Google Maps shared location.</h1>
        <p class="lead text-white-50 mb-0">Search by bus number, route, or driver name.</p>
    </div>
</section>

<main class="container pb-5">
    <section class="content-card search-panel mb-4">
        <form class="row g-3 align-items-end" method="get">
            <div class="col-lg-7">
                <label class="form-label">Search Bus</label>
                <input class="form-control form-control-lg" name="search" value="<?php echo e($search); ?>" placeholder="Bus number, route name, or driver name">
            </div>
            <div class="col-lg-3">
                <label class="form-label">Route</label>
                <select class="form-select form-select-lg" name="route_id">
                    <option value="0">All routes</option>
                    <?php foreach ($routes as $route): ?>
                        <option value="<?php echo $route['id']; ?>" <?php echo $route_id === (int) $route['id'] ? 'selected' : ''; ?>><?php echo e($route['route_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2">
                <button class="btn btn-primary btn-lg w-100" type="submit"><i class="bi bi-search me-1"></i> Search</button>
            </div>
        </form>
    </section>

    <div class="row g-3">
        <?php foreach ($buses as $bus): ?>
            <div class="col-md-6 col-xl-4">
                <article class="content-card h-100">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <p class="eyebrow mb-1"><?php echo e($bus['route_name']); ?></p>
                            <h2 class="h4 fw-bold mb-0"><?php echo e($bus['bus_number']); ?></h2>
                            <p class="text-secondary mb-0"><?php echo e($bus['bus_name']); ?></p>
                        </div>
                        <span class="status-badge status-<?php echo strtolower(e($bus['status'])); ?>"><?php echo e($bus['status']); ?></span>
                    </div>
                    <div class="border-top pt-3">
                        <div class="d-flex gap-2 mb-2">
                            <i class="bi bi-signpost-2 text-primary"></i>
                            <span><?php echo e($bus['start_location']); ?> to <?php echo e($bus['end_location']); ?></span>
                        </div>
                        <div class="d-flex gap-2 mb-2">
                            <i class="bi bi-person-badge text-success"></i>
                            <span><?php echo e($bus['driver_name']); ?></span>
                        </div>
                        <div class="d-flex gap-2 mb-3">
                            <i class="bi bi-clock text-warning"></i>
                            <span><?php echo e($bus['bus_timing']); ?></span>
                        </div>
                        <?php if ($bus['status'] === 'Active'): ?>
                            <a class="btn btn-success w-100" href="<?php echo e($bus['maps_link']); ?>" target="_blank" rel="noopener">
                                <i class="bi bi-geo-alt-fill me-1"></i> Track Bus
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled><i class="bi bi-pause-circle me-1"></i> Bus Inactive</button>
                        <?php endif; ?>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>

        <?php if (!$buses): ?>
            <div class="col-12">
                <section class="content-card empty-state">
                    <i class="bi bi-search fs-1 d-block mb-2"></i>
                    No matching buses found. Try another bus number, route, or driver name.
                </section>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/public_footer.php'; ?>
