<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'About Me'
        ];

        return view('about/index', $data);
    }
}
