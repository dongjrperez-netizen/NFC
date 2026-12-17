<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email && $password) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => 'Admin', 'password' => $password],
            );
        }

        if (! Profile::query()->exists()) {
            Profile::create([
                'name' => 'Roger C. Perez Jr.',
                'title' => 'Full Stack Developer',
                'description' => 'Building modern web experiences with clean design and powerful functionality.',
                'phone' => '+639662415379',
                'email' => 'rogerjrperez286@gmail.com',
                'location' => 'Philippines',
                'portfolio_url' => 'https://perez-portfolio.free.nf/',
            ]);
        }

        if (! SocialLink::query()->exists()) {
            $links = [
                ['Facebook', 'facebook', 'https://www.facebook.com/dong.jr.candilasa'],
                ['Messenger', 'messenger', 'https://m.me/dong.jr.candilasa'],
                ['Instagram', 'instagram', 'https://www.instagram.com/regor.zerep/'],
                ['GitHub', 'github', 'https://github.com/dongjrperez-netizen'],
                ['LinkedIn', 'linkedin', 'https://www.linkedin.com/in/roger-perez-jr/'],
            ];

            foreach ($links as $i => [$name, $icon, $url]) {
                SocialLink::create(['name' => $name, 'icon' => $icon, 'url' => $url, 'sort_order' => $i + 1]);
            }
        }
    }
}
