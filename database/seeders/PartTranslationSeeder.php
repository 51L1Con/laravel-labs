<?php

namespace Database\Seeders;

use App\Models\Part;
use App\Models\PartTranslation;
use Illuminate\Database\Seeder;

class PartTranslationSeeder extends Seeder
{
    public function run(): void
    {
        $translationsData = [
            'OC-90' => [
                'uk' => ['name' => 'Фільтр масляний', 'description' => 'Масляний фільтр для бензинових двигунів 1.2–1.6 л.'],
                'en' => ['name' => 'Oil Filter', 'description' => 'Engine oil filter for 1.2–1.6L petrol engines.'],
            ],
            'BP-1420' => [
                'uk' => ['name' => 'Гальмівні колодки передні', 'description' => 'Комплект передніх дискових гальмівних колодок.'],
                'en' => ['name' => 'Front Brake Pads', 'description' => 'Set of front disc brake pads.'],
            ],
            'BKR6E' => [
                'uk' => ['name' => 'Свічка запалювання', 'description' => 'Стандартна нікелева свічка запалювання.'],
                'en' => ['name' => 'Spark Plug', 'description' => 'Standard nickel alloy spark plug.'],
            ],
            '5419XS' => [
                'uk' => ['name' => 'Ремінь ГРМ', 'description' => 'Посилений зубчастий ремінь газорозподільного механізму.'],
                'en' => ['name' => 'Timing Belt', 'description' => 'Reinforced toothed camshaft timing belt.'],
            ],
            'PA-654' => [
                'uk' => ['name' => 'Помпа водяна', 'description' => 'Насос системи охолодження з металевою крильчаткою.'],
                'en' => ['name' => 'Water Pump', 'description' => 'Engine cooling system pump with metal impeller.'],
            ],
            'LX-820' => [
                'uk' => ['name' => 'Фільтр повітряний', 'description' => 'Елемент повітряного фільтра двигуна.'],
                'en' => ['name' => 'Air Filter', 'description' => 'Engine intake air filter element.'],
            ],
            '334834' => [
                'uk' => ['name' => 'Амортизатор передній газомасляний', 'description' => 'Передня стійка підвіски серії Excel-G.'],
                'en' => ['name' => 'Front Gas-Oil Shock Absorber', 'description' => 'Excel-G series front suspension strut.'],
            ],
            'JBJ-721' => [
                'uk' => ['name' => 'Кульова опора', 'description' => 'Нижня кульова опора переднього важеля.'],
                'en' => ['name' => 'Lower Ball Joint', 'description' => 'Front control arm lower suspension ball joint.'],
            ],
        ];

        foreach ($translationsData as $sku => $locales) {
            $part = Part::where('sku', $sku)->first();
            if (!$part) {
                continue;
            }

            foreach ($locales as $locale => $fields) {
                PartTranslation::updateOrCreate(
                    ['part_id' => $part->id, 'locale' => $locale],
                    ['name' => $fields['name'], 'description' => $fields['description']]
                );
            }
        }
    }
}
