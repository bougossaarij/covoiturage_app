<?php

namespace App\Controller;

use App\Repository\TripRepository;
use App\Repository\UserRepository;
use App\Repository\BookingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    #[Route('/covoiturage_app', name: 'dashboard_alias')]
    public function index(
        UserRepository $userRepository,
        TripRepository $tripRepository,
        BookingRepository $bookingRepository
    ): Response {
        $user = $this->getUser();
        $isAdmin = $this->isGranted('ROLE_ADMIN');

        // 1. Statistiques de base
        if ($isAdmin) {
            $stats = [
                'users_count' => $userRepository->countRegularUsers(),
                'trips_count' => $tripRepository->count([]),
                'bookings_count' => $bookingRepository->count([]),
                'favorites_count' => 0, // Non utilisé pour l'admin
            ];
            $todayTrips = $tripRepository->findBy([], ['id' => 'DESC'], 5);
        } else {
            $stats = [
                'users_count' => $userRepository->countRegularUsers(),
                'trips_count' => $tripRepository->count(['driver' => $user]),
                'bookings_count' => $bookingRepository->count(['passenger' => $user]),
                'favorites_count' => count($user->getFavorites()),
            ];
            // Pour l'utilisateur, afficher ses réservations
            $todayTrips = $bookingRepository->findBy(['passenger' => $user], ['id' => 'DESC'], 5);
        }

        // 2. Données pour le graphique Donut (Réservations)
        $criteria = $isAdmin ? [] : ['passenger' => $user];
        $bookingDistribution = [
            'confirmé' => $bookingRepository->count(array_merge($criteria, ['statut' => 'Confirmé'])),
            'en_attente' => $bookingRepository->count(array_merge($criteria, ['statut' => 'En attente'])),
            'annulé' => $bookingRepository->count(array_merge($criteria, ['statut' => 'Annulé'])),
        ];

        // 3. Données pour le graphique de ligne (Trajets par jour)
        $tripsEvolution = [
            'labels' => ['01/04', '02/04', '03/04', '04/04', '05/04', '06/04', '07/04'],
            'data' => $isAdmin ? [15, 25, 18, 40, 22, 35, 50] : [1, 3, 2, 5, 2, 4, 3]
        ];

        return $this->render('dashboard/index.html.twig', [
            'stats' => $stats,
            'bookingDistribution' => $bookingDistribution,
            'tripsEvolution' => $tripsEvolution,
            'todayTrips' => $todayTrips,
            'isAdminView' => $isAdmin
        ]);
    }
}
