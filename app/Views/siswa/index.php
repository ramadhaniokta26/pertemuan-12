<h1><?= e($title) ?></h1>
<p><a href="/siswa/tambah">+ Tambah Siswa Baru</a></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($daftarSiswa)): ?>
            <tr>
                <td colspan="6">Belum ada data siswa.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($daftarSiswa as $index => $row): ?>
                <tr>
                    <td><?= e($index + 1) ?></td>
                    <td><?= e($row['nis']) ?></td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['kelas']) ?></td>
                    <td><?= e($row['nilai']) ?></td>
                    <td>
                        <a href="/siswa/edit?id=<?= e($row['id']) ?>">Ubah</a> |
                        <form method="POST" action="/siswa/hapus" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                            <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
