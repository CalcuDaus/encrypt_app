<?php

namespace App\Controllers;

class EducationController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        $this->render('education');
    }
}
