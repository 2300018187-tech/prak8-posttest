<?php

namespace App\Services;

use App\Models\Employee;

class EmployeeService
{
    public function getAll() { return Employee::all(); }
    public function getById($id) { return Employee::findOrFail($id); }
    public function create(array $data) { return Employee::create($data); }
    
    public function update($id, array $data) {
        $employee = Employee::findOrFail($id);
        $employee->update($data);
        return $employee;
    }
    
    public function delete($id) {
        $employee = Employee::findOrFail($id);
        return $employee->delete();
    }
}