<?php
session_start();
if (empty($_SESSION['is_adminlogin'])) {
    header('Location: admin-login.php');
    exit;
}
require_once __DIR__ . '/../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $deleteId = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
    if ($deleteId) {
        $stmt = mysqli_prepare($conn, 'DELETE FROM login_tb WHERE u_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $deleteId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: requester.php?deleted=1');
        exit;
    }
}
include __DIR__ . '/includes/header.php';
$result = mysqli_query($conn, 'SELECT u_id, u_name, u_email FROM login_tb ORDER BY u_id DESC');
?>
<main class="col-md-10 admin-page">
  <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
    <div><div class="admin-eyebrow">User management</div><h1 class="h3 mb-1">Requesters</h1><p class="text-muted mb-0">View and manage registered requester accounts.</p></div>
    <a href="requester-add.php" class="btn btn-primary mt-2"><i class="fas fa-user-plus mr-1"></i> Add requester</a>
  </div>
  <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Requester deleted successfully.</div><?php endif; ?>
  <section class="admin-panel">
    <div class="admin-panel-header"><h3>All requesters</h3><span class="badge badge-light"><?php echo $result ? mysqli_num_rows($result) : 0; ?> records</span></div>
    <div class="admin-table-wrap">
      <table class="table table-hover">
        <thead><tr><th>Requester ID</th><th>Name</th><th>Email</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td>#<?php echo (int)$row['u_id']; ?></td>
            <td><?php echo htmlspecialchars($row['u_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($row['u_email'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="text-right text-nowrap">
              <form action="requester-update.php" method="post" class="d-inline">
                <input type="hidden" name="id" value="<?php echo (int)$row['u_id']; ?>">
                <button type="submit" name="edit" value="1" class="btn btn-sm btn-outline-primary" aria-label="Edit requester"><i class="fas fa-pen"></i></button>
              </form>
              <form action="requester.php" method="post" class="d-inline" onsubmit="return confirm('Delete this requester? This cannot be undone.');">
                <input type="hidden" name="delete" value="<?php echo (int)$row['u_id']; ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Delete requester"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4" class="admin-empty">No requester accounts found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
