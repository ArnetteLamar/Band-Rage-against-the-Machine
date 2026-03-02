<?php

require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';
require_admin();

$root = realpath(__DIR__ . '/../uploads') ?: (__DIR__ . '/../uploads');
$webBase = base_url() . '/uploads';

$files = [];
if (is_dir($root)) {
  $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
  foreach ($it as $f) {
    if (!$f->isFile()) continue;
    $ext = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp','gif','svg'])) continue;
    $abs = $f->getPathname();
    $rel = str_replace(str_replace('\\','/',$root), '', str_replace('\\','/',$abs));
    $url = $webBase . $rel;
    $files[] = [
      'name' => $f->getFilename(),
      'url'  => $url,
      'size' => $f->getSize(),
      'mtime'=> $f->getMTime(),
      'dir'  => trim(dirname($rel), '/\\'),
    ];
  }
}
usort($files, fn($a,$b)=> $b['mtime'] <=> $a['mtime']); // mais recentes primeiro

$page_title = 'Admin — Uploads';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<h1 class="text-danger mb-3">Uploads</h1>

<?php if (!$files): ?>
  <div class="alert alert-info">Ainda não existem imagens em <code>/uploads</code>.</div>
<?php else: ?>
  <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3">
    <?php foreach ($files as $f): ?>
      <div class="col">
        <div class="card bg-dark border border-secondary h-100">
          <a href="<?= h($f['url']) ?>" target="_blank" class="ratio ratio-1x1">
            <img src="<?= h($f['url']) ?>" alt="<?= h($f['name']) ?>" class="img-fluid"
                 style="object-fit:cover;border-top-left-radius:.375rem;border-top-right-radius:.375rem">
          </a>
          <div class="card-body p-2">
            <div class="small text-truncate" title="<?= h($f['name']) ?>">
              <?= h($f['name']) ?>
            </div>
            <div class="text-secondary small">
              <?= h($f['dir'] ?: '/') ?>
            </div>
            <div class="text-secondary small">
              <?= number_format($f['size']/1024, 1) ?> KB
            </div>
            <div class="text-secondary small">
              <?= date('Y-m-d H:i', $f['mtime']) ?>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
