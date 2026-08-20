<?php
/**
 * Patient Controller
 * --------------------
 * Contains the business logic for each endpoint.
 * Responsible for: validating input, calling the model, and
 * returning a properly formatted JSON response via Response helper.
 */

require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../helpers/Response.php';

class PatientController
{
    private $patient;

    public function __construct($db)
    {
        $this->patient = new Patient($db);
    }

    /**
     * GET /api/patients
     */
    public function index()
    {
        $patients = $this->patient->getAllPatients();
        Response::success("Patients fetched successfully", $patients, 200);
    }

    /**
     * GET /api/patients/{id}
     */
    public function show($id)
    {
        if (!$this->isValidId($id)) {
            Response::error("Invalid patient ID", 400);
        }

        $patient = $this->patient->getPatientById($id);

        if (!$patient) {
            Response::notFound("Patient not found");
        }

        Response::success("Patient fetched successfully", $patient, 200);
    }

    /**
     * POST /api/patients
     */
    public function store($input)
    {
        $errors = $this->validate($input);
        if (!empty($errors)) {
            Response::error("Validation failed", 400, $errors);
        }

        $data = $this->sanitize($input);
        $newId = $this->patient->createPatient($data);

        if (!$newId) {
            Response::error("Failed to create patient", 500);
        }

        $created = $this->patient->getPatientById($newId);
        Response::success("Patient created successfully", $created, 201);
    }

    /**
     * PUT /api/patients/{id}
     */
    public function update($id, $input)
    {
        if (!$this->isValidId($id)) {
            Response::error("Invalid patient ID", 400);
        }

        if (!$this->patient->exists($id)) {
            Response::notFound("Patient not found");
        }

        $errors = $this->validate($input);
        if (!empty($errors)) {
            Response::error("Validation failed", 400, $errors);
        }

        $data = $this->sanitize($input);
        $this->patient->updatePatient($id, $data);

        $updated = $this->patient->getPatientById($id);
        Response::success("Patient updated successfully", $updated, 200);
    }

    /**
     * DELETE /api/patients/{id}
     */
    public function destroy($id)
    {
        if (!$this->isValidId($id)) {
            Response::error("Invalid patient ID", 400);
        }

        if (!$this->patient->exists($id)) {
            Response::notFound("Patient not found");
        }

        $this->patient->deletePatient($id);
        Response::success("Patient deleted successfully", [], 200);
    }

    /* -----------------------------------------------------------
     |  Private helpers
     |----------------------------------------------------------- */

    private function isValidId($id)
    {
        return isset($id) && ctype_digit((string) $id);
    }

    /**
     * Basic field validation. Returns an array of error messages
     * (empty array = valid).
     */
    private function validate($input)
    {
        $errors = [];

        if (empty($input['name']) || !is_string($input['name'])) {
            $errors[] = "Name is required and must be a string";
        }

        if (!isset($input['age']) || !is_numeric($input['age']) || $input['age'] <= 0) {
            $errors[] = "Age is required and must be a positive number";
        }

        if (empty($input['gender']) || !in_array(strtolower($input['gender']), ['male', 'female', 'other'])) {
            $errors[] = "Gender is required and must be Male, Female, or Other";
        }

        if (empty($input['phone']) || !preg_match('/^[0-9]{10}$/', $input['phone'])) {
            $errors[] = "Phone is required and must be a valid 10-digit number";
        }

        return $errors;
    }

    /**
     * Trims/normalizes incoming data before it hits the database.
     */
    private function sanitize($input)
    {
        return [
            'name'   => trim($input['name']),
            'age'    => (int) $input['age'],
            'gender' => ucfirst(strtolower(trim($input['gender']))),
            'phone'  => trim($input['phone']),
        ];
    }
}
