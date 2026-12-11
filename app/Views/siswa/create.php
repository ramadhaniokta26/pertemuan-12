<h1><?= e($title) ?></h1>

<?php if (!empty($error)): ?>
    <div class="err"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="/siswa/simpan">
    <div class="field">
        <label for="nis">NIS</label>
        <input type="text" id="nis" name="nis" required>
    </div>

    <div class="field">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" required>
    </div>

    <div class="field">
        <label for="kelas">Kelas</label>
        <input type="text" id="kelas" name="kelas" required>
    </div>

    <div class="field">
        <label for="nilai">Nilai (0 - 100)</label>
        <input type="number" id="nilai" name="nilai" min="0" max="100" value="0" required>
    </div>

    <button type="submit">Simpan</button>
    <a href="/siswa">Batal</a>
</form>
