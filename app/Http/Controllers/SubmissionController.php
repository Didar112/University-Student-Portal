<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function store(Request $r, Assignment $assignment)
    {
        $r->validate([
            'file'=>'required|file|max:20480',
            'message'=>'nullable|string'
        ]);

        $path = $r->file('file')->store('submissions','public');

        Submission::create([
            'assignment_id'=>$assignment->id,
            'student_id'=>$r->user()->id,
            'file_path'=>$path,
            'message'=>$r->input('message'),
        ]);

        return back()->with('ok','Submitted!');
    }

    public function grade(Request $r, Submission $submission)
    {
        if (!($r->user()->isTeacher() || $r->user()->isAdmin())) abort(403);
        $data = $r->validate(['grade'=>'required|integer|min:0|max:100']);

        $submission->update([
            'grade'=>$data['grade'],
            'status'=>'graded',
            'graded_by'=>$r->user()->id
        ]);

        return back()->with('ok','Graded');
    }
}
