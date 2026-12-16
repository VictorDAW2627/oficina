<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        for ($i=0; $i < 7; $i++) { 
            Employee::updateOrCreate(
            ['emp_id' => 1000+$i],
            [
                'emp_firstname' => 'Victor',
                'emp_lastname' => 'Arribas Perez',
                'emp_birth_date' => '2005-12-07',
                'emp_hire_date' => '2026-12-15',
                'salary' => 1220.50,
            ]
        );
        }
        

        $employees = Employee::orderBy('emp_firstname')->paginate(5);

        return view('Empleados.listado', compact('employees'));
    }
}