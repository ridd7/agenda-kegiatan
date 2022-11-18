<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-image: url('img/backgroundxx.png')">
    <!-- Brand Logo -->
    <div class="brand-link">
        <!-- <img src="/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> -->
        <span class="brand-text font-weight-light">Admin</span>
    </div>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <!-- <img src="/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image"> -->
            </div>
            <div class="info">
                <a href="#" class="d-block">Julfikri Masril</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?php
            echo \hail812\adminlte\widgets\Menu::widget([
                'encodeLabels' => false,
                'options' => ['class' => 'site nav nav-pills nav-sidebar flex-column nav-child-indent nav-fixed nav-flatt', 'data-widget' => 'treeview', 'style' => ''],
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'icon' => 'home',
                        'url' => ['site/index'],
                    ],
                    [
                        'label' => 'Pegawai',
                        'icon' => 'user-alt',
                        'url' => '#',

                        'items' => [
                            [
                                'label' => 'Daftar Pegawai',
                                'icon' => 'user-alt',
                                'url' => ['pegawai/index'],
                            ],
                            [
                                'label' => 'Daftar Bidang',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-bidang/index'],
                            ],
                            [
                                'label' => 'Daftar Jabatan',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-jabatan/index'],
                            ],
                            [
                                'label' => 'Daftar Golongan',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-golongan/index'],
                            ]
                        ],

                    ],
                    [
                        'label' => 'RBAC',
                        'icon' => 'user-alt',
                        'url' => '#',
                        'items' => [
                            [
                                'label' => 'Penugasan',
                                'icon' => 'user-alt',
                                'url' => '#',
                            ],
                            [
                                'label' => 'Peran',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-bidang/index'],
                            ],
                            [
                                'label' => 'Perizinan',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-jabatan/index'],
                            ],
                            [
                                'label' => 'Rute',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-golongan/index'],
                            ],
                            [
                                'label' => 'Peraturan',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-golongan/index'],
                            ],
                            [
                                'label' => 'Menu',
                                'icon' => 'user-alt',
                                'url' => ['pegawai-golongan/index'],
                            ]
                        ],

                    ],
                ],
            ]);
            ?>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>