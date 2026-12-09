<?php

use App\Services\BookingService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class BookingServiceTest extends CIUnitTestCase
{
    public function testCalculatesSubtotalAndFees(): void
    {
        $prices = BookingService::calculateTotal(250000, 2, 5000, 0);

        $this->assertSame([
            'subtotal'     => 500000,
            'admin_fee'    => 5000,
            'discount'     => 0,
            'total_amount' => 505000,
        ], $prices);
    }

    public function testRejectsInvalidQuantity(): void
    {
        $this->expectException(\DomainException::class);

        BookingService::calculateTotal(85000, 0);
    }
}
