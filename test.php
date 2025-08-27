<html>

<head>

</head>

<body>
    <p> kelipatan 3 dimulai dari angka 4 kemudian dikurangi 1 </p>
    <?php
    $start_number = 4;
    $count = 10;
    $result = [];

    for ($i = 0; $i < $count; $i++) {

        $result[] = $start_number;

        if ($i % 2 == 0) {
            $start_number *= 3;
        } else {
            $start_number -= 1;
        }
    }
    echo implode(', ', $result);
    ?>
    <p> kelipatan 5 dimulai dari angka 1 kemudian dikurangi 2 </p>
    <?php
    $start_number = 1;
    $count = 10;
    $result = [];

    for ($i = 0; $i < $count; $i++) {

        $result[] = $start_number;

        if ($i % 2 == 0) {
            $start_number *= 5;
        } else {
            $start_number -= 2;
        }
    }

    echo implode(', ', $result);
    ?>
</body>

</html>