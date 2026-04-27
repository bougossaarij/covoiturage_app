<?php
require 'vendor/autoload.php';

use App\Entity\User;
use Doctrine\ORM\EntityManager;

$kernel = new \Symfony\Component\HttpKernel\DependencyInjection\ServiceAwareHttpKernel();

// Bootstrap Doctrine
$dotenv = new \Symfony\Component\Dotenv\Dotenv();
$dotenv->loadEnv('.env');

$container = require 'config/bootstrap.php';
$em = $container->get('doctrine')->getManager();

// Find user with ID 3
$user = $em->getRepository(User::class)->find(3);

if ($user) {
    $roles = $user->getRoles();
    if (!in_array('ROLE_ADMIN', $roles)) {
        $user->setRoles(['ROLE_ADMIN']);
        $em->flush();
        echo "ROLE_ADMIN added to user {$user->getId()}\n";
    } else {
        echo "User already has ROLE_ADMIN\n";
    }
} else {
    echo "User not found\n";
}
?>
