const https = require('https');
const http = require('http');
const fs = require('fs');
const path = require('path');
const { URL } = require('url');

const BASE_URL = 'http://localhost:10030';
const OUTPUT_DIR = path.join(__dirname, 'dist');
const visited = new Set();
const queue = [];

// Pages to crawl
const pagesToCrawl = [
  '/',
  '/about-us/',
  '/our-services/',
  '/trainers/',
  '/caretakers/',
  '/careers/',
  '/service-area/',
  '/privacy/',
  '/blog/',
  '/blog/service-dog-benefits/',
  '/blog/dog-training-signs/',
  '/blog/exotic-pet-care-guide/',
];

function ensureDir(filePath) {
  const dir = path.dirname(filePath);
  if (!fs.existsSync(dir)) {
    fs.mkdirSync(dir, { recursive: true });
  }
}

function sanitizePath(urlPath) {
  if (!urlPath || urlPath === '/') return 'index.html';

  // Remove query strings
  urlPath = urlPath.split('?')[0];

  // Remove leading slash
  let cleaned = urlPath.replace(/^\/+/, '');

  // If it ends with /, add index.html
  if (cleaned.endsWith('/')) {
    cleaned += 'index.html';
  } else if (!path.extname(cleaned)) {
    // If no extension, it's a page, add /index.html
    cleaned += '/index.html';
  }

  return cleaned;
}

function sanitizeAssetPath(assetUrl) {
  // Remove query strings from asset URLs
  return assetUrl.split('?')[0];
}

function downloadFile(url, outputPath) {
  return new Promise((resolve, reject) => {
    ensureDir(outputPath);

    const protocol = url.startsWith('https') ? https : http;
    const file = fs.createWriteStream(outputPath);

    protocol.get(url, (response) => {
      if (response.statusCode === 301 || response.statusCode === 302) {
        const redirectUrl = response.headers.location;
        if (redirectUrl.startsWith('http')) {
          return downloadFile(redirectUrl, outputPath).then(resolve).catch(reject);
        } else {
          const newUrl = new URL(redirectUrl, url).href;
          return downloadFile(newUrl, outputPath).then(resolve).catch(reject);
        }
      }

      if (response.statusCode !== 200) {
        file.close();
        fs.unlink(outputPath, () => {});
        return resolve(null);
      }

      response.pipe(file);

      file.on('finish', () => {
        file.close();
        resolve(outputPath);
      });
    }).on('error', (err) => {
      file.close();
      fs.unlink(outputPath, () => {});
      reject(err);
    });
  });
}

async function processHtml(html, pageUrl) {
  // Replace localhost URLs with relative paths
  let processed = html;

  // Replace absolute URLs
  processed = processed.replace(/http:\/\/localhost:10030\//g, '/');

  // Fix wp-content paths
  processed = processed.replace(/\/wp-content\//g, '/wp-content/');

  return processed;
}

async function crawlPage(urlPath) {
  const fullUrl = BASE_URL + urlPath;

  if (visited.has(urlPath)) {
    return;
  }

  visited.add(urlPath);
  console.log(`Crawling: ${urlPath}`);

  try {
    const response = await fetch(fullUrl);

    if (!response.ok) {
      console.log(`  ✗ Failed: ${response.status}`);
      return;
    }

    const html = await response.text();
    const processedHtml = await processHtml(html, urlPath);

    const outputPath = path.join(OUTPUT_DIR, sanitizePath(urlPath));
    ensureDir(outputPath);
    fs.writeFileSync(outputPath, processedHtml);
    console.log(`  ✓ Saved: ${sanitizePath(urlPath)}`);

    // Extract and download assets
    const cssRegex = /<link[^>]+href=["']([^"']+\.css[^"']*)["']/g;
    const jsRegex = /<script[^>]+src=["']([^"']+\.js[^"']*)["']/g;
    const imgRegex = /<img[^>]+src=["']([^"']+)["']/g;
    const videoRegex = /<(?:video|source)[^>]+src=["']([^"']+\.(?:mp4|webm|ogg)[^"']*)["']/gi;

    let match;

    // Download CSS files
    while ((match = cssRegex.exec(html)) !== null) {
      const cssUrl = match[1];
      if (cssUrl.includes('localhost:10030') || cssUrl.startsWith('/')) {
        const fullCssUrl = cssUrl.startsWith('http') ? cssUrl : BASE_URL + cssUrl;
        const cssPath = sanitizeAssetPath(cssUrl.replace(BASE_URL, '').replace(/^\/+/, ''));
        const outputCssPath = path.join(OUTPUT_DIR, cssPath);

        try {
          await downloadFile(fullCssUrl, outputCssPath);
          console.log(`  ✓ CSS: ${cssPath}`);
        } catch (err) {
          console.log(`  ✗ CSS failed: ${cssPath}`);
        }
      }
    }

    // Download JS files
    while ((match = jsRegex.exec(html)) !== null) {
      const jsUrl = match[1];
      if (jsUrl.includes('localhost:10030') || jsUrl.startsWith('/')) {
        const fullJsUrl = jsUrl.startsWith('http') ? jsUrl : BASE_URL + jsUrl;
        const jsPath = sanitizeAssetPath(jsUrl.replace(BASE_URL, '').replace(/^\/+/, ''));
        const outputJsPath = path.join(OUTPUT_DIR, jsPath);

        try {
          await downloadFile(fullJsUrl, outputJsPath);
          console.log(`  ✓ JS: ${jsPath}`);
        } catch (err) {
          console.log(`  ✗ JS failed: ${jsPath}`);
        }
      }
    }

    // Download images
    while ((match = imgRegex.exec(html)) !== null) {
      const imgUrl = match[1];
      if (imgUrl.includes('localhost:10030') || (imgUrl.startsWith('/') && !imgUrl.startsWith('//'))) {
        const fullImgUrl = imgUrl.startsWith('http') ? imgUrl : BASE_URL + imgUrl;
        const imgPath = sanitizeAssetPath(imgUrl.replace(BASE_URL, '').replace(/^\/+/, ''));
        const outputImgPath = path.join(OUTPUT_DIR, imgPath);

        try {
          await downloadFile(fullImgUrl, outputImgPath);
          console.log(`  ✓ IMG: ${imgPath}`);
        } catch (err) {
          console.log(`  ✗ IMG failed: ${imgPath}`);
        }
      }
    }

    // Download videos
    while ((match = videoRegex.exec(html)) !== null) {
      const videoUrl = match[1];
      if (videoUrl.includes('localhost:10030') || (videoUrl.startsWith('/') && !videoUrl.startsWith('//'))) {
        const fullVideoUrl = videoUrl.startsWith('http') ? videoUrl : BASE_URL + videoUrl;
        const videoPath = sanitizeAssetPath(videoUrl.replace(BASE_URL, '').replace(/^\/+/, ''));
        const outputVideoPath = path.join(OUTPUT_DIR, videoPath);

        try {
          await downloadFile(fullVideoUrl, outputVideoPath);
          console.log(`  ✓ VIDEO: ${videoPath}`);
        } catch (err) {
          console.log(`  ✗ VIDEO failed: ${videoPath}`);
        }
      }
    }

  } catch (error) {
    console.error(`Error crawling ${urlPath}:`, error.message);
  }
}

async function main() {
  console.log('Starting static site export...\n');

  // Create output directory
  if (!fs.existsSync(OUTPUT_DIR)) {
    fs.mkdirSync(OUTPUT_DIR, { recursive: true });
  }

  // Crawl all pages
  for (const page of pagesToCrawl) {
    await crawlPage(page);
  }

  console.log('\n✓ Export complete!');
  console.log(`Static files saved to: ${OUTPUT_DIR}`);
}

main().catch(console.error);
