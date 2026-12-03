<?php

namespace App\Libraries;

class Acl
{
    public static $permission = [
        'master' => [
            'beranda'                                       => ['read'],
            'profil'                                        => ['read',           'update'],
            'password'                                      => ['read',           'update'],
            'pd/mapping/ri-gabung'                          => ['read', 'create', 'update', 'delete'],
        ],
        'super' => [
            'beranda'                                       => ['read'],
            'profil'                                        => ['read',           'update'],
            'password'                                      => ['read',           'update'],
            'pd/mapping/ri-gabung'                          => ['read', 'create', 'update', 'delete'],
        ],
        'guest' => [
            'beranda'                                       => ['read'],
        ],
    ];

    public static $sidebarMenu = [
        'master' => [
            [
                'nama'  => 'Beranda',
                'icon'  => 'fa-solid fa-home',
                'url'   => 'beranda',
            ],
            [
                'header' => 'PENGOLAHAN DATA',
            ],
            [
                'nama'  => 'Mapping',
                'icon'  => 'fa-solid fa-clipboard-check',
                'child' => [
                    [
                        'nama'  => 'Rawat Inap Gabung',
                        'url'   => 'pd/mapping/ri-gabung',
                    ],
                ],
            ],
        ],
        'super' => [
            [
                'nama'  => 'Beranda',
                'icon'  => 'fa-solid fa-home',
                'url'   => 'beranda',
            ],
            [
                'header' => 'PENGOLAHAN DATA',
            ],
            [
                'nama'  => 'Mapping',
                'icon'  => 'fa-solid fa-clipboard-check',
                'child' => [
                    [
                        'nama'  => 'Rawat Inap Gabung',
                        'url'   => 'pd/mapping/ri-gabung',
                    ],
                ],
            ],
        ],
        'guest' => [
            [
                'nama'  => 'Beranda',
                'icon'  => 'fa-solid fa-home',
                'url'   => 'beranda',
            ],
        ],
    ];
}
