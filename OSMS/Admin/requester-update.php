<?php
session_start();
if (empty($_SESSION['is_adminlogin'])) {
    header('Location: admin-login.php');
    exit;
}
require_once __DIR__ . '/../database.php';
$msg = '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = filter_input(INPUT_POST, 'uid', FILTER_VALIDATE_INT);
    $name = trim($_POST['uname'] ?? '');
    $email = trim($_POST['uemail'] ?? '');
    $password = $_POST['upassword'] ?? '';
    if (!$id || $name === '' || $email === '' || $password === '') {
        $msg = '<div class="alert alert-warning mt-3">Please fill in all fields.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = '<div class="alert alert-warning mt-3">Please enter a valid email address.</div>';
    } else {
        $stmt = mysqli_prepare($conn, 'UPDATE login_tb SET u_name = ?, u_email = ?, u_password = ? WHERE u_id = ?');
        mysqli_stmt_bind_param($stmt, 'sssi', $name, $email, $password, $id);
        $ok = mysqli_stmt_execute($stmt);
        $msg = $ok ? '<div class="alert alert-success mt-3">Requester updated successfully.</div>' : '<div class="alert alert-danger mt-3">Unable to update requester.</div>';
        mysqli_stmt_close($stmt);
    }
}
$row = null;
if ($id) {
    $stmt = mysqli_prepare($conn, 'SELECT u_id, u_name, u_email, u_password FROM login_tb WHERE u_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);
}
include __DIR__ . '/includes/header.php';
function esc($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<main class="col-md-10 admin-page">
  <div class="admin-eyebrow">User management</div><h1 class="h3 mb-1">Edit requester</h1>
  <p class="text-muted mb-4">Update requester account details.</p>
  <section class="admin-panel" style="max-width:720px">
    <?php if ($row): ?>
    <form method="post" action="requester-update.php">
      <input type="hidden" name="uid" value="<?php echo (int)$row['u_id']; ?>">
      <div class="form-group"><label for="uid-display">Requester ID</label><input id="uid-display" type="text" class="form-control" value="#<?php echo (int)$row['u_id']; ?>" readonly></div>
      <div class="form-group"><label for="uname">Requester name</label><input id="uname" type="text" class="form-control" name="uname" value="<?php echo esc($row['u_name']); ?>" maxlength="100" required></div>
      <div class="form-group"><label for="uemail">Email address</label><input id="uemail" type="email" class="form-control" name="uemail" value="<?php echo esc($row['u_email']); ?>" maxlength="100" required></div>
      <div class="form-group"><label for="upassword">Password</label><input id="upassword" type="password" class="form-control" name="upassword" value="<?php echo esc($row['u_password']); ?>" required></div>
      <div class="mt-4"><button type="submit" name="update" value="1" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save changes</button> <a href="requester.php" class="btn btn-light">Cancel</a></div>
      <?php echo $msg; ?>
    </form>
    <?php else: ?>
      <div class="admin-empty">Requester not found. <a href="requester.php">Return to requester list</a>.</div>
    <?php endif; ?>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
