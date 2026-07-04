<?php
// api/dashboard.php
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';

switch($action) {
    case 'stats':
        getStats();
        break;
    default:
        sendResponse(false, null, 'Action tidak valid');
}

function getStats() {
    $stats = [
        'total_hotels' => 8,
        'active_hotels' => 7,
        'total_rooms' => 12,
        'total_stock' => 45,
        'pending_bookings' => 0,
        'total_users' => 2,
        'total_revenue' => 0
    ];
    sendResponse(true, $stats, 'Data statistik berhasil dimuat');
}
?>