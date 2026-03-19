<?php
include "Mahasiswa.php";


$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2024.15817', 'Abdurrahman Al Kayis', 'Teknik Informatika');

echo "<h3>Data Mahasiswa 1</h3>";
print_r($mahasiswaTI->getData());
echo "<br><br>";

$mahasiswaTI->tampilkanData();


$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A11.2022.22345', 'Jokowinarno', 'Sistem Informasi');

echo "<h3>Data Mahasiswa 2</h3>";
print_r($mahasiswaSI->getData());
echo "<br><br>";

$mahasiswaSI->tampilkanData();


$mahasiswaMI = new Mahasiswa();
$mahasiswaMI->setData('A11.2014.00823', 'sukijan', 'Manajemen Informatika');

echo "<h3>Data Mahasiswa 3</h3>";
print_r($mahasiswaMI->getData());
echo "<br><br>";

$mahasiswaMI->tampilkanData();
?>