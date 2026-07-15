<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactMessage::query()->latest();
        $query->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')));
        $query->when($request->filled('q'), function ($q) use ($request) {
            $term = '%'.trim($request->string('q')).'%';
            $q->where(fn ($inner) => $inner->where('name', 'ilike', $term)->orWhere('email', 'ilike', $term)->orWhere('subject', 'ilike', $term)->orWhere('message', 'ilike', $term));
        });
        return view('admin.messages.index', ['messages' => $query->paginate(25)->withQueryString(), 'statuses' => ContactMessage::STATUSES]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === 'new') $message->update(['status' => 'read', 'read_at' => now()]);
        return view('admin.messages.show', ['message' => $message->fresh(), 'statuses' => ContactMessage::STATUSES]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(ContactMessage::STATUSES))], 'admin_notes' => ['nullable', 'string', 'max:5000']]);
        $data['read_at'] = $data['status'] !== 'new' ? ($message->read_at ?? now()) : null;
        $data['resolved_at'] = $data['status'] === 'resolved' ? ($message->resolved_at ?? now()) : null;
        $message->update($data);
        return back()->with('success', 'Consulta actualizada.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Consulta eliminada.');
    }
}
