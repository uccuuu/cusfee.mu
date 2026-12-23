<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\Schedule;

// Batalkan pesanan QR yang belum dibayar setelah batas waktunya.
Schedule::call(fn () => Order::where('status', OrderStatus::Pending)
    ->where('expires_at', '<', now())
    ->update(['status' => OrderStatus::Cancelled]))->everyMinute()->name('orders:expire');
