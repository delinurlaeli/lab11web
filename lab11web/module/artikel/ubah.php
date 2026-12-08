<?php
$db = new Database();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$artikel = $db->get("artikel", "id = " . $id);

if (!$artikel) {
    echo "<div class='card'><p>Artikel tidak ditemukan.</p></div>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {
        $update = $db->update("artikel", [
            "judul" => $judul,
            "isi"   => $isi
        ], "id = " . $id);

        if ($update) {
            header("Location: " . $baseUrl . "/artikel/index");
            exit;
        } else {
            $pesan = "Gagal memperbarui artikel.";
        }
    } else {
        $pesan = "Judul dan isi wajib diisi.";
    }
}

$form = new Form($baseUrl . "/artikel/ubah?id=" . $id, "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", $artikel['judul']);
$form->addField("isi", "Isi Artikel", "textarea", $artikel['isi']);
?>

<div class="card">
    <h2>Ubah Artikel</h2>
    <?php if ($pesan !== ""): ?>
        <div class="alert alert-error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="<?= $baseUrl ?>/artikel/index">&larr; Kembali ke Daftar Artikel</a></p>
</div>
