<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppAdmin extends Component
{
    public function render(): View|\Closure|string
    {
        return view('layouts.app-admin');
    }
}