<!DOCTYPE html>
<html lang="eu">

<head>
  <meta charset="UTF-8">
  <title>ID baliogabea</title>
  <link rel="stylesheet" href="css/index.css">
</head>

<body>
  <header>
    <h1>Rider Shop</h1>
  </header>
  <nav>
    <ul>
      <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
      <li><a href="produktuak_erakutsi.php"><i class="fas fa-th-large"></i> Productos</a></li>
      <li><a href="kategoriak_erakutsi.php"><i class="fas fa-tags"></i> Categorías</a></li>

      <li><a href="pedidos/pedidos.php"><i class="fas fa-box-open"></i> Pedidos</a></li>
      <li><a href="saskia/index.php"><i class="fas fa-shopping-cart"></i> Carrito</a></li>
      <li><a href="contacto/index.php"><i class="fas fa-envelope"></i> Contactar</a></li>
    </ul>
  </nav>
  <main>
    <div class="producto" style="border:none;">
      <div class="producto-info">
        <p style="color:#e74c3c;">Ezin izan da produktua aurkitu edo ID baliogabea da.</p>
        <button class="btn" onclick="location.href='index.php'">Itzuli zerrendara</button>
      </div>
    </div>
  </main>
  <footer><small>&copy; <?= date('Y') ?> Rider Shop – Erronka PHP + SQLite</small></footer>
</body>

</html>