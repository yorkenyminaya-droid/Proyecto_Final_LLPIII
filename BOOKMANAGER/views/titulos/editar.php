<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$libro = $tituloModel->getById($id);

if (!$libro) {
    header("Location: index.php");
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty(trim($_POST['titulo'] ?? ''))) {
        $errores[] = "El nombre del título no puede estar vacío.";
    }

    if (($_POST['precio'] ?? '') !== '' && (float)$_POST['precio'] < 0) {
        $errores[] = "El precio no puede ser negativo.";
    }

    if (($_POST['avance'] ?? '') !== '' && (float)$_POST['avance'] < 0) {
        $errores[] = "El avance no puede ser negativo.";
    }

    if (($_POST['total_ventas'] ?? '') !== '' && (int)$_POST['total_ventas'] < 0) {
        $errores[] = "El total de ventas no puede ser negativo.";
    }

    // Conservar la portada actual si no se selecciona otra.
    $portada = $libro['portada'] ?? null;

    // Comprobar si se seleccionó una nueva portada.
    if (isset($_FILES['portada']) &&
        $_FILES['portada']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['portada']['error'] !== UPLOAD_ERR_OK) {
            $errores[] = "Ocurrió un error al subir la portada.";
        } elseif ($_FILES['portada']['size'] > 5 * 1024 * 1024) {
            $errores[] = "La imagen no puede superar los 5 MB.";
        } else {
            $tmp = $_FILES['portada']['tmp_name'];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmp);

            $tiposPermitidos = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($tiposPermitidos[$mime]) || !getimagesize($tmp)) {
                $errores[] = "La portada debe ser JPG, PNG o WEBP.";
            } else {
                $directorio = dirname(__DIR__, 2) . '/assets/portadas/';

                if (!is_dir($directorio) &&
                    !mkdir($directorio, 0755, true) &&
                    !is_dir($directorio)) {
                    $errores[] = "No se pudo crear la carpeta de portadas.";
                } else {
                    $nombreArchivo = bin2hex(random_bytes(16))
                        . '.' . $tiposPermitidos[$mime];

                    if (move_uploaded_file(
                        $tmp,
                        $directorio . $nombreArchivo
                    )) {
                        $portada = 'assets/portadas/' . $nombreArchivo;
                    } else {
                        $errores[] = "No se pudo guardar la nueva portada.";
                    }
                }
            }
        }
    }

    if (empty($errores)) {
        $_POST['portada'] = $portada;

        if ($tituloModel->update($id, $_POST)) {
            header("Location: index.php?msg=updated");
            exit;
        } else {
            $errores[] = "Error al actualizar el título.";
        }
    }

    // Mantener los datos escritos si ocurre algún error.
    $libro = array_merge($libro, $_POST);
    $libro['portada'] = $portada;
}

$fechaVal = !empty($libro['fecha_pub'])
    ? date('Y-m-d', strtotime($libro['fecha_pub']))
    : '';

$imagenActual = !empty($libro['portada'])
    ? '../../' . $libro['portada']
    : '../../assets/image/libro_default.jpg';

$baseUrl = '../../';
$activePage = 'titulos';
$pageTitle = 'Editar Título | BookManager';

include __DIR__ . '/../../includes/header.php';
?>

<section class="py-5">
    <div class="container px-5">
        <div class="row gx-5">

            <div class="col-lg-3 mb-4">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="small text-uppercase fw-bold text-muted px-3 py-2">
                            Navegación
                        </div>

                        <nav class="nav flex-column sidebar-nav gap-1">
                            <a class="nav-link" href="../../index.php">
                                <i class="bi bi-speedometer2 me-2"></i>Inicio
                            </a>
                            <a class="nav-link" href="../tiendas/index.php">
                                <i class="bi bi-shop me-2"></i>Tiendas
                            </a>
                            <a class="nav-link active" href="index.php">
                                <i class="bi bi-journal-bookmark me-2"></i>Títulos (Libros)
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bolder mb-0">
                        Editar Título #<?= htmlspecialchars($libro['id_titulo']) ?>
                    </h2>

                    <a href="index.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Volver
                    </a>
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

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">ID Título</label>
                                    <input
                                        type="text"
                                        class="form-control bg-light"
                                        value="<?= htmlspecialchars($libro['id_titulo']) ?>"
                                        readonly
                                    >
                                </div>

                                <div class="col-md-8">
                                    <label for="titulo" class="form-label fw-semibold">
                                        Título del Libro *
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="titulo"
                                        name="titulo"
                                        maxlength="100"
                                        value="<?= htmlspecialchars($libro['titulo'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="autor" class="form-label fw-semibold">
                                        Autor
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="autor"
                                        name="autor"
                                        maxlength="150"
                                        value="<?= htmlspecialchars($libro['autor'] ?? '') ?>"
                                        placeholder="Nombre del autor"
                                    >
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
                                        value="<?= htmlspecialchars($libro['nombre_editorial'] ?? $libro['nombre_pub'] ?? '') ?>"
                                        placeholder="Nombre de la editorial"
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="tipo" class="form-label fw-semibold">
                                        Categoría / Tipo *
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="tipo"
                                        name="tipo"
                                        maxlength="15"
                                        value="<?= htmlspecialchars($libro['tipo'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="fecha_pub" class="form-label fw-semibold">
                                        Fecha de publicación
                                    </label>
                                    <input
                                        type="date"
                                        class="form-control"
                                        id="fecha_pub"
                                        name="fecha_pub"
                                        value="<?= htmlspecialchars($fechaVal) ?>"
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label for="precio" class="form-label fw-semibold">
                                        Precio ($)
                                    </label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control"
                                        id="precio"
                                        name="precio"
                                        value="<?= htmlspecialchars((string)($libro['precio'] ?? '')) ?>"
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label for="avance" class="form-label fw-semibold">
                                        Avance ($)
                                    </label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control"
                                        id="avance"
                                        name="avance"
                                        value="<?= htmlspecialchars((string)($libro['avance'] ?? '0')) ?>"
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label for="total_ventas" class="form-label fw-semibold">
                                        Total de ventas
                                    </label>
                                    <input
                                        type="number"
                                        min="0"
                                        class="form-control"
                                        id="total_ventas"
                                        name="total_ventas"
                                        value="<?= htmlspecialchars((string)($libro['total_ventas'] ?? '0')) ?>"
                                    >
                                </div>

                                <div class="col-12">
                                    <label for="portada" class="form-label fw-semibold">
                                        Portada del libro
                                    </label>

                                    <div class="mb-3">
                                        <img
                                            id="vistaPortada"
                                            src="<?= htmlspecialchars($imagenActual) ?>"
                                            alt="Portada actual"
                                            style="width: 180px; height: 240px; object-fit: contain; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 5px;"
                                            onerror="this.onerror=null; this.src='../../assets/image/libro_default.jpg';"
                                        >
                                    </div>

                                    <input
                                        type="file"
                                        class="form-control"
                                        id="portada"
                                        name="portada"
                                        accept="image/jpeg,image/png,image/webp"
                                    >

                                    <div class="form-text">
                                        Selecciona una imagen JPG, PNG o WEBP. Máximo 5 MB.
                                        Si no seleccionas otra imagen, se conservará la portada actual.
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="notas" class="form-label fw-semibold">
                                        Notas / Sinopsis
                                    </label>
                                    <textarea
                                        class="form-control"
                                        id="notas"
                                        name="notas"
                                        maxlength="255"
                                        rows="3"
                                    ><?= htmlspecialchars($libro['notas'] ?? '') ?></textarea>
                                </div>

                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Actualizar cambios
                                </button>

                                <a href="index.php" class="btn btn-light border px-4">
                                    Cancelar
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('portada').addEventListener('change', function(event) {
    const archivo = event.target.files[0];

    if (archivo) {
        document.getElementById('vistaPortada').src =
            URL.createObjectURL(archivo);
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>