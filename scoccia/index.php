<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>· Nicolo Scoccia</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-utilities.min.css">
    <link rel="stylesheet" href="css/bootstrap-reboot.min.css">
</head>
<body class="bg-light">
  <div class="min-vh-100 d-flex flex-column">
    <?php require 'app/header.php'; ?>
    <div class="container-fluid flex-grow-1">
      <div class="row g-0">
        <aside class="col-12 col-md-3 col-lg-2 border-end bg-white">
          <?php require 'app/sidebar.php'; ?>
        </aside>
        <main class="col-12 col-md-9 col-lg-10 p-4">
          <?php require 'app/body.php'; ?>
        </main>
      </div>
    </div>
    <?php require 'app/footer.php'; ?>
  </div>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
