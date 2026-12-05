<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
$old = [
    'id_tienda'     => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad'        => '',
    'estado'        => '',
    'cod_postal'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = array_merge($old, $_POST);

    if (empty(trim($_POST['id_tienda'] ?? ''))) {
        $errores[] = "El ID de la tienda es obligatorio (máx. 4 caracteres).";
    } elseif (strlen(trim($_POST['id_tienda'])) > 4) {
        $errores[] = "El ID de la tienda no puede superar los 4 caracteres.";
    } elseif ($tiendaModel->getById(trim($_POST['id_tienda']))) {
        $errores[] = "Ya existe una tienda con ese ID.";
    }

    if (empty(trim($_POST['nombre_tienda'] ?? ''))) {
        $errores[] = "El nombre de la tienda no puede estar vacío.";
    }

    if (!empty($_POST['estado']) && strlen(trim($_POST['estado'])) !== 2) {
        $errores[] = "El estado debe tener exactamente 2 letras (ej. CA, NY).";
    }

    if (empty($errores)) {
        if ($tiendaModel->create($_POST)) {
            header("Location: index.php?msg=created");
            exit;
        } else {
            $errores[] = "No se pudo guardar la tienda en la base de datos.";
        }
    }
}

$baseUrl = '../../';
$activePage = 'tiendas';
$pageTitle = 'Nueva Tienda | BookManager';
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
                    <h2 class="fw-bolder mb-0">Registrar Nueva Tienda</h2>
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
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="id_tienda" class="form-label fw-semibold">ID Tienda *</label>
                                    <input type="text" class="form-control" id="id_tienda" name="id_tienda" maxlength="4" placeholder="Ej. 8055" value="<?= htmlspecialchars($old['id_tienda']) ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label for="nombre_tienda" class="form-label fw-semibold">Nombre de la Tienda *</label>
                                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="60" placeholder="Ej. Librería Central" value="<?= htmlspecialchars($old['nombre_tienda']) ?>" required>
                                </div>
                                <div class="col-12">
                                    <label for="direcc_tienda" class="form-label fw-semibold">Dirección</label>
                                    <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="80" placeholder="Calle, número, sector" value="<?= htmlspecialchars($old['direcc_tienda']) ?>">
                                </div>
                                <div class="col-md-5">
                                    <label for="ciudad" class="form-label fw-semibold">Ciudad</label>
                                    <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="30" value="<?= htmlspecialchars($old['ciudad']) ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="estado" class="form-label fw-semibold">Estado (2 letras)</label>
                                    <input type="text" class="form-control text-uppercase" id="estado" name="estado" maxlength="2" placeholder="CA" value="<?= htmlspecialchars($old['estado']) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="cod_postal" class="form-label fw-semibold">Código Postal</label>
                                    <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5" placeholder="90210" value="<?= htmlspecialchars($old['cod_postal']) ?>">
                                </div>
                            </div>
                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Guardar Tienda</button>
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
