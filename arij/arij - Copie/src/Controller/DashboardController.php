<?php

namespace App\Controller;

use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard_index')]
    public function index(TaskRepository $taskRepo, UserRepository $userRepo): Response
    {
        $user = $this->getUser();

        // Statistiques globales (Manager) ou personnelles (Collaborateur)
        if ($this->isGranted('ROLE_MANAGER')) {
            $allTasks    = $taskRepo->findAll();
            $recentTasks = $taskRepo->findBy([], ['createdAt' => 'DESC'], 5);
        } else {
            $allTasks    = $taskRepo->findBy(['assignedTo' => $user]);
            $recentTasks = $taskRepo->findBy(['assignedTo' => $user], ['createdAt' => 'DESC'], 5);
        }

        $stats = [
            'total'          => count($allTasks),
            'inProgress'     => count(array_filter($allTasks, fn($t) => $t->getStatus() === 'in_progress')),
            'done'           => count(array_filter($allTasks, fn($t) => $t->getStatus() === 'done')),
            'users'          => $this->isGranted('ROLE_MANAGER') ? count($userRepo->findAll()) : 0,
            'highPriority'   => count(array_filter($allTasks, fn($t) => $t->getPriority() === 'high')),
            'mediumPriority' => count(array_filter($allTasks, fn($t) => $t->getPriority() === 'medium')),
            'lowPriority'    => count(array_filter($allTasks, fn($t) => $t->getPriority() === 'low')),
        ];

        return $this->render('dashboard/index.html.twig', [
            'stats'       => $stats,
            'recentTasks' => $recentTasks,
        ]);
    }

    #[Route('/reports', name: 'report_index')]
    #[IsGranted('ROLE_MANAGER')]
    public function reports(TaskRepository $taskRepo, UserRepository $userRepo): Response
    {
        return $this->render('dashboard/reports.html.twig', [
            'tasks' => $taskRepo->findAll(),
            'users' => $userRepo->findAll(),
        ]);
    }
}
