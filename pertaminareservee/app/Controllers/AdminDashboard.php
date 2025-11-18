<?php
namespace App\Controllers;

use App\Models\PeminjamanMobilModel;
use App\Models\PeminjamanRuangModel;
use App\Models\PegawaiModel;

class AdminDashboard extends BaseController
{
    protected $pegawaiModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index($periode = 'month')
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $peminjamanMobilModel = new PeminjamanMobilModel();
        $peminjamanRuangModel = new PeminjamanRuangModel();

        $dataMobil = $this->getFilteredData($peminjamanMobilModel, $periode);
        $dataRuang = $this->getFilteredData($peminjamanRuangModel, $periode);

        $data = [
            'dataMobil' => $dataMobil,
            'dataRuang' => $dataRuang,
            'periode' => $periode
        ];

        if ($this->request->isAJAX()) {
            return view('partials/_data_peminjaman', $data);
        }

        return view('dashboard_admin', $data);
    }

private function getFilteredData($model, $periode)
{
    switch ($periode) {
        case 'day':
            // Menampilkan peminjaman untuk hari ini saja
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d', strtotime('today'));
            break;
        case 'week':
            // Menampilkan peminjaman untuk minggu ini (Senin hingga Minggu)
            $startDate = date('Y-m-d', strtotime('monday this week'));
            $endDate = date('Y-m-d', strtotime('sunday this week'));
            break;
        case 'month':
            // Menampilkan peminjaman untuk bulan ini
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-t');
            break;
        default:
            // Jika periode tidak dikenali, gunakan default hari ini
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
            break;
    }

    return $model->where('tanggal_awal >=', $startDate)
                 ->where('tanggal_awal <=', $endDate)
                 ->where('status','approved')
                 ->findAll();
}
    
    public function employee_admin()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }
        $employees = $this->pegawaiModel->findAll();
        $data = [
            'employees' => $employees
        ];
        return view('employee_admin', $data);
    }

    public function create()
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'noPekerja' => $this->request->getPost('noPekerja'),
            'departemen' => $this->request->getPost('departemen'),
            'noTelepon' => $this->request->getPost('noTelepon'),
            'email' => $this->request->getPost('email'),
        ];
    
        if (!$this->pegawaiModel->insert($data)) {
            // Cek error jika gagal menambahkan
            log_message('error', implode(', ', $this->pegawaiModel->errors()));
            return redirect()->to('/employee_admin')->with('error', 'Gagal menambahkan data.');
        }
        return redirect()->to('/employee_admin')->with('success', 'Data berhasil ditambahkan.');
    }
    
    public function update($id)
    {
        $data = [
            'nama' => $this->request->getPost('nama'),
            'noPekerja' => $this->request->getPost('noPekerja'),
            'departemen' => $this->request->getPost('departemen'),
            'noTelepon' => $this->request->getPost('noTelepon'),
            'email' => $this->request->getPost('email'),
        ];
    
        if (!$this->pegawaiModel->update($id, $data)) {
            // Cetak error untuk debugging
            dd($this->pegawaiModel->errors()); // gunakan die dump untuk melihat detail error
            return redirect()->to('/employee_admin')->with('error', 'Gagal memperbarui data.');
        }
        return redirect()->to('/employee_admin')->with('success', 'Data berhasil diperbarui.');
    }    

    public function delete($id)
    {
        $this->pegawaiModel->delete($id);
        return redirect()->to('/employee_admin');
    }
}
