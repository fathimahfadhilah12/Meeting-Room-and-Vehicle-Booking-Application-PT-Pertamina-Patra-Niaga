<?php
namespace App\Controllers;
use App\Models\PegawaiModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') == 'admin') {
                return redirect()->to('/dashboard-admin');
            } else {
                return redirect()->to('/dashboard');
            }
        }
        return view('login');
    }

    public function auth()
    {
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $noPekerja = $this->request->getPost('noPekerja');

        $pegawaiModel = new PegawaiModel();
        $pegawai = $pegawaiModel->getPegawai($nama, $email, $noPekerja);

        if ($pegawai) {
            session()->set([
                'nama' => $pegawai['nama'],
                'email' => $pegawai['email'],
                'noPekerja' => $pegawai['noPekerja'],
                'noTelepon' => $pegawai['noTelepon'],
                'role' => $pegawai['role'],
                'logged_in' => true
            ]);

            if ($pegawai['role'] == 'admin') {
                return redirect()->to('/dashboard-admin');
            } else {
                return redirect()->to('/dashboard');
            }
        } else {
            return redirect()->back()->with('error', 'Data login tidak valid!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
