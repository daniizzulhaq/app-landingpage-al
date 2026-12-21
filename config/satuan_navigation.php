<?php

// Anak menu: [label, jabatan, slug unit, nama unit, tipe unit].
return [
    [
        'label' => 'Unsur pembantu pimpinan',
        'children' => [
            ['Departemen Operasional Pendidikan', 'Kadepopsdik', 'departemen-operasi-pendidikan', 'Departemen Operasi Pendidikan', 'departemen'],
            ['Departemen Pengkajian', 'Kadepjian', 'departemen-pengkajian', 'Departemen Pengkajian', 'departemen'],
            ['Departemen Personel', 'Kadeppers', 'departemen-personel', 'Departemen Personel', 'departemen'],
            ['Departemen Logistik', 'Kadeplog', 'departemen-logistik', 'Departemen Logistik', 'departemen'],
        ],
    ],
    [
        'label' => 'Unsur pelaksana pimpinan',
        'children' => [
            ['Sekolah Perwira', 'Dansepa', 'sekolah-perwira', 'Sekolah Perwira', 'sekolah'],
            ['Sekolah Bintara', 'Danseba', 'sekolah-bintara', 'Sekolah Bintara', 'sekolah'],
            ['Sekolah Tamtama', 'Danseta', 'sekolah-tamtama', 'Sekolah Tamtama', 'sekolah'],
            ['Satuan Demontrasi dan Pelatihan', 'Dandemlat', 'demonstrasi-dan-pelatihan', 'Demonstrasi dan Pelatihan', 'pendukung'],
        ],
    ],
    [
        'label' => 'Unsur pelayanan pimpinan',
        'children' => [
            ['Satuan Markas', 'Dansatma', 'satuan-markas', 'Satuan Markas', 'pendukung'],
            ['Akuntasi', 'Kaakun', 'akuntansi', 'Akuntansi', 'staf'],
            ['Urusan Program Anggaran', 'Kaur Proga', 'urusan-program-anggaran', 'Urusan Program Anggaran', 'staf'],
            ['Sekretariatan', 'Kaset', 'sekretariat', 'Sekretariat', 'staf'],
        ],
    ],
];
