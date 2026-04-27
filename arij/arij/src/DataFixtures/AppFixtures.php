<?php

namespace App\DataFixtures;

use App\Entity\Task;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Fixtures pour initialiser la base de données avec des données de test.
 *
 * Commande : php bin/console doctrine:fixtures:load
 * Installer : composer require --dev doctrine/doctrine-fixtures-bundle
 */
class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // ── Créer le Manager ────────────────────────────────────────────────
        $manager1 = new User();
        $manager1->setUsername('manager');
        $manager1->setEmail('manager@taskcollab.com');
        $manager1->setRoles(['ROLE_MANAGER']);
        $manager1->setPassword($this->hasher->hashPassword($manager1, 'manager123'));
        $manager->persist($manager1);

        // ── Créer des Collaborateurs ─────────────────────────────────────────
        $collabs = [];
        $collaboratorsData = [
            ['alice',   'alice@taskcollab.com'],
            ['bob',     'bob@taskcollab.com'],
            ['charlie', 'charlie@taskcollab.com'],
        ];

        foreach ($collaboratorsData as [$username, $email]) {
            $user = new User();
            $user->setUsername($username);
            $user->setEmail($email);
            $user->setRoles(['ROLE_USER']);
            $user->setPassword($this->hasher->hashPassword($user, 'collab123'));
            $manager->persist($user);
            $collabs[] = $user;
        }

        // ── Créer des Tâches de démonstration ───────────────────────────────
        $tasksData = [
            ['Rédiger le cahier des charges', 'Définir les besoins fonctionnels du projet.', 'done',        'high',   $collabs[0], '-10 days'],
            ['Maquettes UI/UX',               'Créer les maquettes Figma pour toutes les pages.',            'done',        'high',   $collabs[0], '-5 days'],
            ['Mise en place CI/CD',            'Configurer GitHub Actions pour le déploiement.',             'in_progress', 'medium', $collabs[1], '+5 days'],
            ['Tests unitaires',                'Écrire les tests PHPUnit pour les entités.',                 'in_progress', 'high',   $collabs[1], '+3 days'],
            ['Documentation API',              'Documenter tous les endpoints REST avec Swagger.',           'todo',        'medium', $collabs[2], '+10 days'],
            ['Optimisation base de données',   'Ajouter des index sur les colonnes fréquemment requêtées.', 'todo',        'low',    $collabs[2], '+15 days'],
            ['Rapport mensuel',                'Préparer le rapport d\'avancement pour la direction.',      'todo',        'high',   $collabs[0], '+2 days'],
            ['Correction bugs sprint 1',       'Résoudre les bugs remontés lors de la recette.',            'in_progress', 'high',   $collabs[1], '-2 days'],  // en retard
        ];

        foreach ($tasksData as [$title, $desc, $status, $priority, $assignedTo, $dueDateOffset]) {
            $task = new Task();
            $task->setTitle($title);
            $task->setDescription($desc);
            $task->setStatus($status);
            $task->setPriority($priority);
            $task->setAssignedTo($assignedTo);
            $task->setCreatedBy($manager1);
            $task->setDueDate(new \DateTime($dueDateOffset));
            $task->setCreatedAt(new \DateTime('-' . rand(1, 30) . ' days'));
            $manager->persist($task);
        }

        $manager->flush();

        echo "\n✅ Fixtures chargées avec succès !\n";
        echo "─────────────────────────────────\n";
        echo "👤 Manager    : manager / manager123\n";
        echo "👤 Collabo 1  : alice   / collab123\n";
        echo "👤 Collabo 2  : bob     / collab123\n";
        echo "👤 Collabo 3  : charlie / collab123\n";
        echo "─────────────────────────────────\n";
    }
}
