<?php

namespace App\Controllers;

use App\Models\EncryptionHistory;

class HistoryController extends Controller
{
    public function index()
    {
        $this->requireLogin();

        $histories = EncryptionHistory::getByUser($_SESSION['user_id']);
        
        $this->render('history', [
            'histories' => $histories
        ]);
    }

    public function show(int $id)
    {
        $this->requireLogin();
        // MVP logic doesn't require a detailed view page according to specs, download handles the action.
        $this->redirect('/history');
    }
}
