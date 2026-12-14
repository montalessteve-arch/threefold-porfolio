<?php

namespace App\Controllers;

class School extends BaseController
{
    public function index(): string
    {
        return view('school');
    }
}
