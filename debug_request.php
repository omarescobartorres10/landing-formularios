<?php

$municipalities = [
    'San Rafael Obrajuelo',
    'San Juan Nonualco',
    'Zacatecoluca'
];

echo "Municipality Analysis:\n";
echo "=====================\n\n";

foreach ($municipalities as $m) {
    echo "Municipality: $m\n";
    echo "Length: " . strlen($m) . " bytes\n";
    echo "Hex: " . bin2hex($m) . "\n";
    echo "Char codes: ";
    for ($i = 0; $i < strlen($m); $i++) {
        echo ord($m[$i]) . " ";
    }
    echo "\n\n";
}

// Check if they're truly identical
$validationRule = 'San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca';
$parts = explode(',', $validationRule);

echo "Validation rule parts:\n";
foreach ($parts as $i => $part) {
    echo "$i: '$part' (length: " . strlen($part) . ")\n";
}
