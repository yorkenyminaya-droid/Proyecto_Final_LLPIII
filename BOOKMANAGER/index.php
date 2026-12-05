<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->countAll();
$totalTitulos = $tituloModel->countAll();
$totalPublicadores = count($tituloModel->getPublicadores());
$ultimosTitulos = array_slice($tituloModel->getAll(), 0, 5);

$baseUrl = './';
$activePage = 'inicio';
$pageTitle = 'Inicio | BookManager Dashboard';
include __DIR__ . '/includes/header.php';
?>

<!-- Header (Misma estética bg-dark py-5 de la plantilla)-->
<header class="bg-dark py-5">
    <div class="container px-5">
        <div class="row gx-5 align-items-center justify-content-between">
            <div class="col-lg-8">
                <div class="my-3 text-center text-lg-start">
                    <h1 class="display-5 fw-bolder text-white mb-2">
                        Gestor de Libros
                    </h1>
                    <p class="lead fw-normal text-white-50 mb-4">Gestiona el inventario de libros y la red de distribución </p>
                        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-lg-start">
                        <a class="btn btn-primary btn-lg px-4 me-sm-3" href="views/titulos/index.php"><i class="bi bi-journal-bookmark me-2"></i>Gestionar Títulos</a>
                        <a class="btn btn-outline-light btn-lg px-4" href="views/tiendas/index.php"><i class="bi bi-shop me-2"></i>Gestionar Tiendas</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-end">
                <div class="card bg-primary bg-gradient text-white border-0 shadow rounded-3 p-4 text-start">
                    <div>
                        <img src="assets/image/logo_libreria.png" alt="logo libreria" style="width: 300px; height: auto;">
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Contenido Principal con Sidebar Funcional + Resumen -->
<section class="py-5">
    <div class="container px-5">
        <div class="row gx-5">
            <!-- Sidebar lateral funcional -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-3">
                        <div class="small text-uppercase fw-bold text-muted px-3 py-2">Navegación</div>
                        <nav class="nav flex-column sidebar-nav gap-1">
                            <a class="nav-link active" href="index.php"><i class="bi bi-speedometer2 me-2"></i>Inicio</a>
                            <a class="nav-link" href="views/tiendas/index.php"><i class="bi bi-shop me-2"></i>Tiendas</a>
                            <a class="nav-link" href="views/titulos/index.php"><i class="bi bi-journal-bookmark me-2"></i>Títulos (Libros)</a>
                        </nav>
                        <hr class="my-3">
                        <div class="small text-uppercase fw-bold text-muted px-3 pb-2">Accesos Directos</div>
                        <div class="d-grid gap-2 px-2">
                            <a href="views/tiendas/crear.php" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-1"></i>Agregar Tienda</a>
                            <a href="views/titulos/crear.php" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-plus-lg me-1"></i>Agregar Título</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjetas KPI y Vista Rápida -->
            <div class="col-lg-9">
                <div class="row gx-4 mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow border-0 rounded-3">
                            <div class="card-body p-4">
                                <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-journal-text"></i></div>
                                <div class="small text-muted text-uppercase fw-bold">Total Títulos</div>
                                <h2 class="fw-bolder mb-1"><?= $totalTitulos ?></h2>
                                <a href="views/titulos/index.php" class="text-decoration-none small">Ver catálogo completo &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow border-0 rounded-3">
                            <div class="card-body p-4">
                                <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-shop"></i></div>
                                <div class="small text-muted text-uppercase fw-bold">Tiendas Activas</div>
                                <h2 class="fw-bolder mb-1"><?= $totalTiendas ?></h2>
                                <a href="views/tiendas/index.php" class="text-decoration-none small">Ver red de distribución &rarr;</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow border-0 rounded-3">
                            <div class="card-body p-4">
                                <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-building"></i></div>
                                <div class="small text-muted text-uppercase fw-bold">Editoriales</div>
                                <h2 class="fw-bolder mb-1"><?= $totalPublicadores ?></h2>
                                <span class="text-muted small">Tabla publicadores vinculada</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla resumen de títulos recientes -->
                <div class="card shadow border-0 rounded-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Catálogo Reciente de Títulos</h5>
                        <a href="views/titulos/crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Nuevo Título</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Título</th>
                                        <th>Editorial</th>
                                        <th>Categoría</th>
                                        <th class="text-end pe-4">Precio</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($ultimosTitulos)): ?>
                                        <tr><td colspan="5" class="text-center py-4 text-muted">No hay títulos registrados aún.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($ultimosTitulos as $item): ?>
                                            <tr>
                                                <td class="ps-4 fw-semibold"><?= htmlspecialchars($item['id_titulo']) ?></td>
                                                <td><?= htmlspecialchars($item['titulo']) ?></td>
                                                <td><?= htmlspecialchars($item['nombre_pub'] ?? 'Sin editorial') ?></td>
                                                <td><span class="badge bg-primary bg-gradient rounded-pill"><?= htmlspecialchars($item['tipo']) ?></span></td>
                                                <td class="text-end pe-4 fw-bold">
                                                    <?= $item['precio'] !== null ? '$' . number_format((float)$item['precio'], 2) : 'N/D' ?>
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

<!-- Sección de Libros Destacados -->
<section class="py-5 bg-light">
    <div class="container px-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bolder mb-1">Libros destacados</h2>
                <p class="text-muted mb-0">
                    Descubre algunos títulos de nuestro catálogo.
                </p>
            </div>

            <a href="views/titulos/catalogo.php"
                class="btn btn-outline-primary">
                Ver catálogo completo
            </a>
        </div>

        <div class="row g-4">

            <!-- Libro 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">

                    <img src="assets/image/libro1.jpg"
                         class="card-img-top"
                         alt="Portada del libro El Principito"
                         style="height: 280px; object-fit: contain; padding: 15px;">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            El Principito
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person me-2"></i>
                            Antoine de Saint-Exupéry
                        </p>

                        <p class="small mb-2">
                            <strong>Editorial:</strong> Salamandra
                        </p>

                        <p class="small mb-3">
                            <strong>Fecha:</strong> 1943
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold fs-5">
                                $15.00
                            </span>

                            <span class="badge bg-primary rounded-pill">
                                Literatura
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Libro 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">

                    <img src="assets/image/libro2.jpg"
                         class="card-img-top"
                         alt="Portada del libro Cien años de soledad"
                         style="height: 280px; object-fit: contain; padding: 15px;">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Cien años de soledad
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person me-2"></i>
                            Gabriel García Márquez
                        </p>

                        <p class="small mb-2">
                            <strong>Editorial:</strong> Sudamericana
                        </p>

                        <p class="small mb-3">
                            <strong>Fecha:</strong> 1967
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold fs-5">
                                $25.00
                            </span>

                            <span class="badge bg-primary rounded-pill">
                                Novela
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Libro 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">

                    <img src="assets/image/libro3.jpg"
                         class="card-img-top"
                         alt="Portada del libro Don Quijote de la Mancha"
                         style="height: 280px; object-fit: contain; padding: 15px;">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Don Quijote de la Mancha
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person me-2"></i>
                            Miguel de Cervantes
                        </p>

                        <p class="small mb-2">
                            <strong>Editorial:</strong> Real Academia Española
                        </p>

                        <p class="small mb-3">
                            <strong>Fecha:</strong> 1605
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold fs-5">
                                $30.00
                            </span>

                            <span class="badge bg-primary rounded-pill">
                                Clásico
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Libro 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">

                    <img src="assets/image/libro4.jpg"
                         class="card-img-top"
                         alt="Portada del libro Orgullo y prejuicio"
                         style="height: 280px; object-fit: contain; padding: 15px;">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Orgullo y prejuicio
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person me-2"></i>
                            Jane Austen
                        </p>

                        <p class="small mb-2">
                            <strong>Editorial:</strong> Penguin Classics
                        </p>

                        <p class="small mb-3">
                            <strong>Fecha:</strong> 1813
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold fs-5">
                                $18.00
                            </span>

                            <span class="badge bg-primary rounded-pill">
                                Romance
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Libro 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">

                    <img src="assets/image/libro5.jpg"
                         class="card-img-top"
                         alt="Portada del libro El alquimista"
                         style="height: 280px; object-fit: contain; padding: 15px;">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            El alquimista
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person me-2"></i>
                            Paulo Coelho
                        </p>

                        <p class="small mb-2">
                            <strong>Editorial:</strong> HarperCollins
                        </p>

                        <p class="small mb-3">
                            <strong>Fecha:</strong> 1988
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold fs-5">
                                $20.00
                            </span>

                            <span class="badge bg-primary rounded-pill">
                                Ficción
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Libro 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">

                    <img src="assets/image/libro6.jpg"
                         class="card-img-top"
                         alt="Portada del libro Harry Potter y la piedra filosofal"
                         style="height: 280px; object-fit: contain; padding: 15px;">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Harry Potter y la piedra filosofal
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person me-2"></i>
                            J. K. Rowling
                        </p>

                        <p class="small mb-2">
                            <strong>Editorial:</strong> Salamandra
                        </p>

                        <p class="small mb-3">
                            <strong>Fecha:</strong> 1997
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold fs-5">
                                $28.00
                            </span>

                            <span class="badge bg-primary rounded-pill">
                                Fantasía
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
