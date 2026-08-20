<?php
/**
 * Patient Model
 * --------------
 * Handles all direct database interaction for the `patients` table.
 * Controllers never write raw SQL themselves — they call these methods.
 * All queries use prepared statements to prevent SQL injection.
 */

class Patient
{
    private $conn;
    private $table = "patients";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Fetch all patients, most recent first.
     */
    public function getAllPatients()
    {
        $sql = "SELECT id, name, age, gender, phone, created_at FROM {$this->table} ORDER BY id DESC";
        $result = $this->conn->query($sql);

        $patients = [];
        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }

        return $patients;
    }

    /**
     * Fetch a single patient by ID.
     * Returns an associative array, or null if not found.
     */
    public function getPatientById($id)
    {
        $sql = "SELECT id, name, age, gender, phone, created_at FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /**
     * Insert a new patient.
     * Returns the newly created patient's ID.
     */
    public function createPatient($data)
    {
        $sql = "INSERT INTO {$this->table} (name, age, gender, phone) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "siss",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone']
        );
        $stmt->execute();

        return $this->conn->insert_id;
    }

    /**
     * Update an existing patient.
     * Returns true if a row was actually changed.
     */
    public function updatePatient($id, $data)
    {
        $sql = "UPDATE {$this->table} SET name = ?, age = ?, gender = ?, phone = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sissi",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone'],
            $id
        );
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    /**
     * Delete a patient by ID.
     * Returns true if a row was actually deleted.
     */
    public function deletePatient($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    /**
     * Check whether a patient exists (used before update/delete).
     */
    public function exists($id)
    {
        return $this->getPatientById($id) !== null;
    }
}
