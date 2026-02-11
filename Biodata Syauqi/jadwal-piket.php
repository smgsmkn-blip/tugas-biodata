<?php
require_once __DIR__ . '/data.php';

$piketHtml = '<table><thead><tr><th>Hari</th><th>Nama Siswa Piket</th></tr></thead><tbody>';
foreach ($jadwalPiket as $hari => $namaSiswa) {
    $piketHtml .= '<tr>';
    $piketHtml .= '<td>' . htmlspecialchars($hari) . '</td>';
    $piketHtml .= '<td><ol>';
    foreach ($namaSiswa as $nama) {
        $kelasHighlight = strtolower($nama) === strtolower($namaUntukHighlight) ? ' class="highlight"' : '';
        $piketHtml .= '<li' . $kelasHighlight . '>' . htmlspecialchars($nama) . '</li>';
    }
    $piketHtml .= '</ol></td>';
    $piketHtml .= '</tr>';
}
$piketHtml .= '</tbody></table>';

echo renderTemplate(__DIR__ . '/templates/jadwal-piket.html', [
    '{{JADWAL_PIKET_TABLE}}' => $piketHtml
]);
