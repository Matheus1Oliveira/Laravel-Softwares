<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Produtos (SOFTWARES)
        Product::create([
            'nome' => 'Adobe Photoshop 2024',
            'SO' => 'Windows, macOS',
            'fabricante' => 'Adobe Inc.',
            'price' => 599.90,
            'image' => 'photoshop_2024.png',
        ]);

        Product::create([
            'nome' => 'Microsoft Office 365',
            'SO' => 'Windows, macOS, Web',
            'fabricante' => 'Microsoft',
            'price' => 349.90,
            'image' => 'office_365.png',
        ]);

        Product::create([
            'nome' => 'Final Cut Pro',
            'SO' => 'macOS',
            'fabricante' => 'Apple',
            'price' => 1299.90,
            'image' => 'final_cut_pro.png',
        ]);

        Product::create([
            'nome' => 'AutoCAD 2024',
            'SO' => 'Windows, macOS',
            'fabricante' => 'Autodesk',
            'price' => 1899.90,
            'image' => 'autocad_2024.png',
        ]);

        Product::create([
            'nome' => 'Visual Studio Code',
            'SO' => 'Windows, macOS, Linux',
            'fabricante' => 'Microsoft',
            'price' => 0.00, // Software gratuito
            'image' => 'vscode.png',
        ]);

        Product::create([
            'nome' => 'Adobe Premiere Pro',
            'SO' => 'Windows, macOS',
            'fabricante' => 'Adobe Inc.',
            'price' => 699.90,
            'image' => 'premiere_pro.png',
        ]);

        Product::create([
            'nome' => 'IntelliJ IDEA Ultimate',
            'SO' => 'Windows, macOS, Linux',
            'fabricante' => 'JetBrains',
            'price' => 499.90,
            'image' => 'intellij_idea.png',
        ]);

        Product::create([
            'nome' => 'Logic Pro X',
            'SO' => 'macOS',
            'fabricante' => 'Apple',
            'price' => 999.90,
            'image' => 'logic_pro.png',
        ]);

        Product::create([
            'nome' => 'MATLAB R2023b',
            'SO' => 'Windows, macOS, Linux',
            'fabricante' => 'MathWorks',
            'price' => 2499.90,
            'image' => 'matlab.png',
        ]);

        Product::create([
            'nome' => 'Figma Professional',
            'SO' => 'Web, Windows, macOS',
            'fabricante' => 'Figma Inc.',
            'price' => 299.90,
            'image' => 'figma_pro.png',
        ]);

        Product::create([
            'nome' => 'Blender 3D',
            'SO' => 'Windows, macOS, Linux',
            'fabricante' => 'Blender Foundation',
            'price' => 0.00, // Software gratuito e open-source
            'image' => 'blender.png',
        ]);

        // Usuários
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Usuario',
            'email' => 'user@email.com',
            'password' => bcrypt('password'),
        ]);

        // Categorias
        Category::factory(5)->create();
    }
}