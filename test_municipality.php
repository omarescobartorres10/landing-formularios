#!/usr/bin/env php
<?php

// Test script to verify municipality validation
$validMunicipios = ['San Rafael Obrajuelo', 'San Juan Nonualco', 'Zacatecoluca'];

$testCases = [
    'San Rafael Obrajuelo' => true,
    'San Juan Nonualco' => true,
    'Zacatecoluca' => true,
    'Santiago Nonualco' => false,
    'Invalid' => false,
];

echo "Testing Municipality Validation\n";
echo "================================\n\n";

foreach ($testCases as $municipio => $shouldPass) {
    $isValid = in_array($municipio, $validMunicipios);
    $status = $isValid ? '✓ PASS' : '✗ FAIL';
    $expected = $shouldPass ? '✓ Should pass' : '✗ Should fail';
    $result = ($isValid === $shouldPass) ? '✓ CORRECT' : '✗ WRONG';
    
    echo "Testing: $municipio\n";
    echo "  Status: $status\n";
    echo "  Expected: $expected\n";
    echo "  Result: $result\n\n";
}

echo "\nValid municipalities in controller:\n";
echo "-----------------------------------\n";
foreach ($validMunicipios as $m) {
    echo "- $m\n";
}
