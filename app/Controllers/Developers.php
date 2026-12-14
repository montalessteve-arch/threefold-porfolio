<?php

namespace App\Controllers;

use App\Models\MemberDirectory;

class Developers extends BaseController
{
    public function index(): string
    {
        return view('developers', [
            'people' => (new MemberDirectory())->all(),
        ]);
    }
}
