<?php

namespace App\Controllers;

use App\Models\SettingModel;

class PublicAboutController extends BaseController
{
    public function index()
    {
        $model = new SettingModel();

        // Ambil SEMUA settings (untuk footer/layout)
        $allSettings = $model->findAll();
        $data['settings'] = [];
        foreach ($allSettings as $setting) {
            $data['settings'][$setting->key] = $setting->value;
        }

        // Ambil konten 'about_us'
        $data['content'] = $data['settings']['about_us_content'] ?? '<p>Konten "About Us" belum diisi.</p>';

        return view('public/about', $data);
    }
}