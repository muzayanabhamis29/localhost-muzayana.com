<?php
include 'Kalkulator.php';

$hasil = "";

if (isset($_POST['hitung'])) {
    $kalkulator = new Kalkulator();

    // Setter dipanggil
    $kalkulator->setAngka1($_POST['angka1']);
    $kalkulator->setAngka2($_POST['angka2']);

    $operator = $_POST['operator'];

    switch ($operator) {
        case '+':
            $hasil = $kalkulator->tambah();
            break;
        case '-':
            $hasil = $kalkulator->kurang();
            break;
        case '*':
            $hasil = $kalkulator->kali();
            break;
        case '/':
            $hasil = $kalkulator->bagi();
            break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP OOP</title>
</head>
<body>
    <h2>Kalkulator PHP (Setter & Getter)</h2>

    <form method="post">
        <input type="number" name="angka1" required>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="number" name="angka2" required>
        <br><br>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <h3>Hasil: <?php echo $hasil; ?></h3>
    <footer>
        <hr />
        <i>Dibuat oleh Muzayana Hamis</i>
</footer>
</body>
</html>