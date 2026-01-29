<?php

namespace App\Modules\User\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\CURLRequest;

class UserPageController extends BaseController
{
    protected CURLRequest $client;

    public function __construct()
    {
        $this->client = service('curlrequest');
    }

    public function index()
    {
        return service('twig')->render('user/list');
    }

    public function detail(int $id)
    {
        return service('twig')->render('user/detail',[
            'id' => $id
        ]);
    }
}
