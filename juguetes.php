<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" type="text/css" href="Estilos.css">
	<title>RESTAURANT</title>
</head>

<body>
	<?php include_once "superior.php"     ?>
	<?php
	    include_once "metodos.php";
	    $productos = listadoJuguetes();
	?>
	<h2>Platillos Disponibles</h2>
	<div class="colum">
		<a class="alta" href="alta_juguete.php">
			<h2>Agregar Platillo/Bebida &nbsp; <i class="fa fa-plus-square-o" style="font-size:24px;color:white"></i></a></h2>
			<table class="table">
				<thead>
					<tr>
					<tr></tr>
					<th>Nombre</th>
					<th>Descripcion</th>
					<th>Precio</th>
					<th>Imagen</th>
					<th>Eliminar</th>
				    </tr>
				</thead>
				<tbody>
					<?php foreach ($productos as $producto) {?>
					<tr>
						<td><?php echo $producto->nombre ?></td>
						<td><?php echo $producto->descripcion ?></td>
						<td>$<?php echo number_format($producto->precio, 2) ?></td>
						<td><?php echo '<img width="300" height="200" src="data:image/jpeg;base64,' .base64_encode($producto->imagen).'"/>'; ?></td>
						<td>
							<form action="baja_juguete.php" method="post">
								<input type="hidden" name="id_producto" value=" <?php echo $producto->id ?>">
								<button>
								    <i class="fa fa-trash-o" style="font-size:24px;color:red"></i>Eliminar
								    </button>
								</form>
						    </td>
						<?php } ?>
						</tr>
					</tbody>
				</table>
			</div>
			<?php include_once "inferior.php" ?>
			<footer>
        <div class="container__content">
            <div class="social">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-instagram-square"></i>
                <i class="fab fa-twitter-square"></i>
            </div>
            <div class="lcc">
                <p>Restaurant by EquipoPanters</p>
                <a rel="license" href="http://creativecommons.org/licenses/by/4.0/"><img alt="Licencia Creative Commons"
                        style="border-width:0" src="https://i.creativecommons.org/l/by/4.0/88x31.png" /></a>
            </div>
            <div class="politicas">
                <p><a href="Terminos.html">Política de Privacidad</a> | <a href="Terminos.html">Aviso Legal</a> | <a href="Terminos.html">Política de
                        Cookies</a></p>
            </div>
        </div>
        <script src="js/menu.js"></script>
        <script src="https://wowjs.uk/dist/wow.min.js"></script>
        <script>
            new WOW().init();
        </script>
    </footer>
	</body>
	</html>