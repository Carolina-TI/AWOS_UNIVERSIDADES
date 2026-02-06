<?php
// CAPA DE PROCESOS: Lógica de consumo del servicio de Universidades
$paisBusqueda = "mexico"; // Puedes cambiarlo por "spain", "brazil", etc.
$universidadNombre = "Autonoma"; // Filtro opcional para el nombre
$url = "http://universities.hipolabs.com/search?country=" . urlencode($paisBusqueda) . "&name=" . urlencode($universidadNombre);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

// Verificamos si la API devolvió resultados
if (!empty($data)) {
    $info = $data[0]; // Obtenemos la primera universidad de la lista
} else {
    $error = "No se encontraron universidades.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscador de Universidades - SOA</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; padding: 20px; background-color: #f0f2f5; }
        .card { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); overflow: hidden; width: 400px; }
        .card-header { background: #28a745; color: white; padding: 15px; text-align: center; }
        .card-body { padding: 20px; }
        .icon-edu { width: 100%; height: 150px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; font-size: 50px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <?php if (isset($info)): ?>
    <div class="card">
        <div class="icon-edu">🎓</div>
        
        <div class="card-header">
            <h2><?php echo $info['name']; ?></h2>
        </div>
        
        <div class="card-body">
            <ul>
                <li><strong>País:</strong> <?php echo $info['country']; ?> (<?php echo $info['alpha_two_code']; ?>)</li>
                <li><strong>Sitio Web:</strong> 
                    <a href="<?php echo $info['web_pages'][0]; ?>" target="_blank">
                        <?php echo $info['web_pages'][0]; ?>
                    </a>
                </li>
                <li><strong>Dominio:</strong> <?php echo $info['domains'][0]; ?></li>
                <li><strong>Estado/Provincia:</strong> <?php echo $info['state-province'] ?? 'No especificado'; ?></li>
            </ul>
        </div>
    </div>
    <?php else: ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>
</body>
</html>