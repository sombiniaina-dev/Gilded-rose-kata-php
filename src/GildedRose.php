<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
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
            switch ($item->name) {
                case 'Aged Brie':
                    $this->updateAgedBrie($item);
                    $this->clampQuality($item);
                    $this->decreaseSellIn($item);
                    break;

                case 'Backstage passes to a TAFKAL80ETC concert':
                    $this->updateBackstagePass($item);
                    $this->clampQuality($item);
                    $this->decreaseSellIn($item);
                    break;

                case 'Sulfuras, Hand of Ragnaros':
                    break;

                default:
                    $this->updateNormalItem($item);
                    $this->clampQuality($item);
                    $this->decreaseSellIn($item);
            }
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        if ($item->sellIn <= 0) {
            $item->quality += 2;
        } else {
            $item->quality += 1;
        }
    }

    private function updateBackstagePass(Item $item): void
    {
        if ($item->sellIn > 10) {
            $item->quality += 1;
        } elseif ($item->sellIn >= 6) {
            $item->quality += 2;
        } elseif ($item->sellIn > 0) {
            $item->quality += 3;
        } else {
            $item->quality = 0;
        }
    }

    private function updateNormalItem(Item $item): void
    {
        if ($item->sellIn <= 0) {
            $item->quality -= 2;
        } elseif ($item->sellIn > 0) {
            $item->quality -= 1;
        } else {
            $item->quality = 0;
        }

        if ($item->quality > 50) {
            $item->quality = 50;
        } elseif ($item->quality < 0) {
            $item->quality = 0;
        }
    }

    private function clampQuality(Item $item): void
    {
        if ($item->quality > 50) {
            $item->quality = 50;
        }

        if ($item->quality < 0) {
            $item->quality = 0;
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        $item->sellIn -= 1;
    }
}