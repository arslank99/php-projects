<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/database.php';

if (isset($_GET['page']) && $_GET['page'] !== '') {
    $pagename = basename((string) $_GET['page']);
} else {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
    $pagename = pathinfo(basename($requestPath), PATHINFO_FILENAME);
}

$pagename = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $pagename);
if ($pagename === '') {
    $pagename = 'index';
}

if (!defined('TITLE')) {
    define('TITLE', str_replace('-', ' ', strtoupper($pagename)));
}
if (!defined('PAGE')) {
    define('PAGE', $pagename);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <link rel="icon" type="image/x-icon" href="images/favicon.ico">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- Bootstrap Css-->
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <!-- Font Awesome-->
     <link rel="stylesheet" href="css/all.min.css">
     <!-- Google Font-->
     <link href="https://fonts.googleapis.com/css2?family=Noto+Serif&family=Open+Sans:wght@300;400;500&family=Raleway:wght@100;200;300;400&family=Ubuntu:wght@300&display=swap" rel="stylesheet">
     <!-- Custom Css-->
     <link rel="stylesheet" href="css/style.css">
     <title><?php echo htmlspecialchars(TITLE, ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body>
<!-- Start Navigation-->
<nav class="navbar navbar-expand-sm bg-danger navbar-dark">
     <div class="container-fluid">
          <a class="navbar-brand" href="index.php">OSMS</a>
          <span class="navbar-text">Customer's Happiness is Our Aim</span>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mymenu">
               <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse ms-4" id="mymenu">
               <ul class="navbar-nav custom-nav">
                    <li class="nav-item">
                         <a class="nav-link" href="index.php?page=index">Home</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link" href="#Services">Services</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link" href="#Register">Registration</a>
                    </li>
                    <?php if (!empty($_SESSION['is_login']) || !empty($_SESSION['is_adminlogin'])): ?>
                    <li class="nav-item">
                         <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                         <a class="nav-link" href="Requester/requester-login.php">Login</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                         <a class="nav-link" href="#Contact">Contact</a>
                    </li>
               </ul>
          </div>
     </div>
</nav>
<!-- End Navigation-->