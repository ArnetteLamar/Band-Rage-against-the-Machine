<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD']==='POST') {
  if (($_POST['action'] ?? '') === 'create') {
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $img = null;

    if (!empty($_FILES['image']['name'])) {
      $dir = __DIR__ . '/../uploads/products';
      if (!is_dir($dir)) mkdir($dir, 0775, true);
      $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
      $fname = 'p_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . strtolower($ext);
      move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $fname);
      $img = '/Banda/uploads/products/' . $fname;
    }

    $st = $pdo->prepare('INSERT INTO products (name,description,price,image) VALUES (?,?,?,?)');
    $st->execute([$name, $desc, $price, $img]);

    $pid = (int)$pdo->lastInsertId();
    $sizes = ['S','L','XL'];
    $stocks = $_POST['stock'] ?? [];
    $ins = $pdo->prepare('INSERT INTO product_variants (product_id,size,stock) VALUES (?,?,?)');
    foreach ($sizes as $s) { $ins->execute([$pid, $s, max(0,(int)($stocks[$s] ?? 0))]); }
  }

  if (($_POST['action'] ?? '') === 'update') {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $imgSet = '';

    if (!empty($_FILES['image']['name'])) {
      $dir = __DIR__ . '/../uploads/products';
      if (!is_dir($dir)) mkdir($dir, 0775, true);
      $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
      $fname = 'p_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . strtolower($ext);
      move_uploaded_file($_FILES['image']['tmp_name'], $dir . '/' . $fname);
      $img = '/Banda/uploads/products/' . $fname;
      $imgSet = ', image=' . $pdo->quote($img);
    }

    $pdo->exec("UPDATE products SET name=".$pdo->quote($name).", description=".$pdo->quote($desc).", price=".$pdo->quote($price)." {$imgSet} WHERE id=".$id);

    $sizes = ['S','L','XL'];
    foreach ($sizes as $s) {
      $q = $pdo->prepare('INSERT INTO product_variants (product_id,size,stock) VALUES (?,?,?)
                          ON DUPLICATE KEY UPDATE stock=VALUES(stock)');
      $q->execute([$id, $s, max(0,(int)($_POST['stock'][$s] ?? 0))]);
    }
  }

  if (($_POST['action'] ?? '') === 'delete') {
    $id = (int)$_POST['id'];
    $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
  }

  header('Location: /Banda/admin/products.php'); exit;
}

$products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
$stVar = $pdo->prepare('SELECT size,stock FROM product_variants WHERE product_id=? ORDER BY FIELD(size,"S","L","XL")');

$page_title = 'Admin — Produtos';
$logo_src   = '/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<h1 class="text-danger mb-3">Produtos</h1>

<!-- Criar novo -->
<div class="bg-dark border border-secondary rounded p-3 mb-4">
  <h5 class="text-success">Novo produto</h5>
  <form method="post" enctype="multipart/form-data" class="row g-2">
    <input type="hidden" name="action" value="create">
    <div class="col-md-4"><input class="form-control" name="name" placeholder="Nome" required></div>
    <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="price" placeholder="Preço" required></div>
    <div class="col-md-4"><input class="form-control" name="description" placeholder="Descrição"></div>
    <div class="col-md-2"><input class="form-control" type="file" name="image"></div>
    <div class="col-12 d-flex gap-2 align-items-end">
      <div><label class="form-label">Stock S</label><input class="form-control" type="number" name="stock[S]" value="0" min="0" style="width:110px"></div>
      <div><label class="form-label">Stock L</label><input class="form-control" type="number" name="stock[L]" value="0" min="0" style="width:110px"></div>
      <div><label class="form-label">Stock XL</label><input class="form-control" type="number" name="stock[XL]" value="0" min="0" style="width:110px"></div>
      <button class="btn btn-outline-light ms-auto">Criar</button>
    </div>
  </form>
</div>

<!-- Lista -->
<div class="table-responsive">
  <table class="table table-dark align-middle">
    <thead><tr><th>#</th><th>Produto</th><th>Preço</th><th>Stock S/L/XL</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($products as $p): ?>
      <?php
        $stVar->execute([$p['id']]);
        $vmap = ['S'=>0,'L'=>0,'XL'=>0];
        foreach ($stVar->fetchAll() as $v) { $vmap[$v['size']] = (int)$v['stock']; }
      ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <img src="<?= h($p['image'] ?: '/Banda/uploads/img/album1.jpg') ?>" width="56" height="56" style="object-fit:cover;border-radius:6px">
            <div>
              <div class="fw-bold"><?= h($p['name']) ?></div>
              <div class="small text-secondary"><?= h($p['description']) ?></div>
            </div>
          </div>
        </td>
        <td>€ <?= number_format($p['price'],2) ?></td>
        <td>
          <form method="post" class="d-flex align-items-center gap-2">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <input class="form-control form-control-sm" type="number" name="stock[S]"  value="<?= $vmap['S']  ?>" style="width:90px" min="0">
            <input class="form-control form-control-sm" type="number" name="stock[L]"  value="<?= $vmap['L']  ?>" style="width:90px" min="0">
            <input class="form-control form-control-sm" type="number" name="stock[XL]" value="<?= $vmap['XL'] ?>" style="width:90px" min="0">
        </td>
        <td class="text-end">
            <button class="btn btn-sm btn-outline-light">Guardar</button>
          </form>
          <form method="post" class="d-inline" onsubmit="return confirm('Apagar produto?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Apagar</button>
          </form>
        </td>
      </tr>

      <tr>
        <td></td>
        <td colspan="4">
          <form method="post" enctype="multipart/form-data" class="row g-2">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <div class="col-md-3"><input class="form-control" name="name" value="<?= h($p['name']) ?>"></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="price" value="<?= number_format($p['price'],2,'.','') ?>"></div>
            <div class="col-md-5"><input class="form-control" name="description" value="<?= h($p['description']) ?>"></div>
            <div class="col-md-2"><input class="form-control" type="file" name="image"></div>
            <div class="col-12"><button class="btn btn-outline-light">Guardar detalhes</button></div>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
