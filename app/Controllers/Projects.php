<?php

namespace App\Controllers;

use App\Models\ProjectModel;

class Projects extends BaseController
{
    public function index(): string
    {
        $projects = (new ProjectModel())->findPortfolioItems();
        return view('projects', ['projects' => $projects]);
    }
}
