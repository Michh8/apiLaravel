<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Tostadas de atun sellado',
                'description' => 'Atun fresco sellado, aguacate, cebolla encurtida y aioli de chipotle.',
                'category' => 'Entradas',
                'price' => 11.50,
                'is_available' => true,
                'preparation_time_minutes' => 12,
            ],
            [
                'name' => 'Risotto de hongos y trufa',
                'description' => 'Arroz arborio cremoso con hongos salteados, parmesano y aceite de trufa.',
                'category' => 'Platos Fuertes',
                'price' => 18.75,
                'is_available' => true,
                'preparation_time_minutes' => 28,
            ],
            [
                'name' => 'Pollo thai con coco',
                'description' => 'Pechuga marinada con curry suave, leche de coco, vegetales y arroz jazmin.',
                'category' => 'Platos Fuertes',
                'price' => 16.90,
                'is_available' => true,
                'preparation_time_minutes' => 24,
            ],
            [
                'name' => 'Cheesecake de maracuya',
                'description' => 'Postre frio con base crocante y reduccion natural de maracuya.',
                'category' => 'Postres',
                'price' => 7.25,
                'is_available' => true,
                'preparation_time_minutes' => 8,
            ],
            [
                'name' => 'Limonada de hierbabuena',
                'description' => 'Limonada natural con hierbabuena fresca y toque de jengibre.',
                'category' => 'Bebidas',
                'price' => 4.50,
                'is_available' => true,
                'preparation_time_minutes' => 5,
            ],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
