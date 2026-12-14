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

namespace Thelia\Tests\Unit\Api\Resource;

use PHPUnit\Framework\TestCase;
use Thelia\Api\Resource\ProductSaleElements;

final class ProductSaleElementsPurchasePriceTest extends TestCase
{
    public function testThePurchasePriceIsEmptyUntilEntered(): void
    {
        self::assertNull((new ProductSaleElements())->getPurchasePrice());
    }

    public function testThePurchasePriceIsKeptAndTheSetterChains(): void
    {
        $resource = new ProductSaleElements();

        self::assertSame($resource, $resource->setPurchasePrice(12.5));
        self::assertSame(12.5, $resource->getPurchasePrice());
        self::assertSame($resource, $resource->setPurchasePrice(null));
        self::assertNull($resource->getPurchasePrice());
    }
}
