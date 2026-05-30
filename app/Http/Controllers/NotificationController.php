<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of system notifications.
     */
    public function index()
    {
        return view('notifications.index');
    }
}
