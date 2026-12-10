// Copia las fuentes de node_modules a public/assets/fonts para servirlas sin CDN
import { cpSync, mkdirSync } from 'node:fs';

const destino = 'public/assets/fonts';
const fuentes = {
    'figtree-latin.woff2': '@fontsource-variable/figtree/files/figtree-latin-wght-normal.woff2',
    'figtree-latin-ext.woff2': '@fontsource-variable/figtree/files/figtree-latin-ext-wght-normal.woff2',
    'bricolage-latin.woff2': '@fontsource-variable/bricolage-grotesque/files/bricolage-grotesque-latin-opsz-normal.woff2',
    'bricolage-latin-ext.woff2': '@fontsource-variable/bricolage-grotesque/files/bricolage-grotesque-latin-ext-opsz-normal.woff2',
};

mkdirSync(destino, { recursive: true });
for (const [nombre, origen] of Object.entries(fuentes)) {
    cpSync(`node_modules/${origen}`, `${destino}/${nombre}`);
    console.log('✓', `${destino}/${nombre}`);
}