<?php
require_once __DIR__ . '/data.php';

$jadwalHtml = '<table><thead><tr><th>Jam Ke</th><th>Senin</th><th>Selasa</th><th>Rabu</th><th>Kamis</th><th>Jumat</th></tr></thead><tbody>';
foreach ($jadwalPelajaran as $jam => $hari) {
    $jadwalHtml .= '<tr>';
    $jadwalHtml .= '<td>' . (int) $jam . '</td>';
    $jadwalHtml .= '<td>' . htmlspecialchars($hari['Senin']) . '</td>';
    $jadwalHtml .= '<td>' . htmlspecialchars($hari['Selasa']) . '</td>';
    $jadwalHtml .= '<td>' . htmlspecialchars($hari['Rabu']) . '</td>';
    $jadwalHtml .= '<td>' . htmlspecialchars($hari['Kamis']) . '</td>';
    $jadwalHtml .= '<td>' . htmlspecialchars($hari['Jumat']) . '</td>';
    $jadwalHtml .= '</tr>';
}
$jadwalHtml .= '</tbody></table>';

echo renderTemplate(__DIR__ . '/templates/jadwal-pelajaran.html', [
    '{{JADWAL_PELAJARAN_TABLE}}' => $jadwalHtml
]);
