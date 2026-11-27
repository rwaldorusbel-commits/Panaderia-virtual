<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request, PaymentService $payments)
    {
        // TODO: validar la firma de la pasarela antes de confiar en el payload
        if ($request->input('status') === 'paid') {
            $payments->markPaid($request->input('reference'), $request->all());
        }

        return response()->json(['ok' => true]);
    }
}
