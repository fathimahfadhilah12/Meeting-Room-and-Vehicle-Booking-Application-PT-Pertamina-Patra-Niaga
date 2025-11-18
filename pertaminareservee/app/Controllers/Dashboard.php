<?php
namespace App\Controllers;
use App\Models\PegawaiModel;  
use App\Filters\LoginFilter;  

class Dashboard extends BaseController
{
   public function index()
   {
       if (!session()->get('logged_in') || session()->get('role') != 'user') {
           return redirect()->to('/login');
       }
       return view('dashboard');
   }
}
