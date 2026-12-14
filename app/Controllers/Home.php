<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\MemberDirectory;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message', ['people' => (new MemberDirectory())->all()]);
    }

    public function profile(string $slug): string
    {
        $people = (new MemberDirectory())->all();

        foreach ($people as $person) {
            if ($person['slug'] === $slug) {
                return view('profile', [
                    'person' => $person,
                    'people' => $people,
                ]);
            }
        }

        throw PageNotFoundException::forPageNotFound();
    }
}
