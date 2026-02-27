<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
public static function allDummy()
    {
        return [
            [
                'id' => 1,
                'title' => 'Company Profile Website',
                'slug' => 'company-profile-website',
                'short_description' => 'Website profesional untuk meningkatkan citra dan kredibilitas perusahaan.',
                'description' => 'Project ini bertujuan untuk membangun website company profile yang modern, responsif, dan mudah dikelola. Website menampilkan informasi perusahaan, layanan, portofolio, dan kontak.',
                'thumbnail' => 'assets/portofolio/web2.jpg',
                'images' => [
                    'assets/portofolio/web.jpg',
                    'assets/portofolio/web3.jpg',
                    'assets/portofolio/web4.jpg',
                ],
                'tech_stack' => [
                    'HTML',
                    'Tailwind CSS',
                    'JavaScript',
                ],
                'features' => [
                    'Responsive Design',
                    'SEO Friendly',
                    'Fast Loading',
                    'Contact Form',
                ],
                'client' => 'PT Contoh Sejahtera',
                'year' => 2024,
                'category' => 'Company Website',
                'url' => null,
            ],


            [
                'id' => 2,
                'title' => 'Landing Page Produk',
                'slug' => 'landing-page-produk',
                'short_description' => 'Landing page fokus konversi untuk campaign marketing.',
                'description' => 'Landing page ini dirancang untuk meningkatkan conversion rate dengan struktur copywriting yang jelas, CTA yang kuat, dan desain yang menarik.',
                'thumbnail' => 'assets/portofolio/web2.jpg',
                'images' => [
                    'assets/portofolio/web5.jpg',
                    'assets/portofolio/web6.jpg',
                ],
                'tech_stack' => [
                    'HTML',
                    'Tailwind CSS',
                ],
                'features' => [
                    'High Conversion CTA',
                    'Responsive Layout',
                    'Optimized Performance',
                ],
                'client' => 'Startup Digital',
                'year' => 2024,
                'category' => 'Landing Page',
                'url' => null,
            ],


            [
                'id' => 3,
                'title' => 'Web Application',
                'slug' => 'web-application',
                'short_description' => 'Aplikasi berbasis web untuk sistem internal perusahaan.',
                'description' => 'Aplikasi web ini digunakan untuk pengelolaan data internal seperti user management, laporan, dan integrasi API.',
                'thumbnail' => 'assets/portofolio/web2.jpg',
                'images' => [
                    'assets/portofolio/web7.jpg',
                    'assets/portofolio/web8.jpg',
                ],
                'tech_stack' => [
                    'JavaScript',
                    'REST API',
                    'Backend System',
                ],
                'features' => [
                    'Authentication',
                    'Role Management',
                    'API Integration',
                ],
                'client' => 'Internal Company',
                'year' => 2023,
                'category' => 'Web App',
                'url' => null,
            ],

        ];
    }

    public static function findBySlug($slug) {
        return collect(self::allDummy())->firstWhere('slug', $slug);
    }
}