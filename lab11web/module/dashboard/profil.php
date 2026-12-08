<?php
$user = Auth::user();
?>

<div class="card">
    <h2>Profil Pengguna</h2>
    <p>Informasi akun aktif yang tersimpan dalam sesi server:</p>
    <table class="table-info">
        <tr>
            <th>Nama Lengkap</th>
            <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <tr>
            <th>Alamat Email</th>
            <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <tr>
            <th>Hak Akses (Role)</th>
            <td><span class="badge"><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></td>
        </tr>
    </table>
    <p style="margin-top: 16px;"><a href="<?= $baseUrl ?>/dashboard/index" class="btn btn-secondary">Kembali ke Dashboard</a></p>
</div>
