
<?php

require_once __DIR__ . '/../../config/database.php';

class Employee
{
    private $db;

    public function __construct()
    {
        $this->db = require __DIR__ . '/../../config/database.php';
    }

    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM employees ORDER BY id DESC");

        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO employees (nip, name, department, position, salary)
             VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data['nip'],
            $data['name'],
            $data['department'],
            $data['position'],
            $data['salary']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            "UPDATE employees
             SET nip = ?, name = ?, department = ?, position = ?, salary = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $data['nip'],
            $data['name'],
            $data['department'],
            $data['position'],
            $data['salary'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM employees WHERE id = ?");

        return $stmt->execute([$id]);
    }
}
