
<?php

require_once __DIR__ . '/../Connection.php';

class PaketTrip extends Connection
{

    private $conn;

    public function __construct()
    {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function getAll()
    {

        $sql = "SELECT * FROM paket_trip ORDER BY id_trip DESC";

        $query = $this->conn->query($sql);

        $data = [];

        if ($query) {
            while ($row = $query->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }

    public function create($data)
    {

        $sql = "INSERT INTO paket_trip
            (nama_trip, destinasi, harga, tanggal_berangkat,
             kuota, deskripsi, gambar)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssdsiss",
            $data['nama_trip'],
            $data['destinasi'],
            $data['harga'],
            $data['tanggal_berangkat'],
            $data['kuota'],
            $data['deskripsi'],
            $data['gambar']
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
}
