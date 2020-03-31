<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function create($delivery_id)
    {
        return view('issue.create', compact('delivery_id'));
    }
}
