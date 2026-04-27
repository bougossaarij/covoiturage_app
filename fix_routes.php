<?php

$dir = __DIR__ . '/src/Controller';
$files = scandir($dir);

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
        continue;
    }
    
    $path = $dir . '/' . $file;
    $content = file_get_contents($path);
    
    $content = str_replace(
        'use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;',
        "use Symfony\Component\Security\Http\Attribute\IsGranted;",
        $content
    );
    
    // Class level IsGranted
    $content = preg_replace(
        '/\/\*\*.*?\@IsGranted\(\"([^\"]+)\"\).*?\*\/\s*class/s',
        "#[IsGranted('$1')]\nclass",
        $content
    );

    // Method level Route
    $content = preg_replace_callback(
        '/\/\*\*.*?\*\/\s+public function/s',
        function ($matches) {
            $docblock = $matches[0];
            
            if (preg_match('/\@Route\(\s*"([^"]+)"(?:,\s*name="([^"]+)")?(?:,\s*methods=\{([^}]+)\})?\s*\)/', $docblock, $routeMatch)) {
                $path = $routeMatch[1];
                $name = isset($routeMatch[2]) ? $routeMatch[2] : null;
                $methods = isset($routeMatch[3]) ? $routeMatch[3] : null;
                
                $parts = ["'$path'"];
                if ($name) $parts[] = "name: '$name'";
                if ($methods) {
                    $methods = str_replace('"', "'", $methods);
                    $parts[] = "methods: [$methods]";
                }
                
                $attr = "#[Route(" . implode(', ', $parts) . ")]";
                
                $new_docblock = preg_replace('/\s*\*\s*\@Route[^\n]+\n/', "\n", $docblock);
                
                return $new_docblock . $attr . "\n    public function";
            }
            return $docblock;
        },
        $content
    );
    
    // Class level Route
    $content = preg_replace(
        '/\/\*\*.*?\@Route\(\"([^\"]+)\"\).*?\*\/\s*(#\[IsGranted[^\]]+\]\s*)?class/s',
        "#[Route('$1')]\n$2class",
        $content
    );

    file_put_contents($path, $content);
}

echo "Converted all controllers\n";
