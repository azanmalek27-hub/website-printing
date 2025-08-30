<?php

namespace App\Services;

class UnitConverter
{
    const CONVERSION_TO_FEET = [
        'mm' => 0.00328084,
        'cm' => 0.0328084,
        'in' => 0.0833333,
        'ft' => 1.0,
        'm' => 3.28084
    ];

    const UNIT_NAMES = [
        'mm' => 'millimeters',
        'cm' => 'centimeters', 
        'in' => 'inches',
        'ft' => 'feet',
        'm' => 'meters'
    ];

    public function toFeet(float $value, string $fromUnit): float
    {
        if (!isset(self::CONVERSION_TO_FEET[$fromUnit])) {
            throw new \InvalidArgumentException("Unsupported unit: {$fromUnit}");
        }

        return round($value * self::CONVERSION_TO_FEET[$fromUnit], 3);
    }

    public function fromFeet(float $feetValue, string $toUnit): float
    {
        if (!isset(self::CONVERSION_TO_FEET[$toUnit])) {
            throw new \InvalidArgumentException("Unsupported unit: {$toUnit}");
        }

        return round($feetValue / self::CONVERSION_TO_FEET[$toUnit], 3);
    }

    public function convert(float $value, string $fromUnit, string $toUnit): float
    {
        if ($fromUnit === $toUnit) {
            return $value;
        }

        $feetValue = $this->toFeet($value, $fromUnit);
        return $this->fromFeet($feetValue, $toUnit);
    }

    public function calculateSquareFeet(float $width, float $height, string $unit): float
    {
        $widthInFeet = $this->toFeet($width, $unit);
        $heightInFeet = $this->toFeet($height, $unit);
        
        return round($widthInFeet * $heightInFeet, 3);
    }

    public function calculatePerimeter(float $width, float $height, string $unit): float
    {
        $widthInFeet = $this->toFeet($width, $unit);
        $heightInFeet = $this->toFeet($height, $unit);
        
        return round(2 * ($widthInFeet + $heightInFeet), 3);
    }

    public function getSupportedUnits(): array
    {
        return array_keys(self::CONVERSION_TO_FEET);
    }

    public function getUnitName(string $unit): string
    {
        return self::UNIT_NAMES[$unit] ?? $unit;
    }

    public function validateUnit(string $unit): bool
    {
        return isset(self::CONVERSION_TO_FEET[$unit]);
    }

    public function validateDimensions(float $width, float $height, string $unit): array
    {
        $errors = [];
        
        if ($width <= 0) {
            $errors[] = 'Width must be greater than 0';
        }
        
        if ($height <= 0) {
            $errors[] = 'Height must be greater than 0';
        }
        
        if (!$this->validateUnit($unit)) {
            $errors[] = 'Invalid unit specified';
        }

        // Convert to feet for validation
        if (empty($errors)) {
            $widthFt = $this->toFeet($width, $unit);
            $heightFt = $this->toFeet($height, $unit);
            
            if ($widthFt < 0.1) {
                $errors[] = 'Width too small (minimum 0.1 ft)';
            }
            
            if ($heightFt < 0.1) {
                $errors[] = 'Height too small (minimum 0.1 ft)';
            }
            
            if ($widthFt > 200) {
                $errors[] = 'Width too large (maximum 200 ft)';
            }
            
            if ($heightFt > 200) {
                $errors[] = 'Height too large (maximum 200 ft)';
            }
        }
        
        return $errors;
    }
}