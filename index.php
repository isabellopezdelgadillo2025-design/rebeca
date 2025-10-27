<?php
require 'config/config.php';

$categoria = $_GET['categoria'] ?? ''; 
$where = '';
$params = [];

if ($categoria) {
	$where = "WHERE categoria = :categoria";
	$params[':categoria'] = $categoria;
}

$por_pagina = 6; 
$pagina_actual = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($pagina_actual - 1) * $por_pagina;

$stmt = $conexion->prepare("SELECT COUNT(*) FROM prendas $where");
$stmt->execute($params);
$total_prendas = $stmt->fetchColumn();
$total_paginas = ceil($total_prendas / $por_pagina);

$sql = "SELECT * FROM prendas $where ORDER BY id_prenda DESC LIMIT :limit OFFSET :offset";
$stmt = $conexion->prepare($sql);

if ($categoria) $stmt->bindValue(':categoria', $categoria);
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
	<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.carousel.css">
	<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.theme.default.css">
	<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/animate.css">
	<link href="plugins/colorbox/colorbox.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" type="text/css" href="styles/main_styles.css">
	<link rel="stylesheet" type="text/css" href="styles/responsive.css">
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

		<!-- Home -->

		<div class="home">

			<!-- Home Slider -->

			<div class="home_slider_container">
				<div class="owl-carousel owl-theme home_slider">

					<!-- Home Slider Item -->
					<div class="owl-item">
						<div class="home_slider_background" style="background-image:url(images/home_slider_1.jpg)"></div>
						<div class="home_slider_content">
							<div class="home_slider_content_inner">
								<div class="home_slider_subtitle">REBECA SHOP</div>
								<div class="home_slider_title">BIENVENIDO</div>
							</div>
						</div>
					</div>

					<!-- Home Slider Item -->
					<div class="owl-item">
						<div class="home_slider_background" style="background-image:url(images/home_slider_1.jpg)"></div>
						<div class="home_slider_content">
							<div class="home_slider_content_inner">
								<div class="home_slider_subtitle">Promo Prices</div>
								<div class="home_slider_title">New Collection</div>
							</div>
						</div>
					</div>

					<!-- Home Slider Item -->
					<div class="owl-item">
						<div class="home_slider_background" style="background-image:url(images/home_slider_1.jpg)"></div>
						<div class="home_slider_content">
							<div class="home_slider_content_inner">
								<div class="home_slider_subtitle">Promo Prices</div>
								<div class="home_slider_title">New Collection</div>
							</div>
						</div>
					</div>

				</div>

				<!-- Home Slider Nav -->

				<div class="home_slider_next d-flex flex-column align-items-center justify-content-center"><img
						src="images/arrow_r.png" alt=""></div>

				<!-- Home Slider Dots -->

				<div class="home_slider_dots_container">
					<div class="container">
						<div class="row">
							<div class="col">
								<div class="home_slider_dots">
									<ul id="home_slider_custom_dots" class="home_slider_custom_dots">
										<li class="home_slider_custom_dot active">01.<div></div>
										</li>
										<li class="home_slider_custom_dot">02.<div></div>
										</li>
										<li class="home_slider_custom_dot">03.<div></div>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- New Arrivals -->
		<div class="arrivals">
			<div class="container">
				<div class="row">
					<div class="col">
						<div class="section_title_container text-center">
							<div class="section_subtitle">Sólo lo mejor</div>
							<div class="section_title">NUESTRAS PRENDAS</div>
						</div>
					</div>
				</div>

				<!-- Filtro de las prendas por categoria -->
				<div class="dropdown mb-4">
					<button class="btn btn-secondary dropdown-toggle" type="button" id="categoriaDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<?php echo $categoria ? ucfirst($categoria) : 'Mostrar todo'; ?>
					</button>
					<div class="dropdown-menu" aria-labelledby="categoriaDropdown">
						<a class="dropdown-item" href="?">Mostrar todo</a>
						<a class="dropdown-item" href="?categoria=superior">Superiores</a>
						<a class="dropdown-item" href="?categoria=inferior">Inferiores</a>
					</div>
				</div>

				<!-- Listadod de prendas -->
				<div class="row products_container">
					<?php foreach ($prendas as $prenda): ?>
						<div class="col-lg-4 col-md-6 col-sm-12 product_col mb-4">
							<div class="product">
								<div class="product_image">
									<img src="images/prendas/<?php echo htmlspecialchars($prenda['imagen']); ?>" alt="<?php echo htmlspecialchars($prenda['nombre']); ?>" width="359">
								</div>
								<div class="product_content clearfix">
									<div class="product_info">
										<div class="product_name">
											<a href="#">
												<?php echo htmlspecialchars($prenda['nombre']); ?> — <?php echo htmlspecialchars($prenda['talla']); ?>
											</a>
										</div>
										<div class="product_price text-capitalize">Bs.
											<?php echo htmlspecialchars($prenda['precio']); ?>
										</div>
									</div>
									<div class="product_options">
										<a href="combinaciones.php?id=<?php echo $prenda['id_prenda']; ?>"
											class="product_fav product_option">+</a>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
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
	<script src="plugins/OwlCarousel2-2.2.1/owl.carousel.js"></script>
	<script src="plugins/easing/easing.js"></script>
	<script src="plugins/parallax-js-master/parallax.min.js"></script>
	<script src="plugins/colorbox/jquery.colorbox-min.js"></script>
	<script src="js/custom.js"></script>
</body>

</html>