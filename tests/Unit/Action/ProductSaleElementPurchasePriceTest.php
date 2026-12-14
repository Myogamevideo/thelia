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

namespace Thelia\Tests\Unit\Action;

use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Thelia\Action\ProductSaleElement;
use Thelia\Core\Event\ProductSaleElement\ProductSaleElementUpdateEvent;
use Thelia\Model\Product;
use Thelia\Model\ProductSaleElements;

/** The purchase price an event carries is written as the cost of a unit, and refused below zero. */
final class ProductSaleElementPurchasePriceTest extends TestCase
{
    public function testAnEventWithoutAPurchasePriceWritesNothing(): void
    {
        $element = new ProductSaleElements();

        self::assertFalse($this->apply($element, $this->event()));
        self::assertNull($element->getPurchasePrice());
    }

    public function testThePurchasePriceIsWrittenAsADecimal(): void
    {
        $element = new ProductSaleElements();

        self::assertTrue($this->apply($element, $this->event()->setPurchasePrice(12.5)));
        self::assertSame('12.5', (string) $element->getPurchasePrice());
    }

    public function testAZeroPurchasePriceIsACostOfZero(): void
    {
        $element = new ProductSaleElements();

        self::assertTrue($this->apply($element, $this->event()->setPurchasePrice(0.0)));
        self::assertNotNull($element->getPurchasePrice());
        self::assertSame(0.0, (float) $element->getPurchasePrice());
    }

    public function testANullPurchasePriceErasesTheOneEntered(): void
    {
        $element = (new ProductSaleElements())->setPurchasePrice('9.9');

        self::assertTrue($this->apply($element, $this->event()->setPurchasePrice(null)));
        self::assertNull($element->getPurchasePrice());
    }

    public function testANegativePurchasePriceIsRefusedAndLeavesTheElementAlone(): void
    {
        $element = (new ProductSaleElements())->setPurchasePrice('9.9');

        try {
            $this->apply($element, $this->event()->setPurchasePrice(-0.01));
            self::fail('A negative purchase price must be refused.');
        } catch (\InvalidArgumentException $exception) {
            self::assertSame('The purchase price of a sale element cannot be negative, -0.01 given.', $exception->getMessage());
        }

        self::assertSame('9.9', (string) $element->getPurchasePrice());
    }

    private function event(): ProductSaleElementUpdateEvent
    {
        return new ProductSaleElementUpdateEvent(new Product(), 1);
    }

    private function apply(ProductSaleElements $element, ProductSaleElementUpdateEvent $event): bool
    {
        $action = new ProductSaleElement($this->createStub(EventDispatcherInterface::class));

        return (new \ReflectionMethod($action, 'applyStockSettings'))->invoke($action, $element, $event);
    }
}
