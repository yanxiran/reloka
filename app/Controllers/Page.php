<?php

namespace App\Controllers;

class Page extends BaseController
{
    public function about()
    {
        return view('about', ['title' => 'Tentang Reloka', 'footer' => 'about']);
    }
}