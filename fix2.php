<?php
$files = ['src/Controller/CovoiturageController.php', 'src/Controller/TrajetController.php', 'src/Controller/UtilisateurController.php'];
foreach ($files as $f) {
    if (!file_exists($f)) continue;
    $c = file_get_contents($f);
    $c = preg_replace('/public function#\[Route/m', '#[Route', $c);
    file_put_contents($f, $c);
}
echo "Fixed\n";
