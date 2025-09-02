<?php
namespace Redjanrajabaly\EscapeGameBooking;

class Booking
{
    private array $reservations = [];
    private array $openingHours = ['09:00', '22:00'];
    private int $minAge = 12;

    /**
     * Vérifie si une salle est disponible à une date donnée.
     * @param string $date (format: "Y-m-d H:i")
     * @param string $room (ex: "Room 1")
     */
    public function checkAvailability(string $date, string $room): bool
    {
        $dateTime = new \DateTime($date);
        $currentHour = $dateTime->format('H:i');

        // Horaires d'ouverture
        if ($currentHour < $this->openingHours[0] || $currentHour > $this->openingHours[1]) {
            return false;
        }

        // Créneau déjà réservé ?
        foreach ($this->reservations as $reservation) {
            if ($reservation['room'] === $room && $reservation['date'] === $date) {
                return false;
            }
        }
        return true;
    }

    /**
     * Enregistre une réservation.
     * @param string $date
     * @param string $room
     * @param array $players (ex: ["Alice", "Bob"])
     * @return bool true si la réservation a été ajoutée
     */
    public function book(string $date, string $room, array $players): bool
    {
        if (!$this->checkAvailability($date, $room)) {
            return false;
        }

        $this->reservations[] = [
            'date'    => $date,
            'room'    => $room,
            'players' => $players,
        ];
        return true;
    }

    /**
     * Vérifie que tous les joueurs ont au moins 12 ans.
     * @param array $ages (ex: [14, 15, 12])
     */
    public function validateAge(array $ages): bool
    {
        foreach ($ages as $age) {
            if ($age < $this->minAge) {
                return false;
            }
        }
        return true;
    }

    /** (optionnel) Récupère toutes les réservations en mémoire. */
    public function getReservations(): array
    {
        return $this->reservations;
    }
}
