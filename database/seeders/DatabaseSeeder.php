<?php

namespace Database\Seeders;

use App\Models\CustomerProject;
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
        $this->seedCustomerProjects();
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
            'EXCAVATOR KOBELCO SK130 A-21',
            'EXCAVATOR KOBELCO SK130L-8 - A31',
            'EXCAVATOR KOBELCO SK200 - A03',
            'EXCAVATOR KOBELCO SK200 - A05',
            'EXCAVATOR KOBELCO SK200 - A15',
            'EXCAVATOR KOBELCO SK200 - A19',
            'EXCAVATOR KOBELCO SK200 - A25',
            'EXCAVATOR KOBELCO SK200 - A29',
            'EXCAVATOR KOBELCO SK200 - A35',
            'EXCAVATOR KOBELCO SK200 - A39',
            'EXCAVATOR KOBELCO SK200 - A41',
            'EXCAVATOR KOBELCO SK200 - A45',
            'EXCAVATOR KOBELCO SK200 - A46',
            'EXCAVATOR KOBELCO SK200 A-07',
            'EXCAVATOR SANY SY215C A-27',
            'EXCAVATOR SANY55 A-11',
            'EXCAVATOR SANY55 A-13',
            'EXCAVATOR SANY55 A-23',
            'EXCAVATOR SANY75 A-09',
            'EXCAVATOR XCMG A-17',
            'SANY SY75 A-43',
            'SUMITOMO SH210f - A37',
            'VIBRO SV525D A-33',
            'VIBRO SV525TF A-01',
        ];

        foreach ($names as $index => $name) {
            $code = $this->equipmentCode($name, $index);
            Equipment::updateOrCreate(
                ['code' => $code],
                ['name' => $name, 'is_active' => true, 'notes' => null],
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

    private function seedCustomerProjects(): void
    {
        $values = [
            'BAPAK CANDRA-ANGGADITA',
            'BBPK. SUHARDI-KIIC',
            'CV. KUBE USAHA MANDIRI- JL.BARU',
            'H. ATING-GEMPOL JL. MIRING',
            'PAK ABAY-TELUKJAMBE BARAT',
            'PAK AMAN-CIBITUNG',
            'PAK AMAN-SURYACIPTA',
            'PAK FEBY- ADIARSA',
            'PAK HAGY PERMANA-DAWUAN',
            'PAK HALDAN-GEMPOL BANYUSARI',
            'PAK IWAN SIMATUPANG-KOSAMBI CURUG',
            'PAK IWAN SIMATUPANG-WALAHAR',
            'PAK JHON-PURWADANA',
            'PAK MIFTAH-DELTAMAS',
            'PAK MIFTAH-TUPAREV',
            'PAK OKY CANDRA-KIIC',
            'PAK OKY CHANDRA-DELTAMAS',
            'PAK UTE-SURYACIPTA',
            'PAK YUSUF-BADAMI',
            'PT. ENGGAL FAMILY',
            'PT. ENGGAL FAMILY-DELTAMAS',
            'PT. ENGGAL FAMILY-SAN DIEOGO',
            'SAMWAN-KIICJKT13',
        ];

        foreach ($values as $value) {
            [$customer, $project] = $this->splitCustomerProject($value);
            CustomerProject::updateOrCreate(
                ['customer_name' => $customer, 'project_name' => $project],
                ['is_active' => true, 'notes' => null],
            );
        }
    }

    private function splitCustomerProject(string $value): array
    {
        $position = strrpos($value, '-');
        if ($position === false) {
            return [trim($value), '-'];
        }

        return [
            trim(substr($value, 0, $position)),
            trim(substr($value, $position + 1)),
        ];
    }
}
