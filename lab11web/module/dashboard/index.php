<?php
$user = Auth::user();
?>

<div class="card">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
    <table class="table-info">
        <tr>
            <th>ID Pengguna</th>
            <td><?= (int) $user["id"] ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <tr>
            <th>Role</th>
            <td><span class="badge"><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></td>
        </tr>
    </table>
    <div class="action-buttons" style="margin-top: 16px;">
        <a href="<?= $baseUrl ?>/dashboard/profil" class="btn btn-secondary">Lihat Profil</a>
        <a href="<?= $baseUrl ?>/artikel/index" class="btn btn-primary">Kelola Artikel</a>
        <a href="<?= $baseUrl ?>/auth/logout" class="btn btn-danger">Logout</a>
    </div>
</div>
