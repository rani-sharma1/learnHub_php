<?php 
include('includes/header.php'); 
include('includes/navbar.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $fee = $_POST['fee'];


    $stmt = $conn->prepare("INSERT INTO courses (name, duration, fee) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $duration, $fee);
    $stmt->execute();
    header("Location: manage_courses.php");
    exit;
}
?>

<div class="card p-4">
  <h5>Add New Course</h5>
  <form method="post">
    <label class="form-label mt-2">Course Name</label>
    <input type="text" name="name" class="form-control" required>

    <label class="form-label mt-2">Duration</label>
    <input type="text" name="duration" class="form-control" placeholder="e.g. 3 months" required>

    <label class="form-label mt-2">Fee (₹)</label>
    <input type="number" name="fee" class="form-control" required>

    <button class="btn btn-success mt-3" type="submit">Save</button>
  </form>
</div>

<?php
include('includes/scripts.php'); 
include('includes/footer.php');

?>                
       
   
