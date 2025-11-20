<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
    <title>RESTAURANT</title>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0,
         minimum-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
	
</head>
<body>
<header>
        <div class="container-head-secc">
            <div class="container-barmenu" id="bar-menu">
                <div class="container-barmenu-logo">
                    <a href="index.html">
                        <i class="fas fa-utensils"></i>
                        <h1>&nbspRESTAURANT</h1>
                    </a>
                </div>
                <i class="fas fa-bars"></i>
                <div class="background-nav"></div>
                <div class="container-barmenu-nav">
                    <i class="fas fa-times"></i>
                    <nav>
                        <ul>
                            <li><a class="menuopt" href="index.html">INICIO</a></li>
                            <li><a class="menuopt" href="carta.html">CARTA</a></li>
                            <li><a class="menuopt" href="ToyStore.php">MI PEDIDO</a></li>
							<li><a class="menuopt" href="juguetes.php">PLATILLOS</a></li>
							
                            
                            <li><a class="menuopt" href="index.html#contactoyubi">CONTACTO</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="container-cover">
                <img src="img/banner.jpg">
                <div class="container-cover-description">
                    <h2 class="wow animate__animated animate__fadeInDown" data-wow-duration="1.5s" data-wow-delay="0s">
                        
                    </h2>
                </div>
            </div>
        </div>
    </header>
		<div class="navbar-end">
			<div class="navbar-item">
				<div class="buttons">
					<a href="miPedido.php" class="button is-sucess">
						<?php
						include_once "metodos.php";
						$conteo=count(obtenerIdsDeProductosEnCarrito());
						if ($conteo >0)
						{
							printf("(%d)", $conteo);
						}
					?> <i class="fa fa-shopping-cart" style="font-size:20px"></i>

				</a>
			</div>
		</div>
	</div>
</div>
<section class="section"></section>

</body>
</html>