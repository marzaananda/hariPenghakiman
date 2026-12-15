<?php

require_once __DIR__ . '/../Connection.php';

class Pendaftaran
{

    private $conn;

    public function __construct()
    {
        $db = new Connection();
        $this->conn = $db->getConnection();
    }

    public function create($data)
    {

        $sql = "INSERT INTO pendaftaran
                (id_trip, nama_customer, email, no_whatsapp, jumlah_peserta)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "isssi",
            $data['id_trip'],
            $data['nama_customer'],
            $data['email'],
            $data['no_whatsapp'],
            $data['jumlah_peserta']
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
    public function getAllWithTrip()
    {

        $sql = "SELECT 
                    p.id_pendaftaran,
                    p.id_trip,
                    p.nama_customer,
                    p.email,
                    p.no_whatsapp,
                    p.jumlah_peserta,
                    p.status,
                    p.tanggal_daftar,
                    t.nama_trip,
                    t.destinasi,
                    t.tanggal_berangkat,
                    t.harga
                FROM pendaftaran p
                INNER JOIN paket_trip t ON p.id_trip = t.id_trip
                ORDER BY p.tanggal_daftar DESC";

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

    public function updateStatus($id, $status)
    {

        $sql = "UPDATE pendaftaran SET status = ? WHERE id_pendaftaran = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $status, $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function delete($id)
    {

        $sql = "DELETE FROM pendaftaran WHERE id_pendaftaran = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        return $result && $affected > 0;
    }
}
