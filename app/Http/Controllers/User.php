<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class User extends Controller
{
    public function MyProfile()
    {
        $user = Auth::user();
        return response()->json([
            'status' => true,
            'data' => $user,
            'message' => 'User controller index',
        ], 200);
    }
}
