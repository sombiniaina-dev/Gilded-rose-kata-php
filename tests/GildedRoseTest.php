<?php

namespace Tests;

use GildedRose\Item;
use GildedRose\GildedRose;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testNormalItemShouldDecreaseQualityAndSellin(): void
    {
        $item = new Item("+5 Dexterity Vest", 15, 26);

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(14, $item->sellIn);
        $this->assertEquals(25, $item->quality);
    }

    public function testExpiredItemShouldDecreaseQualityTwice(): void
    {
        $item = new Item("+5 Dexterity Vest", 0, 20);

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(-1, $item->sellIn);
        $this->assertEquals(18, $item->quality);
    }

    public function testQualityShouldNeverBeNegative(): void
    {
        $item = new Item("+5 Dexterity Vest", 10, 0);

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(0, $item->quality);
    }

    public function testExpiredAgedBrieShouldIncreaseQualityTwice(): void
    {
        $item = new Item("Aged Brie", 0, 20);

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(22, $item->quality);
    }

    public function testQualityShouldNeverExceedFifty(): void
    {
        $item = new Item("Aged Brie", 10, 50);

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(50, $item->quality);
    }

    public function testBackstagePassShouldIncreaseByOneWhenMoreThanTenDays(): void
    {
        $item = new Item(
            "Backstage passes to a TAFKAL80ETC concert",
            15,
            20
        );

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(21, $item->quality);
    }

    public function testBackstagePassShouldIncreaseByTwoWhenTenDaysOrLess(): void
    {
        $item = new Item(
            "Backstage passes to a TAFKAL80ETC concert",
            10,
            20
        );

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(22, $item->quality);
    }

    public function testBackstagePassShouldIncreaseByThreeWhenFiveDaysOrLess(): void
    {
        $item = new Item(
            "Backstage passes to a TAFKAL80ETC concert",
            5,
            20
        );

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(23, $item->quality);
    }

    public function testBackstagePassShouldDropToZeroAfterConcert(): void
    {
        $item = new Item(
            "Backstage passes to a TAFKAL80ETC concert",
            0,
            20
        );

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(0, $item->quality);
    }

    public function testSulfurasShouldNeverChange(): void
    {
        $item = new Item(
            "Sulfuras, Hand of Ragnaros",
            0,
            80
        );

        $app = new GildedRose([$item]);
        $app->updateQuality();

        $this->assertEquals(0, $item->sellIn);
        $this->assertEquals(80, $item->quality);
    }
}