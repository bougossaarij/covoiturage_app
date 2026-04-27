import os
import re

controllers_dir = 'src/Controller'

for filename in os.listdir(controllers_dir):
    if not filename.endswith('.php'):
        continue
    filepath = os.path.join(controllers_dir, filename)
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    # If it already uses attributes #[Route, skip or process anyway
    # Replace use Sensio\... with use Symfony\Component\Security\Http\Attribute\IsGranted;
    content = content.replace(
        'use Sensio\\Bundle\\FrameworkExtraBundle\\Configuration\\IsGranted;',
        'use Symfony\\Component\\Security\\Http\\Attribute\\IsGranted;'
    )

    # Replace class-level @Route("/...")
    # /**
    #  * @Route("/covoiturage")
    #  * @IsGranted("ROLE_USER")
    #  */
    # we can just use regex for all @Route
    
    # 1. Class level IsGranted
    content = re.sub(
        r'/\*\*(?:\s*\*\s*)*@IsGranted\(\"([^\"]+)\"\)(?:\s*\*\s*)*\*/\s*class',
        r'#[IsGranted(\'\1\')]\nclass',
        content
    )

    # 2. Extract methods @Route
    # /**
    #  * @Route("/...", name="...", methods={"GET"})
    #  */
    
    def replacer(match):
        docblock = match.group(0)
        
        # Extract Route parts
        route_match = re.search(r'@Route\(\s*"([^"]+)"(?:,\s*name="([^"]+)")?(?:,\s*methods=\{([^}]+)\})?\s*\)', docblock)
        
        if not route_match:
            return docblock # try next or it's just something else
            
        path = route_match.group(1)
        name = route_match.group(2)
        methods = route_match.group(3)
        
        parts = [f"'{path}'"]
        if name:
            parts.append(f"name: '{name}'")
        if methods:
            # methods={"GET","POST"} -> methods: ['GET', 'POST']
            methods = methods.replace('"', "'")
            parts.append(f"methods: [{methods}]")
            
        attr = f"#[Route({', '.join(parts)})]"
        
        # Remove the @Route line from docblock
        new_docblock = re.sub(r'\s*\*\s*@Route[^\n]+\n', '\n', docblock)
        
        # If docblock is now empty it should be removed, but simple approach:
        # just append the attribute after the docblock
        return new_docblock + attr + "\n    public function"

    content = re.sub(r'/\*\*.*?\*/\s+public function', replacer, content, flags=re.DOTALL)
    
    # 3. Class level @Route
    # /**
    #  * @Route("/covoiturage")
    #  */
    content = re.sub(r'/\*\*(?:\s*\*\s*)*@Route\("([^"]+)"\)(?:\s*\*\s*)*\*/\s*(#\[IsGranted[^\]]+\]\s*)?class', r'#[Route(\'\1\')]\n\2class', content)

    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(content)

print("Converted all controllers")
