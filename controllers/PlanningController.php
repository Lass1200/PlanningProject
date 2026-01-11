<?php
require_once __DIR__ . '/../models/Planning.php';

class PlanningController {
    private $model;

    public function __construct() {
        $this->model = new Planning();
    }

    public function index() {
        $year = $_GET['year'] ?? 2026;
        $planning = $this->model->getAllByYear($year);
        $stats = $this->model->getStats($year);
        require __DIR__ . '/../views/planning_view.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST['assignee'] as $id => $assignee) {
                $this->model->updateAssignee($id, $assignee);
            }
        }
        header("Location: index.php");
        exit;
    }
}
