<?php

namespace Database\Seeders;

use App\Models\Part;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'Автотехнікс Україна', 'city' => 'Київ', 'phone' => '+38 (044) 390-11-22'],
            ['name' => 'Inter Cars Ukraine', 'city' => 'Львів', 'phone' => '+38 (032) 242-33-44'],
            ['name' => 'BusMarket Group', 'city' => 'Луцьк', 'phone' => '+38 (033) 278-55-66'],
            ['name' => 'Еліт-Україна', 'city' => 'Київ', 'phone' => '+38 (044) 389-77-88'],
            ['name' => 'Автобазар Перова Опт', 'city' => 'Київ', 'phone' => '+38 (067) 555-12-34'],
        ];

        foreach ($suppliers as $data) {
            Supplier::firstOrCreate(['name' => $data['name']], $data);
        }

        $firstPart = Part::first();
        if ($firstPart) {
            $firstPart->suppliers()->sync(Supplier::take(2)->pluck('id'));
        }
    }
}
