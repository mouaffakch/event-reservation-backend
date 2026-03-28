<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ReservationController extends AbstractController
{
    #[Route('/reserve/{id}', name: 'app_reserve_event')]
    public function reserver(Event $event, EntityManagerInterface $em): Response
    {
        
        $user = $this->getUser();

        
        if (!$user) {
            $this->addFlash('danger', 'Connectez-vous pour réserver !');
            return $this->redirectToRoute('app_login');
        }

       
        $reservation = new Reservation();
        $reservation->setEvenement($event); 
        $reservation->setUser($user);

       
        $em->persist($reservation);
        $em->flush();

        
        $this->addFlash('success', 'Place réservée avec succès !');

        return $this->redirectToRoute('app_event_index');
    }
    #[Route('/reservation/delete/{id}', name: 'app_reservation_delete', methods: ['POST', 'GET'])]
public function delete(Reservation $reservation, EntityManagerInterface $em): Response
{
    // Sécurité : Vérifier que c'est bien la réservation de l'utilisateur connecté
    if ($reservation->getUser() === $this->getUser()) {
        $em->remove($reservation);
        $em->flush();
        $this->addFlash('success', 'Réservation annulée.');
    }

    return $this->redirectToRoute('app_my_reservations');
}
    #[Route('/mes-reservations', name: 'app_my_reservations')]
public function mesReservations(): Response
{
    $user = $this->getUser();
    
    return $this->render('reservation/mes_reservations.html.twig', [
        'reservations' => $user->getReservations(),
    ]);
}
#[Route('/mes-reservations', name: 'app_my_reservations')]
public function index(ReservationRepository $repo): Response
{
    return $this->render('reservation/index.html.twig', [
        'reservations' => $repo->findAll(), 
    ]);
}
}