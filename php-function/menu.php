
<?php

$menu = [
    [
        "nama" => "Beranda"
    ],
    [
        "nama" => "Berita",
        "subMenu" => [
            [
                "nama" => "Wisata",
                "subMenu" => [
                    [
                        "nama" => "Pantai"
                    ],
                    [
                        "nama" => "Gunung"
                    ]
                ]
            ],
            [
                "nama" => "Kuliner"
            ],
            [
                "nama" => "Hiburan"
            ]
        ]
    ],
    [
        "nama" => "Tentang"
    ],
    [
        "nama" => "Kontak"
    ]
];

// Fungsi rekursif menampilkan menu
function tampilkanMenuBertingkat($menu) {

    echo "<ul>";

    foreach ($menu as $item) {

        echo "<li>" . $item['nama'];

        // Memeriksa apakah terdapat submenu
        if (isset($item['subMenu'])) {

            // Memanggil fungsi kembali
            tampilkanMenuBertingkat($item['subMenu']);

        }

        echo "</li>";
    }

    echo "</ul>";
}

tampilkanMenuBertingkat($menu);

?>
