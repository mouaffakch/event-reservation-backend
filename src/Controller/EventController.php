<?php
namespace App\Controller;

use App\Entity\Event;
use App\Entity\Reservation;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/events')]
class EventController extends AbstractController
{
    // Liste tous les événements
    #[Route('', name: 'api_event_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $query = $em->createQuery('SELECT e.id, e.title, e.description, e.price, e.eventDate FROM App\Entity\Event e');
        $events = $query->getArrayResult();

        $data = [];
        foreach ($events as $event) {
            $data[] = [
                'id' => $event['id'],
                'title' => $event['title'],
                'description' => $event['description'],
                'price' => $event['price'],
                'date' => $event['eventDate'] instanceof \DateTimeInterface
                    ? $event['eventDate']->format('Y-m-d H:i')
                    : null,
            ];
        }
        return $this->json($data);
    }

    // Détail d'un événement
    #[Route('/{id}', name: 'api_event_show', methods: ['GET'])]
    public function show(Event $event): JsonResponse
    {
        return $this->json([
            'id' => $event->getId(),
            'title' => $event->getTitle(),
            'description' => $event->getDescription(),
            'price' => $event->getPrice(),
            'date' => $event->getEventDate()?->format('Y-m-d H:i'),
        ]);
    }

    // Créer un événement (admin)
    #[Route('', name: 'api_event_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $event = new Event();
        $event->setTitle($data['title']);
        $event->setDescription($data['description']);
        $event->setPrice($data['price']);
        $event->setEventDate(new \DateTime($data['date']));

        $em->persist($event);
        $em->flush();

        return $this->json(['message' => 'Événement créé !', 'id' => $event->getId()], 201);
    }

    // Modifier un événement (admin)
    #[Route('/{id}', name: 'api_event_edit', methods: ['PUT'])]
    public function edit(Event $event, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['title'])) $event->setTitle($data['title']);
        if (isset($data['description'])) $event->setDescription($data['description']);
        if (isset($data['price'])) $event->setPrice($data['price']);
        if (isset($data['date'])) $event->setEventDate(new \DateTime($data['date']));

        $em->flush();
        return $this->json(['message' => 'Événement modifié !']);
    }

    // Supprimer un événement (admin)
    #[Route('/{id}', name: 'api_event_delete', methods: ['DELETE'])]
    public function delete(Event $event, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($event);
        $em->flush();
        return $this->json(['message' => 'Événement supprimé !']);
    }

    // Réservations d'un événement (admin)
    #[Route('/{id}/reservations', name: 'api_event_reservations', methods: ['GET'])]
    public function getReservations(Event $event): JsonResponse
    {
        $data = [];
        foreach ($event->getReservations() as $res) {
            $data[] = [
                'id' => $res->getId(),
                'user' => $res->getUser()->getEmail(),
                'date' => $res->getDateReservation()->format('Y-m-d H:i:s'),
                'num' => $res->getNumReservation(),
                'status' => $res->getStatus(),
            ];
        }
        return $this->json($data);
    }
}