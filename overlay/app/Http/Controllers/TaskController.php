<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index()
    {
        return Task::latest('id')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:255']);

        return response()->json(Task::create($data), 201);
    }

    public function update(Task $task)
    {
        $task->update(['done' => ! $task->done]);

        return $task;
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent();
    }

    // Shows what is running inside Docker
    public function info()
    {
        return [
            'php'      => PHP_VERSION,
            'laravel'  => app()->version(),
            'database' => DB::selectOne('select version() as v')->v,
        ];
    }
}
