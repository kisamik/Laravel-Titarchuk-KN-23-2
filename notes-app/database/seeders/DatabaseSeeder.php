<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::factory()->create([
            'name' => 'Олександра Тітарчук',
            'email' => 'titarchuk@example.com',
            'password' => 'password',
        ]);

        $owner->notes()->createMany([
            ['title' => 'Підготуватися до заліку', 'content' => "Повторити лекції 4-6:\n- автентифікація\n- політики\n- черги", 'priority' => 'high', 'deadline' => now()->addDays(3), 'is_pinned' => true],
            ['title' => 'Список покупок', 'content' => 'Молоко, хліб, яблука, кава.', 'priority' => 'low', 'deadline' => null, 'is_pinned' => false],
            ['title' => 'Ідеї для курсової', 'content' => 'Застосунок нотаток з нагадуваннями та тегами.', 'priority' => 'medium', 'deadline' => now()->addWeeks(2), 'is_pinned' => false],
            ['title' => 'Оплатити інтернет', 'content' => 'До кінця тижня, тариф 250 грн.', 'priority' => 'medium', 'deadline' => now()->subDay(), 'is_pinned' => false],
        ]);

        User::factory()
            ->hasNotes(3)
            ->create(['name' => 'Інший користувач', 'email' => 'other@example.com', 'password' => 'password']);
    }
}
