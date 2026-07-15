<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View { return $this->page('Nosotros', 'company.about'); }
    public function shipping(): View { return $this->page('Política de envíos', 'policies.shipping'); }
    public function returns(): View { return $this->page('Política de devoluciones', 'policies.returns'); }
    public function privacy(): View { return $this->page('Política de privacidad', 'policies.privacy'); }

    public function contact(): View
    {
        return view('pages.contact', ['company' => SiteSetting::where('group', 'company')->pluck('value', 'key')]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $data['user_id'] = $request->user()?->id;
        ContactMessage::create($data);
        return back()->with('success', 'Recibimos tu consulta. Puedes continuar navegando por el catálogo.');
    }

    private function page(string $title, string $key): View
    {
        return view('pages.content', ['title' => $title, 'content' => SiteSetting::valueFor($key, '')]);
    }
}
