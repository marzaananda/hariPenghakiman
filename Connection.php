<?php

class Connection{
    
    private $conn;
    private $host = 'localhost';
    private $user = 'root';
    private $password = '';
    private $dbname = 'tubespwl';

    public function __construct(){
        $this->conn = new mysqli($this->host, $this->user, $this->password,         
                                 $this->dbname);

        // if($this->conn->connect_error){
        //     die('gagal terhubung ke database');
        // }else{
        //     echo 'terhubung ke database '.$this->dbname;
        // }
    }

    public function getConnection(){
        return $this->conn;
    }
}

// $cekKoneksi = new Connection();
// $cekKoneksi->getConnection();