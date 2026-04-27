<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:add-admin-role',
    description: 'Add or remove ROLE_ADMIN from a user',
)]
class AddAdminRoleCommand extends Command
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('user-id', InputArgument::REQUIRED, 'The ID of the user')
            ->addOption('remove', 'r', InputOption::VALUE_NONE, 'Remove ROLE_ADMIN instead of adding');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $userId = $input->getArgument('user-id');
        $remove = $input->getOption('remove');

        $user = $this->entityManager->getRepository(User::class)->find($userId);

        if (!$user) {
            $io->error("User with ID {$userId} not found.");
            return Command::FAILURE;
        }

        $roles = $user->getRoles();
        
        if ($remove) {
            if (!in_array('ROLE_ADMIN', $roles)) {
                $io->warning("User does not have ROLE_ADMIN.");
                return Command::SUCCESS;
            }
            $roles = array_filter($roles, fn($role) => $role !== 'ROLE_ADMIN');
            $user->setRoles($roles);
            $this->entityManager->flush();
            $io->success("ROLE_ADMIN removed from user {$user->getPrenom()} {$user->getNom()}");
        } else {
            if (in_array('ROLE_ADMIN', $roles)) {
                $io->warning("User already has ROLE_ADMIN.");
                return Command::SUCCESS;
            }
            $user->setRoles(['ROLE_ADMIN']);
            $this->entityManager->flush();
            $io->success("ROLE_ADMIN added to user {$user->getPrenom()} {$user->getNom()}");
        }
        
        return Command::SUCCESS;
    }
}
