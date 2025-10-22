<?php
require 'includes/db.php';
include 'includes/header.php';
$id = isset($_GET['id'])?intval($_GET['id']):0;
$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id=?");
$stmt->bind_param('i',$id); $stmt->execute(); $res = $stmt->get_result();
$course = $res->fetch_assoc();
?>
<div class="container">
  <?php
    $courses = [
      [
        'title' => 'Learn PHP: Beginner to Professional',
        'description' => "Master PHP from the ground up! Learn variables, loops, and database integration through real-world projects.",
        'video_url' => 'https://www.youtube.com/embed/OK_JCtrrv-c'
      ],
      [
        'title' => 'Learn ReactJS: Beginner Level',
        'description' => "Get started with ReactJS and build dynamic, interactive web apps. Perfect for front-end developers.",
        'video_url' => 'https://www.youtube.com/embed/bMknfKXIFA8'
      ],
      [
        'title' => 'Master MySQL Database',
        'description' => "Understand databases deeply—create tables, manage relationships, and perform complex queries with ease.",
        'video_url' => 'https://www.youtube.com/embed/9ylj9NR0Lcg'
      ],
      [
        'title' => 'HTML & CSS for Beginners',
        'description' => "Build beautiful, responsive websites from scratch using HTML5 and CSS3 fundamentals.",
        'video_url' => 'https://www.youtube.com/embed/mU6anWqZJcc'
      ],
      [
        'title' => 'JavaScript Essentials',
        'description' => "Learn how to make your websites come alive with JavaScript! Covers variables, DOM, and real projects.",
        'video_url' => 'https://www.youtube.com/embed/W6NZfCO5SIk'
      ]
    ];
  ?>

  <?php if (!empty($courses)): ?>
    <div class="courses-wrapper">
      <?php foreach ($courses as $course): ?>
        <div class="course-card">
          <h2><?php echo htmlspecialchars($course['title']); ?></h2>
          <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>

          <?php if (!empty($course['video_url'])): ?>
            <div class="video-section">
              <iframe width="100%" height="180"
                src="<?php echo htmlspecialchars($course['video_url']); ?>"
                title="<?php echo htmlspecialchars($course['title']); ?>"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
              </iframe>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p>No courses available.</p>
  <?php endif; ?>
</div>



<?php include 'includes/footer.php'; ?>
