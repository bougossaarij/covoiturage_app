<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_MANAGER')]
#[Route('/users')]
class UserController extends AbstractController
{
    // ─── LIST ────────────────────────────────────────────────────────────────

    #[Route('', name: 'user_index', methods: ['GET'])]
    public function index(UserRepository $userRepo): Response
    {
        return $this->render('user/index.html.twig', [
            'users' => $userRepo->findAll(),
        ]);
    }

    // ─── NEW ─────────────────────────────────────────────────────────────────

    #[Route('/new', name: 'user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();

        if ($request->isMethod('POST')) {
            $this->hydrateUser($user, $request, $hasher);

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Utilisateur créé avec succès !');
            return $this->redirectToRoute('user_index');
        }

        return $this->render('user/form.html.twig', [
            'user'       => $user,
            'formAction' => $this->generateUrl('user_new'),
        ]);
    }

    // ─── SHOW ────────────────────────────────────────────────────────────────

    #[Route('/{id}', name: 'user_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(User $user): Response
    {
        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }

    // ─── EDIT ────────────────────────────────────────────────────────────────

    #[Route('/{id}/edit', name: 'user_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(Request $request, User $user, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        if ($request->isMethod('POST')) {
            $this->hydrateUser($user, $request, $hasher, changePassword: $request->request->get('password') !== '');

            $em->flush();

            $this->addFlash('success', 'Utilisateur modifié avec succès !');
            return $this->redirectToRoute('user_index');
        }

        return $this->render('user/form.html.twig', [
            'user'       => $user,
            'formAction' => $this->generateUrl('user_edit', ['id' => $user->getId()]),
        ]);
    }

    // ─── DELETE ──────────────────────────────────────────────────────────────

    #[Route('/{id}/delete', name: 'user_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, User $user, EntityManagerInterface $em): Response
    {
        if ($user->getId() === $this->getUser()->getId()) {
            $this->addFlash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            return $this->redirectToRoute('user_index');
        }

        if ($this->isCsrfTokenValid('delete_user' . $user->getId(), $request->request->get('_token'))) {
            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur supprimé.');
        }

        return $this->redirectToRoute('user_index');
    }

    // ─── Helper ──────────────────────────────────────────────────────────────

    private function hydrateUser(
        User $user,
        Request $request,
        UserPasswordHasherInterface $hasher,
        bool $changePassword = true
    ): void {
        $user->setUsername($request->request->get('username'));
        $user->setEmail($request->request->get('email'));

        $role = $request->request->get('role', 'ROLE_USER');
        $user->setRoles([$role]);

        if ($changePassword) {
            $plainPassword = $request->request->get('password');
            if ($plainPassword) {
                $user->setPassword($hasher->hashPassword($user, $plainPassword));
            }
        }
    }
}
