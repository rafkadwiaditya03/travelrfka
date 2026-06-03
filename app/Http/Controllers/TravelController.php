<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class TravelController extends Controller
{
    /**
     * Menampilkan Dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Auto-seed mock data jika user belum memiliki riwayat pesanan
        if ($user->bookings()->count() === 0) {
            $this->seedMockData($user);
        }

        // Hitung statistik
        $completedFlights = $user->bookings()->where('status', 'success')->where('type', 'Flight')->count();
        $hotelBookings = $user->bookings()->where('status', 'success')->where('type', 'Hotel')->count();
        
        // Total pengeluaran (hanya dari booking sukses)
        $totalSpent = $user->bookings()->where('status', 'success')->sum('total');

        // Format total spent (misal Rp 4.5M atau Rp 4.500.000)
        $formattedSpent = $this->formatSpentAmount($totalSpent);

        // Saldo dompet
        $walletBalance = $user->wallet_balance;

        // Daftar pesanan terbaru (5 pesanan)
        $recentBookings = $user->bookings()->orderBy('created_at', 'desc')->take(5)->get();

        // Persiapan data untuk Grafik Pengeluaran Bulanan (6 bulan terakhir)
        $chartData = $this->getMonthlyChartData($user);

        // Persiapan data untuk Grafik Rasio Pemesanan
        $ratioData = [
            'flights' => $completedFlights,
            'hotels' => $hotelBookings,
            'tours' => $user->bookings()->where('status', 'success')->where('type', 'Tour')->count(),
        ];

        return view('dashboard', compact(
            'completedFlights',
            'hotelBookings',
            'formattedSpent',
            'walletBalance',
            'recentBookings',
            'chartData',
            'ratioData'
        ));
    }

    /**
     * Menampilkan Halaman Eksplorasi Destinasi.
     */
    public function explore()
    {
        $walletBalance = Auth::user()->wallet_balance;
        return view('explore', compact('walletBalance'));
    }

    /**
     * Menyimpan Pemesanan Tiket baru via AJAX (POST).
     */
    public function book(Request $request)
    {
        $validated = $request->validate([
            'destination' => 'required|string|max:255',
            'image_url'   => 'required|url',
            'price'       => 'required|integer|min:0',
            'travelers'   => 'required|integer|min:1|max:10',
            'date'        => 'required|date',
            'type'        => 'nullable|string|in:Tour,Flight,Hotel',
        ]);

        $user = Auth::user();
        $totalPrice = $validated['price'] * $validated['travelers'];

        // Cek saldo
        if ($user->wallet_balance < $totalPrice) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo Dompet tidak cukup! Silakan top up terlebih dahulu.',
            ], 400);
        }

        // Kurangi saldo user
        $user->wallet_balance -= $totalPrice;
        $user->save();

        // Buat pemesanan
        $booking = Booking::create([
            'user_id'     => $user->id,
            'destination' => $validated['destination'],
            'image_url'   => $validated['image_url'],
            'price'       => $validated['price'],
            'travelers'   => $validated['travelers'],
            'total'       => $totalPrice,
            'date'        => $validated['date'],
            'status'      => 'success',
            'type'        => $validated['type'] ?? 'Tour',
        ]);

        // Buat transaksi dompet
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -$totalPrice,
            'description' => 'Pembayaran Tiket ' . $booking->type . ' ke ' . $booking->destination . ' (' . $booking->travelers . ' org)',
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'Pemesanan tiket ke ' . $booking->destination . ' sukses!',
            'new_balance' => $user->wallet_balance,
        ]);
    }

    /**
     * Menampilkan Halaman Tiket Saya.
     */
    public function tickets()
    {
        $bookings = Auth::user()->bookings()->orderBy('date', 'asc')->get();
        return view('tickets', compact('bookings'));
    }

    /**
     * Membatalkan Tiket (Refund).
     */
    public function cancelTicket($id)
    {
        $user = Auth::user();
        $booking = $user->bookings()->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return redirect()->back()->with('error', 'Tiket ini sudah dibatalkan sebelumnya.');
        }

        // Ubah status booking
        $booking->status = 'cancelled';
        $booking->save();

        // Kembalikan saldo user
        $user->wallet_balance += $booking->total;
        $user->save();

        // Buat transaksi refund
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'refund',
            'amount'      => $booking->total,
            'description' => 'Refund Pembatalan Tiket ' . $booking->type . ' ke ' . $booking->destination,
        ]);

        return redirect()->back()->with('success', 'Tiket berhasil dibatalkan. Dana dikembalikan ke Dompet Anda.');
    }

    /**
     * Menampilkan Halaman Dompet.
     */
    public function wallet()
    {
        $user = Auth::user();
        $transactions = $user->transactions()->orderBy('created_at', 'desc')->take(10)->get();
        $walletBalance = $user->wallet_balance;

        return view('wallet', compact('walletBalance', 'transactions'));
    }

    /**
     * Menambahkan Saldo Dompet (Top Up).
     */
    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:10000|max:100000000',
        ], [
            'amount.required' => 'Jumlah top up wajib diisi.',
            'amount.min'      => 'Minimal top up adalah Rp 10.000.',
            'amount.max'      => 'Maksimal top up adalah Rp 100.000.000.',
        ]);

        $user = Auth::user();
        $amount = $request->amount;

        $user->wallet_balance += $amount;
        $user->save();

        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'topup',
            'amount'      => $amount,
            'description' => 'Top Up Saldo Dompet',
        ]);

        return redirect()->back()->with('success', 'Top Up saldo sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil!');
    }

    /**
     * Menampilkan Halaman Riwayat Transaksi Lengkap.
     */
    public function history()
    {
        $transactions = Auth::user()->transactions()->orderBy('created_at', 'desc')->get();
        return view('history', compact('transactions'));
    }

    /**
     * Menampilkan Halaman Pengaturan Profil.
     */
    public function settings()
    {
        $user = Auth::user();
        return view('settings', compact('user'));
    }

    /**
     * Memperbarui Pengaturan Profil.
     */
    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'           => 'required|string|max:255',
            'traveler_level' => 'required|string|max:255',
            'avatar'         => 'nullable|url',
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
        }

        $validated = $request->validate($rules, [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min'       => 'Password minimal harus 8 karakter.',
        ]);

        $user->name = $validated['name'];
        $user->traveler_level = $validated['traveler_level'];
        if ($request->filled('avatar')) {
            $user->avatar = $validated['avatar'];
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil dan pengaturan berhasil diperbarui!');
    }

    /**
     * Memformat jumlah pengeluaran menjadi ringkas (M, Jt, dll)
     */
    private function formatSpentAmount($amount)
    {
        if ($amount >= 1000000000) {
            return 'Rp ' . round($amount / 1000000000, 1) . ' Milyar';
        } elseif ($amount >= 1000000) {
            return 'Rp ' . round($amount / 1000000, 1) . ' Juta';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Mendapatkan data bulanan untuk grafik pengeluaran 6 bulan terakhir.
     */
    private function getMonthlyChartData($user)
    {
        $months = [];
        $values = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $monthName = date('M', strtotime("-$i months"));
            
            // Konversi nama bulan ke Bahasa Indonesia
            $monthIndo = [
                'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr', 'May' => 'Mei', 'Jun' => 'Jun',
                'Jul' => 'Jul', 'Aug' => 'Agt', 'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'
            ];
            $months[] = $monthIndo[$monthName] ?? $monthName;

            // Jumlah pengeluaran per bulan (juta rupiah)
            $totalMonth = $user->bookings()
                ->where('status', 'success')
                ->where('date', 'like', "$date%")
                ->sum('total');

            // Konversi ke satuan juta
            $values[] = round($totalMonth / 1000000, 2);
        }

        return [
            'labels' => $months,
            'values' => $values,
        ];
    }

    /**
     * Seed data simulasi awal untuk pengguna baru.
     */
    private function seedMockData($user)
    {
        // 1. Deposit Top Up Awal
        $topup = WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'topup',
            'amount'      => 12600000,
            'description' => 'Saldo awal akun baru',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-40 days')),
        ]);

        // 2. Tiket Pesawat Lombok (Selesai)
        $b1 = Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Lombok, Indonesia',
            'image_url'   => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80',
            'price'       => 1200000,
            'travelers'   => 1,
            'total'       => 1200000,
            'date'        => date('Y-m-d', strtotime('-30 days')),
            'status'      => 'success',
            'type'        => 'Flight',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-30 days')),
        ]);

        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -1200000,
            'description' => 'Pembayaran Tiket Pesawat Lombok, Indonesia',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-30 days')),
        ]);

        // 3. Hotel Bali (Selesai)
        $b2 = Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Bali, Indonesia',
            'image_url'   => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&w=600&q=80',
            'price'       => 950000,
            'travelers'   => 2,
            'total'       => 1900000,
            'date'        => date('Y-m-d', strtotime('-5 days')),
            'status'      => 'success',
            'type'        => 'Hotel',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-5 days')),
        ]);

        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -1900000,
            'description' => 'Pembayaran Hotel Bali, Indonesia (2 org)',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-5 days')),
        ]);

        // 4. Tiket Pesawat Tokyo (Akan datang / pending)
        $b3 = Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Tokyo, Jepang',
            'image_url'   => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=600&q=80',
            'price'       => 4500000,
            'travelers'   => 1,
            'total'       => 4500000,
            'date'        => date('Y-m-d', strtotime('+12 days')),
            'status'      => 'success',
            'type'        => 'Flight',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);

        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -4500000,
            'description' => 'Pembayaran Tiket Pesawat Tokyo, Jepang',
            'created_at'  => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);

        // Hitung sisa saldo
        // Saldo awal 12,6M - 1,2M (Lombok) - 1,9M (Bali) - 4,5M (Tokyo) = 5.000.000 (Sesuai dengan default wallet_balance)
        $user->wallet_balance = 5000000;
        $user->save();
    }
}
