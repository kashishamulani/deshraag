<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'      => 'required|string|max:150',
            'phone'          => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'email'          => 'required|email|max:150',
            'pan_number'     => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'amount'         => 'required|numeric|min:100',
            'is_anonymous'   => 'boolean',
            'payment_method' => 'required|in:upi,card,bank',
            'upi_id'         => 'required_if:payment_method,upi|nullable|string|max:100',
            'utr_number'     => 'required_if:payment_method,bank|nullable|string|max:50',
        ]);

        $data['receipt_no'] = 'DF-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $data['ip_address'] = $request->ip();
        $data['payment_status'] = 'pending';

        $id = DB::table('donations')->insertGetId($data + [
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return response()->json([
            'success'    => true,
            'message'    => 'Donation recorded',
            'receipt_no' => $data['receipt_no'],
        ], 201);
    }


    private function razorpay(): Api
    {
        return new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
    }

    public function createRazorpayOrder(Request $request)
    {
        $data = $request->validate([
            'full_name'    => 'required|string|max:150',
            'phone'        => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'email'        => 'required|email|max:150',
            'pan_number'   => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'amount'       => 'required|numeric|min:100',
            'is_anonymous' => 'boolean',
        ]);

        $receiptNo = 'DF-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        // Razorpay amounts are in paise (₹1 = 100 paise)
        $amountPaise = (int) round($data['amount'] * 100);

        try {
            $order = $this->razorpay()->order->create([
                'receipt'  => $receiptNo,
                'amount'   => $amountPaise,
                'currency' => 'INR',
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Could not create payment order.'], 502);
        }

        DB::table('donations')->insert($data + [
            'receipt_no'       => $receiptNo,
            'payment_method'   => 'razorpay',
            'payment_status'   => 'pending',
            'gateway_order_id' => $order['id'],
            'ip_address'       => $request->ip(),
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return response()->json([
            'key'        => config('services.razorpay.key'),   // public key only
            'order_id'   => $order['id'],
            'amount'     => $amountPaise,
            'receipt_no' => $receiptNo,
        ], 201);
    }

    public function verifyRazorpayPayment(Request $request)
    {
        $data = $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        try {
            $this->razorpay()->utility->verifyPaymentSignature($data);
        } catch (SignatureVerificationError $e) {
            DB::table('donations')
                ->where('gateway_order_id', $data['razorpay_order_id'])
                ->update(['payment_status' => 'failed', 'updated_at' => now()]);

            return response()->json(['success' => false, 'message' => 'Payment verification failed.'], 400);
        }

        DB::table('donations')
            ->where('gateway_order_id', $data['razorpay_order_id'])
            ->update([
                'payment_status'     => 'success',
                'gateway_payment_id' => $data['razorpay_payment_id'],
                'gateway_signature'  => $data['razorpay_signature'],
                'updated_at'         => now(),
            ]);

        $receipt = DB::table('donations')
            ->where('gateway_order_id', $data['razorpay_order_id'])
            ->value('receipt_no');

        return response()->json(['success' => true, 'receipt_no' => $receipt]);
    }
}