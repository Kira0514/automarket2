<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'conexion.php'; 
$id_usuario = 1; 


$query = "SELECT a.* FROM autos a 
          INNER JOIN favoritos f ON a.id = f.auto_id 
          WHERE f.usuario_id = $id_usuario";

$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixiloz | My Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <div class="logo">Pixiloz</div>
        <ul class="nav-links">
            <li><a href="#">Inicio</a></li>
            <li><a href="#">Comprar</a></li>
            <li><a href="#">Vender</a></li>
            <li><a href="#" class="active">Favoritos</a></li>
        </ul>
        <button class="btn-shop">Comprar ahora</button>
    </nav>
</header>

<main class="main-content">
    <div class="title-section">
        <h1>Mi<span> Coleccion</span> Favorita</h1>
        <p>Encuentra el auto de tus suenos</p>
    </div>

    <div class="grid-autos">
        <?php if(mysqli_num_rows($resultado) > 0): ?>
            <?php while($auto = mysqli_fetch_assoc($resultado)): ?>
            <div class="card" id="auto-<?php echo $auto['id']; ?>">
                <div class="card-image-container">
                    <img src="img/<?php echo $auto['imagen']; ?>" alt="Car Image">
                </div>
                <div class="card-details">
                    <div class="card-header">
                        <h3><?php echo $auto['titulo']; ?></h3>
                        <span class="price">$<?php echo number_format($auto['precio']); ?>/h</span>
                    </div>
                    <div class="specs">
                        <span><?php echo $auto['kilometraje']; ?> km</span>
                        <span class="separator">|</span>
                        <span><?php echo $auto['anio']; ?></span>
                        <span class="separator">|</span>
                        <span><?php echo $auto['transmision']; ?></span>
                    </div>
                    <button class="btn-remove" onclick="eliminarFavorito(<?php echo $auto['id']; ?>)">
                        Remove from Favorites
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <p>Aún no tienes autos favoritos.</p>
                <br>
                <button class="btn-shop" onclick="window.location.href='catalogo.php'">Explorar Catálogo</button>
            </div>
        <?php endif; ?>
    </div>
</main>

<script src="script.js"></script>
</body>
</html>