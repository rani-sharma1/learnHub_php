<?php
require 'includes/db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$err = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE user_id = ?");
        $stmt->bind_param('ssi', $name, $phone, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $success = "✅ Profile updated successfully!";
        } else {
            $err = "⚠️ Failed to update profile. Please try again.";
        }

        $stmt->close();
    } else {
        $err = "⚠️ Name cannot be empty.";
    }
}

// Fetch current user info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

include 'includes/header.php';
?>

<div class="container">
  <h2>Update Profile</h2>

  <?php if ($success): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
  <?php endif; ?>

  <?php if ($err): ?>
    <p class="error"><?php echo htmlspecialchars($err); ?></p>
  <?php endif; ?>

  <form method="post" class="profile-form">
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

    <label for="phone">Phone Number</label>
    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

    <button class="btn" type="submit">Save Changes</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>


<?php
require 'includes/db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$err = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE user_id = ?");
        $stmt->bind_param('ssi', $name, $phone, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $_SESSION['user_name'] = $name;
            $success = "✅ Profile updated successfully!";
        } else {
            $err = "⚠️ Failed to update profile. Please try again.";
        }

        $stmt->close();
    } else {
        $err = "⚠️ Name cannot be empty.";
    }
}

// Fetch current user info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

include 'includes/header.php';
?>

<div class="container">
  <h2>Update Profile</h2>

  <?php if ($success): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
  <?php endif; ?>

  <?php if ($err): ?>
    <p class="error"><?php echo htmlspecialchars($err); ?></p>
  <?php endif; ?>

  <form method="post" class="profile-form">
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

    <label for="phone">Phone Number</label>
    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

    <button class="btn" type="submit">Save Changes</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>

