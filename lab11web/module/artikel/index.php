<?php
$db = new Database();
$artikels = $db->getAll("artikel");
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2>Daftar Artikel</h2>
        <?php if (Auth::check()): ?>
            <a href="<?= $baseUrl ?>/artikel/tambah" class="btn btn-primary">+ Tambah Artikel</a>
        <?php endif; ?>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Isi Ringkas</th>
                <?php if (Auth::check()): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($artikels)): ?>
                <?php $no = 1; foreach ($artikels as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(mb_strimwidth($row['isi'], 0, 100, "..."), ENT_QUOTES, 'UTF-8') ?></td>
                        <?php if (Auth::check()): ?>
                            <td>
                                <a href="<?= $baseUrl ?>/artikel/ubah?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-secondary">Ubah</a>
                                <a href="<?= $baseUrl ?>/artikel/hapus?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" align="center">Belum ada data artikel.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
