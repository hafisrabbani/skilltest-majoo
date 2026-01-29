<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }


    public function testTwig()
    {
        return service('twig')->render('test', [
            'title' => 'Hello Twig'
        ]);
    }
}
