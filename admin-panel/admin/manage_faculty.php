<?php
include './includes/db.php';
include './includes/header.php';
include('includes/navbar.php');

$sql = "SELECT * FROM faculty";
$result = $conn->query($sql);
?>

<div class="card shadow-sm">
  <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Faculty</h5>
    <a href="add_faculty.php" class="btn btn-light btn-sm">+ ADD</a>
  </div>
  <div class="card-body">
    <table class="table table-bordered text-center align-middle">
      <thead class="table-light">
        <tr>
          <th>Sr. No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Subject</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $i = 1;
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['subject']}</td>
                  <td>
                    <a href='edit_faculty.php?id={$row['id']}' class='btn btn-sm btn-outline-info'>✏ EDIT</a>
                    <a href='delete_faculty.php?id={$row['id']}' class='btn btn-sm btn-outline-danger'>✖ DELETE</a>
                  </td>
                </tr>";
          $i++;
      }
      ?>
      </tbody>
    </table>
  </div>
</div>

<?php include './includes/footer.php'; ?>