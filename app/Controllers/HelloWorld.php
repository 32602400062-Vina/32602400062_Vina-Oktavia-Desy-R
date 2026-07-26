<?php

namespace App\Controllers;

class HelloWorld extends BaseController
{
    public function index()
    {
        return view('halloworld'); // Memanggil file halloworld.php di folder Views [cite: 104, 157]
    }
}