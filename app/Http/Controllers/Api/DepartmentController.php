<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Get all active departments
     */
    public function index(Request $request)
    {
        $departments = Department::orderBy('name', 'asc')->get();

        return response()->json([
            'departments' => $departments,
        ]);
    }

    /**
     * Get a specific department
     */
    public function show($id)
    {
        $department = Department::findOrFail($id);

        return response()->json([
            'department' => $department,
        ]);
    }
}


