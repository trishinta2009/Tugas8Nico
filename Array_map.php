<?php
$operasi = [
    'tambah' => fn($a, $b) => $a + $b,
    'kurang' => fn($a, $b) => $a - $b,
    'kali'   => fn($a, $b) => $a * $b,
    'bagi'   => fn($a, $b) => $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0",
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    $hasil = $operasi[$op]($angka1, $angka2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #111212ff, #e8e8e8ff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            width: 320px;
        }
        h2 {
            margin-bottom: 20px;
            color: #383838ff;
        }
        input, select, button {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background: #2e87d0ff;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #000000ff;
        }
        .hasil {
            margin-top: 15px;
            padding: 10px;
            background: #161615ff;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            color: #f3dfdfff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Sederhana</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka Pertama" required>
            <input type="number" name="angka2" placeholder="Angka Kedua" required>
            <select name="operasi">
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (-)</option>
                <option value="kali">Kali (×)</option>
                <option value="bagi">Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if(isset($hasil)) echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>
