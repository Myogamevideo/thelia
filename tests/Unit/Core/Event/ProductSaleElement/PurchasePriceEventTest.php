<?php

declare(strict_types=1);

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Thelia\Tests\Unit\Core\Event\ProductSaleElement;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Thelia\Core\Event\ProductSaleElement\ProductSaleElementCreateEvent;
use Thelia\Core\Event\ProductSaleElement\ProductSaleElementUpdateEvent;
use Thelia\Model\Product;

/** A purchase price that was never set is left alone, one set to null is erased. */
final class PurchasePriceEventTest extends TestCase
{
    /**
     * @return iterable<string, array{ProductSaleElementCreateEvent|ProductSaleElementUpdateEvent}>
     */
    public static function events(): iterable
    {
        yield 'create' => [new ProductSaleElementCreateEvent(new Product(), [], 1)];
        yield 'update' => [new ProductSaleElementUpdateEvent(new Product(), 1)];
    }

    #[DataProvider('events')]
    public function testAPurchasePriceThatWasNeverSetIsNotProvided(ProductSaleElementCreateEvent|ProductSaleElementUpdateEvent $event): void
    {
        self::assertFalse($event->hasPurchasePrice());
        self::assertNull($event->getPurchasePrice());
    }

    #[DataProvider('events')]
    public function testAPurchasePriceIsProvidedOnceSet(ProductSaleElementCreateEvent|ProductSaleElementUpdateEvent $event): void
    {
        self::assertSame($event, $event->setPurchasePrice(12.5));

        self::assertTrue($event->hasPurchasePrice());
        self::assertSame(12.5, $event->getPurchasePrice());
        self::assertFalse($event->hasLowStockThreshold(), 'The other settings stay as they were.');
    }

    #[DataProvider('events')]
    public function testANullPurchasePriceSetOnPurposeIsProvided(ProductSaleElementCreateEvent|ProductSaleElementUpdateEvent $event): void
    {
        $event->setPurchasePrice(null);

        self::assertTrue($event->hasPurchasePrice());
        self::assertNull($event->getPurchasePrice());
    }
}
