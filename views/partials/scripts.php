
    <script src="<?= asset('js/main.js') ?>"></script>
    <script src="<?= asset('js/notificar.js') ?>"></script>
    <script src="<?= asset('js/carrito.js') ?>"></script>
    <script src="<?= asset('js/cookies.js') ?>"></script>
    <?php foreach ($js ?? [] as $archivo): ?>
    <script src="<?= asset('js/' . $archivo) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
