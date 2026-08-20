```php
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Function</title>
</head>

<body>

    <h1>Berlatih Function PHP</h1>

    <?php

    // ==========================================
    // SOAL NO 1 - GREETINGS
    // ==========================================

    echo "<h3>Soal No 1 Greetings</h3>";

    /*
        Buat function greetings()
        yang menerima satu parameter berupa string.

        Contoh:
        greetings("Abduh");

        Output:
        Halo Abduh, Selamat Datang di Jabar Coding Camp!
    */

    function greetings($nama)
    {
        echo "Halo " . $nama . ", Selamat Datang di Jabar Coding Camp!";
        echo "<br>";
    }

    // Menjalankan function
    greetings("Bagas");
    greetings("Wahyu");
    greetings("Abdul");


    echo "<br>";


    // ==========================================
    // SOAL NO 2 - REVERSE STRING
    // ==========================================

    echo "<h3>Soal No 2 Reverse String</h3>";

    /*
        Membalik sebuah string menggunakan function
        dan looping.

        DILARANG menggunakan strrev().
    */

    function reverseString($string)
    {
        $hasil = "";

        // Mulai dari karakter terakhir
        for ($i = strlen($string) - 1; $i >= 0; $i--) {
            $hasil .= $string[$i];
        }

        echo $hasil;
        echo "<br>";
    }

    // Menjalankan function
    reverseString("abduh");
    reverseString("Bootcamp");
    reverseString("We Are JCC Developers");


    echo "<br>";


    // ==========================================
    // SOAL NO 3 - PALINDROME
    // ==========================================

    echo "<h3>Soal No 3 Palindrome</h3>";

    /*
        Palindrome adalah kata/kalimat yang
        jika dibalik tetap sama.

        Contoh:
        katak  -> true
        jambu  -> false

        Tidak menggunakan strrev().
    */

    function palindrome($string)
    {
        $hasil = "";

        // Membalik string menggunakan looping
        for ($i = strlen($string) - 1; $i >= 0; $i--) {
            $hasil .= $string[$i];
        }

        // Mengecek apakah string sama dengan hasil baliknya
        if ($string == $hasil) {
            echo "true";
        } else {
            echo "false";
        }

        echo "<br>";
    }

    // Menjalankan function
    palindrome("civic");       // true
    palindrome("nababan");     // true
    palindrome("jambaban");    // false
    palindrome("racecar");     // true


    echo "<br>";


    // ==========================================
    // SOAL NO 4 - TENTUKAN NILAI
    // ==========================================

    echo "<h3>Soal No 4 Tentukan Nilai</h3>";

    /*
        Ketentuan:

        85 - 100  = Sangat Baik
        70 - 84   = Baik
        60 - 69   = Cukup
        < 60      = Kurang
    */

    function tentukan_nilai($nilai)
    {
        if ($nilai >= 85 && $nilai <= 100) {
            return "Sangat Baik";
        } elseif ($nilai >= 70 && $nilai < 85) {
            return "Baik";
        } elseif ($nilai >= 60 && $nilai < 70) {
            return "Cukup";
        } else {
            return "Kurang";
        }
    }

    // Menjalankan function
    echo tentukan_nilai(98);
    echo "<br>";

    echo tentukan_nilai(76);
    echo "<br>";

    echo tentukan_nilai(67);
    echo "<br>";

    echo tentukan_nilai(43);
    echo "<br>";

    ?>

</body>

</html>
```
