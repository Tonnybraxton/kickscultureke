<?php

namespace App\Controllers;

use App\Models\DropModel;

class DropController extends BaseController
{
    public function index()
    {
        $drops = [];

        try {
            $dropModel = new DropModel();
            $drops = $dropModel->getUpcomingDrops(20);
        } catch (\Exception $e) {
            log_message('debug', 'DB not available: ' . $e->getMessage());
        }

        return view('drops/calendar', [
            'title' => 'Drop Calendar | KicksCultureKE',
            'drops' => $drops,
        ]);
    }
}
