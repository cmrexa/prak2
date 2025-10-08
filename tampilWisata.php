<?php
function curl($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

$sent = curl("http://localhost/rekayasaweb/prak2/getWisata.php");
$data = json_decode($sent, true);

if (is_array($data)) {
    echo "<h2>Daftar Wisata di Jawa Tengah dan DIY</h2>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>
    <tr style='background:#f2f2f2'>
        <th>ID WISATA</th>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
    </tr>";

    foreach ($data as $row) {
        echo "<tr>
            <td>{$row['id_wisata']}</td>
            <td>{$row['kota']}</td>
            <td>{$row['landmark']}</td>
            <td>{$row['tarif']}</td>
        </tr>";
    }

    echo "</table>";
} else {
    echo "Gagal mengambil atau mengurai data JSON.";
}
?>
