<?php

require_once 'user.php';
require_once 'notifikasi.php';

class dosen extends user implements notifikasi
{
    public function __construct($nama)
    {
        parent::__construct($nama);
        $this->role = "dosen";
    }

    public function getRole()
    {
        return $this->role;
    }

    public function kirimnotifikasi($pesan)
    {
        echo "Mengirim notifikasi ke dosen" . $this->username . ":" . $pesan . "<br>";
    }
}
