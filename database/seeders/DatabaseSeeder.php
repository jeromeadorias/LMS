<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Create admin/librarian
        User::create([
            'name' => 'Admin Librarian',
            'email' => 'librarian@library.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'phone' => '1234567890'
        ]);

        // Create sample students
        User::create([
            'name' => 'John Student',
            'email' => 'student@library.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'STU001',
            'phone' => '0987654321'
        ]);

        // Create sample books
        Book::create([
            'title' => 'Introduction to Laravel',
            'author' => 'John Doe',
            'isbn' => '978-3-16-148410-0',
            'quantity' => 5,
            'available_quantity' => 5,
            'description' => 'A comprehensive guide to Laravel framework'
        ]);

        Book::create([
            'title' => 'PHP Programming',
            'author' => 'Jane Smith',
            'isbn' => '978-0-12-345678-9',
            'quantity' => 3,
            'available_quantity' => 3,
            'description' => 'Learn PHP from scratch'
        ]);
    }
}
