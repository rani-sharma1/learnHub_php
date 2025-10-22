<?php
require 'includes/db.php';
session_start();
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  // basic validation
  if(!$name || !$email || !$password) $err='All fields required';
  else {
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows>0) $err='Email already registered';
    else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
      $stmt->bind_param('sss',$name,$email,$hash);
      if($stmt->execute()){
        $_SESSION['user_id']=$stmt->insert_id;
        $_SESSION['user_name']=$name;
        header('Location: index.php'); exit;
      } else $err='Registration failed';
    }
  }
}
include 'includes/header.php';
?>
<section class="hero">
    <div class="background">
      <img src="img/Background.png" alt="background">
    </div>
    <div class="container">
  <h2>CREATE AN ACCOUNT</h2>
  <?php if($err) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
   <form method="post">
    <label>Name</label><input name="name" placeholder="Enter your name"required>
    <label>Email</label><input name="email" type="email" placeholder="Enter your email" required>
    <label>Phone no.</label><input name="Phone no." placeholder="Enter your Phone no."required>
    <label>Password</label><input name="password" type="password" placeholder="Enter your password" required>
    <label>Confirm Password</label><input name="Confirm password" type="password" placeholder="Enter your confirm password" required>
    <button class="btn" type="submit">Create</button>
  </form>
  <p>Dor already have an account? <a href="./login.php">Login</a></p>
</div>

  </section> 
<?php include 'includes/footer.php'; ?>
