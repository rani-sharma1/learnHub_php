<?php
include './includes/db.php';
include './includes/header.php';
include('includes/navbar.php');

$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$sql = "SELECT * FROM courses WHERE course_name LIKE ?";
$stmt = $conn->prepare($sql);
$param = "%$search%";
$stmt->bind_param("s", $param);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="card shadow-sm">
  <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Course</h5>
    <a href="add_course.php" class="btn btn-light btn-sm">+ ADD</a>
  </div>
  <div class="card-body">
    <form class="d-flex mb-3" method="get">
      <input type="text" name="search" class="form-control w-25 me-2" placeholder="Enter Course Name" value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-primary" type="submit">SEARCH</button>
    </form>
    <table class="table table-bordered text-center align-middle">
      <thead class="table-light">
        <tr>
          <th>Sr. No</th>
          <th>Name</th>
          <th>Duration</th>
          <th>Fee</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $i = 1;
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$i}</td>
                  <td>{$row['name_course']}<br><a href='#' class='text-primary text-decoration-none'><i class='bi bi-file-earmark-text'></i> Chapters</a></td>
                  <td>{$row['duration']}</td>
                  <td>₹ {$row['fee']}</td>
                  <td>
                    <a href='edit_course.php?id={$row['id']}' class='btn btn-sm btn-outline-info'>✏ EDIT</a>
                    <a href='delete_course.php?id={$row['id']}' class='btn btn-sm btn-outline-danger'>✖ DELETE</a>
                  </td>
                </tr>";
          $i++;
      }
      ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '/includes/footer.php'; ?>
