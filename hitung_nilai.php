<form action="hitung_nilai.php" method="post">
    Nama: <input type="text" name="nama"><br><br>
    NIM: <input type="text" name="nim"><br><br>

    Mata Kuliah:
    <select name="matkul">
        <option>Pemrograman Web</option>
        <option>Basis Data</option>
        <option>Jaringan Komputer</option>
    </select><br><br>

    Nilai Tugas: <input type="number" name="tugas" min="0" max="100"><br><br>
    Nilai UTS: <input type="number" name="uts" min="0" max="100"><br><br>
    Nilai UAS: <input type="number" name="uas" min="0" max="100"><br><br>

    <button type="submit">Hitung Nilai</button>
</form>