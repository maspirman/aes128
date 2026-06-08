        </div><!-- content-area -->
        <footer class="app-footer text-center py-3">
            <small>&copy; <?= date('Y') ?> <?= Security::escape($config['company']) ?> | <?= Security::escape($config['brand']) ?> | v<?= Security::escape($config['version']) ?></small>
        </footer>
    </div><!-- main-content -->
</div><!-- wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= $config['base_url'] ?>/assets/js/app.js"></script>
</body>
</html>
