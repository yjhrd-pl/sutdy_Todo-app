<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
            'user_id' => 1,  // 必要に応じて適切なユーザーIDに変更
            'title' => 'サンプル投稿',
            'body' => 'これはサンプルの投稿内容です。',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

