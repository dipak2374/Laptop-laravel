<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix existing orders with empty or null order_id
        $orders = DB::table('orders')
            ->whereNull('order_id')
            ->orWhere('order_id', '')
            ->get();

        foreach ($orders as $order) {
            $uniqueOrderId = null;
            do {
                $uniqueOrderId = 'ORD-' . strtoupper(Str::random(8)) . '-' . time();
            } while (DB::table('orders')->where('order_id', $uniqueOrderId)->exists());

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['order_id' => $uniqueOrderId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration cannot be reversed safely
    }
};
