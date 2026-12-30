<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    public function quiSom(): Response
    {
        return Inertia::render("quisom");
    }
    public function avisLegal(): Response
    {
        return Inertia::render("avislegal");
    }
}
