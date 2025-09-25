<?php
include "Form.php";

// koneksi database
$conn = new mysqli("localhost", "root", "", "be_coffee_shop");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// proses simpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $ukuran = $_POST['ukuran'];
    $topping = isset($_POST['topping']) ? implode(",", $_POST['topping']) : "";
    $id_admin = $_POST['id_admin'];

    $sql = "INSERT INTO produk (nama_produk, kategori, deskripsi, harga, ukuran, topping, id_admin) 
            VALUES ('$nama','$kategori','$deskripsi','$harga','$ukuran','$topping','$id_admin')";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Produk Coffee Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container my-4">

    <div class="row">
        <!-- orm -->
        <div class="col-md-6">
            <h2 class="mb-4">Input Produk Coffee Shop</h2>
            <?php
            $form = new Form("Form_input.php", "POST");
            $form->text("nama_produk", "Nama Produk");
            $form->select("kategori", "Kategori Produk", ["Coffee", "Non-Coffee", "Snack", "Dessert"]);
            $form->textarea("deskripsi", "Deskripsi Produk");
            $form->text("harga", "Harga");
            $form->radio("ukuran", "Ukuran", ["Small", "Medium", "Large"]);
            $form->checkbox("topping", "Topping Tambahan", ["Extra Shot", "Whipped Cream", "Coklat Bubuk"]);
            $form->password("id_admin", "ID Admin (Hanya gimmick)");
            $form->submit("Simpan");
            $form->display();
            ?>
        </div>

        <!-- Data Produk -->
        <div class="col-md-6">
            <h3 class="mb-4">Data Produk</h3>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Ukuran</th>
                        <th>Topping</th>
                        <th>ID Admin</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id_produk']}</td>
                                <td>{$row['nama_produk']}</td>
                                <td>{$row['kategori']}</td>
                                <td>{$row['harga']}</td>
                                <td>{$row['ukuran']}</td>
                                <td>{$row['topping']}</td>
                                <td>{$row['id_admin']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>Belum ada data</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
