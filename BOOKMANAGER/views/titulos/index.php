<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$msg = $_GET['msg'] ?? '';
$baseUrl = '../../';
$activePage = 'titulos';
$pageTitle = 'Títulos (Libros) | BookManager';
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
                        <h2 class="fw-bolder mb-1">Inventario de Libros (Títulos)</h2>
                        <p class="text-muted mb-0">Catálogo editorial, precios y ventas acumuladas.</p>
                    </div>
                    <a href="crear.php" class="btn btn-primary mt-3 mt-sm-0"><i class="bi bi-plus-circle me-2"></i>Nuevo Título</a>
                </div>

                <?php if ($msg === 'created'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Título agregado al inventario correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif ($msg === 'updated'): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        Título actualizado correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif ($msg === 'deleted'): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Título eliminado del inventario.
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
                                        <th>Título</th>
                                        <th>Editorial</th>
                                        <th>Tipo</th>
                                        <th class="text-end">Precio</th>
                                        <th class="text-end">Ventas</th>
                                        <th class="text-end pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($titulos)): ?>
                                        <tr><td colspan="7" class="text-center py-4 text-muted">No hay títulos registrados.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($titulos as $lib): ?>
                                            <tr>
                                                <td class="ps-4 fw-bold"><?= htmlspecialchars($lib['id_titulo']) ?></td>
                                                <td><?= htmlspecialchars($lib['titulo']) ?></td>
                                                <td><?= htmlspecialchars($lib['nombre_pub'] ?? 'Sin asignar') ?></td>
                                                <td><span class="badge bg-primary bg-gradient rounded-pill"><?= htmlspecialchars($lib['tipo']) ?></span></td>
                                                <td class="text-end fw-semibold">
                                                    <?= $lib['precio'] !== null ? '$' . number_format((float)$lib['precio'], 2) : 'N/D' ?>
                                                </td>
                                                <td class="text-end"><?= number_format((int)$lib['total_ventas']) ?></td>
                                                <td class="text-end pe-4">
                                                    <a href="editar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="eliminar.php?id=<?= urlencode($lib['id_titulo']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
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
