<?php
require 'includes/db.php';
$success=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=$_POST['name']; $email=$_POST['email']; $message=$_POST['message'];
  if(!$name||!$email||!$message) $err='All fields required';
  else{
    $stmt=$conn->prepare("INSERT INTO enquiries (name,email,message) VALUES (?,?,?)");
    $stmt->bind_param('sss',$name,$email,$message);
    if($stmt->execute()) $success='Message sent';
    else $err='Failed to send';
  }
}
include 'includes/header.php';
?>
<section class="hero">
    <div class="background">
      <img src="img/Background.png" alt="background">
    </div>
    <div class="container"> 
  <h2>Contact Us</h2>
  <?php if($success) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>
  <?php if($err) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
  <form method="post">
    <label>Name</label><input name="name" placeholder="Enter your Name" required>
    <label>Email</label><input name="email" type="email" placeholder="Enter your Email" required>
    <label>Message</label><textarea name="message" placeholder="Enter your Email" required></textarea>
    <button class="btn" type="submit">Send</button>
  </form>
</div>
  </section> 

<?php include 'includes/footer.php'; ?>
