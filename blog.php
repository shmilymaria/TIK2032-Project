<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Konten</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        .content-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .content-item:last-child {
            border-bottom: none;
        }
        .content-item h2 {
            margin: 0 0 10px;
        }
        .content-item a {
            color: #007BFF;
            text-decoration: none;
        }
        .content-item p {
            margin: 5px 0 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Daftar Konten</h1>

    <?php
    // Konfigurasi database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "blog";

    // Membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Memeriksa koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Query untuk mengambil data
    $sql = "SELECT id, judul, link, deskripsi FROM inventaris";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output data setiap baris
        while($row = $result->fetch_assoc()) {
            echo "<div class='content-item'>";
            echo "<h2>" . $row["judul"]. "</h2>";
            echo "<a href='" . $row["link"] . "' target='_blank'>" . $row["link"] . "</a>";
            echo "<p>" . $row["deskripsi"]. "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>Tidak ada data yang ditemukan.</p>";
    }

    // Menutup koneksi
    $conn->close();
    ?>
</div>

</body>
</html>