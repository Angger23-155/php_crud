<?php
include '../db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['image'] && file_exists('uploads/'.$row['image'])) {
            @unlink('uploads/'.$row['image']);
        }
    }
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}
header('Location: index.php');
exit;
