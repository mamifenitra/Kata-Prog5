<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private function update(string $name, int $sellIn, int $quality): Item
    {
        $item = new Item($name, $sellIn, $quality);
        (new GildedRose([$item]))->updateQuality();
        return $item;
    }

    public function testItemNormal(): void
    {
        $item = $this->update('foo', 5, 10);
        $this->assertSame(4, $item->sellIn);
        $this->assertSame(9, $item->quality);
    }

    public function testItemNormalPerime(): void
    {
        $item = $this->update('foo', 0, 10);
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }

    public function testQualiteJamaisNegative(): void
    {
        $this->assertSame(0, $this->update('foo', 5, 0)->quality);
    }

    public function testAgedBrieGagneEnQualite(): void
    {
        $this->assertSame(11, $this->update('Aged Brie', 5, 10)->quality);
    }

    public function testQualiteJamaisAuDessusDe50(): void
    {
        $this->assertSame(50, $this->update('Aged Brie', 5, 50)->quality);
    }

    public function testSulfurasNeChangePas(): void
    {
        $item = $this->update(self::SULFURAS, 5, 80);
        $this->assertSame(5, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstagePlusUnAuDessusDeDixJours(): void
    {
        $this->assertSame(21, $this->update(self::BACKSTAGE, 11, 20)->quality);
    }

    public function testBackstagePlusDeuxADixJours(): void
    {
        $this->assertSame(22, $this->update(self::BACKSTAGE, 10, 20)->quality);
    }

    public function testBackstagePlusTroisACinqJours(): void
    {
        $this->assertSame(23, $this->update(self::BACKSTAGE, 5, 20)->quality);
    }

    public function testBackstageTombeAZeroApresLeConcert(): void
    {
        $this->assertSame(0, $this->update(self::BACKSTAGE, 0, 20)->quality);
    }
        public function testConjuredBaisseDeuxFoisPlusVite(): void
    {
        $this->assertSame(8, $this->update('Conjured Mana Cake', 5, 10)->quality);
    }

    public function testConjuredPerimeBaisseDeQuatre(): void
    {
        $this->assertSame(6, $this->update('Conjured Mana Cake', 0, 10)->quality);
    }

    public function testConjuredNePasseJamaisSousZero(): void
    {
        $this->assertSame(0, $this->update('Conjured Mana Cake', 5, 1)->quality);
    }
}
