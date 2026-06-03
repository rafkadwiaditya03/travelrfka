<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Akun demo: email = demo@travel.com | password = password123
     */
    public function run(): void
    {
        // =============================================
        // USER DEMO - akun utama untuk login
        // =============================================
        $user = User::firstOrCreate(
            ['email' => 'demo@travel.com'],
            [
                'name'           => 'Rafika Putri',
                'password'       => Hash::make('password123'),
                'wallet_balance' => 15000000,
                'traveler_level' => 'Traveler Profesional',
                'avatar'         => null,
                'email_verified_at' => now(),
            ]
        );

        // =============================================
        // USER KEDUA - untuk testing multi-akun
        // =============================================
        $user2 = User::firstOrCreate(
            ['email' => 'budi@travel.com'],
            [
                'name'           => 'Budi Santoso',
                'password'       => Hash::make('password123'),
                'wallet_balance' => 8500000,
                'traveler_level' => 'Traveler Amatir',
                'avatar'         => null,
                'email_verified_at' => now(),
            ]
        );

        // =============================================
        // SKIP jika user demo sudah punya data booking
        // =============================================
        if ($user->bookings()->count() > 0) {
            $this->command->info('Data demo sudah ada, seeder dilewati.');
            return;
        }

        // =============================================
        // TRANSAKSI WALLET - Top Up Awal
        // =============================================
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'topup',
            'amount'      => 20000000,
            'description' => 'Top Up Saldo Awal Bergabung',
            'created_at'  => now()->subDays(60),
            'updated_at'  => now()->subDays(60),
        ]);

        // =============================================
        // BOOKING 1 - Tiket Pesawat Lombok (Sukses)
        // =============================================
        $b1 = Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Lombok, Indonesia',
            'image_url'   => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80',
            'price'       => 1200000,
            'travelers'   => 1,
            'total'       => 1200000,
            'date'        => now()->subDays(45)->toDateString(),
            'status'      => 'success',
            'type'        => 'Flight',
            'created_at'  => now()->subDays(45),
            'updated_at'  => now()->subDays(45),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -1200000,
            'description' => 'Pembayaran Tiket Flight ke Lombok, Indonesia (1 org)',
            'created_at'  => now()->subDays(45),
            'updated_at'  => now()->subDays(45),
        ]);

        // =============================================
        // BOOKING 2 - Hotel Bali (Sukses)
        // =============================================
        $b2 = Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Bali, Indonesia',
            'image_url'   => 'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?auto=format&fit=crop&w=600&q=80',
            'price'       => 950000,
            'travelers'   => 2,
            'total'       => 1900000,
            'date'        => now()->subDays(30)->toDateString(),
            'status'      => 'success',
            'type'        => 'Hotel',
            'created_at'  => now()->subDays(30),
            'updated_at'  => now()->subDays(30),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -1900000,
            'description' => 'Pembayaran Hotel di Bali, Indonesia (2 org)',
            'created_at'  => now()->subDays(30),
            'updated_at'  => now()->subDays(30),
        ]);

        // =============================================
        // BOOKING 3 - Tour Raja Ampat (Sukses)
        // =============================================
        Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Raja Ampat, Papua Barat',
            'image_url'   => 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80',
            'price'       => 2500000,
            'travelers'   => 2,
            'total'       => 5000000,
            'date'        => now()->subDays(20)->toDateString(),
            'status'      => 'success',
            'type'        => 'Tour',
            'created_at'  => now()->subDays(20),
            'updated_at'  => now()->subDays(20),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -5000000,
            'description' => 'Pembayaran Tour ke Raja Ampat, Papua Barat (2 org)',
            'created_at'  => now()->subDays(20),
            'updated_at'  => now()->subDays(20),
        ]);

        // =============================================
        // BOOKING 4 - Tiket Pesawat Tokyo (Dibatalkan + Refund)
        // =============================================
        $b4 = Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Tokyo, Jepang',
            'image_url'   => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=600&q=80',
            'price'       => 4500000,
            'travelers'   => 1,
            'total'       => 4500000,
            'date'        => now()->subDays(10)->toDateString(),
            'status'      => 'cancelled',
            'type'        => 'Flight',
            'created_at'  => now()->subDays(15),
            'updated_at'  => now()->subDays(10),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -4500000,
            'description' => 'Pembayaran Tiket Flight ke Tokyo, Jepang (1 org)',
            'created_at'  => now()->subDays(15),
            'updated_at'  => now()->subDays(15),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'refund',
            'amount'      => 4500000,
            'description' => 'Refund Pembatalan Tiket Flight ke Tokyo, Jepang',
            'created_at'  => now()->subDays(10),
            'updated_at'  => now()->subDays(10),
        ]);

        // =============================================
        // BOOKING 5 - Hotel Yogyakarta (Mendatang)
        // =============================================
        Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Yogyakarta, Indonesia',
            'image_url'   => 'https://images.unsplash.com/photo-1625123425483-1f70ef5b5e63?auto=format&fit=crop&w=600&q=80',
            'price'       => 700000,
            'travelers'   => 3,
            'total'       => 2100000,
            'date'        => now()->addDays(7)->toDateString(),
            'status'      => 'success',
            'type'        => 'Hotel',
            'created_at'  => now()->subDays(5),
            'updated_at'  => now()->subDays(5),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -2100000,
            'description' => 'Pembayaran Hotel di Yogyakarta, Indonesia (3 org)',
            'created_at'  => now()->subDays(5),
            'updated_at'  => now()->subDays(5),
        ]);

        // =============================================
        // BOOKING 6 - Flight Singapura (Mendatang)
        // =============================================
        Booking::create([
            'user_id'     => $user->id,
            'destination' => 'Singapura',
            'image_url'   => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?auto=format&fit=crop&w=600&q=80',
            'price'       => 3200000,
            'travelers'   => 1,
            'total'       => 3200000,
            'date'        => now()->addDays(20)->toDateString(),
            'status'      => 'success',
            'type'        => 'Flight',
            'created_at'  => now()->subDays(2),
            'updated_at'  => now()->subDays(2),
        ]);
        WalletTransaction::create([
            'user_id'     => $user->id,
            'type'        => 'payment',
            'amount'      => -3200000,
            'description' => 'Pembayaran Tiket Flight ke Singapura (1 org)',
            'created_at'  => now()->subDays(2),
            'updated_at'  => now()->subDays(2),
        ]);

        // =============================================
        // Saldo akhir user demo:
        // 20.000.000 - 1.200.000 - 1.900.000 - 5.000.000 + 4.500.000 - 2.100.000 - 3.200.000 = 11.100.000
        // =============================================
        $user->wallet_balance = 11100000;
        $user->save();

        $this->command->info('✅ Database berhasil di-seed!');
        $this->command->info('📧 Login: demo@travel.com | 🔑 Password: password123');
        $this->command->info('📧 Login: budi@travel.com  | 🔑 Password: password123');
    }
}
