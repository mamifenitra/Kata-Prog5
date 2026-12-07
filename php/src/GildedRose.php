<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
    private const CONJURED_PREFIX = 'Conjured';

    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if ($item->name === self::SULFURAS) {
                continue;
            }

            match ($item->name) {
                self::AGED_BRIE => $this->updateAgedBrie($item),
                self::BACKSTAGE => $this->updateBackstage($item),
                default => $this->updateNormal($item),
            };
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->changeQuality($item, 1);
        $item->sellIn--;

        if ($item->sellIn < 0) {
            $this->changeQuality($item, 1);
        }
    }

    private function updateBackstage(Item $item): void
    {
        $this->changeQuality($item, 1);

        if ($item->sellIn < 11) {
            $this->changeQuality($item, 1);
        }
        if ($item->sellIn < 6) {
            $this->changeQuality($item, 1);
        }

        $item->sellIn--;

        if ($item->sellIn < 0) {
            $item->quality = self::MIN_QUALITY;
        }
    }

        private function updateNormal(Item $item): void
    {
        $rate = str_starts_with($item->name, self::CONJURED_PREFIX) ? 2 : 1;

        $this->changeQuality($item, -$rate);
        $item->sellIn--;

        if ($item->sellIn < 0) {
            $this->changeQuality($item, -$rate);
        }
    }

    private function changeQuality(Item $item, int $delta): void
    {
        $item->quality = max(self::MIN_QUALITY, min(self::MAX_QUALITY, $item->quality + $delta));
    }
}