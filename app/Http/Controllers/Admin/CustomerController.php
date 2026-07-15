<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with('profile')->withCount('orders')->withSum('orders', 'total')->latest();
        $query->when($request->filled('q'), function ($q) use ($request) {
            $term = '%'.trim($request->string('q')).'%';
            $q->where(function ($inner) use ($term) {
                $inner->where('name', 'ilike', $term)->orWhere('email', 'ilike', $term)
                    ->orWhereHas('profile', fn ($profile) => $profile->where('document', 'ilike', $term)->orWhere('phone', 'ilike', $term)->orWhere('city', 'ilike', $term));
            });
        });
        $query->when($request->filled('role'), fn ($q) => $q->where('is_admin', $request->string('role') === 'admin'));
        return view('admin.customers.index', ['customers' => $query->paginate(25)->withQueryString()]);
    }

    public function show(User $customer): View
    {
        $customer->load(['profile', 'orders' => fn ($q) => $q->withCount('items')->latest(), 'cartItems.product']);
        return view('admin.customers.show', compact('customer'));
    }
}
