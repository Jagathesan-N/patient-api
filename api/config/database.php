<?php
/**
 * Database Configuration & Connection
 * ------------------------------------
 * Provides a single reusable mysqli connection for the whole app.
 */

class Database
{
    private $host = "localhost";
    private $dbName = "hospital_db";
    private $username = "root";
    private $password = "";
    public $conn;

    /**
     * Opens (or reuses) a mysqli connection.
     * @return mysqli
     */
    public function connect()
    {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbName);

        if ($this->conn->connect_error) {
            // Fail fast with a clean JSON error instead of a raw PHP warning
            http_response_code(500);
            echo json_encode([
                "status"  => false,
                "message" => "Database connection failed: " . $this->conn->connect_error,
                "data"    => []
            ]);
            exit();
        }

        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }
}
