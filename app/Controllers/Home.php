<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // Ditambahkan 'layout/' karena filenya ada di dalam folder layout
        return view('layout/vina_32602400062');
    }
}