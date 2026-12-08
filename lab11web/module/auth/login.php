<?php
if (Auth::check()) {
    header("Location: " . $baseUrl . "/dashboard/index");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: " . $baseUrl . "/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login: " . $e->getMessage();
    }
}
?>

<div class="card auth-card">
    <h2>Login Pengguna</h2>
    <?php if ($pesan !== ""): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-auth">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required placeholder="Masukkan email">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Masukkan password">
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p class="auth-link"><a href="<?= $baseUrl ?>/auth/register">Belum punya akun? Registrasi</a></p>
</div>
