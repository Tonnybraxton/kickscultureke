<?php

namespace App\Controllers;

class VerifyController extends BaseController
{
    public function index()
    {
        return view('verify/index', [
            'title' => 'Sneaker Authentication | KicksCultureKE',
        ]);
    }

    public function submit()
    {
        if (!session()->get('user_id')) {
            session()->setFlashdata('error', 'Please login to submit sneakers for verification');
            return redirect()->to('auth/login');
        }

        session()->setFlashdata('success', 'Verification request submitted! We will review your sneakers within 24-48 hours.');
        return redirect()->to('verify');
    }
}
