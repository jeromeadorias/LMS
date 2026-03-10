<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function pay(Fine $fine)
    {
        $fine->markAsPaid();
        
        return redirect()->back()->with('success', 'Fine marked as paid successfully.');
    }
}