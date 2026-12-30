<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Operator;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private const PASSWORD = 'password123';

    public function run(): void
    {
        $this->seedAdmin();
        $this->seedEquipment();
        $this->seedOperators();
        $this->call(RealData::class);
    }

    private function seedAdmin(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@samwandwijaya.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make(self::PASSWORD),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );
    }

    private function seedEquipment(): void
    {
        $names = [
            'KOBELCO SK130 A-21',
            'KOBELCO SK130L-8 - A31',
            'KOBELCO SK200 - A03',
            'KOBELCO SK200 - A05',
            'KOBELCO SK200 - A15',
            'KOBELCO SK200 - A19',
            'KOBELCO SK200 - A25',
            'KOBELCO SK200 - A29',
            'KOBELCO SK200 - A35',
            'KOBELCO SK200 - A39',
            'KOBELCO SK200 - A41',
            'KOBELCO SK200 - A45',
            'KOBELCO SK200 - A46',
            'KOBELCO SK200 A-07',
            'SANY SY215C A-27',
            'SANY55 A-11',
            'SANY55 A-13',
            'SANY55 A-23',
            'SANY75 A-09',
            'XCMG A-17',
            'SANY SY75 A-43',
            'SUMITOMO SH210f - A37',
            'VIBRO SV525D A-33',
            'VIBRO SV525TF A-01',
        ];

        foreach ($names as $index => $name) {
            $code = $this->equipmentCode($name, $index);
            Equipment::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'sort_order' => $index + 1, 'is_active' => true, 'notes' => null],
            );
        }
    }

    private function equipmentCode(string $name, int $index): string
    {
        if (preg_match('/\bA[- ]?\d+\b/i', $name, $matches)) {
            return strtoupper(str_replace(' ', '-', $matches[0]));
        }

        return 'EQ-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
    }

    private function seedOperators(): void
    {
        $names = [
            'ADE MUMU',
            'ALANG',
            'ARIP M',
            'DASUM',
            'DIMAS',
            'IRFAN',
            'IRFANDI',
            'IYUS',
            'JAJANG',
            'JASMAN',
            'KHODIRIN',
            'KODIRIN',
            'MANSYUR',
            'MARZUKI',
            'NANANG',
            'NASWAN',
            'RIKI',
            'RIVAL',
            'SARNA',
            'SISWOYO',
            'SUPARMAN',
            'SURADI',
            'SYAHRUL',
            'USEP',
            'YUNUS',
            'ZAENAL',
        ];

        foreach ($names as $name) {
            $email = Str::lower(Str::slug($name, '')).'@samwandwijaya.com';
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make(self::PASSWORD),
                    'role' => 'operator',
                    'email_verified_at' => now(),
                ],
            );

            Operator::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $name,
                    'nip' => null,
                    'contact' => null,
                    'is_active' => true,
                ],
            );
        }
    }
}
