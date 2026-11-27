<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home | SiBar Naila'
        ];

        return view('home/index', $data);
    }
}
