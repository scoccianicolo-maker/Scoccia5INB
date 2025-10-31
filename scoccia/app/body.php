<div class="container-fluid p-3 text-uppercase">
  <?php
    $view = isset($_GET['view']) ? $_GET['view'] : 'home';
    if ($view === 'info') {
      echo '<div class="mb-2 fw-bold text-danger">INFO</div>'
        . '<div class="ratio ratio-4x3 border border-3 border-dark bg-white">'
        . '<iframe src="system/info.php" title="Informazioni PHP" class="w-100 h-100"></iframe>'
        . '</div>'
        . '<div class="mt-3">'
        . '<a href="?view=home" class="btn btn-warning btn-sm rounded-0 text-dark">INDIETRO</a>'
        . '</div>';
    } else {
      echo '<h1 class="h4 fw-bolder text-danger">NICOLO SCOCCIA</h1>'
        . '<a href="?view=info" class="btn btn-danger btn-sm rounded-0">APRI INFO</a>';
    }
  ?>
</div>


