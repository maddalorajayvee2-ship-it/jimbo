<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Patient;

class PatientController extends Controller
{
    private Patient $patientModel;

    public function __construct(array $config)
    {
        parent::__construct($config);
        $this->requireAuth();
        $this->patientModel = new Patient($config);
    }

    public function index(): void
    {
        $patients = $this->patientModel->all();
        $this->render('patients/index', ['patients' => $patients]);
    }

    public function create(): void
    {
        $this->render('patients/create');
    }

    public function store(): void
    {
        $data = $this->sanitizePatientInput($_POST);
        $this->patientModel->create($data);
        $this->redirect('/patients');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $patient = $this->patientModel->find($id);

        if ($patient === null) {
            http_response_code(404);
            echo 'Patient not found';
            return;
        }

        $this->render('patients/edit', ['patient' => $patient]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->sanitizePatientInput($_POST);
        $this->patientModel->update($id, $data);
        $this->redirect('/patients');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->patientModel->delete($id);
        $this->redirect('/patients');
    }

    private function sanitizePatientInput(array $input): array
    {
        return [
            'full_name' => trim($input['full_name'] ?? ''),
            'age' => (int) ($input['age'] ?? 0),
            'sex' => trim($input['sex'] ?? ''),
            'contact_number' => trim($input['contact_number'] ?? ''),
            'address' => trim($input['address'] ?? ''),
            'bite_details' => trim($input['bite_details'] ?? ''),
            'medical_notes' => trim($input['medical_notes'] ?? ''),
            'document_path' => trim($input['document_path'] ?? ''),
        ];
    }
}
