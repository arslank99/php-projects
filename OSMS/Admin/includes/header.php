<?php 

if (isset($_GET['filename'])) {
	$filename = $_GET['filename'];
}else {
	$url = basename($_SERVER['REQUEST_URI'], '?' . $_SERVER['QUERY_STRING']);
	$name2 =pathinfo($url, PATHINFO_FILENAME);
	$filename = $name2;
}

    define('TITLE',str_replace("-"," ",strtoupper($filename)));
    define('PAGE', $filename);


 ?>

<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="icon" type="image/x-icon" href="../images/favicon.icon">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Bootstrap Css-->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
	<!-- Font Awesome-->
	<link rel="stylesheet" href="../css/fontawesome/css/all.css">
	<!-- Google Font-->
	<link href="https://fonts.googleapis.com/css2?family=Noto+Serif&family=Open+Sans:wght@300;400;500&family=Raleway:wght@100;200;300;400&family=Ubuntu:wght@300&display=swap" rel="stylesheet">
	<!-- Shared site styles + admin-only styles (public index is unchanged) -->
	<link rel="stylesheet" href="../css/style.css">
	<link rel="stylesheet" href="../css/admin.css">
	<title><?php echo TITLE ?></title>
</head>
<body>

<!-- Start Navigation-->
<nav class="navbar navbar-expand-sm admin-topbar navbar-dark">
	<div class="container-fluid">
		<a class="navbar-brand" href="dashboard.php?filename=dashboard.php">OSMS</a>
	</div>
</nav>
<div class="container-fluid" id="Profile">
<div class="row">
<div class="col-md-2 admin-sidebar position-static d-print-none p-0">
	<nav class="navbar navbar-expand-sm admin-side-nav navbar-dark">
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mymenu">
		<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse ms-4" id="mymenu">
			<ul class="navbar-nav custom-nav flex-column">
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'dashboard') { echo 'active'; } ?>" href="dashboard.php?filename=dashboard.php">
					<i class="fas fa-chart-line mr-2"></i>Dashboard</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link  my-1 <?php if (PAGE === 'work-order') { echo 'active'; } ?>" href="work-order.php?filename=work-order.php">
					<i class="fab fa-accessible-icon mr-2"></i>Work Order</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'requests') { echo 'active'; } ?>" href="requests.php?filename=requests.php">
					<i class="fas fa-align-center mr-2"></i>Requests</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'assets') { echo 'active'; } ?>" href="assets.php?filename=assets.php">
					<i class="fas fa-database mr-2"></i>Assets</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'technician') { echo 'active'; } ?>" href="technician.php?filename=technician.php">
					<i class="fas fa-screwdriver mr-2"></i>Technician</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'requester') { echo 'active'; } ?>" href="requester.php?filename=requester.php">
					<i class="fas fa-users mr-2"></i>Requester</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'sell-report') { echo 'active'; } ?>" href="sell-report.php?filename=sell-report.php">
					<i class="fas fa-file mr-2"></i>Sell Report</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'work-report') { echo 'active'; } ?>" href="work-report.php?filename=work-report.php">
					<i class="fas fa-file mr-2"></i>Work Report</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link my-1 <?php if (PAGE === 'change-password') { echo 'active'; } ?>" href="change-password.php?filename=change-password.php">
					<i class="fas fa-key mr-2"></i>Change Password</a>
				</li>
				<li class="nav-item">
					<a class="p-2 nav-link" href="../logout.php"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
				</li>
			</ul>
		</div>
	</nav>
</div>

