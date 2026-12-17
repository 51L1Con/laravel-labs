<?php

namespace Database\Seeders;

use App\Models\Part;
use Illuminate\Database\Seeder;

class PartSeeder extends Seeder
{
    public function run(): void
    {
        $parts = [
            ['name' => 'Фільтр масляний', 'sku' => 'OC-90', 'brand' => 'Mahle', 'price' => 280.00, 'quantity' => 15, 'description' => 'Масляний фільтр для бензинових двигунів 1.2–1.6 л.'],
            ['name' => 'Гальмівні колодки передні', 'sku' => 'BP-1420', 'brand' => 'Bosch', 'price' => 1150.00, 'quantity' => 8, 'description' => 'Комплект передніх дискових гальмівних колодок.'],
            ['name' => 'Свічка запалювання', 'sku' => 'BKR6E', 'brand' => 'NGK', 'price' => 195.50, 'quantity' => 40, 'description' => 'Стандартна нікелева свічка запалювання.'],
            ['name' => 'Ремінь ГРМ', 'sku' => '5419XS', 'brand' => 'Gates', 'price' => 890.00, 'quantity' => 6, 'description' => 'Посилений зубчастий ремінь газорозподільного механізму.'],
            ['name' => 'Помпа водяна', 'sku' => 'PA-654', 'brand' => 'Hepu', 'price' => 1650.00, 'quantity' => 4, 'description' => 'Насос системи охолодження з металевою крильчаткою.'],
            ['name' => 'Фільтр повітряний', 'sku' => 'LX-820', 'brand' => 'Knecht', 'price' => 340.00, 'quantity' => 12, 'description' => 'Елемент повітряного фільтра двигуна.'],
            ['name' => 'Амортизатор передній газомасляний', 'sku' => '334834', 'brand' => 'KYB', 'price' => 2450.00, 'quantity' => 5, 'description' => 'Передня стійка підвіски серії Excel-G.'],
            ['name' => 'Кульова опора', 'sku' => 'JBJ-721', 'brand' => 'TRW', 'price' => 620.00, 'quantity' => 10, 'description' => 'Нижня кульова опора переднього важеля.'],
            ['name' => 'Датчик положення дросельної заслінки', 'sku' => 'TPS-2112', 'brand' => 'Siemens VDO', 'price' => 540.00, 'quantity' => 7, 'description' => 'Безконтактний ДПДЗ для інжекторних двигунів.'],
            ['name' => 'Котушка запалювання', 'sku' => 'IC-4402', 'brand' => 'Delphi', 'price' => 1480.00, 'quantity' => 3, 'description' => 'Чотирививідний модуль запалювання.'],
            ['name' => 'Радіатор охолодження алюмінієвий', 'sku' => 'CR-991', 'brand' => 'Nissens', 'price' => 3100.00, 'quantity' => 2, 'description' => 'Основний радіатор системи охолодження.'],
            ['name' => 'Термостат 87°C', 'sku' => 'TH-112', 'brand' => 'Wahler', 'price' => 490.00, 'quantity' => 9, 'description' => 'Термостат із прокладкою в комплекті.'],
        ];

        foreach ($parts as $part) {
            Part::create($part);
        }
    }
}
