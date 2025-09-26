# Technical Specification: WordPress Theme with React Islands and Vite

## 1. Architecture Overview

The project follows a hybrid architecture, combining the traditional WordPress theme structure with modern frontend development practices using React and Vite. WordPress handles content management, templating (PHP), and backend logic, while React Islands provide interactive, dynamic components on the frontend. Vite is used for efficient development and optimized bundling of the React components.

### Components

- **WordPress Core:** Standard WordPress installation for content, users, and plugin management.
- **WordPress Theme (PHP):** Handles overall page structure, WordPress loop, and server-side rendering of static content. It acts as the container for React Islands.
- **React Islands:** Small, independent React applications that are "hydrated" on specific HTML elements within the WordPress-rendered pages. Each island is self-contained and manages its own state.
- **Vite:** Frontend build tool for React Islands, providing fast development server with HMR, and optimized production builds.

## 2. Data Flow

### WordPress to React Islands

1. WordPress renders a PHP template.
2. The PHP template includes HTML elements that serve as mount points for React Islands.
3. Data needed by a React Island is passed from WordPress to the frontend via HTML attributes (e.g., `data-*` attributes) on the mount point element, or by embedding a JSON object in a script tag before the island's script.
4. The React Island, upon hydration, reads this data from the DOM.

### React Islands to WordPress (Limited)

Direct communication from React Islands to WordPress is generally avoided for simple data display. For user interactions requiring backend updates (e.g., form submissions, dynamic content loading), standard AJAX requests to WordPress REST API endpoints or custom PHP endpoints are used.

## 3. React Islands Mount Strategy

### Definition of an Island

A React Island is a self-contained React component that is rendered and hydrated independently on a specific part of a WordPress page. It has its own lifecycle and state, and does not directly interfere with other islands or the surrounding static HTML.

### Mount Strategy

1. **Mount Point Identification:** Each React Island requires a unique HTML element on the WordPress page to serve as its mount point. This element typically has a `data-island` or `data-component` attribute, which specifies the name of the React component to mount.
   Example: `<div data-island="HeroAurora" data-props='{"title": "Welcome", "videoSrc": "/path/to/video.mp4"}'></div>`

2. **Island Registration:** A central `main.jsx` file in the `react-islands` project is responsible for identifying all potential island mount points on the page and dynamically importing and hydrating the corresponding React components.

   ```javascript
   // react-islands/src/main.jsx
   import { hydrateRoot } from "react-dom/client";

   const islands = {
     HeroCarousel: () => import("./islands/HeroCarousel"),
     FAQAccordion: () => import("./islands/FAQAccordion"),
     // ... other islands
   };

   document.querySelectorAll("[data-component]").forEach(async (el) => {
     const componentName = el.dataset.component;
     if (islands[componentName]) {
       const { default: Component } = await islands[componentName]();
       const props = JSON.parse(el.dataset.props || "{}"); // Data passed via data-props attribute
       hydrateRoot(el, <Component {...props} />);
     }
   });
   ```

   The `parseProps` helper function in `main.jsx` is responsible for safely parsing the JSON string from the `data-props` attribute. For example, the `videoSrc` prop for `HeroAurora` is passed through this mechanism.

3. **Dynamic Imports:** Islands are dynamically imported to ensure that only the necessary JavaScript for a given page is loaded, improving performance.

4. **Server-Side Rendering (SSR) Consideration:** For initial page load performance and SEO, a "pre-rendering" or "server-side rendering" approach could be considered where the initial HTML for the islands is generated on the server (e.g., using a PHP-based React renderer or by pre-building static HTML). However, for this initial scaffolding, client-side hydration is the primary focus.

### 4. Vite Build Configuration

- **Output Directory:** Vite is configured to output bundled React Island assets to `../dist/react-islands/`.
- **WordPress Enqueue Handle:** The compiled React Islands bundle is enqueued in WordPress using the handle `petcare-islands`.

### Diagram: React Islands Data Flow

```mermaid
graph TD
    A[WordPress PHP Template] --> B{Render HTML with Mount Points & Data Attributes};
    B --> C[Browser Loads HTML & JS];
    C --> D[main.jsx identifies Mount Points];
    D --> E{Dynamically Import React Island Component};
    E --> F[Read Data from HTML Attributes];
    F --> G[Hydrate React Island];
    G --> H[Interactive React Component];
    H -- User Interaction --> I{AJAX to WordPress REST API};
    I --> J[WordPress Backend];
```
