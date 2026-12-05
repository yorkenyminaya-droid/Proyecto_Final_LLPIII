<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$errores = [];
$old = [
    'id_titulo'    => '',
    'titulo'       => '',
    'tipo'         => 'business',
    'id_pub'       => '',
    'precio'       => '',
    'avance'       => '0.00',
    'total_ventas' => '0',
    'notas'        => '',
    'fecha_pub'    => date('Y-m-d'),
    'nombre_editorial' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = array_merge($old, $_POST);

    if (empty(trim($_POST['id_titulo'] ?? ''))) {
        $errores[] = "El código del título (ID) es obligatorio.";
    } elseif (strlen(trim($_POST['id_titulo'])) > 10) {
        $errores[] = "El ID del título no puede superar los 10 caracteres.";
    } elseif ($tituloModel->getById(strtoupper(trim($_POST['id_titulo'])))) {
        $errores[] = "Ya existe un libro con ese ID.";
    }

    if (empty(trim($_POST['titulo'] ?? ''))) {
        $errores[] = "El nombre del título no puede estar vacío.";
    }

    if ($_POST['precio'] !== '' && (float)$_POST['precio'] < 0) {
        $errores[] = "El precio no puede ser un valor negativo.";
    }

    if ($_POST['avance'] !== '' && (float)$_POST['avance'] < 0) {
        $errores[] = "El avance no puede ser un valor negativo.";
    }

    if ($_POST['total_ventas'] !== '' && (int)$_POST['total_ventas'] < 0) {
        $errores[] = "El total de ventas no puede ser negativo.";
    }

    
if (empty($errores)) {

    // Aquí comienza el bloque para guardar la portada
    $portada = null;

    if (
        isset($_FILES['portada']) &&
        $_FILES['portada']['error'] === UPLOAD_ERR_OK
    ) {
        $archivoTemporal = $_FILES['portada']['tmp_name'];

        $infoImagen = getimagesize($archivoTemporal);

        if ($infoImagen === false) {
            $errores[] = "El archivo seleccionado no es una imagen válida.";
        } else {

            $tiposPermitidos = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            $tipoImagen = $infoImagen['mime'];

            if (!isset($tiposPermitidos[$tipoImagen])) {
                $errores[] = "Formato de imagen no permitido.";
            } elseif ($_FILES['portada']['size'] > 5 * 1024 * 1024) {
                $errores[] = "La imagen no puede superar los 5 MB.";
            } else {

                $carpetaPortadas = __DIR__ . '/../../assets/portadas/';

                if (!is_dir($carpetaPortadas)) {
                    mkdir($carpetaPortadas, 0755, true);
                }

                $nombreArchivo = uniqid('libro_', true) . '.' .
                    $tiposPermitidos[$tipoImagen];

                $destino = $carpetaPortadas . $nombreArchivo;

                if (move_uploaded_file($archivoTemporal, $destino)) {
                    $portada = 'assets/portadas/' . $nombreArchivo;
                } else {
                    $errores[] = "No se pudo guardar la imagen.";
                }
            }
        }
    }

    // Guardar título si no hubo errores
    if (empty($errores)) {

        $_POST['portada'] = $portada;

        if ($tituloModel->create($_POST)) {
            header("Location: index.php?msg=created");
            exit;
        } else {
            $errores[] = "No se pudo guardar el título en la base de datos.";
        }
    }
}

}

$baseUrl = '../../';
$activePage = 'titulos';
$pageTitle = 'Nuevo Título | BookManager';
include __DIR__ . '/../../includes/header.php';
?>

<section class="py-5">
    <div class="container px-5">
        <div class="row gx-5">
            <!-- Sidebar lateral funcional -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="small text-uppercase fw-bold text-muted px-3 py-2">Navegación</div>
                        <nav class="nav flex-column sidebar-nav gap-1">
                            <a class="nav-link <?= $activePage === 'inicio' ? 'active' : '' ?>" href="../../index.php"><i class="bi bi-speedometer2 me-2"></i>Inicio</a>
                            <a class="nav-link <?= $activePage === 'tiendas' ? 'active' : '' ?>" href="../tiendas/index.php"><i class="bi bi-shop me-2"></i>Tiendas</a>
                            <a class="nav-link <?= $activePage === 'titulos' ? 'active' : '' ?>" href="../titulos/index.php"><i class="bi bi-journal-bookmark me-2"></i>Títulos (Libros)</a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bolder mb-0">Registrar Nuevo Título</h2>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Volver</a>
                </div>

                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="portada" class="form-label fw-semibold">
                                    Portada del libro
                                     </label>

                                     <input
                                        type="file"
                                         class="form-control"
                                        id="portada"
                                        name="portada"
                                        accept="image/jpeg,image/png,image/webp">

                                    <small class="text-muted">
                                    Selecciona una imagen JPG, PNG o WEBP.
                                    </small>
                                    </div>
                                <div class="col-md-4">
                                    <label for="id_titulo" class="form-label fw-semibold">ID Título *</label>
                                    <input type="text" class="form-control text-uppercase" id="id_titulo" name="id_titulo" maxlength="10" placeholder="Ej. BU2075" value="<?= htmlspecialchars($old['id_titulo']) ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label for="titulo" class="form-label fw-semibold">Título del Libro *</label>
                                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="100" value="<?= htmlspecialchars($old['titulo']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                <label for="nombre_editorial" class="form-label fw-semibold">
                                 Editorial
                                </label>

                                        <input
                                             type="text"
                                             class="form-control"
                                                id="nombre_editorial"
                                                name="nombre_editorial"
                                                maxlength="100"
                                                placeholder="Ej. Editorial Planeta"
                                                value="<?= htmlspecialchars($old['nombre_editorial'] ?? '') ?>"
    >
                                            </div>
                                <div class="col-md-6">
                                    <label for="tipo" class="form-label fw-semibold">Categoría / Tipo *</label>
                                    <input type="text" class="form-control" id="tipo" name="tipo" maxlength="15" value="<?= htmlspecialchars($old['tipo']) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="precio" class="form-label fw-semibold">Precio ($)</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" placeholder="0.00" value="<?= htmlspecialchars($old['precio']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="avance" class="form-label fw-semibold">Avance ($)</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance" value="<?= htmlspecialchars($old['avance']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="total_ventas" class="form-label fw-semibold">Total Ventas</label>
                                    <input type="number" min="0" class="form-control" id="total_ventas" name="total_ventas" value="<?= htmlspecialchars($old['total_ventas']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="fecha_pub" class="form-label fw-semibold">Fecha Publicación</label>
                                    <input type="date" class="form-control" id="fecha_pub" name="fecha_pub" value="<?= htmlspecialchars($old['fecha_pub']) ?>">
                                </div>
                                <div class="col-md-8">
                                    <label for="notas" class="form-label fw-semibold">Notas / Sinopsis</label>
                                    <input type="text" class="form-control" id="notas" name="notas" maxlength="255" value="<?= htmlspecialchars($old['notas']) ?>">
                                </div>
                            </div>
                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Guardar Título</button>
                                <a href="index.php" class="btn btn-light border px-4">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
