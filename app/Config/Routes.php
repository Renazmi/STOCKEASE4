<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth routes - POST routes first (important!)
$routes->post('auth/login', 'Auth::login');
$routes->post('auth/register', 'Auth::register');
$routes->post('auth/heartbeat', 'Auth::heartbeat');
$routes->get('auth/login', 'Auth::login');  // GET route for login page
$routes->get('auth/logout', 'Auth::logout');
$routes->get('/', 'Auth::index');

// Admin routes - must be admin
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('dashboard/(:segment)', 'Admin::dashboard/$1');
    $routes->get('manage-users', 'Admin::manageUsers');
    $routes->get('inventory', 'Admin::inventory');
    $routes->get('reports', 'Admin::reports');
    $routes->get('settings', 'Admin::settings');
    
    // API routes
    $routes->post('get-statistics', 'Admin::getStatistics');
    $routes->post('get-activity', 'Admin::getActivity');
    $routes->get('get-users', 'Admin::getUsers');
    $routes->post('add-user', 'Admin::addUser');
    $routes->post('manage-user', 'Admin::manageUser');
    $routes->post('inventory-handler', 'Admin::inventoryHandler');
    $routes->post('reset-activity', 'Admin::resetActivity');
    $routes->post('reset-reports', 'Admin::resetReports');
    $routes->post('get-report-stats', 'Admin::getReportStats');
    $routes->post('settings-handler', 'Admin::settingsHandler');
    $routes->get('get-last-logins', 'Admin::getLastLogins');
    $routes->get('get-user-logs', 'Admin::getUserLogs');
    $routes->post('delete-users', 'Admin::deleteUsers');
});

// User routes
$routes->group('user', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'User::dashboard');
    $routes->get('inventory', 'User::inventory');
    $routes->get('settings', 'User::settings');
    
    // API routes
    $routes->post('settings-handler', 'User::settingsHandler');
    $routes->post('get-statistics', 'User::getStatistics');
    $routes->post('get-activity', 'User::getActivity');
    $routes->get('get-user-activity', 'User::getUserActivity');
    $routes->get('get-user-stats', 'User::getUserStats');
    $routes->post('inventory-handler', 'User::inventoryHandler');
});
