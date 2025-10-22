<?php
include 'includes/header.php';
$video = isset($_GET['video'])?$_GET['video']:'';
?>
<section class="hero">
  <div class="background">
    <img src="img/Background.png" alt="background">
  </div>

  <div class="hero-content">
    <h1>Learn PHP Beginner to Professional</h1>
  </div>

  <div class="container">
    <h2>Video Player</h2>
    <?php 
      // Example YouTube link
      $youtube_link = "https://www.youtube.com/embed/OK_JCtrrv-c"; // You can replace this link
      $video = ""; // local video path (optional)
    ?>

    <?php if(!empty($video)): ?>
      <!-- Local video -->
      <video width="720" controls>
        <source src="<?php echo htmlspecialchars($video); ?>">
        Your browser does not support the video tag.
      </video>
    <?php elseif(!empty($youtube_link)): ?>
      <!-- YouTube video -->
      <div class="youtube-player">
        <iframe width="520" height="405" 
          src="<?php echo htmlspecialchars($youtube_link); ?>" 
          title="YouTube video player" 
          frameborder="0" 
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
          allowfullscreen>
        </iframe>
      </div>
    <?php else: ?>
      <p>No video provided.</p>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
