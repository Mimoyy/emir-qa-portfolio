/**
 * SkillIcons integration utility
 * Maps technology & QA strings to SkillIcons CDN icons with neon SVG initials fallback.
 */
const TECH_ICON_MAP = {
    'c++': 'cpp',
    'cpp': 'cpp',
    'c#': 'cs',
    'csharp': 'cs',
    'c': 'c',
    'javascript': 'js',
    'js': 'js',
    'typescript': 'ts',
    'ts': 'ts',
    'python': 'py',
    'py': 'py',
    'php': 'php',
    'html': 'html',
    'html5': 'html',
    'css': 'css',
    'css3': 'css',
    'sass': 'sass',
    'scss': 'sass',
    'tailwind': 'tailwind',
    'tailwindcss': 'tailwind',
    'tailwind css': 'tailwind',
    'bootstrap': 'bootstrap',
    'react': 'react',
    'react.js': 'react',
    'reactjs': 'react',
    'vue': 'vue',
    'vue.js': 'vue',
    'vuejs': 'vue',
    'next': 'nextjs',
    'next.js': 'nextjs',
    'nextjs': 'nextjs',
    'angular': 'angular',
    'svelte': 'svelte',
    'node': 'nodejs',
    'node.js': 'nodejs',
    'nodejs': 'nodejs',
    'express': 'express',
    'express.js': 'express',
    'laravel': 'laravel',
    'django': 'django',
    'flask': 'flask',
    'fastapi': 'fastapi',
    'mysql': 'mysql',
    'sql': 'mysql',
    'sql validation': 'mysql',
    'sql normalization': 'mysql',
    'postgres': 'postgres',
    'postgresql': 'postgres',
    'sqlite': 'sqlite',
    'mongodb': 'mongodb',
    'redis': 'redis',
    'firebase': 'firebase',
    'supabase': 'supabase',
    'docker': 'docker',
    'git': 'git',
    'github': 'github',
    'gitlab': 'gitlab',
    'bash': 'bash',
    'linux': 'linux',
    'ubuntu': 'ubuntu',
    'figma': 'figma',
    'vscode': 'vscode',
    'vs code': 'vscode',
    'visual studio code': 'vscode',
    'postman': 'postman',
    'selenium': 'selenium',
    'jest': 'jest',
    'cypress': 'cypress',
    'java': 'java',
    'kotlin': 'kotlin',
    'dart': 'dart',
    'flutter': 'flutter',
    'aws': 'aws',
    'azure': 'azure',
    'vercel': 'vercel',
    'netlify': 'netlify'
};

function getSkillIconName(name) {
    if (!name) return '';
    const clean = name.trim().toLowerCase();
    if (TECH_ICON_MAP[clean]) {
        return TECH_ICON_MAP[clean];
    }
    const slug = clean.replace(/[^a-z0-9]/g, '');
    if (TECH_ICON_MAP[slug]) {
        return TECH_ICON_MAP[slug];
    }
    return '';
}

function getSkillIconUrl(name, customIcon = '') {
    if (customIcon && customIcon.trim()) {
        const custom = customIcon.trim();
        if (custom.startsWith('http://') || custom.startsWith('https://')) {
            return custom;
        }
        return `https://skillicons.dev/icons?i=${encodeURIComponent(custom.toLowerCase())}&theme=dark`;
    }
    const iconSlug = getSkillIconName(name);
    if (!iconSlug) {
        return createInitialsSvgUri(name);
    }
    return `https://skillicons.dev/icons?i=${encodeURIComponent(iconSlug)}&theme=dark`;
}

function createInitialsSvgUri(techName) {
    const words = String(techName || 'QA').trim().split(/\s+/).filter(Boolean);
    const initials = words.length > 1
        ? words.map(w => w[0]).join('').slice(0, 3).toUpperCase()
        : String(techName || 'QA').slice(0, 3).toUpperCase();

    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
        <rect width="32" height="32" rx="7" fill="#0f766e"/>
        <text x="50%" y="54%" font-family="monospace" font-size="10" font-weight="bold" fill="#ffffff" dominant-baseline="middle" text-anchor="middle">${initials}</text>
    </svg>`;
    return 'data:image/svg+xml;utf8,' + encodeURIComponent(svg);
}

function handleSkillIconError(imgElement, techName) {
    imgElement.onerror = null;
    imgElement.src = createInitialsSvgUri(techName);
}

if (typeof window !== 'undefined') {
    window.TECH_ICON_MAP = TECH_ICON_MAP;
    window.getSkillIconName = getSkillIconName;
    window.getSkillIconUrl = getSkillIconUrl;
    window.handleSkillIconError = handleSkillIconError;
}
