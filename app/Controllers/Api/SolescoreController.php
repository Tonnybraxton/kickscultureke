<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class SolescoreController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $message = $this->request->getJSON()->message ?? '';

        if (empty($message)) {
            return $this->respond(['reply' => 'Sema! Ask me anything about sneakers in Kenya.']);
        }

        $reply = $this->generateResponse($message);

        return $this->respond(['reply' => $reply]);
    }

    private function generateResponse(string $message): string
    {
        $lower = strtolower($message);

        if (str_contains($lower, 'bei') || str_contains($lower, 'price') || str_contains($lower, 'ngapi')) {
            return 'Bei inategemea model na condition. Jordan 4 ni kati ya KSh 15,000 - KSh 45,000. Nike Air Max kuanzia KSh 8,000. Tuma jina kamili ya sneaker unayotaka kujua bei halisi.';
        }

        if (str_contains($lower, 'mpesa') || str_contains($lower, 'm-pesa') || str_contains($lower, 'kulipa') || str_contains($lower, 'pay')) {
            return 'Unaweza kulipa na M-Pesa! Checkout, weka namba yako ya M-Pesa (254XXXXXXXXX), utapata STK push notification. Confirm payment kwenye simu yako.';
        }

        if (str_contains($lower, 'fake') || str_contains($lower, 'original') || str_contains($lower, 'legit') || str_contains($lower, 'auth') || str_contains($lower, 'bandia')) {
            return 'Kila sneaker ya "Verified" imepitia authentication ya hatua 5: box label check, stitching quality, sole pattern, material test, na UV light check. Pata verification kwa KSh 500 tu!';
        }

        if (str_contains($lower, 'jordan')) {
            return 'Air Jordans are our top sellers! Jordan 1 Retro High from KSh 15,000. Jordan 3 from KSh 18,000. Jordan 4 from KSh 22,000. Check the shop page for latest inventory.';
        }

        if (str_contains($lower, 'delivery') || str_contains($lower, 'shipping') || str_contains($lower, 'deliver')) {
            return 'Delivery: Nairobi CBD FREE (same-day), Nairobi zones KSh 200 (1-2 days), Upcountry KSh 400-800 (2-5 days). Couriers: G4S, Wells Fargo, Sendy.';
        }

        if (str_contains($lower, 'hello') || str_contains($lower, 'hi') || str_contains($lower, 'sema') || str_contains($lower, 'mambo')) {
            return 'Sema! Karibu KicksCultureKE! I can help with sneaker prices, authentication, delivery info, and more. What kicks are you looking for?';
        }

        return 'Thanks for asking! I can help with sneaker prices, authentication, M-Pesa payments, delivery info, and sizing. Try asking: "Bei ya Jordan 4?" or "How do I authenticate my kicks?"';
    }
}
