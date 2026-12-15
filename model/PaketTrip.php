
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
    public function getById($id)
    {

        $sql = "SELECT * FROM paket_trip WHERE id_trip = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }

    public function update($id, $data)
    {

        $sql = "UPDATE paket_trip
            SET nama_trip = ?,
                destinasi = ?,
                harga = ?,
                tanggal_berangkat = ?,
                kuota = ?,
                deskripsi = ?,
                gambar = ?,
                status_paket = ?
            WHERE id_trip = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssdsisssi",
            $data['nama_trip'],
            $data['destinasi'],
            $data['harga'],
            $data['tanggal_berangkat'],
            $data['kuota'],
            $data['deskripsi'],
            $data['gambar'],
            $data['status_paket'],
            $id
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
    public function delete($id)
    {

        $sql = "DELETE FROM paket_trip WHERE id_trip = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return 'failed';
        }

        $stmt->bind_param("i", $id);

        try {
            $stmt->execute();
            $affected = $stmt->affected_rows;
            $stmt->close();

            return $affected > 0 ? 'deleted' : 'not_found';
        } catch (mysqli_sql_exception $e) {
            $stmt->close();

            // Kode error 1451 = data masih dipakai oleh foreign key di tabel lain
            if ($e->getCode() === 1451) {
                return 'in_use';
            }

            return 'failed';
        }
    }
    public function getAvailable()
    {

        $sql = "SELECT * FROM paket_trip
            WHERE status_paket = 'Tersedia'
            ORDER BY tanggal_berangkat ASC";

        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }
}
