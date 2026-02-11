<?php
$namaLengkap = 'Syaqui Atahtyay';
$namaPanggilan = 'Suqi';
$agama = 'Islam';
$tempatLahir = 'Tasikmalaya';
$tanggalLahir = 12;
$bulanLahir = 'Agustus';
$tahunLahir = 2000;
$alamat = 'Jatasati RT 9 RW 7';
$gender = 'Laki-laki';
$kewarganegaraan = 'Indonesia';
$nomorWa = '08xxxxxxxxxx';
$email = 'syaqui@example.com';
$foto = 'assets/images/foto-syauqi.svg';

$tahunSekarang = (int) date('Y');
$umur = $tahunSekarang - $tahunLahir;
$tahun10Lagi = $tahunSekarang + 10;
$umur10Lagi = $umur + 10;

$profesiSaatIni = 'pelajar yang terus belajar teknologi';
$citaCita10Tahun = 'Cyber Security Specialist atau Game Developer';
$rencanaMenujuCitaCita = 'belajar konsisten, membangun portofolio project, mengikuti sertifikasi, dan aktif di komunitas teknologi';

$keinginan10Tahun = sprintf(
    'Hai namaku %s, saat ini tahun %d, aku adalah %s yang berumur %d tahun, 10 tahun lagi di tahun %d, di umur %d aku adalah %s, aku ingin menjadi %s, rencana yang akan aku tempuh %s.',
    $namaPanggilan,
    $tahunSekarang,
    $profesiSaatIni,
    $umur,
    $tahun10Lagi,
    $umur10Lagi,
    $namaLengkap,
    $citaCita10Tahun,
    $rencanaMenujuCitaCita
);

$hobi = [
    'Main game',
    'Bersepeda',
    'Main bola'
];

$skills = [
    ['nama' => 'Menghitung perhitungan dasar dengan cepat', 'level' => 90],
    ['nama' => 'Adaptasi dengan game lain dengan cepat', 'level' => 88],
    ['nama' => 'Merakit PC', 'level' => 82],
    ['nama' => 'Crimping LAN', 'level' => 78]
];

$makananFavorit = [
    'Nasi goreng',
    'Ayam bakar',
    'Sate'
];

$minumanFavorit = [
    'Es teh manis',
    'Jus jeruk',
    'Air mineral'
];

$riwayatPendidikan = [
    ['tingkat' => 'SD', 'sekolah' => 'SDN Jatasati 1', 'mulai' => 2007, 'lulus' => 2013],
    ['tingkat' => 'SMP', 'sekolah' => 'SMP Negeri 1', 'mulai' => 2013, 'lulus' => 2016],
    ['tingkat' => 'SMA', 'sekolah' => 'SMA Negeri 1', 'mulai' => 2016, 'lulus' => 2019],
    ['tingkat' => 'Kuliah', 'sekolah' => 'Mandiri Belajar IT', 'mulai' => 2020, 'lulus' => 'Sekarang']
];

$mottoHidup = 'Terus belajar, terus berkembang, dan jangan takut mencoba hal baru!';

$jadwalPelajaran = [
    1 => ['Senin' => 'Matematika', 'Selasa' => 'Bahasa Indonesia', 'Rabu' => 'Bahasa Inggris', 'Kamis' => 'Informatika', 'Jumat' => 'PAI'],
    2 => ['Senin' => 'Matematika', 'Selasa' => 'Bahasa Indonesia', 'Rabu' => 'Bahasa Inggris', 'Kamis' => 'Informatika', 'Jumat' => 'PAI'],
    3 => ['Senin' => 'Fisika', 'Selasa' => 'Sejarah', 'Rabu' => 'Biologi', 'Kamis' => 'Seni Budaya', 'Jumat' => 'PJOK'],
    4 => ['Senin' => 'Fisika', 'Selasa' => 'Sejarah', 'Rabu' => 'Biologi', 'Kamis' => 'Seni Budaya', 'Jumat' => 'PJOK'],
    5 => ['Senin' => 'Kimia', 'Selasa' => 'PPKn', 'Rabu' => 'Ekonomi', 'Kamis' => 'Prakarya', 'Jumat' => 'Bahasa Sunda'],
    6 => ['Senin' => 'Kimia', 'Selasa' => 'PPKn', 'Rabu' => 'Ekonomi', 'Kamis' => 'Prakarya', 'Jumat' => 'Bahasa Sunda'],
    7 => ['Senin' => 'Informatika', 'Selasa' => 'Matematika', 'Rabu' => 'Geografi', 'Kamis' => 'Bahasa Indonesia', 'Jumat' => 'Kegiatan Kelas'],
    8 => ['Senin' => 'Informatika', 'Selasa' => 'Matematika', 'Rabu' => 'Geografi', 'Kamis' => 'Bahasa Indonesia', 'Jumat' => 'Kegiatan Kelas'],
    9 => ['Senin' => 'Bahasa Inggris', 'Selasa' => 'Kimia', 'Rabu' => 'Sejarah', 'Kamis' => 'Matematika', 'Jumat' => 'Literasi'],
    10 => ['Senin' => 'Bahasa Inggris', 'Selasa' => 'Kimia', 'Rabu' => 'Sejarah', 'Kamis' => 'Matematika', 'Jumat' => 'Literasi']
];

$jadwalPiket = [
    'Senin' => ['Aldi', 'Rina', 'Suqi', 'Fajar'],
    'Selasa' => ['Nabila', 'Suqi', 'Dimas', 'Tika'],
    'Rabu' => ['Suqi', 'Salsa', 'Rendi', 'Mila'],
    'Kamis' => ['Bimo', 'Suqi', 'Ayu', 'Rafi'],
    'Jumat' => ['Suqi', 'Yuni', 'Azka', 'Dewi']
];

$namaUntukHighlight = 'Suqi';

function renderTemplate(string $templatePath, array $replacements): string
{
    $html = file_get_contents($templatePath);
    return str_replace(array_keys($replacements), array_values($replacements), $html);
}
