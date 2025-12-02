<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CurrencyController extends Controller
{
    public function index(Request $request)
    {
        $currencies = [
            'USD' => 'US Dollar',
            'EUR' => 'Euro',
            'GBP' => 'British Pound',
            'INR' => 'Indian Rupee',
            'JPY' => 'Japanese Yen',
            'CAD' => 'Canadian Dollar',
            'AUD' => 'Australian Dollar',
            'CHF' => 'Swiss Franc',
            'CNY' => 'Chinese Yuan',
        ];

        $from = $request->get('from', 'USD');
        $to = $request->get('to', 'EUR');
        $amount = $request->get('amount', 1);
        $converted = null;
        $error = null;

        if ($request->has('convert')) {
            // Free API only supports USD as base, so we need to calculate
            $response = Http::get("https://api.exchangerate-api.com/v4/latest/USD");
            if ($response->successful()) {
                $data = $response->json();
                $usdToFrom = $data['rates'][$from] ?? null;
                $usdToTo = $data['rates'][$to] ?? null;
                if ($usdToFrom && $usdToTo) {
                    // Convert amount to USD first, then to target currency
                    $amountInUSD = $amount / $usdToFrom;
                    $converted = $amountInUSD * $usdToTo;
                } else {
                    $error = 'Exchange rate not available for selected currencies.';
                }
            } else {
                $error = 'Unable to fetch exchange rates. Please try again later.';
            }
        }

        return view('currency', compact('currencies', 'from', 'to', 'amount', 'converted'));
    }
}