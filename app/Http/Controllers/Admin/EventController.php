<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->paginate(10);
        return view('admin.event.index', compact('events'));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'poster'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi'            => 'required|string|max:255',
            'tanggal'           => 'required|date|after_or_equal:today',
            'jam'               => 'nullable|string',
            'deskripsi'         => 'required|string',
            'link_pendaftaran'  => 'nullable|url',
            'status'            => 'boolean',
        ], [
            'tanggal.required'        => 'Tanggal event wajib diisi.',
            'tanggal.date'            => 'Format tanggal event tidak valid.',
            'tanggal.after_or_equal'   => 'Tanggal event tidak boleh sebelum hari ini (sudah terlewat / kadaluwarsa).',
            'judul.required'          => 'Judul event wajib diisi.',
            'lokasi.required'         => 'Lokasi pelaksanaan event wajib diisi.',
            'deskripsi.required'      => 'Deskripsi event wajib diisi.',
            'poster.image'            => 'File poster harus berupa gambar.',
            'poster.max'              => 'Ukuran poster maksimal 2MB.',
            'link_pendaftaran.url'    => 'Format URL link pendaftaran tidak valid.',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('event', 'public');
        }

        $validated['status'] = $request->has('status');

        Event::create($validated);

        return redirect()->route('admin.event.index')->with('success', 'Data event berhasil ditambahkan!');
    }

    public function show(Event $event)
    {
        return view('admin.event.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('admin.event.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $rules = [
            'judul'             => 'required|string|max:255',
            'poster'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi'            => 'required|string|max:255',
            'tanggal'           => 'required|date',
            'jam'               => 'nullable|string',
            'deskripsi'         => 'required|string',
            'link_pendaftaran'  => 'nullable|url',
        ];

        // Jika tanggal diubah atau event yang diedit belum lewat, tanggal tidak boleh diset ke masa lalu (kadaluwarsa)
        if (!$event->tanggal || $event->tanggal->isFuture() || $event->tanggal->isToday() || $request->tanggal !== $event->tanggal->format('Y-m-d')) {
            $rules['tanggal'] = 'required|date|after_or_equal:today';
        }

        $validated = $request->validate($rules, [
            'tanggal.required'        => 'Tanggal event wajib diisi.',
            'tanggal.date'            => 'Format tanggal event tidak valid.',
            'tanggal.after_or_equal'   => 'Tanggal event tidak boleh sebelum hari ini (sudah terlewat / kadaluwarsa).',
            'judul.required'          => 'Judul event wajib diisi.',
            'lokasi.required'         => 'Lokasi pelaksanaan event wajib diisi.',
            'deskripsi.required'      => 'Deskripsi event wajib diisi.',
            'poster.image'            => 'File poster harus berupa gambar.',
            'poster.max'              => 'Ukuran poster maksimal 2MB.',
            'link_pendaftaran.url'    => 'Format URL link pendaftaran tidak valid.',
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            $validated['poster'] = $request->file('poster')->store('event', 'public');
        }

        $validated['status'] = $request->has('status');

        $event->update($validated);

        return redirect()->route('admin.event.index')->with('success', 'Data event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }

        $event->delete();

        return redirect()->route('admin.event.index')->with('success', 'Data event berhasil dihapus!');
    }
}
