<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Provider;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'metrics' => [
                'products' => Product::count(),
                'published' => Product::where('active', true)->count(),
                'low_stock' => Product::where('stock', '>', 0)->where('stock', '<=', 5)->count(),
                'out_of_stock' => Product::where('stock', 0)->count(),
                'pending_orders' => Order::whereIn('status', ['pending', 'confirmed', 'preparing', 'ready'])->count(),
                'customers' => User::count(),
                'providers' => Provider::where('active', true)->count(),
                'new_messages' => ContactMessage::where('status', 'new')->count(),
            ],
            'recentOrders' => Order::with('user')->withCount('items')->latest()->limit(8)->get(),
            'lowStockProducts' => Product::with(['brand', 'subcategory.category'])->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get(),
            'recentActivity' => AuditLog::with('user')->latest()->limit(10)->get(),
        ]);
    }
}
