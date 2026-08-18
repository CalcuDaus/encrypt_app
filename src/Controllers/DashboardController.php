<?php

namespace App\Controllers;

use App\Models\EncryptionHistory;

class DashboardController extends Controller
{
    public function index()
    {
        $this->requireLogin();

        $histories = EncryptionHistory::getByUser($_SESSION['user_id']);
        
        $totalEncrypted = 0;
        $totalDecrypted = 0;
        foreach ($histories as $h) {
            if ($h['status'] === 'SUCCESS') {
                if ($h['operation'] === 'ENCRYPT') $totalEncrypted++;
                if ($h['operation'] === 'DECRYPT') $totalDecrypted++;
            }
        }

        $recentActivities = array_slice($histories, 0, 5);

        $this->render('dashboard', [
            'totalEncrypted' => $totalEncrypted,
            'totalDecrypted' => $totalDecrypted,
            'recentActivities' => $recentActivities
        ]);
    }
}
