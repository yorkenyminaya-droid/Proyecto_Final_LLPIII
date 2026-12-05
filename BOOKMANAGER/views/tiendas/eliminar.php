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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    if ($tiendaModel->delete($id)) {
        header("Location: index.php?msg=deleted");
        exit;
    }
}

$baseUrl = '../../';
$activePage = 'tiendas';
$pageTitle = 'Eliminar Tienda | BookManager';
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
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="feature bg-danger bg-gradient text-white rounded-3 mb-3"><i class="bi bi-exclamation-triangle"></i></div>
                        <h3 class="fw-bolder mb-2">Confirmar Eliminación</h3>
                        <p class="text-muted mb-4">
                            ¿Estás seguro de que deseas eliminar la tienda <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong> (ID: <code><?= htmlspecialchars($tienda['id_tienda']) ?></code>)? Esta acción no se puede deshacer.
                        </p>
                        <form method="POST" action="" class="d-inline-flex gap-2">
                            <input type="hidden" name="confirmar" value="1">
                            <button type="submit" class="btn btn-danger px-4"><i class="bi bi-trash me-2"></i>Sí, Eliminar</button>
                            <a href="index.php" class="btn btn-outline-secondary px-4">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
