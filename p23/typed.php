<?php
declare(strict_types=1);

function luasPersegiPanjang(float $p, float $l): float {
    return $p * $l;
}

echo "Luas persegi panjang: ";
echo luasPersegiPanjang(5, 4);

echo "<br>";

try {
    echo luasPersegiPanjang("2 meter", 4);
} catch (TypeError $e) {
    echo "Galat: " . $e->getMessage();
}
?>
