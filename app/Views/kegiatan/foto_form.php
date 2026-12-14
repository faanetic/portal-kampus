<!-- app/Views/kegiatan/foto_form.php -->
<h1>Upload Foto: <?= esc($item['judul']) ?></h1>
<?php $errors = session('errors') ?? []; ?>
<?php if (! empty($errors['foto'])): ?>
  <p role="alert"><?= esc($errors['foto']) ?></p>
<?php endif; ?>
<form method="post" enctype="multipart/form-data"
  action="<?= site_url('kegiatan/' . $item['id'] . '/foto') ?>">
  <?= csrf_field() ?>
  <label>Foto (JPG/PNG/WebP, maks. 2 MB)
    <input type="file" name="foto"
      accept="image/jpeg,image/png,image/webp" required>
  </label>
  <button type="submit">Unggah</button>
</form>
<p><a href="<?= site_url('kegiatan') ?>">Kembali</a></p>
