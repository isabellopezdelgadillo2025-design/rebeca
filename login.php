<?php
require 'config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($usuario) || empty($password)) {
        $error = 'Por favor, complete todos los campos.';
    } else {
        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
        $stmt->bindValue(':usuario', $usuario);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['usuario'] = [
                'id_usuario' => $user['id_usuario'],
                'nombre' => $user['nombre'],
                'usuario' => $user['usuario']
            ];
            header('Location: admin/usuarios/index.php');
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<title>Login - REBECA</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Wish shop project">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="styles/bootstrap4/bootstrap.min.css">
<link href="plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="styles/contact.css">
<link rel="stylesheet" type="text/css" href="styles/contact_responsive.css">
</head>
<body>

<div class="super_container">
	
	<!-- Header -->
	<header class="header">
		<div class="header_inner d-flex flex-row align-items-center justify-content-start">
			<div class="logo"><a href="#">REBECA</a></div>
			<nav class="main_nav">
				<ul>
					<li><a href="index.php">Inicio</a></li>
					<li class="active"><a href="login.php">Ingresar</a></li>
				</ul>
			</nav>
			<div class="burger_container d-flex flex-column align-items-center justify-content-around menu_mm">
				<div></div><div></div><div></div>
			</div>
		</div>
	</header>

	<!-- Menu móvil -->
	<div class="menu d-flex flex-column align-items-end justify-content-start text-right menu_mm trans_400">
		<div class="menu_close_container">
			<div class="menu_close"><div></div><div></div></div>
		</div>
		<div class="logo menu_mm"><a href="#">REBECA</a></div>
		<nav class="menu_nav">
			<ul class="menu_mm">
				<li class="menu_mm"><a href="index.php">Inicio</a></li>
				<li class="menu_mm"><a href="login.php">Ingresar</a></li>
			</ul>
		</nav>
	</div>
	
	<!-- Login Form -->
	<div class="contacto" style="padding-top: 120px;">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-6">
					<div class="review_form_container">
						<div class="review_form_content">
						<div class="review_form_title text-center py-3">Iniciar Sesión</div>

              <?php if ($error): ?>
							<div class="alert alert-danger text-center p-2 mb-3">
								<?= htmlspecialchars($error) ?>
							</div>
						<?php endif; ?>
							<form action="login.php" method="POST" class="review_form">
								
									<input type="text" class="review_form_input mb-3 w-100" name="usuario" placeholder="Usuario" required>
									<input type="password" class="review_form_input mb-3 w-100" name="password" placeholder="Contraseña" required>
								
								<button type="submit" class="review_form_button">Ingresar</button>
							</form>
						</div>

					</div>
				</div>
			</div>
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
<script src="js/contact_custom.js"></script>

</body>
</html>
