<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Template; 

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            
            $totalUser = User::count();       
            $totalTemplate = Template::count(); 

            return view('dashboard', compact(
                'totalUser', 
                'totalTemplate'
            ));
        }

        return view('dashboard');
    }
}