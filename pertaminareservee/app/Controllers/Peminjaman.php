<?php
namespace App\Controllers;
use App\Models\PeminjamanMobilModel;
use App\Models\PeminjamanRuangModel;
use CodeIgniter\Controller;

class Peminjaman extends Controller
{  
    public function mobil()
    {
        $peminjamanMobilModel = new PeminjamanMobilModel();
        $data = [
            'nama'            => $this->request->getPost('nama'),
            'no_telepon'      => $this->request->getPost('no_telepon'),
            'email'           => $this->request->getPost('email'),
            'jumlah_kendaraan'=> $this->request->getPost('jumlah_kendaraan'),
            'tanggal_awal'    => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir'   => $this->request->getPost('tanggal_akhir'),
            'waktu_awal'      => $this->request->getPost('waktu_awal'),
            'waktu_akhir'     => $this->request->getPost('waktu_akhir'),
            'lokasi_jemput'   => $this->request->getPost('lokasi_jemput'),
            'tujuan'          => $this->request->getPost('tujuan'),
            'alasan'          => $this->request->getPost('alasan'),
        ];

         // Simpan data ke database
         $peminjamanMobilModel->insert($data);

         // Set flashdata untuk notifikasi sukses
         session()->setFlashdata('success', 'Peminjaman mobil berhasil diajukan.');
 
         // Redirect kembali ke halaman peminjaman atau dashboard
         return redirect()->back();
    }

    public function ruang()
    {
        $peminjamanRuangModel = new PeminjamanRuangModel();

        $fasilitasTambahan = implode(', ', $this->request->getPost('fasilitas_tambahan') ?? []);

        $data = [
            'nama'             => $this->request->getPost('nama'),
            'no_telepon'       => $this->request->getPost('no_telepon'),
            'email'            => $this->request->getPost('email'),
            'jumlah_kapasitas' => $this->request->getPost('jumlah_kapasitas'),
            'tanggal_awal'     => $this->request->getPost('tanggal_awal'),
            'tanggal_akhir'    => $this->request->getPost('tanggal_akhir'),
            'waktu_awal'       => $this->request->getPost('waktu_awal'),
            'waktu_akhir'      => $this->request->getPost('waktu_akhir'),
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'fasilitas_tambahan'=> $fasilitasTambahan,
        ];

                // Simpan data ke database
                $peminjamanRuangModel->insert($data);

                // Set flashdata untuk notifikasi sukses
                session()->setFlashdata('success', 'Peminjaman ruang rapat berhasil diajukan.');
        
                // Redirect kembali ke halaman peminjaman atau dashboard
                return redirect()->back();
    }
}