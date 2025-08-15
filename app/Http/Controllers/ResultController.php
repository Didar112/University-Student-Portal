<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $results = $u->isStudent()
            ? $u->results()->latest()->get()
            : Result::with('student')->latest()->paginate(10);

        return view('results.index', compact('results'));
    }

    public function create()
    {
        $students = User::where('role','student')->orderBy('name')->get();
        return view('results.create', compact('students'));
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'student_id'=>'required|exists:users,id',
            'title'=>'required|max:255',
            'marks'=>'nullable|integer|min:0|max:100',
            'grade'=>'nullable|max:10',
            'remarks'=>'nullable'
        ]);

        Result::create($d + ['published_at'=>now()]);
        return redirect()->route('results.index')->with('ok','Result published');
    }
}
