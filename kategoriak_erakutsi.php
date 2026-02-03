<?php
require('klaseak/com/leartik/ense/kategoriak/Kategoria.php');

require('klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');

use com\leartik\ense\kategoriak\KategoriakDB;


$kategoriak = KategoriakDB::selectKategoriak();

if (isset($_GET['ajax_search'])) {
  $term = trim($_GET['ajax_search']);
  $filtered = [];

  if (is_array($kategoriak)) {
    if ($term === '') {
      $filtered = $kategoriak;
    } else {
      $termLower = strtolower($term);
      $startsWith = [];
      $contains = [];

      foreach ($kategoriak as $k) {
        $nameLower = strtolower($k->getIzena());
        if (strpos($nameLower, $termLower) === 0) {
          $startsWith[] = $k;
        } elseif (strpos($nameLower, $termLower) !== false) {
          $contains[] = $k;
        }
      }
      $filtered = array_merge($startsWith, $contains);
    }
  }

  if (empty($filtered)) {
    echo '<p class="no-products-msg">Ez da emaitzarik aurkitu / No se encontraron resultados.</p>';
  } else {
    echo '<section class="kategoriak-grid">';
    foreach ($filtered as $k) {
      $imgName = $k->getId() . '.jpg';
      echo '<article class="kategoria-card">';
      echo '<a href="kategoria_erakutsi.php?kat=' . $k->getId() . '">';
      echo '<img src="img/kategoriak/' . $imgName . '" alt="' . htmlspecialchars($k->getIzena()) . '" onerror="this.onerror=null; this.src=\'img/placeholder.jpg\';">';
      echo '<h3>' . htmlspecialchars($k->getIzena()) . '</h3>';
      echo '</a>';
      echo '</article>';
    }
    echo '</section>';
  }
  exit;
}
?>
<?php
$pagina_activa = 'kategoriak';
$show_hero = false; // Custom hero
$css_adicionales = ['kategoriak.css'];
include 'includes/header_publico.php';
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="hero-section">
  <div>
    <h1>Kategoriak / Categorías</h1>
    <p>Aurkitu hemen zure estiloari egokitzen zaiona</p>
    <div style="margin-top: 20px;">
      <input type="text" id="search-input" placeholder="Bilatu kategoria... / Buscar..."
        style="padding: 10px 15px; width: 100%; max-width: 400px; border-radius: 25px; border: none; outline: none; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
    </div>
  </div>
</div>
<main id="kategoriak-container">
  <?php if (empty($kategoriak)): ?>
    <p class="no-products-msg">Ez dago kategoriarik / No hay categorías.</p>
  <?php else: ?>
    <section class="kategoriak-grid">
      <?php foreach ($kategoriak as $k):
        $imgName = $k->getId() . '.jpg';
        ?>
        <article class="kategoria-card">
          <a href="kategoria_erakutsi.php?kat=<?= $k->getId(); ?>">
            <img src="img/kategoriak/<?= $imgName; ?> " alt="<?= htmlspecialchars($k->getIzena()); ?>"
              onerror="this.onerror=null; this.src='img/placeholder.jpg';">
            <h3><?= htmlspecialchars($k->getIzena()); ?></h3>
          </a>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>

<script>
  $(document).ready(function () {
    $('#search-input').on('input', function () {
      var term = $(this).val();
      $.ajax({
        url: 'kategoriak_erakutsi.php',
        type: 'GET',
        data: { ajax_search: term },
        success: function (response) {
          $('#kategoriak-container').html(response);
        },
        error: function (xhr, status, error) {
          console.error('Error:', error);
        }
      });
    });
  });
</script>
</body>

</html>