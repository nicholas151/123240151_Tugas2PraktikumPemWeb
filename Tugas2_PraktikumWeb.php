<?php
$daftar_buah = [
    ['nama' => 'Mangga', 'rasa' => 'Manis, kadang kecut'],
    ['nama' => 'Jeruk', 'rasa' => 'Kecut'],
    ['nama' => 'Alpukat', 'rasa' => 'Biasa Aja']
];
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buah-buahan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-5">
      <h1 class="mb-4">Daftar Buah-buahan</h1>
      <div class="row">
        <?php foreach ($daftar_buah as $buah) : ?>
            <div class="col-sm-6 col-md-4 mb-4">
    <div class="card <?php echo ($buah['nama'] == 'Jeruk') ? 'text-bg-warning' : ''; ?>">
        <div class="card-body">
            <h5 class="card-title"><?php echo $buah['nama']; ?></h5>
            <p class="card-text"><?php echo $buah['rasa']; ?></p>
        </div>
    </div>
</div>
  <?php endforeach; ?>
        </div>
    </div>
  </body>
</html>