<?php

declare(strict_types=1);

use App\Services\Surveillance\PestRiskCalculator;

beforeEach(function () {
    $this->calculator = new PestRiskCalculator();
});

test('gall midge risk thresholds match national surveillance scale', function () {
    expect($this->calculator->getGallMidgeCode(100, 0))->toBe(['mean' => 0.0, 'code' => 0]);
    expect($this->calculator->getGallMidgeCode(100, 1)['code'])->toBe(1);
    expect($this->calculator->getGallMidgeCode(100, 5)['code'])->toBe(3);
    expect($this->calculator->getGallMidgeCode(100, 10)['code'])->toBe(5);
    expect($this->calculator->getGallMidgeCode(100, 20)['code'])->toBe(7);
    expect($this->calculator->getGallMidgeCode(100, 30)['code'])->toBe(9);
});

test('leaffolder risk thresholds match national surveillance scale', function () {
    expect($this->calculator->getLeaffolderCode(100, 0)['code'])->toBe(0);
    expect($this->calculator->getLeaffolderCode(100, 4)['code'])->toBe(1);
    expect($this->calculator->getLeaffolderCode(100, 10)['code'])->toBe(3);
    expect($this->calculator->getLeaffolderCode(100, 15)['code'])->toBe(5);
    expect($this->calculator->getLeaffolderCode(100, 40)['code'])->toBe(7);
    expect($this->calculator->getLeaffolderCode(100, 60)['code'])->toBe(9);
});

test('yellow stem borer risk thresholds match national surveillance scale', function () {
    expect($this->calculator->getYellowStemBorerCode(100, 0)['code'])->toBe(0);
    expect($this->calculator->getYellowStemBorerCode(100, 1)['code'])->toBe(1);
    expect($this->calculator->getYellowStemBorerCode(100, 3)['code'])->toBe(3);
    expect($this->calculator->getYellowStemBorerCode(100, 10)['code'])->toBe(5);
    expect($this->calculator->getYellowStemBorerCode(100, 30)['code'])->toBe(7);
    expect($this->calculator->getYellowStemBorerCode(100, 55)['code'])->toBe(9);
});

test('bph wbph uses pest per tiller ratio without percentage multiplier', function () {
    expect($this->calculator->getBphWbphCode(100, 0)['code'])->toBe(0);
    expect($this->calculator->getBphWbphCode(100, 100)['code'])->toBe(1);
    expect($this->calculator->getBphWbphCode(100, 300)['code'])->toBe(3);
    expect($this->calculator->getBphWbphCode(100, 600)['code'])->toBe(5);
    expect($this->calculator->getBphWbphCode(100, 1500)['code'])->toBe(7);
    expect($this->calculator->getBphWbphCode(100, 2500)['code'])->toBe(9);
});

test('paddy bug risk calculation uses 10 locations and scales by collector count', function () {
    expect($this->calculator->getPaddyBugCode(0, 0)['code'])->toBe(0);
    expect($this->calculator->getPaddyBugCode(0, 10)['code'])->toBe(1);
    expect($this->calculator->getPaddyBugCode(0, 30)['code'])->toBe(3);
    expect($this->calculator->getPaddyBugCode(0, 100)['code'])->toBe(5);
    expect($this->calculator->getPaddyBugCode(0, 180)['code'])->toBe(7);
    expect($this->calculator->getPaddyBugCode(0, 250)['code'])->toBe(9);

    // 2 collectors with total 100 paddy bugs => mean 100 / 10 / 2 = 5.0 => code 5
    expect($this->calculator->getPaddyBugCode(0, 100, 2))->toEqual(['mean' => 5.0, 'code' => 5]);
});

test('zero tillers safely returns code 0 without division by zero', function () {
    expect($this->calculator->getGallMidgeCode(0, 50))->toEqual(['mean' => 0, 'code' => 0]);
    expect($this->calculator->getLeaffolderCode(0, 50))->toEqual(['mean' => 0, 'code' => 0]);
    expect($this->calculator->getYellowStemBorerCode(0, 50))->toEqual(['mean' => 0, 'code' => 0]);
    expect($this->calculator->getBphWbphCode(0, 50))->toEqual(['mean' => 0, 'code' => 0]);
});

test('getNearestCode maps continuous values to nearest valid scale code', function () {
    expect($this->calculator->getNearestCode(0.2))->toBe(0);
    expect($this->calculator->getNearestCode(2.1))->toBe(3);
    expect($this->calculator->getNearestCode(4.8))->toBe(5);
    expect($this->calculator->getNearestCode(8.9))->toBe(9);
});

test('averageByCollectors returns zeroed payload for empty collections', function () {
    $result = $this->calculator->averageByCollectors(collect());

    expect($result['pests'])->toBe([
        'thrips' => 0,
        'gallMidge' => 0,
        'leaffolder' => 0,
        'yellowStemBorer' => 0,
        'bphWbph' => 0,
        'paddyBug' => 0,
    ]);
});
