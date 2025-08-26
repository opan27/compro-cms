<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Manage Promo</h1>

<a href="<?= base_url('admin/promo/create') ?>" class="btn btn-primary mb-3">Tambah Promo</a>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Highlight</th>
            <th>Button</th>
            <th>Image</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($promos as $i => $promo): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($promo['title']) ?></td>
            <td><?= esc($promo['subtitle']) ?></td>
            <td><?= esc($promo['highlight']) ?></td>
            <td>
                <?= esc($promo['button_text']) ?><br>
                <small class="text-muted"><?= esc($promo['button_link']) ?></small>
            </td>
            <td>
                <?php if($promo['image']): ?>
                    <img src="<?= base_url('uploads/promo/' .$promo['image']) ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="<?= base_url('admin/promo/edit/'.$promo['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                <form action="<?= base_url('admin/promo/delete/'.$promo['id']) ?>" method="post" style="display:inline" onsubmit="return confirm('Hapus promo ini?')">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
