<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticated(Request $request, $user)
    {
        switch (strtolower($user->role)) {
            case 'faculty':
                return redirect()->route('faculty.dashboard');
            case 'student':
                return redirect()->route('student.dashboard');
            case 'registrar':
                return redirect()->route('registrar.dashboard');
            default:
                return redirect('/'); // fallback
        }
    }
}
