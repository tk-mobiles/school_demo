<?php

namespace App\Http\Controllers;

// use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalStudents = DB::table('student')->count();

        $totalTeachers = DB::table('teachers')->count();

        return view('dashboard', [
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
        ]);
    }
}