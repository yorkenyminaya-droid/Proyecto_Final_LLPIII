
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->getConnection();

$tituloModel = new Titulo($db);
$libros = $tituloModel->getAll();

$pageTitle = 'Catálogo de Libros';
$baseUrl = '../../';

include __DIR__ . '/../../includes/header.php';
?>

<style>
    .portada-libro {
        height: 280px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-color: #f8f9fa;
    }

    .portada-libro img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .tarjeta-libro {
        height: 100%;
        transition: transform 0.2s ease;
    }

    .tarjeta-libro:hover {
        transform: translateY(-4px);
    }
</style>

<section class="py-5 bg-light">
    <div class="container px-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold">Catálogo de Libros</h1>
                <p class="text-muted mb-0">
                    Explora todos los libros registrados.
                </p>
            </div>

            <a href="crear.php" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Agregar libro
            </a>
        </div>

        <div class="row g-4">

            <?php if (empty($libros)): ?>

                <div class="col-12">
                    <div class="alert alert-info">
                        No hay libros registrados todavía.
                    </div>
                </div>

            <?php else: ?>

                <?php foreach ($libros as $libro): ?>

                    <?php
                    $rutaDefault = '../../assets/image/libro_default.jpg';

                    if (!empty($libro['portada'])) {
                        $rutaPortada = '../../' . ltrim($libro['portada'], '/');
                    } else {
                        $rutaPortada = $rutaDefault;
                    }

                    $editorial = !empty($libro['nombre_editorial'])
                        ? $libro['nombre_editorial']
                        : (!empty($libro['nombre_pub'])
                            ? $libro['nombre_pub']
                            : 'Sin editorial');
                    ?>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card tarjeta-libro shadow-sm border-0 rounded-3">

                            <div class="portada-libro">
                                <img
                                    src="<?= htmlspecialchars($rutaPortada, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="Portada de <?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?>"
                                    onerror="this.onerror=null; this.src='<?= htmlspecialchars($rutaDefault, ENT_QUOTES, 'UTF-8') ?>';"
                                >
                            </div>

                            <div class="card-body d-flex flex-column">

                                <h5 class="card-title fw-bold">
                                    <?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?>
                                </h5>

                                <!-- Editorial -->
                            <p class="text-muted small mb-2">
                            <i class="bi bi-building me-1"></i>
                            <?= htmlspecialchars(
                             !empty($libro['nombre_editorial'])
                            ? $libro['nombre_editorial']
                            : ($libro['nombre_pub'] ?? 'Sin editorial')
                            ) ?>
                            </p>

                            <!-- Autor -->
                            <p class="text-muted small mb-2">
                            <i class="bi bi-person me-1"></i>
                            <?= htmlspecialchars($libro['autor'] ?? 'Autor no registrado') ?>
                            </p>

                            <!-- Fecha de publicación -->
                            <p class="text-muted small mb-2">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?php
                                if (!empty($libro['fecha_pub'])) {
                                echo htmlspecialchars(
                                date('d/m/Y', strtotime($libro['fecha_pub']))
                                );
                                } else {
                                echo 'Fecha no registrada';
                                }
                                ?>
                            </p>

                                <p class="small mb-3">
                                    <strong>Categoría:</strong>
                                    <?= htmlspecialchars($libro['tipo'] ?? 'Sin categoría', ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <div class="mt-auto d-flex justify-content-between align-items-center">

                                    <span class="text-primary fw-bold fs-5">
                                        <?= $libro['precio'] !== null
                                            ? '$' . number_format((float) $libro['precio'], 2)
                                            : 'N/D' ?>
                                    </span>

                                    <span class="badge bg-primary rounded-pill">
                                        <?= htmlspecialchars($libro['tipo'] ?? 'Libro', ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
