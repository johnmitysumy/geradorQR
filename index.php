<?php
require 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

$qrImage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['url'])) {
    $link = $_POST['url'];

    $result = Builder::create()
        ->writer(new PngWriter())
        ->data($link)
        ->size(300)
        ->margin(10)
        ->build();

    // Salvar como imagem temporária
    $imgData = base64_encode($result->getString());
    $qrImage = 'data:' . $result->getMimeType() . ';base64,' . $imgData;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerador de QR Code</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
  <div class="container">
    <h1 class="mb-4 text-center">Gerador de QR Code</h1>
    <form method="post" class="card p-4 shadow-sm">
      <div class="mb-3">
        <label for="url" class="form-label">URL:</label>
        <input type="text" class="form-control" name="url" id="url" required placeholder="https://exemplo.com">
      </div>
      <button type="submit" class="btn btn-primary">Gerar QR Code</button>
    </form>

    <?php if ($qrImage): ?>
      <div class="text-center mt-4">
        <h5>QR Code Gerado:</h5>
        <img src="<?= $qrImage ?>" alt="QR Code" class="img-thumbnail mt-2">
      </div>
    <?php endif; ?>
  </div>
</body>
</html>