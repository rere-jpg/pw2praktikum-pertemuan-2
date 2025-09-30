<?php

require_once 'mahasiswa.php';
require_once 'dosen.php';

$mahasiswa = new mahasiswa('Budi');
$dosen = new dosen('Dr.Siti');

echo "Info user:<br>";
echo $mahasiswa->getusername() . " adalah seorang " . $mahasiswa->getRole() . "<br>";
echo $dosen->getusername() . " adalah seorang " . $dosen->getRole() . "<br>";

echo "<hr>";

//demonstrasi polymorphism
function tampilkaninfouser(user $user)
{
    echo "Polymorphism:" . $user->getusername() . " memiliki peran sebagai " . $user->getRole() . "<br>";
}

tampilkaninfouser($mahasiswa);
tampilkaninfouser($dosen);

echo "<hr>";

//demonstrasi interface
$dosen->kirimnotifikasi(" Jadwal Kuliah Besok Dibatalkan. ");
