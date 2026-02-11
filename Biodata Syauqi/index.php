<?php
require_once __DIR__ . '/data.php';

$biodataItems = [
    '👤 Nama Lengkap' => $namaLengkap,
    '✨ Nama Panggilan' => $namaPanggilan,
    '🕌 Agama' => $agama,
    '📍 Tempat Lahir' => $tempatLahir,
    '📅 Tanggal Lahir' => $tanggalLahir,
    '🗓️ Bulan Lahir' => $bulanLahir,
    '🕰️ Tahun Lahir' => $tahunLahir,
    '🏠 Alamat' => $alamat,
    '⚧️ Gender' => $gender,
    '🌏 Kewarganegaraan' => $kewarganegaraan,
    '📱 No WA' => $nomorWa,
    '✉️ Email' => $email,
    '🎂 Umur' => $umur . ' tahun'
];

$biodataHtml = '<ul class="info-list">';
foreach ($biodataItems as $label => $value) {
    $biodataHtml .= '<li><strong>' . htmlspecialchars($label) . ':</strong> ' . htmlspecialchars((string) $value) . '</li>';
}
$biodataHtml .= '</ul>';

$hobiHtml = '<ol class="hobi-list">';
foreach ($hobi as $item) {
    $hobiHtml .= '<li>' . htmlspecialchars($item) . '</li>';
}
$hobiHtml .= '</ol>';

$skillsHtml = '<div class="skills">';
foreach ($skills as $skill) {
    $skillsHtml .= '<div class="skill-item">';
    $skillsHtml .= '<label>' . htmlspecialchars($skill['nama']) . ' (' . (int) $skill['level'] . '%)</label>';
    $skillsHtml .= '<input type="range" min="0" max="100" value="' . (int) $skill['level'] . '" disabled>';
    $skillsHtml .= '</div>';
}
$skillsHtml .= '</div>';

$makananHtml = '<ul class="makanan-list">';
foreach ($makananFavorit as $makanan) {
    $makananHtml .= '<li>' . htmlspecialchars($makanan) . '</li>';
}
$makananHtml .= '</ul>';

$minumanHtml = '<ol class="minuman-list" type="A">';
foreach ($minumanFavorit as $minuman) {
    $minumanHtml .= '<li>' . htmlspecialchars($minuman) . '</li>';
}
$minumanHtml .= '</ol>';

$riwayatHtml = '<table><thead><tr><th>Tingkat Pendidikan</th><th>Nama Sekolah</th><th>Tahun Mulai</th><th>Tahun Lulus</th></tr></thead><tbody>';
foreach ($riwayatPendidikan as $riwayat) {
    $riwayatHtml .= '<tr>';
    $riwayatHtml .= '<td>' . htmlspecialchars((string) $riwayat['tingkat']) . '</td>';
    $riwayatHtml .= '<td>' . htmlspecialchars((string) $riwayat['sekolah']) . '</td>';
    $riwayatHtml .= '<td>' . htmlspecialchars((string) $riwayat['mulai']) . '</td>';
    $riwayatHtml .= '<td>' . htmlspecialchars((string) $riwayat['lulus']) . '</td>';
    $riwayatHtml .= '</tr>';
}
$riwayatHtml .= '</tbody></table>';

echo renderTemplate(__DIR__ . '/templates/biodata.html', [
    '{{BIODATA_ITEMS}}' => $biodataHtml,
    '{{KEINGINAN_10_TAHUN}}' => htmlspecialchars($keinginan10Tahun),
    '{{HOBI_LIST}}' => $hobiHtml,
    '{{SKILLS_RANGE}}' => $skillsHtml,
    '{{MAKANAN_LIST}}' => $makananHtml,
    '{{MINUMAN_LIST}}' => $minumanHtml,
    '{{RIWAYAT_TABLE}}' => $riwayatHtml,
    '{{MOTTO_HIDUP}}' => htmlspecialchars($mottoHidup),
    '{{FOTO_PATH}}' => htmlspecialchars($foto)
]);
