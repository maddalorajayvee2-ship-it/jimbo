<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Patient;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    private Schedule $scheduleModel;
    private Patient $patientModel;

    public function __construct(array $config)
    {
        parent::__construct($config);
        $this->requireAuth();
        $this->scheduleModel = new Schedule($config);
        $this->patientModel = new Patient($config);
    }

    public function index(): void
    {
        $schedules = $this->scheduleModel->allWithPatients();
        $this->render('schedules/index', ['schedules' => $schedules]);
    }

    public function create(): void
    {
        $patients = $this->patientModel->all();
        $this->render('schedules/create', ['patients' => $patients]);
    }

    public function store(): void
    {
        $data = $this->sanitizeScheduleInput($_POST);
        $this->scheduleModel->create($data);
        $this->redirect('/schedules');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $schedule = $this->scheduleModel->find($id);

        if ($schedule === null) {
            http_response_code(404);
            echo 'Schedule not found';
            return;
        }

        $patients = $this->patientModel->all();
        $this->render('schedules/edit', [
            'schedule' => $schedule,
            'patients' => $patients,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $data = $this->sanitizeScheduleInput($_POST);
        $this->scheduleModel->update($id, $data);
        $this->redirect('/schedules');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->scheduleModel->delete($id);
        $this->redirect('/schedules');
    }

    private function sanitizeScheduleInput(array $input): array
    {
        return [
            'patient_id' => (int) ($input['patient_id'] ?? 0),
            'schedule_date' => trim($input['schedule_date'] ?? ''),
            'schedule_time' => trim($input['schedule_time'] ?? ''),
            'purpose' => trim($input['purpose'] ?? ''),
            'status' => trim($input['status'] ?? 'Pending'),
        ];
    }
}
