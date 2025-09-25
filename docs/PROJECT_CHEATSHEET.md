# Project Cheatsheet: WordPress Theme with React Islands and Vite

## 1. Project Overview

This project is a WordPress theme leveraging React Islands for interactive components and Vite for a fast development experience and optimized builds. The goal is to provide a modern, performant, and maintainable frontend for WordPress.

## 2. Setup

### Prerequisites

- Node.js (LTS)
- npm or yarn
- PHP (7.4+)
- Composer
- WordPress installation

### Installation Steps

1. Clone the repository into your WordPress themes directory:
   ```bash
   git clone [repo-url] wp-content/themes/petcare-wp-theme
   ```
2. Navigate to the theme directory:
   ```bash
   cd wp-content/themes/petcare-wp-theme
   ```
3. Install PHP dependencies (if any, using Composer):
   ```bash
   composer install
   ```
4. Install JavaScript dependencies for the theme:
   ```bash
   npm install
   ```
5. Navigate to the React Islands directory and install its dependencies:
   ```bash
   cd react-islands
   npm install
   ```
6. Return to the theme root:
   ```bash
   cd ..
   ```

## 3. Development

### Starting Development Servers

- **WordPress (PHP):** Ensure your local WordPress environment is running (e.g., MAMP, Local by Flywheel, Docker).
- **Vite (React Islands):**
  ```bash
  cd react-islands
  npm run dev
  ```
  This will start the Vite development server, enabling hot module replacement for React components.

### Building for Production

- **React Islands:**
  ```bash
  cd react-islands
  npm run build
  ```
  This will compile and optimize your React Islands for production. The output will be placed in the `build` directory within `react-islands`.
- **Theme Assets (SCSS/JS):**
  ```bash
  npm run build-theme-assets
  ```
  (Assuming a script exists for compiling SCSS and other theme-specific assets)

## 4. Deployment

1. Build all production assets (React Islands and theme assets).
2. Sync the entire `wp-content/themes/petcare-wp-theme` directory to your production server.
3. Activate the theme in the WordPress admin panel.

## 5. Common Commands

- `npm install`: Install theme dependencies.
- `cd react-islands && npm install`: Install React Islands dependencies.
- `cd react-islands && npm run dev`: Start Vite development server for React Islands.
- `cd react-islands && npm run build`: Build React Islands for production.
- `npm run build-theme-assets`: Build theme-specific assets (e.g., SCSS to CSS).
