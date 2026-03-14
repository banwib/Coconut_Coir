<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function about()
    {
        $data = [
            'title' => 'About Us',
            'aboutText' => 'This is a demo e-commerce website built using CodeIgniter 4.',
        ];

        return view('pages/about', $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'Contact Us',
            'email' => 'support@coircraft.com',
            'phone' => '09cloud9',
        ];

        return view('pages/contact', $data);
    }
}
