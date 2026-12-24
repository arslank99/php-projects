<?php
session_start();
if (empty($_SESSION['is_adminlogin'])) {
    header('Location: admin-login.php');
    exit;
}
require_once __DIR__ . '/../database.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['uname'] ?? '');
    $email = trim($_POST['uemail'] ?? '');
    $password = $_POST['upassword'] ?? '';
    if ($name === '' || $email === '' || $password === '') {
        $msg = '<div class="alert alert-warning mt-3">Please fill in all fields.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = '<div class="alert alert-warning mt-3">Please enter a valid email address.</div>';
    } else {
        $stmt = mysqli_prepare($conn, 'INSERT INTO login_tb (u_name, u_email, u_password) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $password);
        if (mysqli_stmt_execute($stmt)) {
            $msg = '<div class="alert alert-success mt-3">Requester added successfully.</div>';
        } else {
            $msg = '<div class="alert alert-danger mt-3">Unable to add requester. The email may already be in use.</div>';
        }
        mysqli_stmt_close($stmt);
    }
}
include __DIR__ . '/includes/header.php';
?>
<main class="col-md-10 admin-page">
  <div class="admin-eyebrow">User management</div><h1 class="h3 mb-1">Add requester</h1>
  <p class="text-muted mb-4">Create a new requester account.</p>
  <section class="admin-panel" style="max-width:720px">
    <form method="post" action="requester-add.php" autocomplete="off">
      <div class="form-group"><label for="uname">Requester name</label><input id="uname" type="text" class="form-control" name="uname" maxlength="100" required></div>
      <div class="form-group"><label for="uemail">Email address</label><input id="uemail" type="email" class="form-control" name="uemail" maxlength="100" required></div>
      <div class="form-group"><label for="upassword">Password</label><input id="upassword" type="password" class="form-control" name="upassword" required></div>
      <div class="mt-4"><button type="submit" class="btn btn-primary" name="add" value="1"><i class="fas fa-check mr-1"></i> Save requester</button> <a href="requester.php" class="btn btn-light">Cancel</a></div>
      <?php echo $msg; ?>
    </form>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
