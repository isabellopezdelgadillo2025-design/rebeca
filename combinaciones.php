<?php
require 'config/config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
  echo "Prenda no encontrada.";
  exit;
}

$stmt = $conexion->prepare("SELECT * FROM prendas WHERE id_prenda = :id");
$stmt->execute([':id' => $id]);
$prenda = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt2 = $conexion->prepare("
    SELECT p.*, c.nivel
    FROM combinaciones c
    INNER JOIN prendas p ON c.id_prenda_combinada = p.id_prenda
    WHERE c.id_prenda_base = :id
    LIMIT 12
");
$stmt2->execute([':id' => $id]);
$combinaciones = $stmt2->fetchAll(PDO::FETCH_ASSOC);


$por_pagina = 6;
$pagina_actual = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($pagina_actual - 1) * $por_pagina;

$stmt = $conexion->prepare("SELECT COUNT(*) FROM prendas");
$stmt->execute();
$total_prendas = $stmt->fetchColumn();
$total_paginas = ceil($total_prendas / $por_pagina);

$stmt = $conexion->prepare("SELECT * FROM prendas ORDER BY id_prenda DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$prendas = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="es">

<head>
  <title>REBECA</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Wish shop project">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="styles/bootstrap4/bootstrap.min.css">
  <link href="plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <link href="plugins/malihu-custom-scrollbar/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
  <link rel="stylesheet" type="text/css" href="plugins/jquery-ui-1.12.1.custom/jquery-ui.css">
  <link rel="stylesheet" type="text/css" href="styles/categories.css">
  <link rel="stylesheet" type="text/css" href="styles/categories_responsive.css">
  <style>
    .pagination .page-item .page-link {
      color: #6c757d;
      border-color: #6c757d;
    }

    .pagination .page-item.active .page-link {
      background-color: #495057;
      border-color: #495057;
      color: #fff;
    }
  </style>
</head>

<body>

  <div class="super_container">

    <!-- Header -->

    <header class="header">
      <div class="header_inner d-flex flex-row align-items-center justify-content-start">
        <div class="logo"><a href="#">REBECA</a></div>
        <nav class="main_nav">
          <ul>
            <li><a href="<?= $base_url ?>/index.php">Inicio</a></li>
            <li><a href="<?= $base_url ?>/login.php">Ingresar</a></li>
          </ul>
        </nav>
        <div class="burger_container d-flex flex-column align-items-center justify-content-around menu_mm">
          <div></div>
          <div></div>
          <div></div>
        </div>
      </div>
    </header>

    <!-- Menu -->

    <div class="menu d-flex flex-column align-items-end justify-content-start text-right menu_mm trans_400">
      <div class="menu_close_container">
        <div class="menu_close">
          <div></div>
          <div></div>
        </div>
      </div>
      <div class="logo menu_mm"><a href="#">REBECA</a></div>
      <nav class="menu_nav">
        <ul class="menu_mm">
          <li class="menu_mm"><a href="<?= $base_url ?>/index.php">Inicio</a></li>
          <li class="menu_mm"><a href="<?= $base_url ?>/login.php">Ingresar</a></li>
        </ul>
      </nav>
    </div>



    <!-- Products -->

    <div class="products" style="padding-top: 130px;">
      <div class="container">
        <div class="row">
          <!-- Espacio a la izquierda -->
          <div class="col-1"></div>

          <!-- Prenda elegida -->
          <div class="col-5 mb-4">
            <h3 class="bg-secondary text-center text-white">PRENDA ELEGIDA</h3>
            <div id="combinacionesCarousel" class="carousel slide" data-ride="carousel">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img src="images/prendas/<?php echo htmlspecialchars($prenda['imagen']); ?>" class="d-block w-100" alt="Combinación 1">
                  <div class="carousel-caption d-none d-md-block">
                    <span class="bg-dark text-center text-white"><?php echo htmlspecialchars($prenda['nombre']) . ' — ' . $prenda['talla']; ?></span><br>
                    <span class="bg-dark text-center text-white">Estilo — <?php echo htmlspecialchars($prenda['estilo']); ?></span><br>
                    <span class="bg-dark text-center text-white">Precio — Bs. <?php echo htmlspecialchars($prenda['precio']); ?></span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Carrusel de combinaciones -->
<div class="col-5 mb-4">
  <h3 class="bg-secondary text-center text-white">COMBINACIONES</h3>

  <?php if (count($combinaciones) > 0): ?>
    <div id="carouselCombinaciones" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <?php foreach ($combinaciones as $index => $combo): ?>
          <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
            <img src="images/prendas/<?php echo htmlspecialchars($combo['imagen']); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($combo['nombre']); ?>">
            <div class="carousel-caption d-none d-md-block">
              <span class="bg-dark text-center text-white"><?php echo htmlspecialchars($combo['nombre'] . ' — ' . $combo['talla']); ?></span><br>
              <span class="bg-dark text-center text-white">Estilo — <?php echo htmlspecialchars($combo['estilo']); ?></span><br>
              <span class="bg-dark text-center text-white">Nivel — <?php echo htmlspecialchars($combo['nivel']); ?></span><br>
              <span class="bg-dark text-center text-white">Precio — Bs. <?php echo htmlspecialchars($combo['precio']); ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <a class="carousel-control-prev" href="#carouselCombinaciones" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </a>
      <a class="carousel-control-next" href="#carouselCombinaciones" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </a>
    </div>
  <?php else: ?>
    <div class="text-center p-4 bg-light border rounded">
      No hay combinaciones disponibles para esta prenda.
    </div>
  <?php endif; ?>
</div>


          <!-- Espacio a la derecha -->
          <div class="col-1"></div>
        </div>
      </div>

    </div>

    <div class="products">
      <div class="container">
        <h3 class="bg-secondary text-center text-white">EXPLORAR OTRAS PRENDAS</h3>
        <div class="row products_container">
          <div class="col">
            <!-- Products -->
            <div class="product_grid">
              <?php
              foreach ($prendas as $prenda): ?>
                <div class="product">
                  <div class="product_image">
                    <img src="images/<?php echo htmlspecialchars($prenda['imagen']); ?>" alt="<?php echo htmlspecialchars($prenda['nombre']); ?>">
                  </div>
                  <div class="product_content clearfix">
                    <div class="product_info">
                      <div class="product_name">
                        <a href="#">
                          <?php echo htmlspecialchars($prenda['nombre']); ?> — <?php echo htmlspecialchars($prenda['talla']); ?>
                        </a>
                      </div>
                      <div class="product_price">Bs. <?php echo htmlspecialchars($prenda['precio']); ?></div>
                    </div>
                    <div class="product_options">
                      <a href="combinaciones.php?id=<?php echo $prenda['id_prenda']; ?>"
                        class="product_fav product_option">+</a>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <!-- Paginacion del listado de prendas -->
        <nav aria-label="Paginación">
          <ul class="pagination justify-content-end mt-4">
            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
              <li class="page-item <?php echo ($i == $pagina_actual) ? 'active ' : ''; ?>">
                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                  <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                </a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>

      </div>
    </div>


    <!-- Footer -->
    <?php require 'footer.php'; ?>

  </div>

  <script src="js/jquery-3.2.1.min.js"></script>
  <script src="styles/bootstrap4/popper.js"></script>
  <script src="styles/bootstrap4/bootstrap.min.js"></script>
  <script src="plugins/easing/easing.js"></script>
  <script src="plugins/parallax-js-master/parallax.min.js"></script>
  <script src="plugins/Isotope/isotope.pkgd.min.js"></script>
  <script src="plugins/malihu-custom-scrollbar/jquery.mCustomScrollbar.js"></script>
  <script src="plugins/jquery-ui-1.12.1.custom/jquery-ui.js"></script>
  <script src="js/categories_custom.js"></script>
</body>

</html>