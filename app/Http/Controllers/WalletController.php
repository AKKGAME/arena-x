<?php

namespace App\Http\Controllers;

use App\Models\WalletTransaction;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    // Wallet Page ပြဖို့
    public function index()
    {
        $transactions = WalletTransaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('wallet.index', [
            'transactions' => $transactions,
            'balance' => Auth::user()->wallet_balance,
            'paymentMethods' => $paymentMethods,
        ]);
    }

    // ငွေသွင်း (Deposit)
    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string',
            'receipt_image' => 'required|image|max:2048', // 2MB Max
        ]);

        // ပုံသိမ်းမည်
        $path = $request->file('receipt_image')->store('receipts', 'public');

        WalletTransaction::create([
            'user_id' => Auth::id(),
            'type' => 'deposit',
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'receipt_image' => $path,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Deposit request submitted! Please wait for admin approval.');
    }

    // ငွေထုတ် (Withdraw)
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        // လက်ကျန်ငွေ စစ်ဆေးခြင်း
        if (Auth::user()->wallet_balance < $request->amount) {
            return redirect()->back()->with('error', 'Insufficient balance!');
        }

        WalletTransaction::create([
            'user_id' => Auth::id(),
            'type' => 'withdraw',
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'phone_number' => $request->phone_number,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Withdrawal request submitted!');
    }
}