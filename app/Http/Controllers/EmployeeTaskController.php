<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeTask;

class EmployeeTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $tasks = EmployeeTask::all();
      return response()->json([

      	"data" => $tasks,
      	"message" => "All employee tasks",
      	"status" => true,

      ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
       	"task_title" => "required|string|min:10",
       	"priority"   => "required|string|in:low,medium,high",
       ]);

       $createTask= EmployeeTask::create($data);
       return response()->json([
       	"status" => true,
       	"data" 	 => $createTask,
       	"message" => "Task created successfully"
       ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
