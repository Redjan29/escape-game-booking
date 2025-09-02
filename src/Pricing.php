<?php
namespace Redjanrajabaly\EscapeGameBooking;

class Pricing
{
    private const BASE_PRICE = 20.0;        // € par joueur
    private const GROUP_DISCOUNT = 0.15;    // -15% si ≥ 4 joueurs
    private const WEEKDAY_DISCOUNT = 0.10;  // -10% lundi→vendredi

    /**
     * Calcule le prix de base avec réduction groupe (si ≥4 joueurs).
     * @param int $players
     */
    public function calculatePrice(int $players): float
    {
        $price = $players * self::BASE_PRICE;

        if ($players >= 4) {
            $price *= (1 - self::GROUP_DISCOUNT);
        }
        return round($price, 2);
    }

    /**
     * Applique la réduction semaine (10%) si la date est un jour ouvré.
     * @param float  $price  Prix actuel
     * @param string $date   "Y-m-d H:i"
     */
    public function applyDiscount(float $price, string $date): float
    {
        $dt = new \DateTime($date);
        if ($this->isWeekday($dt)) {
            $price *= (1 - self::WEEKDAY_DISCOUNT);
        }
        return round($price, 2);
    }

    /** true si lundi(1)→vendredi(5) */
    private function isWeekday(\DateTime $dateTime): bool
    {
        $day = (int)$dateTime->format('N'); // 1=lundi ... 7=dimanche
        return $day <= 5;
    }
}
