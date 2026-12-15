<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(){
        Employee::create([
            'emp_id' => 1000,
            'emp_firstname' => 'Victor',
            'emp_lastname' => 'Arribas Perez',
            'emp_birth_date' => '07/12/2005',
            'emp_hire_date' => '15/12/2026',
            'salary' => 1220.50,
        ]);

        $employees = Employee::orderBy('emp_firstname')->paginate(5);
        return view('Empleados.listado', compact('employees'));
    }
}
