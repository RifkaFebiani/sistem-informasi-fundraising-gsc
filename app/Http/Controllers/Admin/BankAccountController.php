<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::withCount('donations')->latest()->get();

        return view('admin.bank-accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('admin.bank-accounts.form', [
            'account' => new BankAccount(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:100'],
            'branch' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'instructions' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('banks', 'public');
        }

        BankAccount::create([
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'account_name' => $validated['account_name'],
            'branch' => $validated['branch'],
            'logo' => $logoPath,
            'instructions' => $validated['instructions'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$validated['bank_name']} berhasil ditambahkan.");
    }

    public function edit(BankAccount $bankAccount)
    {
        return view('admin.bank-accounts.form', [
            'account' => $bankAccount,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:100'],
            'branch' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'instructions' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $logoPath = $bankAccount->logo;

        // Jika user memilih untuk menghapus logo custom
        if ($request->boolean('remove_logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = null;
        }

        // Jika ada logo baru di-upload
        if ($request->hasFile('logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('banks', 'public');
        }

        $bankAccount->update([
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'account_name' => $validated['account_name'],
            'branch' => $validated['branch'],
            'logo' => $logoPath,
            'instructions' => $validated['instructions'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', "Rekening {$bankAccount->bank_name} berhasil diperbarui.");
    }

    public function toggleStatus(BankAccount $bankAccount)
    {
        $bankAccount->is_active = !$bankAccount->is_active;
        $bankAccount->save();

        $status = $bankAccount->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('success', "Rekening {$bankAccount->bank_name} berhasil {$status}.");
    }
}
