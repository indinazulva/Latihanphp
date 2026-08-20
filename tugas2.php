<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Looping</title>
</head>

<body>

    <h1>Berlatih Looping</h1>

    <?php

    // ==========================================
    // SOAL NO 1
    // ==========================================

    echo "<h3>Soal No 1 Looping I Love PHP</h3>";

    /*
        Looping sebanyak 20 iterasi.
        Looping pertama Ascending
        Looping kedua Descending
    */

    echo "LOOPING PERTAMA";
    echo "<br>";

    // Ascending
    for ($i = 2; $i <= 20; $i += 2) {
        echo $i . " - I Love PHP";
        echo "<br>";
    }

    echo "<br>";

    echo "LOOPING KEDUA";
    echo "<br>";

    // Descending
    for ($i = 20; $i >= 2; $i -= 2) {
        echo $i . " - I Love PHP";
        echo "<br>";
    }


    // ==========================================
    // SOAL NO 2
    // ==========================================

    echo "<h3>Soal No 2 Looping Array Modulo</h3>";

    /*
        Cari sisa bagi dengan angka 5
        dari setiap angka pada array.
        Simpan hasilnya ke dalam array $rest.
    */

    $numbers = [18, 45, 29, 61, 47, 34];

    echo "Array numbers: ";
    print_r($numbers);

    echo "<br><br>";

    // Array untuk menyimpan hasil sisa bagi
    $rest = [];

    // Looping array numbers
    foreach ($numbers as $number) {
        $rest[] = $number % 5;
    }

    echo "Array sisa baginya adalah: ";
    print_r($rest);

    echo "<br><br>";


    // ==========================================
    // SOAL NO 3
    // ==========================================

    echo "<h3>Soal No 3 Looping Associative Array</h3>";

    /*
        Mengubah array dimensi menjadi
        associative array.

        Key:
        id
        name
        price
        description
        source
    */

    $items = [
        ['001', 'Keyboard Logitek', 60000, 'Keyboard yang mantap untuk kantoran', 'logitek.jpeg'],
        ['002', 'Keyboard MSI', 300000, 'Keyboard gaming MSI mekanik', 'msi.jpeg'],
        ['003', 'Mouse Genius', 50000, 'Mouse Genius biar lebih pinter', 'genius.jpeg'],
        ['004', 'Mouse Jerry', 30000, 'Mouse yang disukai kucing', 'jerry.jpeg']
    ];

    // Looping setiap item
    foreach ($items as $item) {

        // Membuat associative array
        $data = [
            'id' => $item[0],
            'name' => $item[1],
            'price' => $item[2],
            'description' => $item[3],
            'source' => $item[4]
        ];

        // Menampilkan hasil
        print_r($data);
        echo "<br><br>";
    }


    // ==========================================
    // SOAL NO 4
    // ==========================================

    echo "<h3>Soal No 4 Asterix</h3>";

    /*
        Membuat pola bintang 5x5:

        *
        * *
        * * *
        * * * *
        * * * * *
    */

    echo "Asterix:";
    echo "<br>";

    // Looping baris
    for ($i = 1; $i <= 5; $i++) {

        // Looping jumlah bintang
        for ($j = 1; $j <= $i; $j++) {
            echo "* ";
        }

        echo "<br>";
    }

    ?>

</body>

</html>