<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CclpiItem;


class CclpiItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Brother Printer DCP-T710W',
                'serial_prod_no' => 'GHJASGDJA786123',
                'description' => 'Brother Printer for IT',
                'released_to' => 'Admin',
                'assign_personnel' => 'User1',
                'area' => 'Mindanao',
                'quantity' => '1',
                'released_by' => 'User2',
                'date' => '2025-10-8 00:00:00',
                'comments' => 'Description 1',
            ],
        ];

        foreach ($items as $item) {
            CclpiItem::create($item);
        }
    }
}
