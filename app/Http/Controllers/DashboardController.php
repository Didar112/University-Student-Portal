<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Result;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

        if ($u->isStudent()) {
            return view('dashboard.student', [
                'assignments'    => Assignment::latest()->get(),
                'mySubmissions'  => $u->submissions()->with('assignment')->latest()->get(),
                'myResults'      => $u->results()->latest()->get(),
            ]);
        }

        return view('dashboard.staff', [
            'assignments'       => Assignment::where('created_by', $u->id)->latest()->get(),
            'recentSubmissions' => Submission::with('assignment','student')->latest()->limit(10)->get(),
        ]);
    }
}
