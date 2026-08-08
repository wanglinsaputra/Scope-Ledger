<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UpgradeController extends Controller
{
    private const PRO_PRICE_USD = 9;
    private const PRO_CURRENCY = 'USDT';

    public function index(Request $request): Response
    {
        return Inertia::render('Upgrade', [
            'isPro' => $request->user()->isPro(),
            'price' => self::PRO_PRICE_USD,
            'currency' => self::PRO_CURRENCY,
            'lastPayment' => $request->user()->payments()->latest()->first(),
        ]);
    }

    public function checkout(Request $request)
    {
        $user = $request->user();

        if ($user->isPro()) {
            return back()->with('status', 'You are already a Pro member.');
        }

        $apiKey = config('services.nowpayments.api_key');

        abort_unless($apiKey, 503, 'Payment provider is not configured yet.');

        $orderId = 'SL-'.$user->id.'-'.Str::random(10);

        $response = Http::withHeaders(['x-api-key' => $apiKey])
            ->timeout(15)
            ->post('https://api.nowpayments.io/v1/payment', [
                'price_amount' => self::PRO_PRICE_USD,
                'price_currency' => 'usd',
                'pay_currency' => self::PRO_CURRENCY,
                'order_id' => $orderId,
                'order_description' => 'Scope Ledger Pro — remove watermark & support development',
                'ipn_callback_url' => route('payments.webhook', absolute: true),
                'success_url' => route('upgrade.index'),
                'cancel_url' => route('upgrade.index'),
            ]);

        if (! $response->successful()) {
            abort(502, 'Payment provider request failed.');
        }

        $data = $response->json();

        $payment = Payment::create([
            'user_id' => $user->id,
            'order_id' => $orderId,
            'np_payment_id' => $data['payment_id'] ?? null,
            'status' => $data['payment_status'] ?? 'waiting',
            'currency' => $data['pay_currency'] ?? self::PRO_CURRENCY,
            'amount' => $data['pay_amount'] ?? self::PRO_PRICE_USD,
        ]);

        // Default to crypto payment if provider returns one.
        $redirect = $data['pay_address']
            ? 'https://nowpayments.io/payment/?iid='.$data['payment_id']
            : $data['checkout_url'];

        return Inertia::location($redirect);
    }

    public function webhook(Request $request)
    {
        $payload = $request->all();

        // Verify NOWPayments IPN signature.
        $ipnSecret = config('services.nowpayments.ipn_secret');
        if ($ipnSecret) {
            $signature = $request->header('x-nowpayments-sig');
            $computed = hash_hmac('sha512', $request->getContent(), $ipnSecret);
            if (! $signature || ! hash_equals($computed, $signature)) {
                abort(401, 'Invalid signature.');
            }
        }

        $orderId = $payload['order_id'] ?? null;
        $status = $payload['payment_status'] ?? null;

        if (! $orderId || ! $status) {
            return response()->json(['ok' => false], 422);
        }

        $payment = Payment::where('order_id', $orderId)->first();
        if (! $payment) {
            return response()->json(['ok' => false], 404);
        }

        $payment->update([
            'status' => $status,
            'np_payment_id' => $payload['payment_id'] ?? $payment->np_payment_id,
        ]);

        if (in_array($status, ['finished', 'confirmed'], true)) {
            $user = User::find($payment->user_id);
            if ($user) {
                $user->update(['plan' => 'pro']);
            }
        }

        return response()->json(['ok' => true]);
    }
}