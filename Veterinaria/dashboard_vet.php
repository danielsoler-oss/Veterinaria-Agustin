<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
ini_set('display_errors', 1);

require_once 'conexion.php';

$pdo = null;

// Intentar usar variable existente de conexion.php
if (isset($conexion) && $conexion instanceof PDO) {
    $pdo = $conexion;
} elseif (isset($conn) && $conn instanceof PDO) {
    $pdo = $conn;
}

// Conexión directa de respaldo a la base de datos
if (!$pdo) {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=veterinaria_db;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}

$mensaje = "";
$clase_alerta = "";
$mascotaAEditar = null;

// PAGINACIÓN Y CONFIGURACIÓN
$limite_por_pagina = 5;
$pagina_actual = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
if ($pagina_actual < 1) $pagina_actual = 1;

$offset = ($pagina_actual - 1) * $limite_por_pagina;

// PROCESAR FORMULARIOS DE MASCOTA (GUARDAR / ACTUALIZAR)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] === 'guardar') {
        $nombre = $_POST['nombre'];
        $especie = $_POST['especie'];
        $raza = $_POST['raza'];
        $edad = $_POST['edad'];
        $peso = $_POST['peso'];
        $color = $_POST['color'];
        $responsable = $_POST['responsable'];
        $telefono = $_POST['telefono'];

        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $stmt = $pdo->prepare("UPDATE mascotas SET nombre=?, especie=?, raza=?, edad=?, peso=?, color_senas=?, responsable=?, telefono=? WHERE id=?");
            if ($stmt->execute([$nombre, $especie, $raza, $edad, $peso, $color, $responsable, $telefono, $id])) {
                $mensaje = "¡Mascota actualizada exitosamente!";
                $clase_alerta = "w3-green";
            } else {
                $mensaje = "Error al actualizar la mascota.";
                $clase_alerta = "w3-red";
            }
        } else {
            $stmt = $pdo->prepare("INSERT INTO mascotas (nombre, especie, raza, edad, peso, color_senas, responsable, telefono) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$nombre, $especie, $raza, $edad, $peso, $color, $responsable, $telefono])) {
                $mensaje = "¡Mascota registrada exitosamente!";
                $clase_alerta = "w3-green";
            } else {
                $mensaje = "Error al registrar la mascota.";
                $clase_alerta = "w3-red";
            }
        }
    }
}

// EDITAR MASCOTA
if (isset($_GET['editar_id'])) {
    $id_editar = $_GET['editar_id'];
    $stmt_edit = $pdo->prepare("SELECT * FROM mascotas WHERE id = :id");
    $stmt_edit->execute([':id' => $id_editar]);
    $mascotaAEditar = $stmt_edit->fetch(PDO::FETCH_ASSOC);
}

// ELIMINAR MASCOTA
if (isset($_GET['eliminar_id'])) {
    $id_eliminar = $_GET['eliminar_id'];
    $stmt_del = $pdo->prepare("DELETE FROM mascotas WHERE id = :id");
    if ($stmt_del->execute([':id' => $id_eliminar])) {
        $mensaje = "¡Mascota eliminada correctamente!";
        $clase_alerta = "w3-green";
    } else {
        $mensaje = "Error al eliminar la mascota.";
        $clase_alerta = "w3-red";
    }
}

// PAGINACIÓN DE MASCOTAS
$total_registros = $pdo->query("SELECT COUNT(*) FROM mascotas")->fetchColumn();
$total_paginas = ceil($total_registros / $limite_por_pagina);

$stmt_paginacion = $pdo->prepare("SELECT * FROM mascotas ORDER BY id ASC LIMIT :limite OFFSET :offset");
$stmt_paginacion->bindValue(':limite', $limite_por_pagina, PDO::PARAM_INT);
$stmt_paginacion->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt_paginacion->execute();
$lista_pacientes = $stmt_paginacion->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrativo</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; }
        .main-content { margin-left: 280px; }
        .sidebar-menu { width: 280px; }
        .submenu { padding-left: 20px; font-size: 0.9em; }
        .modulo-vista { display: none; }
    </style>
</head>
<body>

    <!-- MENÚ LATERAL CON MASCOTAS DESPLEGABLE -->
    <div class="w3-sidebar w3-bar-block w3-light-grey w3-card sidebar-menu">
        <div class="w3-container w3-teal w3-padding-16 w3-center w3-card">
            <i class="fa-solid fa-paw w3-jumbo"></i>
            <h3 class="w3-margin-top" style="margin-bottom: 2px;"><b>Veterinaria Agustin</b></h3>
            <span class="w3-tag w3-round w3-blue-grey w3-small">Admin: Daniel Agustin</span>
        </div>

        <div class="w3-padding-top">
            <!-- BOTÓN DESPLEGABLE DE MASCOTAS -->
            <button onclick="toggleSubmenu('submenu-mascotas')" class="w3-button w3-block w3-left-align w3-blue-grey">
                <b><i class="fa-solid fa-dog"></i> Mascotas <i class="fa-solid fa-caret-down w3-right"></i></b>
            </button>
            
            <!-- CONTENEDOR DE SUBOPCIONES -->
            <div id="submenu-mascotas" class="w3-hide w3-white w3-card">
                <a href="javascript:void(0)" onclick="mostrarModulo('sec-lista-mascotas')" class="w3-bar-item w3-button w3-hover-teal submenu"><i class="fa-solid fa-list"></i> Lista de Mascotas</a>
                <a href="javascript:void(0)" onclick="mostrarModulo('sec-registro-pacientes')" class="w3-bar-item w3-button w3-hover-teal submenu"><i class="fa-solid fa-user-plus"></i> Registro de Pacientes</a>
                <a href="javascript:void(0)" onclick="mostrarModulo('sec-actualizar-mascota')" class="w3-bar-item w3-button w3-hover-teal submenu"><i class="fa-solid fa-pen-to-square"></i> Actualizar Datos de Mascota</a>
            </div>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-content w3-padding">

        <?php if (!empty($mensaje)): ?>
            <div class="w3-panel <?php echo $clase_alerta; ?> w3-display-container w3-card">
                <span onclick="this.parentElement.style.display='none'" class="w3-button w3-large w3-display-topright">&times;</span>
                <p><?php echo $mensaje; ?></p>
            </div>
        <?php endif; ?>

        <div class="w3-container w3-white w3-card w3-margin-bottom w3-padding-16">
            <h2><b>Veterinaria de Mascotas</b></h2>
        </div>

        <!-- 1. TABLA DE MASCOTAS CON PAGINACIÓN -->
        <div id="sec-lista-mascotas" class="modulo-vista w3-card-4 w3-white">
            <div class="w3-container w3-teal">
                <h3><i class="fa-solid fa-list"></i> Registro de Mascotas</h3>
            </div>
            <div class="w3-container w3-padding-16" style="overflow-x:auto;">
                <table class="w3-table-all w3-hoverable w3-centered">
                    <thead>
                        <tr class="w3-light-grey">
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Edad</th>
                            <th>Peso (kg)</th>
                            <th>Señas / Color</th>
                            <th>Responsable</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($lista_pacientes) > 0): ?>
                            <?php foreach ($lista_pacientes as $m): ?>
                                <tr>
                                    <td><b><?php echo str_pad($m['id'], 3, '0', STR_PAD_LEFT); ?></b></td>
                                    <td><b><?php echo htmlspecialchars($m['nombre']); ?></b></td>
                                    <td><?php echo htmlspecialchars($m['especie']); ?></td>
                                    <td><?php echo htmlspecialchars($m['raza']); ?></td>
                                    <td><?php echo htmlspecialchars($m['edad']); ?> años</td>
                                    <td><?php echo number_format($m['peso'], 2); ?> kg</td>
                                    <td><?php echo htmlspecialchars($m['color_senas'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($m['responsable']); ?></td>
                                    <td><?php echo htmlspecialchars($m['telefono']); ?></td>
                                    <td>
                                        <a href="dashboard_vet.php?editar_id=<?php echo $m['id']; ?>" class="w3-button w3-blue w3-tiny w3-round"><i class="fa-solid fa-pen"></i> Editar</a>
                                        <a href="dashboard_vet.php?eliminar_id=<?php echo $m['id']; ?>" onclick="return confirm('¿Está seguro de eliminar esta mascota?');" class="w3-button w3-red w3-tiny w3-round"><i class="fa-solid fa-trash"></i> Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10">No hay mascotas registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if ($total_paginas > 1): ?>
                    <div class="w3-center w3-padding-16">
                        <div class="w3-bar w3-border w3-round">
                            <?php if ($pagina_actual > 1): ?>
                                <a href="dashboard_vet.php?pagina=<?php echo $pagina_actual - 1; ?>" class="w3-bar-item w3-button">&laquo; Anterior</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                                <a href="dashboard_vet.php?pagina=<?php echo $i; ?>" class="w3-bar-item w3-button <?php echo ($i == $pagina_actual) ? 'w3-dark-grey' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($pagina_actual < $total_paginas): ?>
                                <a href="dashboard_vet.php?pagina=<?php echo $pagina_actual + 1; ?>" class="w3-bar-item w3-button">Siguiente &raquo;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- 2. FORMULARIO DE REGISTRO / EDICIÓN -->
        <div id="sec-registro-pacientes" class="modulo-vista w3-card-4 w3-white">
            <div class="w3-container w3-teal">
                <h3><i class="fa-solid fa-user-plus"></i> <?php echo $mascotaAEditar ? 'Editar Mascota' : 'Registro de Pacientes'; ?></h3>
            </div>
            <form method="POST" action="dashboard_vet.php" class="w3-container w3-padding-16">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="id" value="<?php echo $mascotaAEditar['id'] ?? ''; ?>">

                <div class="w3-row-padding">
                    <div class="w3-half w3-margin-bottom">
                        <label><b>Nombre de la Mascota:</b></label>
                        <input type="text" name="nombre" class="w3-input w3-border w3-round" placeholder="Ej. Firulais" value="<?php echo $mascotaAEditar['nombre'] ?? ''; ?>" required>
                    </div>
                    <div class="w3-half w3-margin-bottom">
                        <label><b>Especie:</b></label>
                        <input type="text" name="especie" class="w3-input w3-border w3-round" placeholder="Ej. Perro, Gato, Ave" value="<?php echo $mascotaAEditar['especie'] ?? ''; ?>" required>
                    </div>
                </div>

                <div class="w3-row-padding">
                    <div class="w3-third w3-margin-bottom">
                        <label><b>Raza:</b></label>
                        <input type="text" name="raza" class="w3-input w3-border w3-round" placeholder="Ej. Hosky, Mestizo" value="<?php echo $mascotaAEditar['raza'] ?? ''; ?>" required>
                    </div>
                    <div class="w3-third w3-margin-bottom">
                        <label><b>Edad (años):</b></label>
                        <input type="number" name="edad" class="w3-input w3-border w3-round" placeholder="Ej. 3" value="<?php echo $mascotaAEditar['edad'] ?? ''; ?>" required>
                    </div>
                    <div class="w3-third w3-margin-bottom">
                        <label><b>Peso (kg):</b></label>
                        <input type="number" step="0.01" name="peso" class="w3-input w3-border w3-round" placeholder="Ej. 8.50" value="<?php echo $mascotaAEditar['peso'] ?? ''; ?>" required>
                    </div>
                </div>

                <div class="w3-row-padding">
                    <div class="w3-third w3-margin-bottom">
                        <label><b>Señas / Color:</b></label>
                        <input type="text" name="color" class="w3-input w3-border w3-round" placeholder="Ej. Manchado, Blanco y café" value="<?php echo $mascotaAEditar['color_senas'] ?? ''; ?>" required>
                    </div>
                    <div class="w3-third w3-margin-bottom">
                        <label><b>Nombre del Responsable:</b></label>
                        <input type="text" name="responsable" class="w3-input w3-border w3-round" placeholder="Ej. Juan Pérez" value="<?php echo $mascotaAEditar['responsable'] ?? ''; ?>" required>
                    </div>
                    <div class="w3-third w3-margin-bottom">
                        <label><b>Teléfono:</b></label>
                        <input type="text" name="telefono" class="w3-input w3-border w3-round" placeholder="Ej. 5521-1234" value="<?php echo $mascotaAEditar['telefono'] ?? ''; ?>" required>
                    </div>
                </div>

                <button type="submit" class="w3-button w3-teal w3-round w3-margin-top"><i class="fa-solid fa-floppy-disk"></i> Guardar Mascota</button>
                <?php if ($mascotaAEditar): ?>
                    <a href="dashboard_vet.php" class="w3-button w3-teal w3-round w3-margin-top">Cancelar Edición</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- 3. VISTA ACTUALIZAR -->
        <div id="sec-actualizar-mascota" class="modulo-vista w3-card-4 w3-white w3-container w3-padding-16">
            <h3>Actualizar Datos de Mascota</h3>
            <p>Usa la opción de <b>Editar</b> dentro de la Lista de Mascotas.</p>
        </div>

    </div>

    <!-- JAVASCRIPT DE MÓDULOS Y MENÚ DESPLEGABLE -->
    <script>
        function toggleSubmenu(id) {
            var x = document.getElementById(id);
            if (x.className.indexOf("w3-show") == -1) {
                x.className += " w3-show";
            } else { 
                x.className = x.className.replace(" w3-show", "");
            }
        }

        function mostrarModulo(idModulo) {
            var modulos = document.getElementsByClassName("modulo-vista");
            for (var i = 0; i < modulos.length; i++) {
                modulos[i].style.display = "none";
            }
            document.getElementById(idModulo).style.display = "block";
        }

        // Desplegar menú de mascotas al cargar
        toggleSubmenu('submenu-mascotas');

        <?php if ($mascotaAEditar): ?>
            mostrarModulo('sec-registro-pacientes');
        <?php else: ?>
            mostrarModulo('sec-lista-mascotas');
        <?php endif; ?>
    </script>

</body>
</html>