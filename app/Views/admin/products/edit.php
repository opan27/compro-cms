<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Edit Produk</h1>

<form action="<?= base_url('admin/products/update/'.$product['id']) ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" value="<?= esc($product['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control"><?= esc($product['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= esc($product['price']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Gambar</label>
        <?php if($product['image']): ?>
            <img src="<?= base_url('uploads/products/'.$product['image']) ?>" width="120" class="mb-2">
        <?php endif; ?>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->endSection() ?>
