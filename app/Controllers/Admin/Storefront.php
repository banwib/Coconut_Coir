<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Storefront extends BaseController
{
    protected $helpers = ['form'];

    public function index()
    {
        // For a school project, we can store these in session or a simple config file.
        // Let's use a simple file-based 'settings' for persistence.
        $settingsFile = WRITEPATH . 'storefront_settings.json';
        $settings = file_exists($settingsFile) ? json_decode(file_get_contents($settingsFile), true) : [
            'hero_title' => 'Sustainable Coconut Coir Solutions',
            'hero_subtitle' => 'Premium eco-friendly products for gardening, construction, and home living.'
        ];

        return view('admin/storefront/index', [
            'title' => 'Modify Storefront',
            'settings' => $settings
        ]);
    }

    public function update()
    {
        $settingsFile = WRITEPATH . 'storefront_settings.json';
        $data = [
            'hero_title'   => $this->request->getPost('hero_title'),
            'hero_subtitle'   => $this->request->getPost('hero_subtitle'),
        ];

        file_put_contents($settingsFile, json_encode($data));

        return redirect()->to('/admin/storefront')->with('status', 'success')->with('message', 'Storefront updated successfully.');
    }
}
