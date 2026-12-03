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
            'laporan/sensus/ri'                             => ['read',                               'download'],
        ],
        'super' => [
            'beranda'                                       => ['read'],
            'profil'                                        => ['read',           'update'],
            'password'                                      => ['read',           'update'],
            'pd/mapping/ri-gabung'                          => ['read', 'create', 'update', 'delete'],
            'laporan/sensus/ri'                             => ['read',                               'download'],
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
            [
                'header' => 'LAPORAN',
            ],
            [
                'nama'  => 'Sensus',
                'icon'  => 'fa-solid fa-table-list',
                'child' => [
                    [
                        'nama'  => 'Rawat Inap',
                        'url'   => 'laporan/sensus/ri',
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
            [
                'header' => 'LAPORAN',
            ],
            [
                'nama'  => 'Sensus',
                'icon'  => 'fa-solid fa-table-list',
                'child' => [
                    [
                        'nama'  => 'Rawat Inap',
                        'url'   => 'laporan/sensus/ri',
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
