<?php include 'includes/header.php';

// While
$i = 0; // Inicializador
while ($i < 10){
    echo $i . "<br>";
    $i++; // Incremento
}

// do while
$i = 0;
echo "<br>";

do {
    echo $i . "<br>";
    $i++;
} while ($i < 10);

echo "<br>";
/**
 * 3 imprimir Fizz
 * 5 imprimir Buzz
 * 3 y 5 Fizz Buzz
 */


// Foor Loop
for ($i = 1; $i < 100; $i++) {
    if ($i % 3 === 0 && $i % 5 === 0) {
        echo $i . " - FIZZ BUZZ <br>";
    }
    elseif ($i % 3 === 0) {
        echo $i . " - FIZZ <br>";
    } else if($i % 5 === 0){
        echo $i . " - BUZZ <br>";
    } else {
        echo $i . "<br>";
    }
}

include 'includes/footer.php';