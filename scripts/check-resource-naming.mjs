import fs from 'node:fs';
import path from 'node:path';

const root = path.resolve('resources', 'js');
const violations = [];

function isPascalCase(name) {
    return /^[A-Z][A-Za-z0-9]*$/.test(name);
}

function isCamelCase(name) {
    return /^[a-z][A-Za-z0-9]*$/.test(name);
}

function walk(currentDir) {
    const entries = fs.readdirSync(currentDir, { withFileTypes: true });

    for (const entry of entries) {
        const fullPath = path.join(currentDir, entry.name);
        const relativePath = path.relative(process.cwd(), fullPath);

        if (entry.name === '.DS_Store') {
            violations.push(`Forbidden file: ${relativePath}`);
            continue;
        }

        if (entry.name.includes(' ')) {
            violations.push(`Space in name: ${relativePath}`);
        }

        if (entry.isDirectory()) {
            if (entry.name.toLowerCase() !== entry.name) {
                violations.push(`Directory must be lowercase: ${relativePath}`);
            }
            walk(fullPath);
            continue;
        }

        if (!entry.isFile()) {
            continue;
        }

        if (entry.name.endsWith('.vue')) {
            const baseName = entry.name.replace(/\.vue$/, '');
            if (!isPascalCase(baseName)) {
                violations.push(`Vue component must be PascalCase: ${relativePath}`);
            }
            continue;
        }

        if (entry.name.endsWith('.ts') && !entry.name.endsWith('.d.ts')) {
            const baseName = entry.name.replace(/\.ts$/, '');
            if (!isCamelCase(baseName)) {
                violations.push(`TypeScript file must be camelCase: ${relativePath}`);
            }
        }
    }
}

if (!fs.existsSync(root)) {
    console.error('Expected resources/js directory was not found.');
    process.exit(1);
}

walk(root);

if (violations.length > 0) {
    console.error('Resource naming convention violations found:\n');
    for (const violation of violations) {
        console.error(`- ${violation}`);
    }
    console.error(`\nTotal violations: ${violations.length}`);
    process.exit(1);
}

console.log('Resource naming conventions check passed.');
