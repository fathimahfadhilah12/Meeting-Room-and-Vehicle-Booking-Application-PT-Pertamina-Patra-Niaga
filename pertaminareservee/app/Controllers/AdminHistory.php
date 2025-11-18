<?php
namespace App\Controllers;

use App\Models\PeminjamanMobilModel;
use App\Models\PeminjamanRuangModel;

class AdminHistory extends BaseController
{
    public function history_admin($kategori = 'semua')
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        // Mengambil kategori dari URL atau parameter GET
        $kategori = $this->request->getGet('kategori') ?? $kategori;

        // Ambil data berdasarkan kategori yang dipilih (disetujui atau ditolak)
        $dataMobil = $kategori === 'kendaraan' || $kategori === 'semua'
            ? array_map(function($item) {
                $item['kategori'] = 'mobil';
                return $item;
            }, $this->getFilteredData(new PeminjamanMobilModel(), ['approved', 'rejected']))
            : [];

        $dataRuang = $kategori === 'ruangan' || $kategori === 'semua'
            ? array_map(function($item) {
                $item['kategori'] = 'ruangan';
                return $item;
            }, $this->getFilteredData(new PeminjamanRuangModel(), ['approved', 'rejected']))
            : [];

        $data = [
            'dataMobil' => $dataMobil,
            'dataRuang' => $dataRuang,
            'kategori' => $kategori
        ];

        return view('history_admin', $data);
    }

    private function getFilteredData($model, $statuses)
    {
        // Ambil data yang statusnya 'approved' atau 'rejected'
        return $model->whereIn('status', $statuses)->findAll();
    }
}
