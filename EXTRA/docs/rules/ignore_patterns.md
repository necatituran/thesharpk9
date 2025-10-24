# File Read/Write Scope and Ignore Patterns

## 1. Write Access Scope (Recursive)

- `react-islands/**`: All files within the `react-islands` directory and its subdirectories.
- `assets/**`: All files within the `assets` directory and its subdirectories.
- `docs/**`: All files within the `docs` directory and its subdirectories.
- `memory/**`: All files within the `memory` directory and its subdirectories.

## 2. Read Allow Patterns (Recursive)

- `react-islands/**`: All files within the `react-islands` directory and its subdirectories.
- `assets/scss/**`: All SCSS files within the `assets/scss` directory and its subdirectories.
- `assets/css/islands_patch.css`: The specific CSS file for React Islands patches.
- `docs/**`: All files within the `docs` directory and its subdirectories.
- `rules/**`: All files within the `rules` directory and its subdirectories.
- Theme root PHP templates (e.g., `index.php`, `front-page.php`, `page.php`, `single.php`, `header.php`, `footer.php`, `functions.php`): These are allowed if needed for understanding mounting points or theme integration.

## 3. Read Deny Patterns (Skip & List Filename if Encountered)

- `node_modules/**`: Exclude all `node_modules` directories.
- `dist/**`: Exclude all `dist` (distribution) directories.
- `.git/**`: Exclude all Git-related files and directories.
- `.cache/**`: Exclude all cache directories.
- `assets/css/main.css`: This is a compiled CSS bundle; rely on SCSS sources for modifications.
- `assets/images/**`: Exclude all image files within the `assets/images` directory.
- `assets/videos/**`: Exclude all video files within the `assets/videos` directory.
- `**/*.map`: Exclude all source map files.
- `**/package-lock.json`: Exclude all `package-lock.json` files.
- `hero-demo-*.html`: Exclude specific HTML demo files.
- `page-hero-demo.php`: Exclude specific PHP demo page files.
- `temp.php`: Exclude temporary PHP files.
- Any file > 512 KB: Exclude files exceeding this size limit to manage token consumption.
- Binary/large assets: `*.png`, `*.jpg`, `*.webp`, `*.mp4`, `*.pdf`, `*.zip`: Exclude common binary and large asset file types.
