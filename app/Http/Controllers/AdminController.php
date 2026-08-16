<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\Transaction;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function authorizeAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Halaman khusus Admin.');
        }
    }

    public function dashboard()
    {
        $this->authorizeAdmin();

        $stats = [
            'total_warga' => User::where('role', 'warga')->count(),
            'total_saldo' => User::where('role', 'warga')->sum('balance'),
            'total_sampah' => Transaction::where('type', 'deposit')->sum('weight'),
        ];

        $wargaList = User::where('role', 'warga')->orderBy('name', 'asc')->get();
        $categories = WasteCategory::orderBy('name', 'asc')->get();
        $transactions = Transaction::with(['user', 'wasteCategory'])->orderBy('created_at', 'desc')->get();

        // Load village settings
        $settings = [
            'village_name' => Setting::getVal('village_name', 'Desa Sukamaju'),
            'village_district' => Setting::getVal('village_district', 'Kecamatan Kemakmuran'),
            'village_slogan' => Setting::getVal('village_slogan', 'Ubah Sampah Jadi Berkah, Mewujudkan Desa Sejahtera'),
            'village_address' => Setting::getVal('village_address', 'Balai RT 02 / RW 01 Desa Sukamaju'),
            'village_email' => Setting::getVal('village_email', 'info@banksampah.desa'),
            'village_phone' => Setting::getVal('village_phone', '08123456789'),
        ];

        return view('admin.dashboard', compact('stats', 'wargaList', 'categories', 'transactions', 'settings'));
    }

    public function wargaStore(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16|unique:users,nik',
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:15',
        ]);

        $names = explode(' ', trim($request->name));
        $firstName = strtolower($names[0]);
        $dobFormatted = Carbon::parse($request->birth_date)->format('dmY');
        $generatedPassword = $firstName . $dobFormatted;

        $user = User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'role' => 'warga',
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'phone' => $request->phone,
            'balance' => 0,
            'password' => bcrypt($generatedPassword),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Warga baru berhasil didaftarkan! Password default: {$generatedPassword}",
            'user' => $user,
            'stats' => [
                'total_warga' => User::where('role', 'warga')->count()
            ]
        ]);
    }

    public function wargaUpdate(Request $request, $id)
    {
        $this->authorizeAdmin();

        $warga = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16|unique:users,nik,' . $warga->id,
            'birth_date' => 'required|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:15',
        ]);

        // Check if name or birth date is modified
        $nameChanged = $warga->name !== $request->name;
        $dobChanged = $warga->birth_date !== $request->birth_date;

        $warga->update([
            'name' => $request->name,
            'nik' => $request->nik,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        $message = "Data warga {$warga->name} berhasil diperbarui.";
        
        // Auto-update password if credentials change
        if ($nameChanged || $dobChanged) {
            $names = explode(' ', trim($request->name));
            $firstName = strtolower($names[0]);
            $dobFormatted = Carbon::parse($request->birth_date)->format('dmY');
            $generatedPassword = $firstName . $dobFormatted;
            
            $warga->update([
                'password' => bcrypt($generatedPassword)
            ]);
            $message .= " Kata sandi otomatis diperbarui menjadi default baru: {$generatedPassword}";
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'user' => $warga
        ]);
    }

    public function wargaDestroy($id)
    {
        $this->authorizeAdmin();

        $warga = User::findOrFail($id);
        $warga->delete();

        return response()->json([
            'success' => true,
            'message' => "Akun warga berhasil dihapus dari sistem.",
            'stats' => [
                'total_warga' => User::where('role', 'warga')->count(),
                'total_saldo' => User::where('role', 'warga')->sum('balance')
            ]
        ]);
    }

    public function wasteStore(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
        ]);

        $cat = WasteCategory::create([
            'name' => $request->name,
            'price_per_kg' => $request->price_per_kg,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori sampah baru berhasil ditambahkan!',
            'category' => $cat
        ]);
    }

    public function wasteUpdate(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'price_per_kg' => 'required|numeric|min:0',
        ]);

        $category = WasteCategory::findOrFail($id);
        $category->update([
            'price_per_kg' => $request->price_per_kg,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Harga berhasil diperbarui!',
            'name' => $category->name,
            'price' => number_format($category->price_per_kg, 0, ',', '.')
        ]);
    }

    public function wasteDestroy(Request $request, $id)
    {
        $this->authorizeAdmin();

        $category = WasteCategory::findOrFail($id);
        $name = $category->name;
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => "Kategori {$name} berhasil dihapus."
        ]);
    }

    public function depositStore(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'waste_category_id' => 'required|exists:waste_categories,id',
            'weight' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        $warga = User::findOrFail($request->user_id);
        $category = WasteCategory::findOrFail($request->waste_category_id);

        $amount = $category->price_per_kg * $request->weight;

        $transaction = DB::transaction(function () use ($warga, $category, $request, $amount) {
            $t = Transaction::create([
                'user_id' => $warga->id,
                'waste_category_id' => $category->id,
                'type' => 'deposit',
                'weight' => $request->weight,
                'amount' => $amount,
                'date' => Carbon::now()->toDateString(),
                'notes' => $request->notes,
            ]);

            $warga->increment('balance', $amount);
            return $t;
        });

        // Load relationships
        $transaction->load(['user', 'wasteCategory']);

        return response()->json([
            'success' => true,
            'message' => "Setoran berhasil dicatat!",
            'transaction' => $transaction,
            'formatted_date' => Carbon::parse($transaction->date)->translatedFormat('d M Y'),
            'formatted_amount' => number_format($transaction->amount, 0, ',', '.'),
            'new_balance' => number_format($warga->balance, 0, ',', '.'),
            'stats' => [
                'total_saldo' => User::where('role', 'warga')->sum('balance'),
                'total_sampah' => Transaction::where('type', 'deposit')->sum('weight')
            ]
        ]);
    }

    public function withdrawalStore(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:100',
            'notes' => 'nullable|string',
        ]);

        $warga = User::findOrFail($request->user_id);

        if ($warga->balance < $request->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo warga tidak mencukupi untuk melakukan penarikan sebesar ini.'
            ], 422);
        }

        $transaction = DB::transaction(function () use ($warga, $request) {
            $t = Transaction::create([
                'user_id' => $warga->id,
                'type' => 'withdrawal',
                'amount' => $request->amount,
                'date' => Carbon::now()->toDateString(),
                'notes' => $request->notes,
            ]);

            $warga->decrement('balance', $request->amount);
            return $t;
        });

        $transaction->load(['user']);

        return response()->json([
            'success' => true,
            'message' => "Penarikan tunai berhasil dicatat!",
            'transaction' => $transaction,
            'formatted_date' => Carbon::parse($transaction->date)->translatedFormat('d M Y'),
            'formatted_amount' => number_format($transaction->amount, 0, ',', '.'),
            'new_balance' => number_format($warga->balance, 0, ',', '.'),
            'stats' => [
                'total_saldo' => User::where('role', 'warga')->sum('balance')
            ]
        ]);
    }

    public function transactionDestroy($id)
    {
        $this->authorizeAdmin();

        $transaction = Transaction::findOrFail($id);
        $warga = User::findOrFail($transaction->user_id);
        $amount = $transaction->amount;
        $type = $transaction->type;

        DB::transaction(function () use ($warga, $transaction, $amount, $type) {
            if ($type === 'deposit') {
                $warga->decrement('balance', $amount);
            } else {
                $warga->increment('balance', $amount);
            }
            
            $transaction->delete();
        });

        return response()->json([
            'success' => true,
            'message' => "Transaksi berhasil dihapus & saldo di-rollback.",
            'user_id' => $warga->id,
            'new_balance' => number_format($warga->balance, 0, ',', '.'),
            'stats' => [
                'total_saldo' => User::where('role', 'warga')->sum('balance'),
                'total_sampah' => Transaction::where('type', 'deposit')->sum('weight')
            ]
        ]);
    }

    public function settingsUpdate(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'village_name' => 'required|string|max:255',
            'village_district' => 'required|string|max:255',
            'village_slogan' => 'required|string|max:500',
            'village_address' => 'required|string|max:500',
            'village_email' => 'required|email|max:255',
            'village_phone' => 'required|string|max:20',
        ]);

        foreach ($request->only([
            'village_name',
            'village_district',
            'village_slogan',
            'village_address',
            'village_email',
            'village_phone'
        ]) as $key => $value) {
            Setting::setVal($key, $value);
        }

        return response()->json([
            'success' => true,
            'message' => 'Informasi desa berhasil diperbarui!'
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $this->authorizeAdmin();
        $admin = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;
        
        if ($request->filled('password')) {
            $admin->password = bcrypt($request->password);
        }

        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil Anda berhasil diperbarui!',
            'admin_name' => $admin->name
        ]);
    }
}
