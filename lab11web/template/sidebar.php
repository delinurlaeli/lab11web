<nav>
    <?php if (Auth::check()): ?>
        <a href="<?= $baseUrl ?>/dashboard/index">Dashboard</a>
        <a href="<?= $baseUrl ?>/dashboard/profil">Profil Saya</a>
        <a href="<?= $baseUrl ?>/artikel/index">Daftar Artikel</a>
        <a href="<?= $baseUrl ?>/artikel/tambah">Tambah Artikel</a>
        <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
            <a href="<?= $baseUrl ?>/admin/kelola">Kelola Admin</a>
        <?php endif; ?>
        <a href="<?= $baseUrl ?>/auth/logout">Logout</a>
    <?php else: ?>
        <a href="<?= $baseUrl ?>/auth/login">Login</a>
        <a href="<?= $baseUrl ?>/auth/register">Registrasi</a>
        <a href="<?= $baseUrl ?>/artikel/index">Daftar Artikel</a>
    <?php endif; ?>
</nav>
