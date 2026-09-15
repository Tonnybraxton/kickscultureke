<?php

namespace App\Controllers;

class RaffleController extends BaseController
{
    public function index()
    {
        return view('drops/calendar', [
            'title' => 'Raffles | KicksCultureKE',
            'drops' => [],
        ]);
    }
}
