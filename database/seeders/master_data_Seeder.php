<?php

namespace Database\Seeders;

use App\Models\AllowUploadExtension;
use App\Models\GroupType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class master_data_Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AllowUploadExtension::updateOrCreate(
            ['id' => 1],
            ['extensions' => 'mp4,mov,webm,m4v,mp3']
        );

        AllowUploadExtension::updateOrCreate(
            ['id' => 2],
            ['extensions' => 'mp4,mov,webm,mkv,avi,m4v,mp3,aac,m4a,flac,wav']
        );

        GroupType::updateOrCreate(
            ['id' => 1],
            ['type_name' => 'クリエイター']
        );

        GroupType::updateOrCreate(
            ['id' => 2],
            ['type_name' => 'レビュアー']
        );
    }
}
