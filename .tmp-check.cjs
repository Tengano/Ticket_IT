const fs = require('fs');

const jsPath = 'public/build/assets/app-Co-7HB2c.js';
const js = fs.readFileSync(jsPath, 'utf8');
console.log('JS length:', js.length);
console.log('contains Alpine:', js.includes('Alpine'));
console.log('contains alpine:', js.toLowerCase().includes('alpine'));
console.log('contains x-data:', js.includes('x-data'));
console.log('head:', JSON.stringify(js.slice(0, 240)));

const composer = fs.readFileSync('composer.json', 'utf8');
console.log('composer has livewire:', /livewire/i.test(composer));

const app = fs.readFileSync('resources/js/app.js', 'utf8');
console.log('app.js:', JSON.stringify(app));
