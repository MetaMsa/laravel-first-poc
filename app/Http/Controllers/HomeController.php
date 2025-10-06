<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        return view("welcome");
    }

    public function about()
    {
        return view("about");
    }

    public function users()
    {
        $users = DB::select("select * from users");
        return view("users", ["users" => $users]);
    }
}
