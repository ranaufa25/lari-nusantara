<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Payment;
use App\Models\RaceEvent;
use App\Models\Registration;
use App\Models\Result;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class RaceSeeder extends Seeder
{
    private array $first = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hendra', 'Indah', 'Joko',
        'Kartika', 'Lukman', 'Maya', 'Nanda', 'Oki', 'Putri', 'Rizky', 'Sari', 'Tono', 'Umi',
        'Vina', 'Wahyu', 'Yoga', 'Zahra', 'Bayu', 'Laras', 'Dimas', 'Nadia', 'Galih', 'Ayu'];

    private array $last = ['Pratama', 'Santoso', 'Wijaya', 'Lestari', 'Saputra', 'Kurniawan', 'Rahmawati',
        'Hidayat', 'Nugroho', 'Permata', 'Setiawan', 'Utami', 'Firmansyah', 'Anggraini'];

    private array $female = ['Citra', 'Dewi', 'Gita', 'Indah', 'Kartika', 'Maya', 'Nanda', 'Putri', 'Sari',
        'Umi', 'Vina', 'Zahra', 'Laras', 'Nadia', 'Ayu'];

    private array $proof;

    private User $admin;

    private array $pathCache = [];

    public function run(): void
    {
        // Jangan seeding dua kali (aman dijalankan ulang saat deploy)
        if (RaceEvent::exists()) {
            $this->command?->info('Data event sudah ada, seeding dilewati.');

            return;
        }

        mt_srand(2027); // data acak tapi selalu sama setiap seeding

        $this->admin = User::updateOrCreate(
            ['email' => 'admin@lari.test'],
            ['name' => 'Admin Panitia', 'password' => 'password']
        );

        $this->proof = [
            'proof_name' => 'contoh-bukti.svg',
            'proof_mime' => 'image/svg+xml',
            'proof_data' => base64_encode($this->sampleProofSvg()),
        ];

        // Event tahun lalu: semua peserta lunas dan punya hasil lomba (untuk halaman Riwayat hasil 2026)
        $this->seedEvent(
            year: 2026,
            date: '2026-03-15',
            open: '2025-11-01 00:00:00',
            close: '2026-02-28 23:59:59',
            prices: [185000, 325000],
            participants: 90,
            past: true,
        );

        // Event yang sedang dibuka: status campuran, belum ada hasil
        $this->seedEvent(
            year: 2027,
            date: '2027-03-14',
            open: '2026-11-01 00:00:00',
            close: '2027-02-28 23:59:59',
            prices: [200000, 350000],
            participants: 72,
            past: false,
        );
    }

    private function seedEvent(int $year, string $date, string $open, string $close, array $prices, int $participants, bool $past): void
    {
        $event = RaceEvent::create([
            'name' => "Semarang City Run $year",
            'slug' => "semarang-city-run-$year",
            'location' => 'Simpang Lima, Semarang',
            'event_date' => $date,
            'registration_open' => $open,
            'registration_close' => $close,
            'description' => 'Lari pagi menyusuri ikon kota Semarang: Simpang Lima, Tugu Muda, Lawang Sewu, hingga Kota Lama.',
        ]);

        $fun = Category::create([
            'event_id' => $event->id, 'name' => '10K', 'title' => 'Fun Run', 'distance_km' => 10,
            'price' => $prices[0], 'quota' => 400, 'bib_start' => 10001,
            'start_time' => '05:45:00', 'theme' => 'lime', 'route' => $this->route10k(), 'route_path' => $this->snap('10k', $this->route10k()),
        ]);
        $half = Category::create([
            'event_id' => $event->id, 'name' => '21K', 'title' => 'Half Marathon', 'distance_km' => 21.1,
            'price' => $prices[1], 'quota' => 250, 'bib_start' => 21001,
            'start_time' => '05:00:00', 'theme' => 'orange', 'route' => $this->route21k(), 'route_path' => $this->snap('21k', $this->route21k()),
        ]);

        $nextBib = [$fun->id => $fun->bib_start, $half->id => $half->bib_start];
        $sizes = ['S', 'M', 'M', 'L', 'L', 'XL', 'XS', 'XXL'];

        for ($i = 0; $i < $participants; $i++) {
            $category = $i % 3 === 0 ? $half : $fun;
            $fn = $this->first[mt_rand(0, count($this->first) - 1)];
            $ln = $this->last[mt_rand(0, count($this->last) - 1)];

            if ($past) {
                $status = 'paid';
                $createdAt = Carbon::parse($open)->addDays(mt_rand(0, 110))->addMinutes(mt_rand(0, 900));
            } else {
                $roll = mt_rand(1, 100);
                $status = match (true) {
                    $roll <= 62 => 'paid',
                    $roll <= 78 => 'waiting',
                    $roll <= 92 => 'pending',
                    $roll <= 96 => 'rejected',
                    default => 'cancelled',
                };
                $createdAt = now()->subDays(mt_rand(0, 20))->subMinutes(mt_rand(0, 900));
            }

            $reg = new Registration([
                'code' => Registration::generateCode(),
                'category_id' => $category->id,
                'full_name' => "$fn $ln",
                'email' => strtolower($fn.'.'.$ln.$year.$i).'@mail.test',
                'phone' => '08'.mt_rand(11, 99).mt_rand(10000000, 99999999),
                'gender' => in_array($fn, $this->female, true) ? 'P' : 'L',
                'birth_date' => now()->subYears(mt_rand(17, 50))->subDays(mt_rand(0, 360))->toDateString(),
                'jersey_size' => $sizes[mt_rand(0, count($sizes) - 1)],
                'emergency_name' => $this->first[mt_rand(0, count($this->first) - 1)].' (keluarga)',
                'emergency_phone' => '08'.mt_rand(11, 99).mt_rand(10000000, 99999999),
                'unique_code' => mt_rand(101, 999),
                'status' => $status,
            ]);
            $reg->created_at = $createdAt;
            $reg->updated_at = $createdAt;

            if ($status === 'paid') {
                $reg->bib_number = $nextBib[$category->id]++;
                $reg->paid_at = $createdAt->copy()->addHours(mt_rand(2, 30));
            }
            $reg->save();

            if (in_array($status, ['paid', 'waiting', 'rejected'], true)) {
                Payment::create([
                    'registration_id' => $reg->id,
                    'amount' => $category->price + $reg->unique_code,
                    'method' => mt_rand(1, 100) <= 70 ? 'qris' : 'transfer',
                    'bank_name' => ['GoPay', 'DANA', 'OVO', 'BCA', 'BRI', 'Mandiri'][mt_rand(0, 5)],
                    'account_name' => "$fn $ln",
                    'status' => ['paid' => 'approved', 'waiting' => 'pending', 'rejected' => 'rejected'][$status],
                    'verified_by' => $status === 'waiting' ? null : $this->admin->id,
                    'verified_at' => $status === 'waiting' ? null : $reg->paid_at ?? $createdAt->copy()->addHours(5),
                    'note' => $status === 'rejected' ? 'Nominal transfer tidak sesuai.' : null,
                ] + $this->proof);
            }

            // Hasil lomba hanya untuk event yang sudah lewat (sekitar 92% peserta finish)
            if ($past && mt_rand(1, 100) <= 92) {
                $seconds = $category->distance_km > 15 ? mt_rand(5700, 11200) : mt_rand(2650, 5400);
                Result::create(['registration_id' => $reg->id, 'finish_seconds' => $seconds]);
            }
        }
    }

        /** Ambil jalur mengikuti jalan dari routing OpenStreetMap (sekali saat seeding). */
    private function snap(string $key, array $points): ?array
    {
        if (array_key_exists($key, $this->pathCache)) {
            return $this->pathCache[$key];
        }

        $coords = collect($points)->map(fn ($p) => $p['lng'].','.$p['lat'])->join(';');

        try {
            $res = Http::timeout(30)->retry(3, 2000)
                ->get("https://routing.openstreetmap.de/routed-foot/route/v1/driving/$coords", [
                    'overview' => 'full',
                    'geometries' => 'geojson',
                ]);

            if ($res->ok() && $res->json('code') === 'Ok') {
                $this->command?->info("Rute $key: ".round($res->json('routes.0.distance') / 1000, 1).' km');

                return $this->pathCache[$key] = collect($res->json('routes.0.geometry.coordinates'))
                    ->map(fn ($c) => [round($c[1], 6), round($c[0], 6)])
                    ->all();
            }
        } catch (\Throwable $e) {
            // gagal: peta akan mencoba routing sendiri di browser
        }

        $this->command?->warn("Rute $key gagal diambil, coba seeding ulang nanti.");

        return $this->pathCache[$key] = null;
    }
    
    /**
     * Titik-titik rute (ilustrasi). Peta menyambungkan titik ini mengikuti jalan.
     * 10K: loop kota sekitar 10,0 km. 21K: loop kota + 3 putar balik, sekitar 21,1 km.
     * Titik dengan "name" tampil sebagai penanda di peta.
     */
    private function route10k(): array
    {
        return [
            ['lat' => -6.99050, 'lng' => 110.42250, 'name' => 'Start / Finish Simpang Lima'],
            ['lat' => -6.98760, 'lng' => 110.41500],
            ['lat' => -6.98420, 'lng' => 110.40920, 'name' => 'Tugu Muda & Lawang Sewu'],
            ['lat' => -6.98050, 'lng' => 110.41400, 'name' => 'Water station Balai Kota'],
            ['lat' => -6.96930, 'lng' => 110.42310],
            ['lat' => -6.96820, 'lng' => 110.42760, 'name' => 'Kota Lama (Gereja Blenduk)'],
            ['lat' => -6.96650, 'lng' => 110.42820],
            ['lat' => -6.99050, 'lng' => 110.42250],
        ];
    }

    private function route21k(): array
    {
        return [
            ['lat' => -6.99050, 'lng' => 110.42250, 'name' => 'Start / Finish Simpang Lima'],
            ['lat' => -6.99180, 'lng' => 110.42720, 'name' => 'Putar balik Jl. Ahmad Yani'],
            ['lat' => -6.99050, 'lng' => 110.42250],
            ['lat' => -7.00100, 'lng' => 110.41950, 'name' => 'Putar balik Jl. Pahlawan'],
            ['lat' => -6.99050, 'lng' => 110.42250],
            ['lat' => -6.98400, 'lng' => 110.40900, 'name' => 'Tugu Muda & Lawang Sewu'],
            ['lat' => -6.98600, 'lng' => 110.38600, 'name' => 'Putar balik Jl. Siliwangi'],
            ['lat' => -6.98400, 'lng' => 110.40900],
            ['lat' => -6.96900, 'lng' => 110.42300, 'name' => 'Water station Jl. Pemuda'],
            ['lat' => -6.96800, 'lng' => 110.42800, 'name' => 'Kota Lama (Gereja Blenduk)'],
            ['lat' => -6.96500, 'lng' => 110.42850, 'name' => 'Stasiun Tawang'],
            ['lat' => -6.98000, 'lng' => 110.42900, 'name' => 'Water station Jl. MT Haryono'],
            ['lat' => -6.99050, 'lng' => 110.42250],
        ];
    }

    private function sampleProofSvg(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="360" height="520" viewBox="0 0 360 520">
  <rect width="360" height="520" rx="24" fill="#f8fafc"/>
  <rect x="24" y="24" width="312" height="80" rx="16" fill="#0b1220"/>
  <text x="48" y="72" font-family="Arial" font-size="22" font-weight="700" fill="#d4ff3f">Pembayaran Berhasil</text>
  <text x="48" y="150" font-family="Arial" font-size="14" fill="#64748b">Nominal</text>
  <text x="48" y="180" font-family="Arial" font-size="28" font-weight="700" fill="#0b1220">Rp 200.482</text>
  <text x="48" y="230" font-family="Arial" font-size="14" fill="#64748b">Merchant</text>
  <text x="48" y="254" font-family="Arial" font-size="16" fill="#0b1220">QRIS - Semarang City Run</text>
  <text x="48" y="326" font-family="Arial" font-size="14" fill="#64748b">Metode</text>
  <text x="48" y="350" font-family="Arial" font-size="16" fill="#0b1220">GoPay</text>
  <text x="48" y="470" font-family="Arial" font-size="12" fill="#94a3b8">Contoh bukti pembayaran (data simulasi)</text>
</svg>
SVG;
    }
}
