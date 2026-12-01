<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$page_title = 'Manage Drivers';
$active_page = 'drivers';
$edit_driver = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM drivers WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit_driver = $stmt->fetch();
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM drivers WHERE id = ?');
    try {
        $stmt->execute([(int) $_GET['delete']]);
        flash('success', 'Driver deleted successfully.');
    } catch (PDOException $e) {
        flash('danger', 'Driver cannot be deleted while assigned to a bus.');
    }
    redirect('/admin/drivers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $driver_name = clean_input($_POST['driver_name'] ?? '');
    $contact_number = clean_input($_POST['contact_number'] ?? '');
    $license_number = clean_input($_POST['license_number'] ?? '');
    $address = clean_input($_POST['address'] ?? '');

    if ($driver_name === '' || $contact_number === '' || $license_number === '') {
        flash('danger', 'Please fill all required driver fields.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE drivers SET driver_name = ?, contact_number = ?, license_number = ?, address = ? WHERE id = ?');
        $stmt->execute([$driver_name, $contact_number, $license_number, $address, $id]);
        flash('success', 'Driver updated successfully.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO drivers (driver_name, contact_number, license_number, address) VALUES (?, ?, ?, ?)');
        $stmt->execute([$driver_name, $contact_number, $license_number, $address]);
        flash('success', 'Driver added successfully.');
    }

    redirect('/admin/drivers.php');
}

$search = clean_input($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM drivers WHERE driver_name LIKE ? OR contact_number LIKE ? OR license_number LIKE ? ORDER BY id DESC');
    $term = '%' . $search . '%';
    $stmt->execute([$term, $term, $term]);
    $drivers = $stmt->fetchAll();
} else {
    $drivers = $pdo->query('SELECT * FROM drivers ORDER BY id DESC')->fetchAll();
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="row g-3">
    <div class="col-lg-4">
        <section class="content-card">
            <h2 class="h5 fw-bold mb-3"><?php echo $edit_driver ? 'Edit Driver' : 'Add Driver'; ?></h2>
            <form method="post">
                <input type="hidden" name="id" value="<?php echo e($edit_driver['id'] ?? 0); ?>">
                <div class="mb-3">
                    <label class="form-label">Driver Name *</label>
                    <input class="form-control" name="driver_name" value="<?php echo e($edit_driver['driver_name'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Number *</label>
                    <input class="form-control" name="contact_number" value="<?php echo e($edit_driver['contact_number'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">License Number *</label>
                    <input class="form-control" name="license_number" value="<?php echo e($edit_driver['license_number'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="3"><?php echo e($edit_driver['address'] ?? ''); ?></textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Save Driver</button>
                <?php if ($edit_driver): ?>
                    <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/drivers.php">Cancel</a>
                <?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-lg-8">
        <section class="content-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 fw-bold mb-0">All Drivers</h2>
                <form class="d-flex gap-2" method="get">
                    <input class="form-control" name="search" value="<?php echo e($search); ?>" placeholder="Search drivers">
                    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>License</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($drivers as $driver): ?>
                        <tr>
                            <td><?php echo e($driver['driver_name']); ?></td>
                            <td><?php echo e($driver['contact_number']); ?></td>
                            <td><?php echo e($driver['license_number']); ?></td>
                            <td><?php echo e($driver['address']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn btn-sm btn-outline-primary" href="?edit=<?php echo $driver['id']; ?>" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a class="btn btn-sm btn-outline-danger" href="?delete=<?php echo $driver['id']; ?>" onclick="return confirm('Delete this driver?')" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$drivers): ?>
                        <tr><td colspan="5" class="empty-state">No drivers found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
