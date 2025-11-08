<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\DetailTransaction;
use App\Models\BillingRecord;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * ===============================
     * INDEX — GET /api/transactions
     * ===============================
     * Menampilkan semua transaksi (untuk dashboard admin)
     */
    public function index()
    {
        try {
            $transactions = Transaction::latest()->get();

            return response()->json([
                'success' => true,
                'message' => 'Daftar transaksi berhasil diambil.',
                'data' => $transactions
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data transaksi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ===============================
     * STORE — POST /api/transactions
     * ===============================
     * Menyimpan transaksi baru dari checkout
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'payment_method' => 'required|in:paylater,qris',
            'total_amount' => 'required|numeric',
            'subtotal_items' => 'required|numeric',
            'service_fee' => 'required|numeric',
            'selected_items' => 'required|array',
            'selected_addons' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            // Simpan transaksi utama
            $transaction = Transaction::create([
                'total_amount' => $validatedData['total_amount'],
                'subtotal_items' => $validatedData['subtotal_items'],
                'service_fee' => $validatedData['service_fee'],
                'payment_method' => $validatedData['payment_method'],
                'status' => 'Pending',
            ]);

            $details = [];

            // A. Produk utama
            foreach ($validatedData['selected_items'] as $item) {
                $toppingTotal = collect($item['toppings'] ?? [])->sum('price');
                $itemTotal = (($item['price'] ?? 0) + $toppingTotal) * ($item['quantity'] ?? 1);

                $details[] = [
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price_at_sale' => $item['price'],
                    'topping_details' => json_encode($item['toppings'] ?? []),
                    'item_total' => $itemTotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // B. Add-ons
            foreach ($validatedData['selected_addons'] ?? [] as $addon) {
                $details[] = [
                    'transaction_id' => $transaction->id,
                    'product_id' => $addon['id'],
                    'quantity' => 1,
                    'price_at_sale' => $addon['price'],
                    'topping_details' => null,
                    'item_total' => $addon['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Simpan detail transaksi
            if (!empty($details)) {
                DetailTransaction::insert($details);
            }

            // C. Billing Record (hanya untuk paylater)
            if ($validatedData['payment_method'] === 'paylater') {
                $dueDate = Carbon::now()->addDays(30)->toDateString();
                BillingRecord::create([
                    'transaction_id' => $transaction->id,
                    'due_date' => $dueDate,
                    'is_paid' => false,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Checkout berhasil diproses!',
                'transaction_id' => $transaction->id
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
