<?php

namespace Config;

use CodeIgniter\Config\BaseService;
use Kenjis\CI4Twig\Twig;

class Services extends BaseService
{
    public static function twig(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('twig');
        }

        return new Twig([
            'paths' => [
                APPPATH . 'Modules/User/Views',
                APPPATH . 'Views',
            ],
        ]);
    }
}
