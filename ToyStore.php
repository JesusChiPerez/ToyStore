<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>RESTAURANT</title>
	<link rel="stylesheet" type="text/css" href="Estilos.css">
	<style>
		.QuitarCar, .Agregar
{
	background: #023f57;
	color: beige;
	width: 100px;
	height: 40px;
	margin: 5px;
	border-radius: 5px;
	font-size: medium;
}
	</style>
</head>

<body>
	<?php include_once "superior.php" ?>
	<?php 
	        include_once "metodos.php";
	        $productos = listadoJuguetes();
	?>
	<div class="columns">
		<div class = "colum">
			<h2> Elige de nuestra variedad de platillos de temporada!</h2>
			<h4>(El listado de nuestra carta en general puede variar con el menú en turno)</h4>
		</div>
	</div>
	<?php foreach ($productos as $producto) { ?>
<div class="columns">
	<div class="card">
		<h1><?php echo $producto->nombre ?> </h1>
		<div class="card-content">
			<?php echo '<img width="120" align="center" src="data:image/jpeg;base64, '.base64_encode($producto->imagen).'"/>';?>
			<h2>$<?php echo number_format($producto->precio, 2) ?></h2>
			<?php if(jugueteEnCarrito($producto->id)) {?>
			<form action="quitarCarrito.php" method="post">
				<input type="hidden" name="id_producto" value="<?php echo $producto->id ?>">
				<span class="buttton is-ssucess">
				<i class="enCarrito"></i>&nbsp; <h2> Ya casi es tuyo</h2>
			    </span>
			    <button class="QuitarCar">
			    	<i class="fa fa-trash-o" style='fonr-size:28px;color:red'></i>&nbsp;Quitar
			    </button>
		</form>
		<?php } else {?>
		<form action="alcarrito.php" method="post">
			<input type="hidden" name="id_producto" value="<?php echo $producto->id ?>">
            <button class="Agregar">
            	<i class="fa fa-cart-plus" style='fonr-size:28px;color:#1224ca'></i>&nbsp;Agregar
            </button>
        </form>
        <?php }?>
    </div>
</div>
</div>
<?php } ?>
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