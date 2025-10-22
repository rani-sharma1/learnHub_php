<?php
require 'includes/db.php';
session_start();
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$_POST['email']; $password=$_POST['password'];
  $stmt=$conn->prepare("SELECT user_id,name,password FROM users WHERE email=?");
  $stmt->bind_param('s',$email); $stmt->execute(); $res=$stmt->get_result();
  if($row=$res->fetch_assoc()){
    if(password_verify($password,$row['password'])){
      $_SESSION['user_id']=$row['user_id'];
      $_SESSION['user_name']=$row['name'];
      header('Location: index.php'); exit;
    } else $err='Invalid credentials';
  } else $err='No user found';
}
include 'includes/header.php';
?>


<section class="hero">
    <div class="background">
      <img src="img/Background.png" alt="background">
    </div>
  <div class="container">
  <h2>Login</h2>
  <?php if($err) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
  <form method="post">
    <label>Email</label><input name="email" type="email" placeholder="Enter your email" required>
    <label>Password</label><input name="password" type="password" placeholder="Enter your Password" required>
    <button class="btn" type="submit">Login</button>
  </form>
  <p>Don’t have an account? <a href="./register.php">Register</a></p>
</div>

  </section> 
<?php include 'includes/footer.php'; ?>