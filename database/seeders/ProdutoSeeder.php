<?php

namespace Database\Seeders;

use App\Livewire\Produto\ProdutoIndex;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProdutoIndex::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('123456')
        ]);

        ProdutoIndex::create([
            'name' => 'Test User 1',
            'email' => 'test1@example.com',
            'password' => Hash::make('123456')
        ]);

        ProdutoIndex::create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
            'password' => Hash::make('123456')
        ]);
    }
}
