<?php

namespace App\Controllers;

use Core\View;

class PagesController
{
    public function home(): void
    {
        View::render('home/index', [
            'title' => 'Dr. Jane Doe, MD — General Medicine',
            'metaDescription' => 'Experienced General Medicine physician offering comprehensive primary care, preventive medicine, and chronic disease management.',
        ]);
    }

    public function about(): void
    {
        View::render('about/index', [
            'title' => 'About — Dr. Jane Doe, MD',
            'metaDescription' => 'Learn about Dr. Jane Doe, a General Medicine doctor with 10 years of clinical experience.',
        ]);
    }

    public function services(): void
    {
        View::render('services/index', [
            'title' => 'Services — General Medicine',
            'metaDescription' => 'Primary care, acute visits, chronic disease management, telemedicine, and preventive care.',
        ]);
    }
}