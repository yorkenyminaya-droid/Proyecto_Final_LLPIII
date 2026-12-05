        </main>
        <!-- Footer o pie de pagina (Diseño original de la plantilla)-->
        <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto"><div class="small m-0 text-white">Copyright &copy; Control de Biblioteca <?= date('Y') ?> &mdash; Sistema POO PHP &amp; MySQL Modificado por Yorkeny Minaya DE5453</div></div>
                    <div class="col-auto">
                        <a class="link-light small" href="<?= $baseUrl ?>index.php">Inicio</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="<?= $baseUrl ?>views/tiendas/index.php">Tiendas</a>
                        <span class="text-white mx-1">&middot;</span>
                        <a class="link-light small" href="<?= $baseUrl ?>views/titulos/index.php">Títulos</a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="<?= $baseUrl ?>assets/js/scripts.js"></script>
    </body>
</html>
