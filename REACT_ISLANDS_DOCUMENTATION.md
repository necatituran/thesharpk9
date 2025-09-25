# React Islands Documentation

## Overview

The petcare-wp-theme implements a React "islands" architecture that allows selective hydration of interactive components within an otherwise static WordPress theme. This approach provides the benefits of React's component model and state management while maintaining the performance characteristics of static rendering.

## Architecture

The React islands pattern works by:

1. Building isolated React components that can be mounted on specific DOM nodes
2. Compiling these components into a single JavaScript bundle
3. Mounting components on specific DOM elements using data attributes
4. Providing props to components via data attributes

This implementation uses Vite for building the React components and a custom mounting system to attach components to the DOM.

## Project Structure

```
react-islands/
├── src/
│   ├── islands/           # Individual React components
│   └── main.jsx           # Entry point and component registry
├── hero/                  # Specialized hero components
├── vite.config.js         # Vite build configuration
└── package.json           # Dependencies and scripts

dist/react-islands/        # Compiled output (generated during build)
```

## Available Components

### Core Components

1. **RevealOnScroll** - Adds animation effects when elements come into view
2. **ServiceHoverVideo** - Plays videos on hover for service cards
3. **IconBurst** - Creates animated icon effects
4. **Counters** - Animated counting numbers
5. **StepperActive** - Interactive step navigation
6. **CoverageMap** - Interactive map showing service coverage
7. **HealthBadge** - Floating health status badge
8. **VideoHoverCard** - Cards with hover-triggered videos
9. **TestimonialCarousel** - Carousel for testimonials
10. **FAQAccordion** - Interactive FAQ accordion
11. **ServiceBentoGrid** - Responsive service grid layout
12. **RotatingText** - Text with rotating words
13. **AnimatedButton** - Buttons with 3D effects
14. **FloatingImage** - Images with floating animations
15. **AnimatedGradientBackground** - Animated gradient backgrounds
16. **HeroContainer** - Complete hero section container
17. **FloatCta** - Floating call-to-action buttons

## How Islands Work

### Component Registration

Components are registered in [main.jsx](file:///c%3A/Users/nhtur/Local%20Sites/petcare/app/public/wp-content/themes/petcare-wp-theme/react-islands/src/main.jsx) in the registry object:

```javascript
const registry = {
  RevealOnScroll,
  IconBurst,
  Counters,
  // ... other components
};
```

### Mounting Process

The mounting system in [main.jsx](file:///c%3A/Users/nhtur/Local%20Sites/petcare/app/public/wp-content/themes/petcare-wp-theme/react-islands/src/main.jsx) finds DOM elements with specific data attributes and mounts React components on them:

1. `data-component` - Legacy attribute for backward compatibility
2. `data-island` - New attribute for component mounting

### Data Flow

Props are passed to components via the `data-props` attribute as JSON:

```html
<div
  data-island="ComponentName"
  data-props='{"prop1": "value1", "prop2": "value2"}'
></div>
```

## Implementation Examples

### Simple Component Mounting

To mount a simple component without props:

```html
<div data-island="RevealOnScroll"></div>
```

### Component with Props

To mount a component with props:

```html
<div
  data-island="AnimatedButton"
  data-props='{"label": "Click Me", "href": "/contact"}'
></div>
```

### Multiple Components

To mount multiple components on the same element:

```html
<div data-component="RevealOnScroll,Counters"></div>
```

## WordPress Integration

### Enqueuing Scripts

The React islands bundle is automatically enqueued in WordPress via [functions.php](file:///c%3A/Users/nhtur/Local%20Sites/petcare/app/public/wp-content/themes/petcare-wp-theme/functions.php):

```php
function petcare_enqueue_assets() {
    // ... other enqueues

    // Enqueue React islands bundle if available
    $bundle = petcare_get_latest_islands_bundle();
    if ($bundle) {
        wp_enqueue_script(
            'petcare-islands',
            $bundle['uri'],
            array('wp-element'),
            $bundle['version'],
            true
        );
        wp_script_add_data('petcare-islands', 'type', 'module');
    }
}
```

### Template Integration

Components can be added directly to WordPress templates:

```php
<div data-island="ServiceBentoGrid" data-props='<?php echo json_encode([
    "cards" => [
        [
            "title" => "Dog Walking",
            "description" => "Daily walks for your furry friend"
        ]
    ]
]); ?>'></div>
```

## Build Process

### Development

To run the React islands in development mode:

```bash
npm run islands:dev
```

This starts the Vite development server with hot reloading.

### Production Build

To build the React islands for production:

```bash
npm run islands:build
```

This creates optimized bundles in the `dist/react-islands` directory.

### Copying to Theme

After building, the assets need to be copied to the main theme directory:

```bash
npm run copy:islands
```

Or manually:

```bash
node build-react-islands.js
```

### Full Build

To build everything (CSS + React islands):

```bash
npm run build:all
```

## Component Deep Dive

### RevealOnScroll

Adds reveal animations when elements enter the viewport.

**Props:**

- `target` (string): CSS selector for elements to reveal
- `rootMargin` (string): Margin for intersection observer

**Usage:**

```html
<div
  data-island="RevealOnScroll"
  data-props='{"target": ".animate-item"}'
></div>
```

### ServiceBentoGrid

Responsive grid for displaying service cards.

**Props:**

- `cards` (array): Array of card objects
- `allowMotion` (boolean): Enable animations

**Usage:**

```html
<div
  data-island="ServiceBentoGrid"
  data-props='{"cards": [{"title": "Service 1", "description": "Description"}]}'
></div>
```

### FloatCta

Floating call-to-action buttons for phone and WhatsApp.

**Props:**

- `phone` (string): Phone number
- `wa` (string): WhatsApp number

**Usage:**

```html
<div data-island="float-cta" data-phone="1234567890" data-wa="1234567890"></div>
```

## Best Practices

### Performance

1. Only use islands for interactive components
2. Keep component bundles small
3. Use code splitting where appropriate
4. Lazy load non-critical components

### Accessibility

1. Ensure all components are keyboard navigable
2. Use semantic HTML within components
3. Provide proper ARIA attributes
4. Test with screen readers

### Styling

1. Components should include their own scoped CSS
2. Use CSS variables for theme customization
3. Follow BEM methodology for class naming
4. Avoid global style conflicts

## Troubleshooting

### Components Not Mounting

1. Check that the component name matches the registry
2. Verify the data attribute syntax is correct
3. Ensure props are valid JSON
4. Check browser console for errors

### Build Issues

1. Ensure all dependencies are installed (`npm install` in both root and react-islands)
2. Check that Node.js version is compatible
3. Verify file permissions
4. Clear node_modules and reinstall if needed

### Performance Problems

1. Audit bundle size with Vite's bundle analyzer
2. Check for memory leaks in components
3. Optimize expensive calculations with useMemo/useCallback
4. Implement proper cleanup in useEffect hooks

## Custom Component Development

### Creating a New Component

1. Create a new file in `react-islands/src/islands/`
2. Export a default React component
3. Register the component in the registry in [main.jsx](file:///c%3A/Users/nhtur/Local%20Sites/petcare/app/public/wp-content/themes/petcare-wp-theme/react-islands/src/main.jsx)
4. Build and test the component

### Component Guidelines

1. Use functional components with hooks
2. Implement proper error boundaries
3. Follow React best practices
4. Write clean, well-documented code
5. Test components in isolation

## Advanced Features

### Dynamic Imports

Components can be dynamically imported to reduce initial bundle size:

```javascript
const LazyComponent = React.lazy(() => import("./LazyComponent"));

function ParentComponent() {
  return (
    <React.Suspense fallback={<div>Loading...</div>}>
      <LazyComponent />
    </React.Suspense>
  );
}
```

### Context Providers

Global state can be managed with React Context:

```javascript
export const AppContext = React.createContext();

function AppProvider({ children }) {
  const [state, setState] = React.useState(initialState);

  return (
    <AppContext.Provider value={{ state, setState }}>
      {children}
    </AppContext.Provider>
  );
}
```

### Server-Side Rendering Considerations

While this implementation doesn't use SSR, components should be designed to work in both server and client environments:

```javascript
// Check for browser environment before using window/document
if (typeof window !== "undefined") {
  // Client-side only code
}
```

## Future Enhancements

1. Implement automatic code splitting
2. Add component-level error boundaries
3. Create a development playground
4. Add TypeScript support
5. Implement testing framework
6. Add performance monitoring
7. Create component documentation generator
