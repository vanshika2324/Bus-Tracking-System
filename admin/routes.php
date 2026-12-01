<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$page_title = 'Manage Routes';
$active_page = 'routes';
$edit_route = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM routes WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit_route = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM routes WHERE id = ?');
    try {
        $stmt->execute([(int) $_GET['delete']]);
        flash('success', 'Route deleted successfully.');
    } catch (PDOException $e) {
        flash('danger', 'Route cannot be deleted while assigned to a bus.');
    }
    redirect('/admin/routes.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $route_name = clean_input($_POST['route_name'] ?? '');
    $start_location = clean_input($_POST['start_location'] ?? '');
    $end_location = clean_input($_POST['end_location'] ?? '');
    $stops = clean_input($_POST['stops'] ?? '');

    if ($route_name === '' || $start_location === '' || $end_location === '') {
        flash('danger', 'Please fill all required route fields.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE routes SET route_name = ?, start_location = ?, end_location = ?, stops = ? WHERE id = ?');
        $stmt->execute([$route_name, $start_location, $end_location, $stops, $id]);
        flash('success', 'Route updated successfully.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO routes (route_name, start_location, end_location, stops) VALUES (?, ?, ?, ?)');
        $stmt->execute([$route_name, $start_location, $end_location, $stops]);
        flash('success', 'Route added successfully.');
    }

    redirect('/admin/routes.php');
}

$routes = $pdo->query('SELECT * FROM routes ORDER BY id DESC')->fetchAll();
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="content-card">
            <h2 class="h5 fw-bold mb-3"><?php echo $edit_route ? 'Edit Route' : 'Add Route'; ?></h2>
            <form method="post">
                <input type="hidden" name="id" value="<?php echo e($edit_route['id'] ?? 0); ?>">
                <div class="mb-3">
                    <label class="form-label">Route Name *</label>
                    <input class="form-control" name="route_name" value="<?php echo e($edit_route['route_name'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Start Location *</label>
                    <input class="form-control" name="start_location" value="<?php echo e($edit_route['start_location'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">End Location *</label>
                    <input class="form-control" name="end_location" value="<?php echo e($edit_route['end_location'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stops</label>
                    <textarea class="form-control" name="stops" rows="3" placeholder="Stop1, Stop2, Stop3"><?php echo e($edit_route['stops'] ?? ''); ?></textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Save Route</button>
                <?php if ($edit_route): ?>
                    <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/routes.php">Cancel</a>
                <?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="content-card">
            <h2 class="h5 fw-bold mb-3">All Routes</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th>Route</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Stops</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($routes as $route): ?>
                        <tr>
                            <td><?php echo e($route['route_name']); ?></td>
                            <td><?php echo e($route['start_location']); ?></td>
                            <td><?php echo e($route['end_location']); ?></td>
                            <td><?php echo e($route['stops']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn btn-sm btn-outline-primary" href="?edit=<?php echo $route['id']; ?>" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a class="btn btn-sm btn-outline-danger" href="?delete=<?php echo $route['id']; ?>" onclick="return confirm('Delete this route?')" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$routes): ?>
                        <tr><td colspan="5" class="empty-state">No routes found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
