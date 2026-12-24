<?php
$contactMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $cName    = trim((string) ($_POST['name'] ?? ''));
    $cSubject = trim((string) ($_POST['subject'] ?? ''));
    $cEmail   = trim((string) ($_POST['email'] ?? ''));
    $cText    = trim((string) ($_POST['text'] ?? ''));

    if ($cName === '' || $cSubject === '' || $cEmail === '' || $cText === '') {
        $contactMsg = '<div class="alert alert-warning mt-3">Please fill in all fields.</div>';
    } elseif (!filter_var($cEmail, FILTER_VALIDATE_EMAIL)) {
        $contactMsg = '<div class="alert alert-warning mt-3">Please enter a valid email.</div>';
    } else {
        $contactMsg = '<div class="alert alert-success mt-3">Thank you! Your message has been received.</div>';
    }
}
?>
<!-- Contact Us -->
<div class="container text-center my-5" id="Contact">
     <div class="row">
          <div class="col-md-12">
               <h1>Contact Us</h1>
          </div>
     </div>
</div>
<div class="container">
     <div class="row">
          <div class="col-md-6 col-sm-12">
               <form action="#Contact" method="POST">
                    <input type="text" class="form-control" name="name" placeholder="Name" required><br>
                    <input type="text" class="form-control" name="subject" placeholder="Subject" required><br>
                    <input type="email" class="form-control" name="email" placeholder="Email" required><br>
                    <textarea class="form-control" rows="5" id="comment" name="text" placeholder="Write your message here" required></textarea><br>
                    <input type="submit" class="btn btn-danger" value="send" name="submit"><br>
                    <?php echo $contactMsg; ?>
               </form>
          </div>
          <div class="col-md-6 col-sm-12 text-center">
               <strong>Headquarter:</strong><br>
               OSMS pvt Ltd,<br>
               Shalimar Link Road,<br>
               Lahore - 34364 <br>
               phone: +92333-4444456<br>
               <a href="https://www.osms.com" target="_blank" rel="noopener noreferrer">www.osms.com</a><br>
               <br><br>
               <strong>Branch Office:</strong><br>
               OSMS pvt Ltd,<br>
               Liberty Market,<br>
               Lahore - 34364 <br>
               phone: +92333-4444456 <br>
               <a href="https://www.osms.com" target="_blank" rel="noopener noreferrer">www.osms.com</a><br>
               <br><br>
          </div>
     </div>
</div>
<!-- Contact us end -->