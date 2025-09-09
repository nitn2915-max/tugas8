<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ekspresi = $_POST['ekspresi'];
    if (isset($_POST['tombol'])) {
        $tombol = $_POST['tombol'];
        if ($tombol == "C") {
            $ekspresi = "";
        } elseif ($tombol == "=") {
            if (preg_match('/^[0-9+\-*\/(). ]+$/', $ekspresi)) {
                $ekspresi = eval("return $ekspresi;");
            } else {
                $ekspresi = "Error";
            }
        } else {
            $ekspresi .= $tombol;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .kalkulator {
            background: #ffe5e0;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            text-align: center;
        }
        .layar {
            width: 95%;
            padding: 15px;
            font-size: 20px;
            margin-bottom: 15px;
            border: 2px solid #f7a8a8;
            border-radius: 10px;
            text-align: right;
            background: #fff;
        }
        .tombol {
            display: grid;
            grid-template-columns: repeat(4, 70px);
            gap: 10px;
            justify-content: center;
        }
        button {
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        .angka {
            background: #ffb6b6;
            color: #fff;
        }
        .angka:hover {
            background: #ff9999;
        }
        .operator {
            background: #fa8072; /* Salmon Pink */
            color: #fff;
        }
        .operator:hover {
            background: #e67365;
        }
        .clear {
            background: #d96c6c;
            color: #fff;
        }
        .clear:hover {
            background: #c05050;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <form method="post">
            <input type="text" class="layar" name="ekspresi" value="<?php echo isset($ekspresi) ? $ekspresi : ''; ?>" readonly>
            <div class="tombol">
                <button type="submit" name="tombol" value="7" class="angka">7</button>
                <button type="submit" name="tombol" value="8" class="angka">8</button>
                <button type="submit" name="tombol" value="9" class="angka">9</button>
                <button type="submit" name="tombol" value="/" class="operator">÷</button>

                <button type="submit" name="tombol" value="4" class="angka">4</button>
                <button type="submit" name="tombol" value="5" class="angka">5</button>
                <button type="submit" name="tombol" value="6" class="angka">6</button>
                <button type="submit" name="tombol" value="*" class="operator">×</button>

                <button type="submit" name="tombol" value="1" class="angka">1</button>
                <button type="submit" name="tombol" value="2" class="angka">2</button>
                <button type="submit" name="tombol" value="3" class="angka">3</button>
                <button type="submit" name="tombol" value="-" class="operator">−</button>

                <button type="submit" name="tombol" value="0" class="angka">0</button>
                <button type="submit" name="tombol" value="." class="angka">.</button>
                <button type="submit" name="tombol" value="=" class="operator">=</button>
                <button type="submit" name="tombol" value="+" class="operator">+</button>

                <button type="submit" name="tombol" value="C" class="clear" style="grid-column: span 4;">C</button>
            </div>
        </form>
    </div>
</body>
</html>