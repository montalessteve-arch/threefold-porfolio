<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Contact extends BaseController
{
    public function index(): string
    {
        return view('contact', [
            'errors'  => session()->getFlashdata('contactErrors') ?? [],
            'success' => session()->getFlashdata('contactSuccess'),
        ]);
    }

    public function send(): RedirectResponse
    {
        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[254]',
            'subject' => 'required|min_length[3]|max_length[150]',
            'message' => 'required|min_length[10]|max_length[5000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->to(site_url('contact'))
                ->withInput()
                ->with('contactErrors', $this->validator->getErrors());
        }

        return redirect()
            ->to(site_url('contact'))
            ->with('contactSuccess', 'Your message passed validation. This demo does not store or send messages.');
    }
}
