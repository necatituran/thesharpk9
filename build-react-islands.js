const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

console.log('Building React Islands...');

try {
    // Run the build command
    execSync('cd react-islands && npm run build', { stdio: 'inherit' });

    console.log('Build completed successfully!');
} catch (error) {
    console.error('Build failed:', error.message);
    process.exit(1);
}