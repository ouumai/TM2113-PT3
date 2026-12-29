<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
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

        $this->view("customers", [
            "customers" => $this->model->readAll(),
            "flash" => $flash
        ]);
    }

    public function save() {
        $this->model->create($_POST);
        $this->flash('Customer created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $customer = $this->model->readById($id);
        if (!$customer) {
            http_response_code(404);
            echo "Customer not found";
            return;
        }
        $this->view("customers", ["customer" => $customer, "customers" => $this->model->readAll()]);
    }

    public function update() {
        $this->model->update($_POST);
        $this->flash('Customer updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $this->model->delete($id);
        $this->flash('Customer deleted successfully.', 'danger');
        $this->index();
    }
}