<?php
require 'includes/db.php';
include 'includes/header.php';
$res = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
?>
<section class="hero">
    <div class="background">
      <img src="img/Background.png" alt="background">
    </div>
    <div class="hero-content">
      <p>Welcome To LearnHub</p>
      <h1>Best Online Education Expertise</h1>
    <p>
    Empower your dreams with knowledge! Learn from the best, grow with every lesson, 
    and take your future to new heights—because your success starts here.
    </p>
      <form method="post" class="search-box">
        <button type="submit">Courses</button>
      </form>
    </div>
  </section> 

  <?php while($c = $res->fetch_assoc()): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($c['title']); ?></h3>
      <p><?php echo htmlspecialchars(substr($c['description'],0,120)); ?>...</p>
      <a class="btn" href="course_detail.php?id=<?php echo $c['course_id']; ?>">View</a>
    </div>
  <?php endwhile; ?>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
