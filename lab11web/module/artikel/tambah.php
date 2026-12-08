<?php
$db = new Database();
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {
        $simpan = $db->insert("artikel", [
            "judul" => $judul,
            "isi"   => $isi
        ]);
        if ($simpan) {
            header("Location: " . $baseUrl . "/artikel/index");
            exit;
        } else {
            $pesan = "Gagal menyimpan artikel.";
        }
    } else {
        $pesan = "Judul dan isi artikel wajib diisi.";
    }
}

$form = new Form($baseUrl . "/artikel/tambah", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text");
$form->addField("isi", "Isi Artikel", "textarea");
?>

<div class="card">
    <h2>Tambah Artikel</h2>
    <?php if ($pesan !== ""): ?>
        <div class="alert alert-error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="<?= $baseUrl ?>/artikel/index">&larr; Kembali ke Daftar Artikel</a></p>
</div>
