<?php
class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();
        if (!extension_loaded('mysqli')) {
            throw new RuntimeException("Ekstensi PHP mysqli belum aktif. Aktifkan extension=mysqli di php.ini.");
        }
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    private function getConfig()
    {
        include __DIR__ . "/../config.php";
        $this->host = $config['host'];
        $this->user = $config['username'];
        $this->password = $config['password'];
        $this->db_name = $config['db_name'];
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function get($table, $where = null)
    {
        if ($where) {
            $where = " WHERE " . $where;
        }
        $sql = "SELECT * FROM " . $table . $where;
        $result = $this->conn->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public function getAll($table, $where = null)
    {
        if ($where) {
            $where = " WHERE " . $where;
        }
        $sql = "SELECT * FROM " . $table . $where . " ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function insert($table, $data)
    {
        if (is_array($data)) {
            $column = [];
            $value = [];
            foreach ($data as $key => $val) {
                $column[] = $key;
                $value[] = "'{$this->conn->real_escape_string($val)}'";
            }
            $columns = implode(",", $column);
            $values = implode(",", $value);
            $sql = "INSERT INTO " . $table . " (" . $columns . ") VALUES (" . $values . ")";
            return $this->conn->query($sql);
        }
        return false;
    }

    public function update($table, $data, $where)
    {
        $update_value = [];
        if (is_array($data)) {
            foreach ($data as $key => $val) {
                $update_value[] = "$key='{$this->conn->real_escape_string($val)}'";
            }
            $update_val = implode(",", $update_value);
            $sql = "UPDATE " . $table . " SET " . $update_val . " WHERE " . $where;
            return $this->conn->query($sql);
        }
        return false;
    }

    public function delete($table, $filter)
    {
        $sql = "DELETE FROM " . $table . " " . $filter;
        return $this->conn->query($sql);
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query findUserByEmail: " . $this->conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? ($result->fetch_assoc() ?: null) : null;
        $stmt->close();
        return $user;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query registerUser: " . $this->conn->error);
        }
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        if (!$ok) {
            $err = $stmt->error;
            $stmt->close();
            throw new RuntimeException("Gagal menyimpan pengguna: " . $err);
        }
        $stmt->close();
        return true;
    }
}
?>
