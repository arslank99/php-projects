<?php
$regmsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Register'])) {
    $user_name     = trim((string) ($_POST['rName'] ?? ''));
    $user_email    = trim((string) ($_POST['rEmail'] ?? ''));
    $user_password = (string) ($_POST['rPassword'] ?? '');

    if ($user_name === '' || $user_email === '' || $user_password === '') {
        $regmsg = '<div class="alert alert-warning mt-2">All Fields Are Required</div>';
    } elseif (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $regmsg = '<div class="alert alert-warning mt-2">Please Enter a Valid Email Address</div>';
    } else {
        $checkStmt = mysqli_prepare($conn, 'SELECT u_email FROM login_tb WHERE u_email = ? LIMIT 1');
        mysqli_stmt_bind_param($checkStmt, 's', $user_email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $regmsg = '<div class="alert alert-warning mt-2">Email Is Already Taken</div>';
        } else {
            $passwordHash = password_hash($user_password, PASSWORD_DEFAULT);
            $insertStmt = mysqli_prepare(
                $conn,
                'INSERT INTO login_tb (u_name, u_email, u_password) VALUES (?, ?, ?)'
            );
            mysqli_stmt_bind_param($insertStmt, 'sss', $user_name, $user_email, $passwordHash);

            if (mysqli_stmt_execute($insertStmt)) {
                $regmsg = '<div class="alert alert-success mt-2">User Email Successfully Created</div>';
            } else {
                $regmsg = '<div class="alert alert-danger mt-2">Unable to Create</div>';
            }
            mysqli_stmt_close($insertStmt);
        }
        mysqli_stmt_close($checkStmt);
    }
}
?>

<!-- Start Registration form -->
<div class="container mt-5 text-center" id="Register">
     <div class="row">
          <div class="col-md-12" style="font-family: 'Ubuntu', sans-serif;">
               <h2>Registration Form</h2>
          </div>
     </div>
</div>
<div class="container mt-3">
     <div class="row">
          <div class="col-md-3"></div>
          <div class="col-md-6">
               <form action="#Register" method="POST" class="shadow-lg p-4">
                    <div class="form-group">
                         <i class="fa fa-user"></i>
                         <strong><label for="rName">Name</label></strong>
                         <input type="text" id="rName" class="form-control mt-1" placeholder="Name" name="rName" value="<?php echo htmlspecialchars($_POST['rName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="form-group mt-2">
                         <i class="fa fa-envelope"></i>
                         <strong><label for="email">Email</label></strong>
                         <input type="email" id="email" class="form-control mt-1" placeholder="Email" name="rEmail" value="<?php echo htmlspecialchars($_POST['rEmail'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                         <small class="form-text">We'll never share your email with anyone else.</small>
                    </div>
                    <div class="form-group mt-2">
                         <i class="fa fa-key"></i>
                         <strong><label for="password">Password</label></strong>
                         <input type="password" id="password" class="form-control mt-1" placeholder="Password" name="rPassword" required>
                    </div>
                    <div class="form-group">
                         <button type="submit" name="Register" class="btn btn-outline-danger mt-5 shadow-sm" style="width:100%;">Sign Up</button>
                         <?php echo $regmsg; ?>
                         <em style="font-size:11px;">Note - By clicking Sign up you agree to our terms, Data Policy and Cookie Policy</em>
                    </div>
               </form>
          </div>
          <div class="col-md-3"></div>
     </div>
</div>
<!-- Start Registration form end -->