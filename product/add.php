<?php
include '../db.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    // handle upload
    if (!empty($_FILES['image']['name'])) {
        $orig = $_FILES['image']['name'];
        $ext = pathinfo($orig, PATHINFO_EXTENSION);
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/','_', $orig);
        $target = 'uploads/' . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$filename')";
            if (mysqli_query($conn, $sql)) {
                header('Location: index.php');
                exit;
            } else {
                $err = 'DB Error: '. mysqli_error($conn);
            }
        } else {
            $err = 'Upload gagal';
        }
    } else {
        $err = 'Pilih file gambar';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tambah Product</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f6fa;
        margin: 0;
        padding: 0;
    }
    .container {
        width: 80%;
        margin: 40px auto;
        background: #fff;
        padding: 20px 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color: #3498db;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    a, button {
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 5px;
        color: white;
        background: #3498db;
        border: none;
        cursor: pointer;
    }
    a:hover, button:hover {
        background: #2980b9;
    }
    input[type="text"], input[type="number"], input[type="file"] {
        width: 95%;
        padding: 8px;
        margin: 4px 0 10px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    form {
        margin-top: 20px;
    }
    .search-bar {
        text-align: center;
        margin-bottom: 20px;
    }
    .pagination {
        text-align: center;
        margin-top: 20px;
    }
    .pagination a {
        color: #3498db;
        margin: 0 4px;
        padding: 6px 10px;
        border: 1px solid #3498db;
        border-radius: 4px;
        text-decoration: none;
    }
    .pagination a:hover {
        background-color: #3498db;
        color: #fff;
    }
    .btn-secondary {
        background: #2ecc71;
    }
    .btn-secondary:hover {
        background: #27ae60;
    }
    .btn-danger {
        background: #e74c3c;
    }
    .btn-danger:hover {
        background: #c0392b;
    }
    </style>
</head>
<body>
  <h2>Tambah Product</h2>
  <?php if(!empty($err)) echo '<p style="color:red;">'.htmlspecialchars($err).'</p>'; ?>
  <form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="name" required><br><br>
    Harga: <input type="number" step="0.01" name="price" required><br><br>
    Gambar: <input type="file" name="image" accept="image/*" required><br><br>
    <button type="submit" name="submit">Simpan</button>
  </form>
  <p><a href="index.php">Kembali</a></p>
</body>
</html>
