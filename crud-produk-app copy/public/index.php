<?php
session_start();
require_once __DIR__ . '/../repositories/ProductRepository.php';

$repo = new ProductRepository();
$action = $_GET['action'] ?? 'list';
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        $_SESSION['message'] = handleCreate($repo);
    } elseif ($action === 'update') {
        $_SESSION['message'] = handleUpdate($repo);
    }
  
    header('Location: ?action=list');
    exit;
} elseif ($action === 'delete') {
    $_SESSION['message'] = handleDelete($repo);
    header('Location: ?action=list');
    exit;
}
//TTD Romana
function handleCreate($repo) {
    $errors = validateInput($_POST, $_FILES);
    if (!empty($errors)) {
       
        return implode('<br>', $errors);
    }

    $imagePath = handleFileUpload($_FILES['image']);
    $product = new Product([
        'name'       => $_POST['name'],
        'category'   => $_POST['category'],
        'price'      => $_POST['price'],
        'stock'      => $_POST['stock'],
        'image_path' => $imagePath,
        'status'     => $_POST['status']
    ]);
    $repo->create($product);
    return 'Produk berhasil ditambahkan!';
}

function handleUpdate($repo) {
    $id = $_POST['id'];
    $errors = validateInput($_POST, $_FILES);
    if (!empty($errors)) {
        return implode('<br>', $errors);
    }

    $product = $repo->getById($id);
    if (!$product) return 'Produk tidak ditemukan.';

    $imagePath = $_FILES['image']['name'] ? handleFileUpload($_FILES['image']) : $product->image_path;
    $product->name       = $_POST['name'];
    $product->category   = $_POST['category'];
    $product->price      = $_POST['price'];
    $product->stock      = $_POST['stock'];
    $product->image_path = $imagePath;
    $product->status     = $_POST['status'];
    $repo->update($product);
    return 'Produk berhasil diupdate!';
}

function handleDelete($repo) {
    $id = $_GET['id'];
    if (!$repo->getById($id)) return 'Produk tidak ditemukan.';
    $repo->delete($id);
    return 'Produk berhasil dihapus!';
}

function validateInput($post, $files) {
    $errors = [];
    if (empty($post['name'])) $errors[] = 'Nama produk wajib diisi.';
    if (!is_numeric($post['price']) || $post['price'] < 0) $errors[] = 'Harga harus angka positif.';
    if (!is_numeric($post['stock']) || $post['stock'] < 0) $errors[] = 'Stok harus angka positif.';
    if (!in_array($post['category'], ['Elektronik', 'Pakaian', 'Makanan', 'Lainnya'])) $errors[] = 'Kategori tidak valid.';
    if (!in_array($post['status'], ['active', 'inactive'])) $errors[] = 'Status tidak valid.';
    if ($files['image']['name'] && !in_array($files['image']['type'], ['image/jpeg', 'image/png'])) $errors[] = 'File gambar harus JPG atau PNG.';
    if ($files['image']['size'] > 2 * 1024 * 1024) $errors[] = 'Ukuran file maksimal 2MB.';
    return $errors;
}

function handleFileUpload($file) {
    if (!$file['name']) return '';
    $targetDir = __DIR__ . '/../uploads/';

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName   = time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    move_uploaded_file($file['tmp_name'], $targetFile);
    return 'uploads/' . $fileName;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Produk</title>
</head>
<body>
    <h1>Manajemen Produk</h1>

    <?php if ($message): ?>
        <p style="color: green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>
        <a href="?action=create">Tambah Produk</a>
        <table border="1">
            <tr>
                <th>ID</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th>
            </tr>
            <?php foreach ($repo->getAll() as $product): ?>
                <tr>
                    <td><?php echo $product->id; ?></td>
                    <td><?php echo htmlspecialchars($product->name); ?></td>
                    <td><?php echo $product->category; ?></td>
                    <td><?php echo $product->price; ?></td>
                    <td><?php echo $product->stock; ?></td>
                    <td><?php echo $product->status; ?></td>
                    <td>
                        <a href="?action=update&id=<?php echo $product->id; ?>">Edit</a> |
                        <a href="?action=delete&id=<?php echo $product->id; ?>" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php elseif ($action === 'create' || $action === 'update'): ?>
        <?php
            $product = ($action === 'update')
                ? $repo->getById($_GET['id'])
                : new Product();
        ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $product->id; ?>">

            <label>Nama:
                <input type="text" name="name" value="<?php echo htmlspecialchars($product->name); ?>" required>
            </label><br>

            <label>Kategori:
                <select name="category" required>
                    <option value="Elektronik" <?php if ($product->category === 'Elektronik') echo 'selected'; ?>>Elektronik</option>
                    <option value="Pakaian"   <?php if ($product->category === 'Pakaian') echo 'selected';   ?>>Pakaian</option>
                    <option value="Makanan"   <?php if ($product->category === 'Makanan') echo 'selected';   ?>>Makanan</option>
                    <option value="Lainnya"   <?php if ($product->category === 'Lainnya') echo 'selected';   ?>>Lainnya</option>
                </select>
            </label><br>

            <label>Harga:
                <input type="number" name="price" value="<?php echo $product->price; ?>" step="0.01" required>
            </label><br>

            <label>Stok:
                <input type="number" name="stock" value="<?php echo $product->stock; ?>" required>
            </label><br>

            <label>Gambar:
                <input type="file" name="image" accept="image/*">
            </label><br>

            <label>Status:
                <select name="status" required>
                    <option value="active"   <?php if ($product->status === 'active') echo 'selected'; ?>>Active</option>
                    <option value="inactive" <?php if ($product->status === 'inactive') echo 'selected'; ?>>Inactive</option>
                </select>
            </label><br>

            <button type="submit">
                <?php echo $action === 'create' ? 'Tambah' : 'Update'; ?>
            </button>
        </form>

        <a href="?action=list">Kembali ke Daftar</a>
    <?php endif; ?>
</body>
</html>
