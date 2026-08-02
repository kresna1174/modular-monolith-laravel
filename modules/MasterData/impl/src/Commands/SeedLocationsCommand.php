<?php

namespace Modules\MasterData\Impl\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeedLocationsCommand extends Command
{
    protected $signature = 'master-data:seed-locations';
    protected $description = 'Seed global countries list and Indonesian provinces and cities master data';

    public function handle()
    {
        $this->info('Starting Master Data Location Seeding...');

        // 1. Seed Countries (Comprehensive list of major countries)
        $countries = [
            ['name' => 'Indonesia', 'code' => 'ID'],
            ['name' => 'Singapore', 'code' => 'SG'],
            ['name' => 'Malaysia', 'code' => 'MY'],
            ['name' => 'United States', 'code' => 'US'],
            ['name' => 'United Kingdom', 'code' => 'GB'],
            ['name' => 'Japan', 'code' => 'JP'],
            ['name' => 'Australia', 'code' => 'AU'],
            ['name' => 'China', 'code' => 'CN'],
            ['name' => 'Germany', 'code' => 'DE'],
            ['name' => 'France', 'code' => 'FR'],
            ['name' => 'India', 'code' => 'IN'],
            ['name' => 'South Korea', 'code' => 'KR'],
            ['name' => 'Netherlands', 'code' => 'NL'],
            ['name' => 'Saudi Arabia', 'code' => 'SA'],
            ['name' => 'Thailand', 'code' => 'TH'],
            ['name' => 'Vietnam', 'code' => 'VN'],
            ['name' => 'Philippines', 'code' => 'PH'],
            ['name' => 'Canada', 'code' => 'CA'],
            ['name' => 'Brazil', 'code' => 'BR'],
            ['name' => 'United Arab Emirates', 'code' => 'AE'],
        ];

        DB::transaction(function () use ($countries) {
            $this->info('Seeding Countries...');
            foreach ($countries as $c) {
                DB::table('countries')->updateOrInsert(
                    ['code' => $c['code']],
                    [
                        'uuid' => (string) Str::uuid(),
                        'name' => $c['name'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            // Get Indonesia ID
            $indonesia = DB::table('countries')->where('code', 'ID')->first();
            if (!$indonesia) {
                return;
            }

            // 2. Seed Indonesian Provinces
            $this->info('Seeding Indonesian Provinces...');
            $provinces = [
                'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Banten', 'DI Yogyakarta',
                'Bali', 'Sumatera Utara', 'Sumatera Barat', 'Sumatera Selatan', 'Riau', 'Kepulauan Riau',
                'Jambi', 'Bengkulu', 'Lampung', 'Bangka Belitung', 'Aceh', 'Kalimantan Barat',
                'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
                'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara',
                'Gorontalo', 'Sulawesi Barat', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
                'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat'
            ];

            foreach ($provinces as $provName) {
                DB::table('provinces')->updateOrInsert(
                    ['name' => $provName, 'country_id' => $indonesia->id],
                    [
                        'uuid' => (string) Str::uuid(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            // 3. Seed Major Cities in key Provinces
            $this->info('Seeding major Indonesian Cities...');
            $citiesByProvince = [
                'DKI Jakarta' => ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Utara', 'Jakarta Timur'],
                'Jawa Barat' => ['Bandung', 'Bekasi', 'Depok', 'Bogor', 'Cirebon', 'Sukabumi', 'Tasikmalaya'],
                'Jawa Tengah' => ['Semarang', 'Surakarta (Solo)', 'Magelang', 'Pekalongan', 'Tegal', 'Cilacap'],
                'Jawa Timur' => ['Surabaya', 'Malang', 'Kediri', 'Madiun', 'Probolinggo', 'Pasuruan', 'Batu'],
                'Banten' => ['Tangerang', 'Tangerang Selatan', 'Serang', 'Cilegon'],
                'DI Yogyakarta' => ['Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul'],
                'Bali' => ['Denpasar', 'Badung', 'Gianyar', 'Buleleng', 'Tabanan'],
                'Sumatera Utara' => ['Medan', 'Binjai', 'Pematangsiantar', 'Tanjungbalai'],
                'Sulawesi Selatan' => ['Makassar', 'Parepare', 'Palopo'],
                'Kalimantan Timur' => ['Samarinda', 'Balikpapan', 'Bontang'],
            ];

            foreach ($citiesByProvince as $provName => $cities) {
                $province = DB::table('provinces')->where('name', $provName)->first();
                if ($province) {
                    foreach ($cities as $cityName) {
                        DB::table('cities')->updateOrInsert(
                            ['name' => $cityName, 'province_id' => $province->id],
                            [
                                'uuid' => (string) Str::uuid(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]
                        );
                    }
                }
            }
        });

        $this->info('Master Data Location Seeding Completed Successfully!');
        return Command::SUCCESS;
    }
}

?>
