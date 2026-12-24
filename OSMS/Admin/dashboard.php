<?php
session_start();
if (empty($_SESSION['is_adminlogin'])) {
    header('Location: admin-login.php');
    exit;
}
require_once __DIR__ . '/../database.php';
include __DIR__ . '/includes/header.php';

function admin_count(mysqli $conn, string $table): int {
    $allowed = ['submit_request', 'assign_work', 'technician_tb'];
    if (!in_array($table, $allowed, true)) return 0;
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$table`");
    $row = $result ? mysqli_fetch_assoc($result) : ['total' => 0];
    return (int)($row['total'] ?? 0);
}
$requestCount = admin_count($conn, 'submit_request');
$workCount = admin_count($conn, 'assign_work');
$technicianCount = admin_count($conn, 'technician_tb');
$requesters = mysqli_query($conn, "SELECT u_id, u_name, u_email FROM login_tb ORDER BY u_id DESC LIMIT 8");
?>
<main class="col-md-10 admin-page">
  <div class="mb-4">
    <div class="admin-eyebrow">Overview</div>
    <h1 class="h3 mb-1">Admin Dashboard</h1>
    <p class="text-muted mb-0">A quick overview of service activity and registered requesters.</p>
  </div>

  <div class="row">
    <div class="col-sm-6 col-xl-4 mb-4">
      <div class="card admin-stat stat-red">
        <div class="card-body d-flex justify-content-between">
          <div><div class="stat-label">Requests received</div><div class="stat-number"><?php echo $requestCount; ?></div></div>
          <i class="fas fa-clipboard-list stat-icon"></i>
        </div>
        <div class="card-footer"><a href="requests.php">View requests <i class="fas fa-arrow-right ml-1"></i></a></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-4">
      <div class="card admin-stat stat-charcoal">
        <div class="card-body d-flex justify-content-between">
          <div><div class="stat-label">Work assigned</div><div class="stat-number"><?php echo $workCount; ?></div></div>
          <i class="fas fa-tools stat-icon"></i>
        </div>
        <div class="card-footer"><a href="work-order.php">View work orders <i class="fas fa-arrow-right ml-1"></i></a></div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-4">
      <div class="card admin-stat stat-muted">
        <div class="card-body d-flex justify-content-between">
          <div><div class="stat-label">Technicians</div><div class="stat-number"><?php echo $technicianCount; ?></div></div>
          <i class="fas fa-user-cog stat-icon"></i>
        </div>
        <div class="card-footer"><a href="technician.php">View technicians <i class="fas fa-arrow-right ml-1"></i></a></div>
      </div>
    </div>
  </div>

  <section class="admin-panel mt-1">
    <div class="admin-panel-header">
      <div><div class="admin-eyebrow">Users</div><h3>Recent requesters</h3></div>
      <a href="requester.php" class="btn btn-danger btn-sm"><i class="fas fa-users mr-1"></i> Manage requesters</a>
    </div>
    <div class="admin-table-wrap">
      <table class="table table-hover">
        <thead><tr><th>Requester ID</th><th>Name</th><th>Email</th></tr></thead>
        <tbody>
        <?php if ($requesters && mysqli_num_rows($requesters) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($requesters)): ?>
          <tr>
            <td>#<?php echo (int)$row['u_id']; ?></td>
            <td><?php echo htmlspecialchars($row['u_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['u_email'], ENT_QUOTES, 'UTF-8'); ?></td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3" class="admin-empty">No requesters found yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
