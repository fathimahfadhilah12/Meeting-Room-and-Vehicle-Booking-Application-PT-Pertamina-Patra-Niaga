<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'Login::index');  
$routes->post('/login/auth', 'Login::auth');  
$routes->get('/logout', 'Login::logout');  
$routes->get('/dashboard', 'Dashboard::index');  
$routes->get('/dashboard-admin', 'AdminDashboard::index');  
$routes->post('/peminjaman/mobil', 'Peminjaman::mobil');  
$routes->post('/peminjaman/ruang', 'Peminjaman::ruang');  
$routes->get('admin-dashboard/(:segment)', 'AdminDashboard::index/$1');  
$routes->get('admin-dashboard', 'AdminDashboard::index');
$routes->get('employee_admin', 'AdminDashboard::employee_admin');
$routes->post('employee_admin/create','AdminDashboard::create');
$routes->post('employee_admin/update/(:num)','AdminDashboard::update/$1');
$routes->get('employee_admin/delete/(:num)','AdminDashboard::delete/$1');
$routes->get('reservation_admin', 'AdminReservation::reservation_admin');
$routes->get('reservation_admin/getReservationData/(:num)/(:segment)', 'AdminReservation::getReservationData/$1/$2');
$routes->post('reservation_admin/approve', 'AdminReservation::approveReservation');
$routes->post('reservation_admin/rejectReservation', 'AdminReservation::rejectReservation');
$routes->get('history_admin', 'AdminHistory::history_admin');
$routes->get('history_admin/(:any)', 'AdminHistory::history_admin/$1');
