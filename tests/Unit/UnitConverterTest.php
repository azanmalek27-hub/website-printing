<?php

use App\Services\UnitConverter;

describe('UnitConverter', function () {
    beforeEach(function () {
        $this->converter = new UnitConverter();
    });

    describe('convert method', function () {
        it('converts millimeters correctly', function () {
            expect(abs($this->converter->convert(25.4, 'mm', 'in') - 1.0))->toBeLessThan(0.01);
            expect(abs($this->converter->convert(304.8, 'mm', 'ft') - 1.0))->toBeLessThan(0.01);
            expect(abs($this->converter->convert(10, 'mm', 'cm') - 1.0))->toBeLessThan(0.01);
        });

        it('converts centimeters correctly', function () {
            expect(abs($this->converter->convert(2.54, 'cm', 'in') - 1.0))->toBeLessThan(0.01);
            expect(abs($this->converter->convert(30.48, 'cm', 'ft') - 1.0))->toBeLessThan(0.01);
            expect(abs($this->converter->convert(1, 'cm', 'mm') - 10.0))->toBeLessThan(0.1);
        });

        it('converts inches correctly', function () {
            expect(abs($this->converter->convert(1, 'in', 'mm') - 25.4))->toBeLessThan(0.2);
            expect(abs($this->converter->convert(1, 'in', 'cm') - 2.54))->toBeLessThan(0.02);
            expect($this->converter->convert(12, 'in', 'ft'))->toBe(1.0);
        });

        it('converts feet correctly', function () {
            expect(abs($this->converter->convert(1, 'ft', 'mm') - 304.8))->toBeLessThan(2.0);
            expect(abs($this->converter->convert(1, 'ft', 'cm') - 30.48))->toBeLessThan(0.1);
            expect($this->converter->convert(1, 'ft', 'in'))->toBe(12.0);
        });

        it('handles same unit conversion', function () {
            expect($this->converter->convert(5, 'cm', 'cm'))->toBe(5.0);
            expect($this->converter->convert(10, 'in', 'in'))->toBe(10.0);
        });

        it('throws exception for invalid from unit', function () {
            expect(fn() => $this->converter->convert(1, 'invalid', 'mm'))
                ->toThrow(InvalidArgumentException::class, 'Unsupported unit: invalid');
        });

        it('throws exception for invalid to unit', function () {
            expect(fn() => $this->converter->convert(1, 'mm', 'invalid'))
                ->toThrow(InvalidArgumentException::class, 'Unsupported unit: invalid');
        });
    });

    describe('toFeet method', function () {
        it('converts various units to feet correctly', function () {
            expect($this->converter->toFeet(304.8, 'mm'))->toBe(1.0);
            expect($this->converter->toFeet(30.48, 'cm'))->toBe(1.0);
            expect($this->converter->toFeet(12, 'in'))->toBe(1.0);
            expect($this->converter->toFeet(1, 'ft'))->toBe(1.0);
        });

        it('handles decimal conversions accurately', function () {
            expect($this->converter->toFeet(152.4, 'mm'))->toBe(0.5);
            expect($this->converter->toFeet(15.24, 'cm'))->toBe(0.5);
            expect($this->converter->toFeet(6, 'in'))->toBe(0.5);
        });
    });

    describe('calculateSquareFeet method', function () {
        it('calculates square feet from feet dimensions', function () {
            expect($this->converter->calculateSquareFeet(3, 4, 'ft'))->toBe(12.0);
            expect($this->converter->calculateSquareFeet(1.5, 2, 'ft'))->toBe(3.0);
        });

        it('calculates square feet from inch dimensions', function () {
            expect($this->converter->calculateSquareFeet(12, 12, 'in'))->toBe(1.0);
            expect($this->converter->calculateSquareFeet(24, 18, 'in'))->toBe(3.0);
        });

        it('calculates square feet from metric dimensions', function () {
            // 30.48cm x 30.48cm = 1 sqft
            expect($this->converter->calculateSquareFeet(30.48, 30.48, 'cm'))->toBe(1.0);
            
            // 609.6mm x 304.8mm = 2 sqft
            expect($this->converter->calculateSquareFeet(609.6, 304.8, 'mm'))->toBe(2.0);
        });

        it('rounds results to 3 decimal places', function () {
            // Create a scenario that would produce many decimal places
            $result = $this->converter->calculateSquareFeet(1.333, 1.666, 'ft');
            expect(strlen(explode('.', (string)$result)[1] ?? ''))->toBeLessThanOrEqual(3);
        });
    });

    describe('calculatePerimeter method', function () {
        it('calculates perimeter in feet from feet dimensions', function () {
            expect($this->converter->calculatePerimeter(3, 4, 'ft'))->toBe(14.0);
            expect($this->converter->calculatePerimeter(1, 1, 'ft'))->toBe(4.0);
        });

        it('calculates perimeter in feet from inch dimensions', function () {
            expect($this->converter->calculatePerimeter(12, 12, 'in'))->toBe(4.0);
            expect($this->converter->calculatePerimeter(6, 6, 'in'))->toBe(2.0);
        });

        it('calculates perimeter in feet from metric dimensions', function () {
            // 30.48cm x 30.48cm = 1ft x 1ft perimeter = 4ft
            expect(abs($this->converter->calculatePerimeter(30.48, 30.48, 'cm') - 4.0))->toBeLessThan(0.1);
            
            // 304.8mm x 304.8mm = 1ft x 1ft perimeter = 4ft
            expect(abs($this->converter->calculatePerimeter(304.8, 304.8, 'mm') - 4.0))->toBeLessThan(0.1);
        });

        it('rounds results to 3 decimal places', function () {
            $result = $this->converter->calculatePerimeter(1.333, 1.666, 'ft');
            expect(strlen(explode('.', (string)$result)[1] ?? ''))->toBeLessThanOrEqual(3);
        });
    });

    describe('edge cases', function () {
        it('handles zero values', function () {
            expect($this->converter->convert(0, 'mm', 'in'))->toBe(0.0);
            expect($this->converter->calculateSquareFeet(0, 5, 'ft'))->toBe(0.0);
            expect($this->converter->calculatePerimeter(0, 5, 'ft'))->toBe(10.0);
        });

        it('handles very small values', function () {
            expect($this->converter->convert(1, 'mm', 'in'))->toBeGreaterThan(0);
            expect($this->converter->calculateSquareFeet(0.1, 0.1, 'ft'))->toBeGreaterThan(0);
        });

        it('handles very large values', function () {
            expect($this->converter->convert(1000000, 'mm', 'ft'))->toBeGreaterThan(1000);
            expect($this->converter->calculateSquareFeet(1000, 1000, 'ft'))->toBe(1000000.0);
        });
    });

    describe('precision tests', function () {
        it('maintains precision for common banner sizes', function () {
            // 24" x 36" banner
            $sqft = $this->converter->calculateSquareFeet(24, 36, 'in');
            expect($sqft)->toBe(6.0);
            
            // 1m x 2m banner
            $sqft = $this->converter->calculateSquareFeet(100, 200, 'cm');
            expect(abs($sqft - 21.528))->toBeLessThan(0.1); // ~21.528 sqft
        });

        it('maintains precision for finishing calculations', function () {
            // Typical eyelet spacing calculation
            $perimeter = $this->converter->calculatePerimeter(48, 24, 'in');
            expect($perimeter)->toBe(12.0); // 4ft + 2ft + 4ft + 2ft
        });
    });
});