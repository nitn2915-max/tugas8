<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = $angka1 + $angka2;
    elseif ($op == "kurang") $hasil = $angka1 - $angka2;
    elseif ($op == "kali") $hasil = $angka1 * $angka2;
    elseif ($op == "bagi") {
        if ($angka2 != 0) $hasil = $angka1 / $angka2;
        else $hasil = "Error: Tidak bisa dibagi 0";
    } else {
        $hasil = "Operasi tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Dua Angka</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f3e8ff, #d8b4fe); /* lilac gradien */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #faf5ff; /* ungu muda sangat lembut */
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            text-align: center;
            width: 340px;
            animation: fadeIn 0.6s ease-in-out;
        }
        h2 {
            margin-bottom: 20px;
            color: #6b21a8; /* ungu tua */
        }
        input, select {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #c084fc;
            background: #f9f5ff;
        }
        button {
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            color: #fff;
            border: none;
            padding: 12px;
            margin-top: 10px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.3s;
        }
        button:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .hasil {
            margin-top: 15px;
            font-weight: bold;
            font-size: 20px;
            color: #4c1d95; /* ungu gelap */
            animation: fadeResult 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-10px);}
            to {opacity: 1; transform: translateY(0);}
        }
        @keyframes fadeResult {
            from {opacity: 0; transform: scale(0.8);}
            to {opacity: 1; transform: scale(1);}
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>Kalkulator Dua Angka</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required>
            <select name="operasi">
                <option value="tambah">Tambah</option>
                <option value="kurang">Kurang</option>
                <option value="kali">Kali</option>
                <option value="bagi">Bagi</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if(isset($hasil)) echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
    </div>
</body>
</html>