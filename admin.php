<?php
session_start();
$pass = "mama2025";  // ← CHANGE THIS TO YOUR OWN SECRET PASSWORD!!

if (isset($_POST['password']) && $_POST['password'] === $pass) $_SESSION['admin'] = true;
if (isset($_GET['logout'])) { unset($_SESSION['admin']); header('Location: admin.php'); exit; }

if (!isset($_SESSION['admin'])) {
  echo '<!DOCTYPE html><html><head><title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
  <body class="bg-light"><div class="container py-5 text-center">
  <form method="post" class="card p-5 shadow mx-auto" style="max-width:400px;">
  <h3>Admin Login</h3>
  <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
  <button class="btn btn-dark btn-lg mt-3 w-100">Login</button>
  </form></div></body></html>';
  exit;
}

$messages = file_exists('messages.json') ? json_decode(file_get_contents('messages.json'), true) : [];
$familyMsg = file_get_contents('family-message.txt');

if (isset($_POST['family'])) {
  file_put_contents('family-message.txt', $_POST['family']);
  $familyMsg = $_POST['family'];
}

if (isset($_GET['del'])) {
  unset($messages[$_GET['del']]);
  $messages = array_values($messages);
  file_put_contents('messages.json', json_encode($messages, JSON_PRETTY_PRINT));
}

if (isset($_FILES['photo'])) {
  move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".basename($_FILES['photo']['name']));
}
if (isset($_FILES['video'])) {
  move_uploaded_file($_FILES['video']['tmp_name'], "videos/".basename($_FILES['video']['name']));
}
if (isset($_GET['delphoto'])) unlink("uploads/".basename($_GET['delphoto']));
if (isset($_GET['delvideo'])) unlink("videos/".basename($_GET['delvideo']));
?>

<!DOCTYPE html>
<html><head><title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h1>Admin Panel</h1>
  <a href="index.php" class="btn btn-primary">View Site</a>
  <a href="?logout=1" class="btn btn-danger float-end">Logout</a>

  <h3 class="mt-4">Family Message</h3>
  <form method="post">
    <textarea name="family" class="form-control" rows="4"><?= htmlspecialchars($familyMsg) ?></textarea>
    <button class="btn btn-success mt-2">Update</button>
  </form>

  <h3 class="mt-4">Upload Photo</h3>
  <form method="post" enctype="multipart/form-data">
    <input type="file" name="photo" accept="image/*"><button class="btn btn-success">Upload</button>
  </form>

  <h3 class="mt-4">Upload Video</h3>
  <form method="post" enctype="multipart/form-data">
    <input type="file" name="video" accept="video/mp4"><button class="btn btn-success">Upload</button>
  </form>

  <h3>Photos</h3>
  <div class="row">
    <?php foreach(glob("uploads/*.*") as $f): ?>
      <div class="col-3 mb-3"><img src="<?= $f ?>" class="img-thumbnail" style="height:150px;">
      <a href="?delphoto=<?= urlencode(basename($f)) ?>" class="btn btn-danger btn-sm d-block mt-1">Delete</a></div>
    <?php endforeach; ?>
  </div>

  <h3>Videos</h3>
  <div class="row">
    <?php foreach(glob("videos/*.mp4") as $f): ?>
      <div class="col-4 mb-3"><video src="<?= $f ?>" class="img-thumbnail" controls style="height:150px;"></video>
      <a href="?delvideo=<?= urlencode(basename($f)) ?>" class="btn btn-danger btn-sm d-block mt-1">Delete</a></div>
    <?php endforeach; ?>
  </div>

  <h3>Delete Messages</h3>
  <?php foreach(array_reverse($messages) as $i => $m): ?>
    <div class="card mb-2"><div class="card-body">
      <strong><?= htmlspecialchars($m['name']) ?></strong> <small><?= $m['date'] ?></small><br>
      <?= nl2br(htmlspecialchars($m['message'])) ?>
      <a href="?del=<?= $i ?>" class="btn btn-danger btn-sm float-end">Delete</a>
    </div></div>
  <?php endforeach; ?>
</div>
</body></html>