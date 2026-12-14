<?= view('partials/header', ['judulHalaman' => 'Tambah Kegiatan']) ?>
<div class="card shadow-sm">
    <div class="card-header"><h2 class="card-title mb-0">Form Tambah Kegiatan</h2></div>
    <div class="card-body">
        <?php if (session('errors')): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ((array) session('errors') as $message): ?>
                        <li><?= esc($message) ?></li>
                    <?php endforeach; ?>
               
        <form method="post" action="<?= site_url('kegiatan/simpan') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" id="judul" name="judul" class="form-control"
                       value="<?= esc(old('judul') ?? '', 'attr') ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" id="kategori" name="kategori" class="form-control"
                       value="<?= esc(old('kategori') ?? '', 'attr') ?>" required>
            </div>
            <div class="mb-3">
                <label for="kuota" class="form-label">Kuota</label>
                <input type="number" id="kuota" name="kuota" class="form-control"
                       value="<?= esc(old('kuota') ?? '', 'attr') ?>" required>
            </div>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post"
              action="<?= site_url('kegiatan/' (int) $kegiatan['id']  '/update') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" id="judul" name="judul" class="form-control"
                       value="<?= esc(old('judul') ?? $kegiatan['judul'], 'attr') ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <input type="text" id="kategori" name="kategori" class="form-control"
                       value="<?= esc(old('kategori') ?? $kegiatan['kategori'], 'attr') ?>" required>
            </div>
            <div class="mb-3">
                <label for="kuota" class="form-label">Kuota</label>
                <input type="number" id="kuota" name="kuota" class="form-control"
                       value="<?= esc(old('kuota') ?? $kegiatan['kuota'], 'attr') ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="<?= site_url('kegiatan') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
<?= view('partials/footer') ?>
