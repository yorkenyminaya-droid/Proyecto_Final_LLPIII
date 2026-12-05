<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header("Location: index.php");
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty(trim($_POST['nombre_tienda'] ?? ''))) {
        $errores[] = "El nombre de la tienda no puede estar vacío.";
    }
    if (!empty($_POST['estado']) && strlen(trim($_POST['estado'])) !== 2) {
        $errores[] = "El estado debe tener exactamente 2 letras.";
    }

    if (empty($errores)) {
        if ($tiendaModel->update($id, $_POST)) {
            header("Location: index.php?msg=updated");
            exit;
        } else {
            $errores[] = "Error al actualizar la tienda.";
        }
    }
    $tienda = array_merge($tienda, $_POST);
}

$baseUrl = '../../';
$activePage = 'tiendas';
$pageTitle = 'Editar Tienda | BookManager';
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
                    <h2 class="fw-bolder mb-0">Editar Tienda #<?= htmlspecialchars($tienda['id_tienda']) ?></h2>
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
                                    <label class="form-label fw-semibold">ID Tienda</label>
                                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($tienda['id_tienda']) ?>" readonly>
                                </div>
                                <div class="col-md-8">
                                    <label for="nombre_tienda" class="form-label fw-semibold">Nombre de la Tienda *</label>
                                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="60" value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>" required>
                                </div>
                                <div class="col-12">
                                    <label for="direcc_tienda" class="form-label fw-semibold">Dirección</label>
                                    <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="80" value="<?= htmlspecialchars($tienda['direcc_tienda'] ?? '') ?>">
                                </div>
                                <div class="col-md-5">
                                    <label for="ciudad" class="form-label fw-semibold">Ciudad</label>
                                    <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="30" value="<?= htmlspecialchars($tienda['ciudad'] ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="estado" class="form-label fw-semibold">Estado</label>
                                    <input type="text" class="form-control text-uppercase" id="estado" name="estado" maxlength="2" value="<?= htmlspecialchars($tienda['estado'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="cod_postal" class="form-label fw-semibold">Código Postal</label>
                                    <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5" value="<?= htmlspecialchars($tienda['cod_postal'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-2"></i>Actualizar Cambios</button>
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
