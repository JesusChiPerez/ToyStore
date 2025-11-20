<?php include_once "superior.php" ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title>Nuevo Producto</title>
	<link rel="stylesheet" type="text/css" hhref="Estilo.css">
	
</head>
<body>
	<header>
		<style>
			.button {
    position: relative;
    display: block;
    width: 200px;
    margin: 20px auto 0px;
    padding: 10px 0;
    text-align: center;
    text-decoration: none;
    font-weight: 500;
    color: white;
    border-radius: 2px;
    background-color: #e67321;
    transition: all 0.5s;
    user-select: none;
}
		</style>
	</header>
	<form action="guardarJuguete.php" method="post" enctype="multipart/form-data">
	<div class="registro"><center>
		<h2>Registrar nuevo juguete</h2>
		<div class="field">
			<label for="nombre">Nombre</label>
			<div class="control">
				<input id="nombre" class="input" type="text" required placeholder="Nombre" name="nombre">
			</div>
		</div>
		<div class="field">
			<label for="descripcion">Descripción</label>
			<div class="control">
				<textarea name="descripcion" id="descripcion" class="textarea" cols="30" rows="5" placeholder="Descripcion del producto"></textarea>
			</div>
		</div>
		<div class="field">
			<label for="precio">Precio</label>
			<div class="control">
				<input id="precio" name="precio" class="input" type="number" required placeholder="Precio" name="Precio">
			</div>
		</div>
		<div class="field">
			<label for="image">Imagen</label>
			<div class="control">
				<input name="image" type="file"/>
			</div>
		</div>
		<div class="field">
			<div class="control">
				<input name="submit" type="submit" value="GUARDAR" id="enviar"/> <br><br>
				<a href="juguetes.php" class="buttons">Volver</a>
			</div>
		</div>
	</div>
	</form></center>
</body>
</html>