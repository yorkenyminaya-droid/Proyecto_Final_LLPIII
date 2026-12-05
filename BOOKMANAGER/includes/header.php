<?php
// Calcula la ruta base relativa automáticamente para soportar raíz y subcarpetas views/*
$baseUrl = $baseUrl ?? './';
$activePage = $activePage ?? 'inicio';
$pageTitle = $pageTitle ?? 'BookManager - Gestión Editorial';
?>
<!DOCTYPE html>
<html lang="es" class="h-100">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Sistema de Gestión de Inventario de Libros y Red de Distribución" />
        <meta name="author" content="BookManager" />
        <title><?= htmlspecialchars($pageTitle) ?></title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="<?= $baseUrl ?>assets/image/logo.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="<?= $baseUrl ?>assets/css/styles.css" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column h-100 bg-light">
        <main class="flex-shrink-0">
            <!-- Navigation (Misma estructura y estilo bg-dark navbar-dark de la plantilla original)-->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container px-5">
                    <a class="navbar-brand fw-bold" href="<?= $baseUrl ?>index.php">
                        <i class="bi bi-book-half text-primary me-2"></i>BookManager
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link <?= $activePage === 'inicio' ? 'active fw-semibold' : '' ?>" href="<?= $baseUrl ?>index.php">
                                    <i class="bi bi-speedometer2 me-1"></i>Inicio
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $activePage === 'tiendas' ? 'active fw-semibold' : '' ?>" href="<?= $baseUrl ?>views/tiendas/index.php">
                                    <i class="bi bi-shop me-1"></i>Tiendas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $activePage === 'titulos' ? 'active fw-semibold' : '' ?>" href="<?= $baseUrl ?>views/titulos/index.php">
                                    <i class="bi bi-journal-bookmark me-1"></i>Títulos
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" id="navbarDropdownAcciones" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Registro Rápido</a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownAcciones">
                                    <li><a class="dropdown-item" href="<?= $baseUrl ?>views/tiendas/crear.php"><i class="bi bi-plus-circle me-2 text-primary"></i>Nueva Tienda</a></li>
                                    <li><a class="dropdown-item" href="<?= $baseUrl ?>views/titulos/crear.php"><i class="bi bi-plus-circle me-2 text-primary"></i>Nuevo Título</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
