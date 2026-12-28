import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const exportPhp = fs.readFileSync(path.join(root, 'app/Console/Commands/ExportStatic.php'), 'utf8');
const routes = [...exportPhp.matchAll(/'(\/[^']*)'\s*=>\s*'([^']+)'/g)].map((m) => ({ route: m[1], out: m[2] }));

if (!routes.some((r) => r.route === '/documents')) {
  console.error('FAIL: /documents missing from ExportStatic.php');
  process.exit(1);
}

for (const asset of ['public/css/site.css', 'public/js/looks-carousel.js', 'public/js/docs-hub.js']) {
  if (!fs.existsSync(path.join(root, asset))) {
    console.error('FAIL: missing required asset', asset);
    process.exit(1);
  }
}

console.log(`STATIC ROUTE CHECK OK (${routes.length} routes, 3 core assets verified).`);
