<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ekspresi = $_POST['ekspresi'];
    if (preg_match('/^[0-9+\-*\/(). ]+$/', $ekspresi)) {
        try {
            $hasil = @eval("return ($ekspresi);");
            if ($hasil === false && $hasil !== 0) {
                $hasil = "Error: Perhitungan gagal";
            }
        } catch (Throwable $e) {
            $hasil = "Error: Input tidak valid";
        }
    } else {
        $hasil = "Error: Input tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('kalkulator.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: rgba(78, 74, 63, 0.95);
            padding: 20px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
            width: 320px;
            backdrop-filter: blur(8px);
        }
        .display {
            width: 100%;
            height: 60px;
            font-size: 26px;
            margin-bottom: 20px;
            text-align: right;
            padding: 12px;
            border: none;
            border-radius: 12px;
            outline: none;
            background: #000;
            color: #f1f1f1ff;
            box-shadow: inset 0 4px 10px rgba(0,0,0,0.5);
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        .buttons button {
            padding: 18px;
            font-size: 20px;
            font-weight: bold;
            border: none;
            border-radius: 15px;
            background: linear-gradient(145deg, #3a3d46, #2a2d34);
            color: #fff;
            cursor: pointer;
            transition: transform 0.2s, background 0.3s;
            position: relative;
        }
        .buttons button:hover {
            transform: scale(1.08);
            background: linear-gradient(145deg, #50545f, #3a3d46);
        }
        .buttons .clear {
            background: linear-gradient(145deg, #0f0505ff, #d93636);
        }
        .buttons .equal {
            background: linear-gradient(145deg, #a72828ff, #7e1e1eff);
            grid-column: span 2;
        }
        /* Icon kecil di tombol */
        .buttons button::after {
            content: attr(data-icon);
            position: absolute;
            bottom: 6px;
            right: 8px;
            font-size: 12px;
            opacity: 0.5;
        }
        p {
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #fff;
            text-align: center;
            text-shadow: 1px 1px 3px #000;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <form method="post">
            <input type="text" name="ekspresi" class="display" 
                   value="<?php echo isset($ekspresi) ? htmlspecialchars($ekspresi) : ''; ?>" 
                   placeholder="0" required readonly id="display">
            <div class="buttons">
                <button type="button" onclick="tambahInput('7')" data-icon="7">7</button>
                <button type="button" onclick="tambahInput('8')" data-icon="8">8</button>
                <button type="button" onclick="tambahInput('9')" data-icon="9">9</button>
                <button type="button" onclick="tambahInput('/')" data-icon="÷">÷</button>

                <button type="button" onclick="tambahInput('4')" data-icon="4">4</button>
                <button type="button" onclick="tambahInput('5')" data-icon="5">5</button>
                <button type="button" onclick="tambahInput('6')" data-icon="6">6</button>
                <button type="button" onclick="tambahInput('*')" data-icon="×">×</button>

                <button type="button" onclick="tambahInput('1')" data-icon="1">1</button>
                <button type="button" onclick="tambahInput('2')" data-icon="2">2</button>
                <button type="button" onclick="tambahInput('3')" data-icon="3">3</button>
                <button type="button" onclick="tambahInput('-')" data-icon="−">−</button>

                <button type="button" onclick="tambahInput('0')" data-icon="0">0</button>
                <button type="button" onclick="tambahInput('.')" data-icon=".">.</button>
                <button type="button" onclick="tambahInput('+')" data-icon="+">+</button>
                <button type="button" class="clear" onclick="clearDisplay()" data-icon="C">C</button>

                <button type="submit" class="equal" data-icon="=">=</button>
            </div>
        </form>
        <?php if(isset($hasil)) echo "<p>Hasil: $hasil</p>"; ?>
    </div>

    <script>
        function tambahInput(value) {
            document.getElementById('display').value += value;
        }
        function clearDisplay() {
            document.getElementById('display').value = '';
        }
    </script>
</body>
</html>
