<?php
include '../db.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// count
$countSql = "SELECT COUNT(*) AS total FROM vehicle WHERE brand LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

// fetch
$sql = "SELECT * FROM vehicle WHERE brand LIKE '%$search%' ORDER BY id DESC LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Vehicle</title>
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
  <h2>Data Vehicle</h2>
  <form method="GET" action="">
    <input type="text" name="search" placeholder="Cari brand..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Cari</button>
  </form>
  <p><a href="add.php">+ Tambah Vehicle</a> | <a href="../app.php">Ke root</a></p>
  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th><th>Brand</th><th>Harga</th><th>Image</th><th>Dibuat Di</th><th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['brand']); ?></td>
        <td><?php echo number_format($row['harga'],2,',','.'); ?></td>
        <td><?php if($row['image'] && file_exists('uploads/'.$row['image'])): ?>
              <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" width="80">
            <?php else: echo '-'; endif; ?></td>
        <td><?php echo htmlspecialchars($row['dibuat_di']); ?></td>
        <td>
          <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
          <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <p>
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
  <?php endfor; ?>
  </p>
</body>
</html>
