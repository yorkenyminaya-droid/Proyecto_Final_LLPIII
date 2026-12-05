<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$msg = $_GET['msg'] ?? '';
$baseUrl = '../../';
$activePage = 'tiendas';
$pageTitle = 'Tiendas | BookManager';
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
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4">
                    <div>
                        <h2 class="fw-bolder mb-1">Red de Distribución (Tiendas)</h2>
                        <p class="text-muted mb-0">Administra las librerías y puntos de venta registrados.</p>
                    </div>
                    <a href="crear.php" class="btn btn-primary mt-3 mt-sm-0"><i class="bi bi-plus-circle me-2"></i>Nueva Tienda</a>
                </div>

                <?php if ($msg === 'created'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Tienda registrada exitosamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif ($msg === 'updated'): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        Datos de la tienda actualizados correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif ($msg === 'deleted'): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        La tienda fue eliminada del sistema.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Nombre Tienda</th>
                                        <th>Dirección</th>
                                        <th>Ciudad / Estado</th>
                                        <th>Cód. Postal</th>
                                        <th class="text-end pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($tiendas)): ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">No hay tiendas registradas.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($tiendas as $t): ?>
                                            <tr>
                                                <td class="ps-4 fw-bold"><?= htmlspecialchars($t['id_tienda']) ?></td>
                                                <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                                                <td><?= htmlspecialchars($t['direcc_tienda'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars(trim(($t['ciudad'] ?? '') . ' ' . ($t['estado'] ?? ''))) ?></td>
                                                <td><?= htmlspecialchars($t['cod_postal'] ?? '-') ?></td>
                                                <td class="text-end pe-4">
                                                    <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
