<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", [
            "staffs" => $this->model->readAll(),
            "flash" => $flash
        ]);
    }

    public function save() {
        $this->model->create($_POST);
        $this->flash('Staff member created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $staff = $this->model->readById($id);
        if (!$staff) {
            http_response_code(404);
            echo "Staff member not found";
            return;
        }
        $this->view("staffs", ["staff" => $staff, "staffs" => $this->model->readAll()]);
    }

    public function update() {
        $this->model->update($_POST);
        $this->flash('Staff member updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->flash('Staff member deleted successfully.', 'danger');
        $this->index();
    }
}