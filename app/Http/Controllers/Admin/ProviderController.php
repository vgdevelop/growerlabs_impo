<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Provider::query()->orderBy('name');
        $query->when($request->filled('q'), function ($q) use ($request) {
            $term = '%'.trim($request->string('q')).'%';
            $q->where(fn ($inner) => $inner->where('name', 'ilike', $term)->orWhere('contact_name', 'ilike', $term)->orWhere('email', 'ilike', $term)->orWhere('phone', 'ilike', $term));
        });
        $query->when($request->filled('status'), fn ($q) => $q->where('active', $request->string('status') === 'active'));
        return view('admin.providers.index', ['items' => $query->paginate(25)->withQueryString()]);
    }

    public function create(): View { return view('admin.providers.form', ['item' => new Provider]); }
    public function edit(Provider $provider): View { return view('admin.providers.form', ['item' => $provider]); }
    public function store(Request $request): RedirectResponse { Provider::create($this->data($request)); return redirect()->route('admin.providers.index')->with('success', 'Proveedor creado.'); }
    public function update(Request $request, Provider $provider): RedirectResponse { $provider->update($this->data($request, $provider)); return redirect()->route('admin.providers.index')->with('success', 'Proveedor actualizado.'); }
    public function destroy(Provider $provider): RedirectResponse { $provider->delete(); return back()->with('success', 'Proveedor eliminado.'); }

    private function data(Request $request, ?Provider $provider = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160', Rule::unique('providers')->ignore($provider)],
            'contact_name' => ['nullable', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['active'] = $request->boolean('active');
        return $data;
    }
}
