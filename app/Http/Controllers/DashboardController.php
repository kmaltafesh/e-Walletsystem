<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * يحدد أي لوحة تحكم يجب عرضها بناءً على دور المستخدم
     */
    public function index()
    {
        $user = Auth::user();
        
        
        // لوحة تحكم المستخدم العادي (تتضمن TransferForm و BillPaymentForm)
        return view('dashboard.user'); 
    }
}