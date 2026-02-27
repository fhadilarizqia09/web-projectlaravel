<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portofolio;

class PageController extends Controller
{
    function index() {
        $hero = [
            'title' => "Selamat datang di website kami",
            'subtitle' => "Halaman ini adalah halaman utama Website Perusahaan"
        ];

        $about = [
            'intro' => "Kami adalah tim kreatif yang fokus menghadirkan solusi digital modern dan berkualitas. 
            Website ini dibuat untuk membantu bisnis dan personal brand berkembang melalui teknologi yang efektif, 
            desain yang menarik, serta pengalaman pengguna yang optimal.
            
            Dengan pendekatan profesional dan inovatif, kami selalu berusaha memberikan hasil terbaik 
            yang sesuai dengan kebutuhan klien di era digital saat ini",

            'visi' => ["Menjadi mitra digital terpercaya yang membantu bisnis berkembang melalui solusi teknologi inovatif.",
            "Menciptakan produk digital yang modern, responsif, dan memberikan dampak nyata bagi pengguna." ],

             'value' => [
               "Integritas dalam setiap pekerjaan",
                "Profesionalisme dan tanggung jawab",
                "Komitmen terhadap kualitas terbaik",
                "Inovasi dan kreativitas berkelanjutan",
                "Kolaborasi dan komunikasi yang efektif"
            ]
        ];

        $services = Service::allDummy();
        $portofolio = Portofolio::allDummy();

        return view('index', compact('hero', 'about', 'services', 'portofolio'));
    
    }
    
    function project_show($slug) {
        $project = collect(Portofolio::allDummy())->firstWhere('slug', $slug);

        abort_if(!$project, 404);

        return view('project_show', compact('project'));
    }

    function login() {
        return view('login');
    }
    
    function data() {
        return view('data');
    }
}