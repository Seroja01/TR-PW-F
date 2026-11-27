<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $kata = $request->q;

                $query->where(function ($sub) use ($kata) {
                    $sub->where('nomor_anggota', 'like', "%{$kata}%")
                        ->orWhere('nama', 'like', "%{$kata}%")
                        ->orWhere('email', 'like', "%{$kata}%")
                        ->orWhere('no_telepon', 'like', "%{$kata}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_anggota' => 'required|string|max:30|unique:members,nomor_anggota',
            'nama' => 'required|string|max:150',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:members,email',
        ]);

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nomor_anggota' => [
                'required',
                'string',
                'max:30',
                Rule::unique('members', 'nomor_anggota')
                    ->ignore($member->id),
            ],
            'nama' => 'required|string|max:150',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('members', 'email')
                    ->ignore($member->id),
            ],
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->exists()) {
            return redirect()
                ->route('members.index')
                ->with('error', 'Anggota tidak bisa dihapus karena masih memiliki riwayat peminjaman.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil dihapus!');
    }
}
