<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Manage Products</h1>

<a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary mb-3">Tambah Produk</a>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($products as $i => $product): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($product['name']) ?></td>
            <td><?= esc($product['description']) ?></td>
            <td>Rp <?= number_format($product['price'],0,',','.') ?></td>
            <td>
                <?php if($product['image']): ?>
                    <img src="<?= base_url('uploads/products/'.$product['image']) ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="<?= base_url('admin/products/edit/'.$product['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                <form action="<?= base_url('admin/products/delete/'.$product['id']) ?>" method="post" style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
