<?php
// Shared page bottom: closes the layout and loads the page's scripts.
?>
<?php if ($user): ?>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php foreach ($scripts as $script): ?>
  <script src="assets/js/<?= e($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
