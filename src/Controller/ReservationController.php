<?php
namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\EventRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/reservations')]
class ReservationController extends AbstractController
{
    // Créer une réservation
    #[Route('/new/{id}', name: 'api_reservation_new', methods: ['POST'])]
    public function new(int $id, EventRepository $eventRepository, EntityManagerInterface $em): JsonResponse
    {
        $event = $eventRepository->find($id);
        $user = $this->getUser();

        if (!$event) {
            return $this->json(['error' => "Événement $id non trouvé"], 404);
        }

        if (!$user) {
            return $this->json(['error' => 'Veuillez vous connecter'], 401);
        }

        $reservation = new Reservation();
        $reservation->setEvent($event);
        $reservation->setUser($user);
        $reservation->setStatus('confirmé');
        $reservation->setDateReservation(new \DateTimeImmutable());
        $reservation->setNumReservation('RES-' . uniqid());

        $em->persist($reservation);
        $em->flush();

        return $this->json([
            'message' => 'Réservation réussie pour ' . $event->getTitle(),
            'num' => $reservation->getNumReservation()
        ], 201);
    }

    // Mes réservations (utilisateur connecté)
    #[Route('/mes-reservations', name: 'api_my_reservations', methods: ['GET'])]
    public function mesReservations(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'Non authentifié'], 401);
        }

        $data = [];
        foreach ($user->getReservations() as $res) {
            $data[] = [
                'id' => $res->getId(),
                'num' => $res->getNumReservation(),
                'event' => $res->getEvent()->getTitle(),
                'date' => $res->getDateReservation()->format('Y-m-d H:i:s'),
                'status' => $res->getStatus(),
            ];
        }

        return $this->json($data);
    }

    // Annuler une réservation
    #[Route('/delete/{id}', name: 'api_reservation_delete', methods: ['DELETE'])]
    public function delete(Reservation $reservation, EntityManagerInterface $em): JsonResponse
    {
        if ($reservation->getUser() !== $this->getUser()) {
            return $this->json(['error' => 'Non autorisé'], 403);
        }

        $em->remove($reservation);
        $em->flush();

        return $this->json(['message' => 'Réservation annulée.']);
    }

    // Toutes les réservations (admin)
    #[Route('', name: 'api_reservations_all', methods: ['GET'])]
    public function index(ReservationRepository $repo): JsonResponse
    {
        $data = [];
        foreach ($repo->findAll() as $res) {
            $data[] = [
                'id' => $res->getId(),
                'num' => $res->getNumReservation(),
                'event' => $res->getEvent()->getTitle(),
                'user' => $res->getUser()->getEmail(),
                'date' => $res->getDateReservation()->format('Y-m-d H:i:s'),
                'status' => $res->getStatus(),
            ];
        }
        return $this->json($data);
    }
}