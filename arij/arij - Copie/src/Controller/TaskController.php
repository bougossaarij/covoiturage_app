<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Task;
use App\Repository\TaskRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
#[Route('/tasks')]
class TaskController extends AbstractController
{
    // ─── LIST ────────────────────────────────────────────────────────────────

    #[Route('', name: 'task_index', methods: ['GET'])]
    public function index(Request $request, TaskRepository $taskRepo): Response
    {
        $user     = $this->getUser();
        $search   = $request->query->get('search');
        $status   = $request->query->get('status');
        $priority = $request->query->get('priority');

        // Managers see all tasks; collaborators see only their own
        $criteria = $this->isGranted('ROLE_MANAGER') ? [] : ['assignedTo' => $user];
        if ($status)   $criteria['status']   = $status;
        if ($priority) $criteria['priority'] = $priority;

        $tasks = $taskRepo->findBy($criteria, ['createdAt' => 'DESC']);

        // Simple keyword search on title
        if ($search) {
            $tasks = array_filter($tasks, fn($t) => stripos($t->getTitle(), $search) !== false);
        }

        return $this->render('task/index.html.twig', [
            'tasks' => $tasks,
        ]);
    }

    // ─── NEW ─────────────────────────────────────────────────────────────────

    #[Route('/new', name: 'task_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_MANAGER')]
    public function new(Request $request, EntityManagerInterface $em, UserRepository $userRepo): Response
    {
        $task = new Task();

        if ($request->isMethod('POST')) {
            $this->hydrateTask($task, $request, $userRepo);
            $task->setCreatedBy($this->getUser());

            $em->persist($task);
            $em->flush();

            $this->addFlash('success', 'Tâche créée avec succès !');
            return $this->redirectToRoute('task_index');
        }

        return $this->render('task/form.html.twig', [
            'task'  => $task,
            'users' => $userRepo->findAll(),
        ]);
    }

    // ─── SHOW ────────────────────────────────────────────────────────────────

    #[Route('/{id}', name: 'task_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Task $task): Response
    {
        $this->denyAccessUnlessGranted('view', $task);

        return $this->render('task/show.html.twig', [
            'task' => $task,
        ]);
    }

    // ─── EDIT ────────────────────────────────────────────────────────────────

    #[Route('/{id}/edit', name: 'task_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, Task $task, EntityManagerInterface $em, UserRepository $userRepo): Response
    {
        $this->denyAccessUnlessGranted('edit', $task);

        if ($request->isMethod('POST')) {
            $this->hydrateTask($task, $request, $userRepo);
            $em->flush();

            $this->addFlash('success', 'Tâche mise à jour avec succès !');
            return $this->redirectToRoute('task_index');
        }

        return $this->render('task/form.html.twig', [
            'task'  => $task,
            'users' => $userRepo->findAll(),
        ]);
    }

    // ─── DELETE ──────────────────────────────────────────────────────────────

    #[Route('/{id}/delete', name: 'task_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_MANAGER')]
    public function delete(Request $request, Task $task, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $task->getId(), $request->request->get('_token'))) {
            $em->remove($task);
            $em->flush();
            $this->addFlash('success', 'Tâche supprimée avec succès.');
        }

        return $this->redirectToRoute('task_index');
    }

    // ─── QUICK STATUS CHANGE ─────────────────────────────────────────────────

    #[Route('/{id}/status', name: 'task_status', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function changeStatus(Request $request, Task $task, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('edit', $task);

        if ($this->isCsrfTokenValid('status' . $task->getId(), $request->request->get('_token'))) {
            $status = $request->request->get('status');
            if (in_array($status, ['todo', 'in_progress', 'done'])) {
                $task->setStatus($status);
                $em->flush();
                $this->addFlash('success', 'Statut mis à jour.');
            }
        }

        return $this->redirectToRoute('task_show', ['id' => $task->getId()]);
    }

    // ─── ADD COMMENT ─────────────────────────────────────────────────────────

    #[Route('/{id}/comment', name: 'task_comment', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function addComment(Request $request, Task $task, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('comment' . $task->getId(), $request->request->get('_token'))) {
            $content = trim($request->request->get('content', ''));
            if ($content) {
                $comment = new Comment();
                $comment->setContent($content);
                $comment->setTask($task);
                $comment->setAuthor($this->getUser());

                $em->persist($comment);
                $em->flush();
                $this->addFlash('success', 'Commentaire ajouté.');
            }
        }

        return $this->redirectToRoute('task_show', ['id' => $task->getId()]);
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    private function hydrateTask(Task $task, Request $request, UserRepository $userRepo): void
    {
        $task->setTitle($request->request->get('title'));
        $task->setDescription($request->request->get('description'));
        $task->setStatus($request->request->get('status', 'todo'));
        $task->setPriority($request->request->get('priority', 'medium'));

        $dueDateStr = $request->request->get('dueDate');
        $task->setDueDate($dueDateStr ? new \DateTime($dueDateStr) : null);

        $assignedToId = $request->request->get('assignedTo');
        $task->setAssignedTo($assignedToId ? $userRepo->find($assignedToId) : null);
    }
}
