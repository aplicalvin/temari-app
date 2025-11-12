<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel; // Kita pakai SettingModel

class AboutController extends BaseController
{
    /**
     * Menampilkan halaman editor 'About Us'
     */
    public function index()
    {
        $model = new SettingModel();
        
        // Ambil konten 'about_us' dari database
        $setting = $model->where('key', 'about_us_content')->first();
        
        $data = [
            'content' => $setting ? $setting->value : '', // Kirim konten ke view
            'errors'  => session()->get('errors')
        ];

        return view('admin/about/index', $data);
    }

    /**
     * Menyimpan konten 'About Us'
     */
    public function save()
    {
        $model = new SettingModel();
        
        // Ambil data HTML dari form
        $content = $this->request->getPost('about_content');

        // Simpan ke database menggunakan replace()
        // Ini akan meng-update jika 'key' sudah ada, atau membuat baru jika belum
        $model->replace([
            'key'   => 'about_us_content',
            'value' => $content
        ]);

        return redirect()->back()->with('message', 'Halaman "About Us" berhasil diperbarui.');
    }
}