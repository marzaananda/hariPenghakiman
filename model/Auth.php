
<?php
require_once __DIR__ . '/../Connection.php';

class Auth extends Connection {

    private $conn;

    public function __construct() {
        parent::__construct();
        $this->conn = $this->getConnection();
    }

    public function login($email, $password) {

        $sql = "SELECT id_pengguna, email, password
                FROM auth
                WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $query = $stmt->get_result();

        if ($query->num_rows > 0) {

            $row = $query->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                $stmt->close();
                return $row['id_pengguna'];
            }
        }

        $stmt->close();
        return false;
    }
}
