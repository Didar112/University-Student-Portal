<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with('creator')->latest()->paginate(10);
        return view('assignments.index', compact('assignments'));
    }

    public function create() { return view('assignments.create'); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'title'=>'required|max:255',
            'description'=>'nullable',
            'due_date'=>'nullable|date',
            'file'=>'nullable|file|max:10240'
        ]);

        $path = $r->hasFile('file') ? $r->file('file')->store('assignments','public') : null;

        Assignment::create([
            'title'=>$d['title'],
            'description'=>$d['description'] ?? null,
            'due_date'=>$d['due_date'] ?? null,
            'file_path'=>$path,
            'created_by'=>$r->user()->id
        ]);

        return redirect()->route('assignments.index')->with('ok','Assignment created');
    }

    public function show(Assignment $assignment) { return view('assignments.show', compact('assignment')); }

    public function edit(Assignment $assignment) { return view('assignments.edit', compact('assignment')); }

    public function update(Request $r, Assignment $assignment)
    {
        $d = $r->validate([
            'title'=>'required|max:255',
            'description'=>'nullable',
            'due_date'=>'nullable|date',
            'file'=>'nullable|file|max:10240'
        ]);

        if ($r->hasFile('file')) {
            if ($assignment->file_path) Storage::disk('public')->delete($assignment->file_path);
            $assignment->file_path = $r->file('file')->store('assignments','public');
        }

        $assignment->update([
            'title'=>$d['title'],
            'description'=>$d['description'] ?? null,
            'due_date'=>$d['due_date'] ?? null,
        ]);

        return back()->with('ok','Updated');
    }

    public function destroy(Assignment $assignment)
    {
        if ($assignment->file_path) Storage::disk('public')->delete($assignment->file_path);
        $assignment->delete();
        return redirect()->route('assignments.index')->with('ok','Deleted');
    }
}
