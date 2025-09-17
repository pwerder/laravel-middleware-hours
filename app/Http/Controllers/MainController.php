<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function contact()
    {
        return 'Logo será atendido(a)';
    }

    public function afterHours()
    {
        return 'Por favor volte depois';
    }
}
