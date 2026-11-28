<?php

require_once __DIR__ . '/../core/controller.php';
require_once __DIR__ . '/../models/Employee.php';

class EmployeeController extends Controller
{
    private $employee;

    public function __construct()
    {
        $this->employee = new Employee();
    }

    public function index()
    {
        $this->view('employee/index', [
            'employees' => $this->employee->all()
        ]);
    }

    public function create()
    {
        $this->view('employee/create');
    }

    public function store()
    {
        $this->employee->create($_POST);

        $this->redirect('/employees');
    }

    public function edit()
    {
        $id = $_GET['id'] ?? 0;
        $employee = $this->employee->find($id);

        $this->view('employee/edit', [
            'employee' => $employee
        ]);
    }

    public function update()
    {
        $id = $_POST['id'] ?? 0;

        $this->employee->update($id, $_POST);

        $this->redirect('/employees');
    }

    public function destroy()
    {
        $id = $_POST['id'] ?? 0;

        $this->employee->delete($id);

        $this->redirect('/employees');
    }
}