<?php
$db = new Database();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $db->delete("artikel", "WHERE id = " . $id);
}

header("Location: " . $baseUrl . "/artikel/index");
exit;
