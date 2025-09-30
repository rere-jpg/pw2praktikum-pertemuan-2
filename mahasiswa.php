<?php

require_once 'user.php';

class mahasiswa extends user
{
    public function __construct($nama)
    {
        parent::__construct($nama);
        $this->role = "mahasiswa";
    }

    public function getRole()
    {
        return $this->role;
    }
}
