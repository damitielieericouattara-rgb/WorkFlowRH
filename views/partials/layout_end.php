        </main>
    </div>
    <div id="toastContainer" class="toast-container"></div>
    <div id="notifPanel" class="notif-panel hidden"></div>
    <script>const BASE_URL = '<?= base_url('') ?>'; const USER_ID = <?= (int) user_id() ?>;</script>
    <script src="<?= asset_url('js/app.js') ?>"></script>
    <script src="<?= asset_url('js/api.js') ?>"></script>
    <?php if (!empty($extraScripts)): foreach ((array)$extraScripts as $s): ?>
    <script src="<?= asset_url('js/' . $s) ?>"></script>
    <?php endforeach; endif; ?>
</body>
</html>
