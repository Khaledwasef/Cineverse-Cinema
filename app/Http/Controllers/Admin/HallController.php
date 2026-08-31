<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hall;
use App\Http\Requests\HallRequest;

class HallController extends Controller
{
    //
    public function index()
    {
        $halls = Hall::latest()->paginate(10);
        $totalCapacity = Hall::where('status', 'active')->sum('capacity');
        return view('admin.halls.index', compact('halls', 'totalCapacity'));
    }
    public function create()
    {
        return view('admin.halls.create');
    }
    public function store(HallRequest $request)
    {
        $validated = $request->validated();
        Hall::create($validated);
        return redirect()->route('admin.halls.index')->with('success', 'Hall created successfully!');
    }
    public function edit(Hall $hall)
    {
        return view('admin.halls.edit', compact('hall'));
    }
    public function update(HallRequest $request, Hall $hall)
    {
        $validated = $request->validated();
        $hall->update($validated);
        return redirect()->route('admin.halls.index')->with('update', 'Hall updated successfully!');
    }
    public function destroy(Hall $hall)
    {
        $hall->delete();
        return redirect()->route('admin.halls.index')->with('delete', 'Hall deleted successfully!');
    }

}
