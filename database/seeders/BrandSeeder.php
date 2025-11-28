<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            // Elektronik
            ['name' => 'Asus', 'item_type' => 'Elektronik,Laptop'],
            ['name' => 'Acer', 'item_type' => 'Elektronik,Laptop'],
            ['name' => 'HP', 'item_type' => 'Elektronik,Laptop'],
            ['name' => 'Dell', 'item_type' => 'Elektronik,Laptop'],
            ['name' => 'Lenovo', 'item_type' => 'Elektronik,Laptop'],
            ['name' => 'Apple', 'item_type' => 'Elektronik,Laptop'],
            ['name' => 'Epson', 'item_type' => 'Elektronik,Proyektor'],
            ['name' => 'Canon', 'item_type' => 'Elektronik,Proyektor'],
            ['name' => 'BenQ', 'item_type' => 'Elektronik,Proyektor'],
            
            // Multimedia
            ['name' => 'Canon', 'item_type' => 'Multimedia,Kamera'],
            ['name' => 'Nikon', 'item_type' => 'Multimedia,Kamera'],
            ['name' => 'Sony', 'item_type' => 'Multimedia,Kamera'],
            ['name' => 'Fujifilm', 'item_type' => 'Multimedia,Kamera'],
            ['name' => 'Sennheiser', 'item_type' => 'Multimedia,Microphone'],
            ['name' => 'Shure', 'item_type' => 'Multimedia,Microphone'],
            ['name' => 'Audio-Technica', 'item_type' => 'Multimedia,Microphone'],
            
            // Olahraga
            ['name' => 'Nike', 'item_type' => 'Olahraga'],
            ['name' => 'Adidas', 'item_type' => 'Olahraga'],
            ['name' => 'Puma', 'item_type' => 'Olahraga'],
            ['name' => 'Yonex', 'item_type' => 'Olahraga'],
            ['name' => 'Mikasa', 'item_type' => 'Olahraga'],
            ['name' => 'Molten', 'item_type' => 'Olahraga'],
            ['name' => 'Wilson', 'item_type' => 'Olahraga'],
            
            // Laboratorium
            ['name' => 'Olympus', 'item_type' => 'Laboratorium,Mikroskop'],
            ['name' => 'Leica', 'item_type' => 'Laboratorium,Mikroskop'],
            ['name' => 'Zeiss', 'item_type' => 'Laboratorium,Mikroskop'],
            
            // Alat Tulis
            ['name' => 'Staedtler', 'item_type' => 'Alat Tulis'],
            ['name' => 'Faber-Castell', 'item_type' => 'Alat Tulis'],
            ['name' => 'Papermate', 'item_type' => 'Alat Tulis'],
            ['name' => 'Pilot', 'item_type' => 'Alat Tulis'],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
