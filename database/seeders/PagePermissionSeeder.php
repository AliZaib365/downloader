<?php

namespace Database\Seeders;

use App\Models\PagePermission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PagePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        PagePermission::factory()->create([
            'page_name' => 'Universal',
            'view_permission' => true,
        ]);
        PagePermission::factory()->create([
            'page_name' => 'tiktok',
            'view_permission' => true,
        ]);
        PagePermission::factory()->create([
            'page_name' => 'instagram',
            'view_permission' => true,
        ]);
        PagePermission::factory()->create([
            'page_name' => 'facebook',
            'view_permission' => true,
        ]);
        PagePermission::factory()->create([
            'page_name' => 'youtube',
            'view_permission' => true,
        ]);
        PagePermission::factory()->create([
            'page_name' => 'twitter',
            'view_permission' => true,
        ]);
    }
}
