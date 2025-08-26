<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4 text-gray-800">Manage Hero</h1>

<a href="<?= base_url('admin/hero/create') ?>" class="btn btn-primary mb-3">Tambah Hero</a>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Button Text</th>
            <th>Button Link</th>
            <th>Image</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($heroes as $i => $hero): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($hero['title']) ?></td>
            <td><?= esc($hero['subtitle']) ?></td>
            <td><?= esc($hero['button_text']) ?></td>
            <td><?= esc($hero['button_link']) ?></td>
            <td>
                <?php if($hero['image']): ?>
                    <img src="<?= base_url('uploads/'.$hero['image']) ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="<?= base_url('admin/hero/edit/'.$hero['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                <form action="<?= base_url('admin/hero/delete/'.$hero['id']) ?>" method="post" style="display:inline" onsubmit="return confirm('Hapus hero ini?')">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
