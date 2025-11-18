<?php
namespace App\Controllers;

use App\Models\PeminjamanMobilModel;
use App\Models\PeminjamanRuangModel;

class AdminReservation extends BaseController
{
    private function sendEmail($to, $subject, $message)
    {
        $email = \Config\Services::email();
        $email->setFrom('sunduzuus@gmail.com', 'Reservation System');
        $email->setTo($to);
        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            return true;
        } else {
            // Log jika ada error
            log_message('error', $email->printDebugger(['headers']));
            return false;
        }
    }
    public function reservation_admin($kategori = 'semua')
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }
    
        $kategori = $this->request->getGet('kategori') ?? $kategori;
    
        // Ambil data berdasarkan kategori yang dipilih dan status 'pending'
        $dataMobil = $kategori === 'kendaraan' || $kategori === 'semua'
            ? array_map(function($item) {
                $item['kategori'] = 'mobil';
                return $item;
            }, $this->getFilteredData(new PeminjamanMobilModel(), 'kendaraan', 'pending'))
            : [];
    
        $dataRuang = $kategori === 'ruangan' || $kategori === 'semua'
            ? array_map(function($item) {
                $item['kategori'] = 'ruangan';
                return $item;
            }, $this->getFilteredData(new PeminjamanRuangModel(), 'ruangan', 'pending'))
            : [];
    
        $data = [
            'dataMobil' => $dataMobil,
            'dataRuang' => $dataRuang,
            'kategori' => $kategori
        ];
    
        return view('reservation_admin', $data);
    }
    
    private function getFilteredData($model, $kategori, $status)
    {
        // Ambil data sesuai dengan model, kategori, dan status yang benar
        if ($kategori === 'kendaraan' && $model instanceof PeminjamanMobilModel) {
            return $model->where('status', $status)->findAll();
        } elseif ($kategori === 'ruangan' && $model instanceof PeminjamanRuangModel) {
            return $model->where('status', $status)->findAll();
        } elseif ($kategori === 'semua') {
            return $model->where('status', $status)->findAll();
        }
    
        // Jika tidak sesuai, kembalikan array kosong
        return [];
    }
        
    public function getReservationData($id, $kategori)
    {
        if ($kategori === 'mobil') {
            $model = new PeminjamanMobilModel();
        } elseif ($kategori === 'ruangan') {
            $model = new PeminjamanRuangModel();
        } else {
            return $this->response->setJSON(['error' => 'Kategori tidak valid']);
        }
    
        $reservation = $model->find($id);
    
        if ($reservation) {
            return $this->response->setJSON($reservation);
        } else {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }
    }

    public function approveReservation()
    {
        $id = $this->request->getPost('id');
        $kategori = $this->request->getPost('kategori');
        $email = $this->request->getPost('email');

        $model = new PeminjamanMobilModel(); // atau PeminjamanRuangModel tergantung kategori
        $data = ['status' => 'approved'];

        if ($model->update($id, $data)) {
            // Kirim email notifikasi
            $subject = 'Reservasi Disetujui';
            $message = 'Reservasi Anda telah disetujui. Terima kasih!';
            $this->sendEmail($email, $subject, $message);

            return redirect()->back()->with('success', 'Peminjaman disetujui dan email dikirim.');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui peminjaman.');
        }
    }
        
    public function rejectReservation()
    {
        $id = $this->request->getPost('id');
        $kategori = $this->request->getPost('kategori');
        $email = $this->request->getPost('email');
        $reason = $this->request->getPost('reject_reason');

        $model = new PeminjamanMobilModel();
        $data = ['status' => 'rejected', 'reject_reason' => $reason];

        if ($model->update($id, $data)) {
            // Kirim email penolakan
            $subject = 'Reservasi Ditolak';
            $message = "Reservasi Anda ditolak dengan alasan: $reason";
            $this->sendEmail($email, $subject, $message);

            return redirect()->back()->with('success', 'Peminjaman ditolak dan email dikirim.');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui peminjaman.');
        }
    }    
}
