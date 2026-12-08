<?php
Auth::requireRole('admin');

$db = new Database();
$users = $db->getAll("users");
?>

<div class="card">
    <h2>Panel Admin - Kelola Pengguna</h2>
    <p>Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>admin</strong>.</p>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge"><?= htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8') ?></span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
