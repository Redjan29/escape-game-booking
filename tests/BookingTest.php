<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use Redjanrajabaly\EscapeGameBooking\Booking;
use Redjanrajabaly\EscapeGameBooking\Pricing;

class BookingTest extends TestCase
{
    /** Vérifie qu'une réservation est bien enregistrée */
    public function testBookingIsRecorded(): void
    {
        $booking = new Booking();
        $booking->book("2030-12-25 15:00", "Room 1", ["Alice", "Bob"]);
        $this->assertCount(1, $booking->getReservations());
    }

    /** Vérifie le prix sans réduction (ex: 2 joueurs) */
    public function testCalculatePriceWithoutDiscount(): void
    {
        $pricing = new Pricing();
        $this->assertSame(40.0, $pricing->calculatePrice(2)); // 2 * 20
    }

    /** Vérifie le prix avec réduction (ex: 4 joueurs, groupe) */
    public function testCalculatePriceWithGroupDiscount(): void
    {
        $pricing = new Pricing();
        $this->assertSame(68.0, $pricing->calculatePrice(4)); // 80 - 15% = 68
    }

    /** Vérifie la contrainte d'âge (tous les joueurs >= 12 ans) */
    public function testValidateAge(): void
    {
        $booking = new Booking();
        $this->assertTrue($booking->validateAge([12, 15, 20]));
        $this->assertFalse($booking->validateAge([10, 15, 20]));
    }

    /** Vérifie les créneaux horaires (refus si avant 09:00) */
    public function testInvalidSlotHours(): void
    {
        $booking = new Booking();
        $this->assertFalse($booking->checkAvailability("2030-12-25 08:00", "Room 1"));
    }
}
