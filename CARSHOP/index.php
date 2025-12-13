<?php
// ---------------------------------------------------------
// PASO 1: LÓGICA DE PHP (Conexión y Consulta)
// ---------------------------------------------------------

// Ajusta esta ruta si tu carpeta include está en otro lado
require_once __DIR__ . '/conexion.php';

$autos = []; // Variable vacía para evitar errores si no hay datos
$error_db = "";

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Traemos todos los autos de la base de datos
    $query = $conn->prepare("SELECT * FROM autos");
    $query->execute();
    
    // Guardamos los resultados en la variable $autos (en formato Array, NO Json)
    $autos = $query->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $error_db = "Error al conectar con la base de datos: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarShop - Venta de Autos</title>
    <style>
        body{ font-family: Arial, sans-serif; margin: 0; background:#f4f4f4; }
        header{ background:#212121; color:white; padding:20px; text-align:center; }
        nav{ background:#333; padding: 10px; text-align:center; }
        nav a{ color:white; text-decoration:none; margin:15px; font-weight: bold;}
        nav a:hover{ color: red; }

        .productos{
            display:grid;
            /* Esto hace que se acomoden solos según el tamaño de pantalla */
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap:20px;
            padding:20px;
            max-width:1200px;
            margin:auto;
        }
        .card{
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 2px 6px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .card:hover { transform: translateY(-5px); }
        .card img{ width:100%; height:200px; object-fit:cover; }
        .card-content{ padding:15px; text-align: center; }
        .precio { font-size: 1.2rem; color: #b12704; font-weight: bold; }
        .btn{
            display:inline-block; padding:10px 20px; margin-top:10px;
            background:#212121; color:white; border-radius:25px; text-decoration:none;
        }
        .btn:hover{ background:red; }
        footer{ background:#212121; color:white; text-align:center; padding:15px; margin-top:30px; }
        .mensaje { text-align: center; padding: 20px; width: 100%; }
    </style>
</head>
<body>

<header>
    <h1>CarShop</h1>
    <p>Compra tu auto al mejor precio</p>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="#">Autos</a>
    <a href="#">Contacto</a>
</nav>

<section class="productos">

    <?php if ($error_db): ?>
        <div class="mensaje">
            <h3 style="color:red">Ocurrió un error técnico</h3>
            <p><?php echo $error_db; ?></p>
        </div>
    
    <?php elseif (empty($autos)): ?>
        <div class="mensaje">
            <h3>No hay autos disponibles por el momento.</h3>
        </div>

    <?php else: ?>
        <?php foreach ($autos as $auto): ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($auto['imagen']); ?>" 
                     onerror="this.src='https://via.placeholder.com/300x200?text=Sin+Imagen'" 
                     alt="Foto del auto">
                
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($auto['marca'] . " " . $auto['modelo']); ?></h3>
                    <p>Año: <?php echo htmlspecialchars($auto['anio']); ?></p>
                    <p class="precio">$<?php echo number_format($auto['precio'], 2); ?> MXN</p>
                    <p>Disponibles: <?php echo $auto['stock']; ?></p>
                    
                    <a class="btn" href="#">Comprar ahora</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</section>

<footer>
    <p>© 2025 CarShop - Todos los derechos reservados</p>
</footer>

</body>
</html>