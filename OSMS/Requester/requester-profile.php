<?php
include "../database.php";
session_start();
if (empty($_SESSION['is_login'])) {
    header('location: requester-login.php');
    exit;
}
$email = $_SESSION['email'];
$stmt = mysqli_prepare($conn, "SELECT u_name FROM login_tb WHERE u_email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$userResult = mysqli_stmt_get_result($stmt);
$user = $userResult ? mysqli_fetch_assoc($userResult) : null;
$u_name = $user['u_name'] ?? 'Requester';
$msg = '';
if (isset($_POST['update'])) {
    $name = trim($_POST['rName'] ?? '');
    if ($name === '') {
        $msg = "<div class='alert alert-warning mt-3'>Name field cannot be empty.</div>";
    } else {
        $update = mysqli_prepare($conn, "UPDATE login_tb SET u_name = ? WHERE u_email = ?");
        mysqli_stmt_bind_param($update, "ss", $name, $email);
        if (mysqli_stmt_execute($update)) {
            $u_name = $name;
            $msg = "<div class='alert alert-success mt-3'>Your profile was updated successfully.</div>";
        } else {
            $msg = "<div class='alert alert-danger mt-3'>Unable to update your profile. Please try again.</div>";
        }
    }
}
$countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM submit_request WHERE s_email = ?");
mysqli_stmt_bind_param($countStmt, "s", $email);
mysqli_stmt_execute($countStmt);
$countResult = mysqli_stmt_get_result($countStmt);
$requestCount = (int)(mysqli_fetch_assoc($countResult)['total'] ?? 0);
$recentStmt = mysqli_prepare($conn, "SELECT s_id, s_information, s_date FROM submit_request WHERE s_email = ? ORDER BY s_id DESC LIMIT 5");
mysqli_stmt_bind_param($recentStmt, "s", $email);
mysqli_stmt_execute($recentStmt);
$recentRequests = mysqli_stmt_get_result($recentStmt);
include "includes/header.php";
?>
<div class="requester-content" id="requester-dashboard">
  <div class="requester-heading">
    <div><div class="requester-eyebrow">Your workspace</div><h1>Requester Dashboard</h1><p>Welcome back, <?php echo htmlspecialchars($u_name, ENT_QUOTES, 'UTF-8'); ?>. Manage your service requests and profile.</p></div>
    <a href="submit-request.php" class="btn btn-danger requester-action"><i class="fas fa-plus mr-2"></i>New request</a>
  </div>
  <div class="row requester-stats">
    <div class="col-md-6 col-xl-4 mb-4"><div class="requester-stat requester-stat-red"><div><span>Total requests</span><strong><?php echo $requestCount; ?></strong></div><i class="fas fa-clipboard-list"></i></div></div>
    <div class="col-md-6 col-xl-4 mb-4"><div class="requester-stat requester-stat-dark"><div><span>Account status</span><strong>Active</strong></div><i class="fas fa-user-check"></i></div></div>
    <div class="col-md-6 col-xl-4 mb-4"><div class="requester-stat requester-stat-grey"><div><span>Account type</span><strong>Requester</strong></div><i class="fas fa-user"></i></div></div>
  </div>
  <div class="row">
    <div class="col-lg-5 mb-4"><section class="requester-panel h-100"><div class="requester-panel-title"><div><div class="requester-eyebrow">Personal details</div><h2>My profile</h2></div><span class="requester-avatar"><i class="fas fa-user"></i></span></div>
      <form action="" method="POST">
        <div class="form-group"><label for="rEmail">Email address</label><input type="email" name="rEmail" id="rEmail" class="form-control" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" readonly></div>
        <div class="form-group"><label for="rName">Full name</label><input type="text" name="rName" id="rName" class="form-control" value="<?php echo htmlspecialchars($u_name, ENT_QUOTES, 'UTF-8'); ?>" required></div>
        <button type="submit" class="btn btn-danger requester-action" name="update"><i class="fas fa-save mr-2"></i>Save changes</button>
        <?php echo $msg; ?>
      </form>
    </section></div>
    <div class="col-lg-7 mb-4"><section class="requester-panel h-100"><div class="requester-panel-title"><div><div class="requester-eyebrow">Activity</div><h2>Recent requests</h2></div><a href="service-status.php" class="requester-text-link">View all <i class="fas fa-arrow-right ml-1"></i></a></div>
      <div class="table-responsive"><table class="table requester-table"><thead><tr><th>Request #</th><th>Request details</th><th>Date</th></tr></thead><tbody>
      <?php if ($recentRequests && mysqli_num_rows($recentRequests) > 0): while ($request = mysqli_fetch_assoc($recentRequests)): ?>
        <tr><td><span class="requester-id">#<?php echo (int)$request['s_id']; ?></span></td><td><?php echo htmlspecialchars($request['s_information'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($request['s_date'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
      <?php endwhile; else: ?><tr><td colspan="3" class="text-center text-muted py-4">You have not submitted any requests yet.</td></tr><?php endif; ?>
      </tbody></table></div>
      <a href="submit-request.php" class="requester-secondary-link"><i class="fas fa-plus-circle mr-2"></i>Submit your first or next request</a>
    </section></div>
  </div>
</div>
<?php include "includes/footer.php"; ?>
