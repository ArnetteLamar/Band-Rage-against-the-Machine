<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/helpers.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = ['name'=>'','description'=>'','price'=>'','stock'=>'','image'=>null];

if ($id) {
  $st = $pdo->prepare('SELECT * FROM products WHERE id=?');
  $st->execute([$id]);
  $product = $st->fetch() ?: $product;
}

$err=''; $ok='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $desc = trim($_POST['description'] ?? '');
  $price= (float)($_POST['price'] ?? 0);
  $stock= (int)($_POST['stock'] ?? 0);

  if ($name==='') $err='Nome é obrigatório.';
  if ($err==='') {
    // upload de imagem (opcional)
    $imgRel = $product['image']; // mantém a anterior se não enviar nova
    if (!empty($_FILES['image']['name'])) {
      if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $err = 'Falha no upload da imagem.';
      } else {
        $max = 3 * 1024 * 1024;
        if ($_FILES['image']['size'] > $max) $err='Imagem > 3MB.';
        if ($err==='') {
          $finfo = new finfo(FILEINFO_MIME_TYPE);
          $mime  = $finfo->file($_FILES['image']['tmp_name']);
          $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
          if (!isset($allowed[$mime])) $err='Formato inválido (JPG/PNG/WEBP).';
          if ($err==='') {
            $ext = $allowed[$mime];
            $fname = 'p_' . ($id?:'new') . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $destRel = '/Banda/uploads/products/' . $fname;
            $destAbs = __DIR__ . '/../uploads/products/' . $fname;
            if (!is_dir(__DIR__ . '/../uploads/products')) {
              @mkdir(__DIR__ . '/../uploads/products', 0775, true);
            }
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destAbs)) {
             
              if (!empty($product['image']) && str_starts_with($product['image'], '/Banda/uploads/products/')) {
                $oldAbs = __DIR__ . '/..' . str_replace('/Banda','',$product['image']);
                if (is_file($oldAbs)) @unlink($oldAbs);
              }
              $imgRel = $destRel;
            } else $err='Não foi possível gravar a imagem.';
          }
        }
      }
    }

    if ($err==='') {
      if ($id) {
        $pdo->prepare('UPDATE products SET name=?,description=?,price=?,stock=?,image=? WHERE id=?')
            ->execute([$name,$desc,$price,$stock,$imgRel,$id]);
        $ok='Produto atualizado.';
      } else {
        $pdo->prepare('INSERT INTO products (name,description,price,stock,image) VALUES (?,?,?,?,?)')
            ->execute([$name,$desc,$price,$stock,$imgRel]);
        $id = (int)$pdo->lastInsertId();
        $ok='Produto criado.';
      }
      // refresh dos dados
      $st = $pdo->prepare('SELECT * FROM products WHERE id=?');
      $st->execute([$id]);
      $product = $st->fetch() ?: $product;
    }
  }
}

$page_title = ($id?'Editar':'Novo').' produto';
$logo_src   = '/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<h1 class="text-danger mb-3"><?= h($page_title) ?></h1>

<?php if($err): ?><div class="alert alert-danger"><?= h($err) ?></div><?php endif; ?>
<?php if($ok):  ?><div class="alert alert-success"><?= h($ok) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="bg-dark border border-secondary rounded p-3" style="max-width:720px">
  <div class="mb-2">
    <label class="form-label text-danger">Nome</label>
    <input class="form-control" name="name" required value="<?= h($product['name']) ?>">
  </div>

  <div class="mb-2">
    <label class="form-label text-danger">Descrição</label>
    <textarea class="form-control" name="description" rows="4"><?= h($product['description']) ?></textarea>
  </div>

  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label text-danger">Preço (€)</label>
      <input class="form-control" type="number" step="0.01" min="0" name="price" required value="<?= h($product['price']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label text-danger">Stock</label>
      <input class="form-control" type="number" min="0" name="stock" required value="<?= h($product['stock']) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label text-danger">Imagem</label>
      <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*">
    </div>
  </div>

  <?php if(!empty($product['image'])): ?>
    <div class="mt-3">
      <p class="text-secondary small mb-1">Imagem atual:</p>
      <img src="<?= h($product['image']) ?>" width="180" height="120" style="object-fit:cover;border-radius:8px">
    </div>
  <?php endif; ?>

  <div class="mt-3 d-flex gap-2">
    <button class="btn btn-danger">Guardar</button>
    <a class="btn btn-outline-light" href="/Banda/admin/products.php">Voltar</a>
  </div>
</form>

<?php require __DIR__ . '/../partials/footer.php'; ?>
