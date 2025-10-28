/**
 * Seeded Metrics - Deterministic engagement counters
 *
 * Generates and manages view/like/share counts using:
 * - Deterministic seeding based on post slug hash
 * - LocalStorage persistence per-device
 * - Realistic incremental updates
 */

(function() {
    'use strict';

    // Simple hash function for slug-based seeding
    function hashCode(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            const char = str.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash; // Convert to 32-bit integer
        }
        return Math.abs(hash);
    }

    // Seeded pseudo-random number generator (PRNG)
    function SeededRandom(seed) {
        this.seed = seed % 2147483647;
        if (this.seed <= 0) this.seed += 2147483646;
    }

    SeededRandom.prototype.next = function() {
        this.seed = (this.seed * 16807) % 2147483647;
        return this.seed;
    };

    SeededRandom.prototype.nextInt = function(min, max) {
        return Math.floor((this.next() / 2147483647) * (max - min + 1)) + min;
    };

    // Metrics manager
    const MetricsManager = {
        storageKey: 'sk9:postMetrics',

        /**
         * Get or initialize metrics for a post
         */
        getMetrics: function(slug) {
            const storageKey = this.storageKey + ':' + slug;
            let metrics = this.loadFromStorage(storageKey);

            if (!metrics) {
                metrics = this.generateInitialMetrics(slug);
                this.saveToStorage(storageKey, metrics);
            }

            return metrics;
        },

        /**
         * Generate initial seeded metrics
         */
        generateInitialMetrics: function(slug) {
            const seed = hashCode(slug);
            const rng = new SeededRandom(seed);

            // Generate realistic ranges based on seed
            const views = rng.nextInt(150, 2500);
            const likes = rng.nextInt(5, Math.floor(views * 0.08)); // 2-8% of views
            const shares = rng.nextInt(1, Math.floor(likes * 0.3)); // 10-30% of likes

            return {
                views: views,
                likes: likes,
                shares: shares,
                userLiked: false,
                userSaved: false,
                timestamp: Date.now()
            };
        },

        /**
         * Increment a specific metric
         */
        increment: function(slug, metricType) {
            const storageKey = this.storageKey + ':' + slug;
            let metrics = this.loadFromStorage(storageKey);

            if (!metrics) {
                metrics = this.getMetrics(slug);
            }

            // Increment the counter
            if (metricType === 'likes') {
                if (!metrics.userLiked) {
                    metrics.likes++;
                    metrics.userLiked = true;
                } else {
                    metrics.likes--;
                    metrics.userLiked = false;
                }
            } else if (metricType === 'shares') {
                metrics.shares++;
            } else if (metricType === 'views') {
                metrics.views++;
            }

            this.saveToStorage(storageKey, metrics);
            return metrics;
        },

        /**
         * Toggle saved state
         */
        toggleSaved: function(slug) {
            const storageKey = this.storageKey + ':' + slug;
            let metrics = this.loadFromStorage(storageKey);

            if (!metrics) {
                metrics = this.getMetrics(slug);
            }

            metrics.userSaved = !metrics.userSaved;
            this.saveToStorage(storageKey, metrics);

            // Also update saved posts list
            this.updateSavedList(slug, metrics.userSaved);

            return metrics;
        },

        /**
         * Update saved posts list
         */
        updateSavedList: function(slug, isSaved) {
            let savedPosts = JSON.parse(localStorage.getItem('sk9:savedPosts') || '[]');

            if (isSaved && !savedPosts.includes(slug)) {
                savedPosts.push(slug);
            } else if (!isSaved) {
                savedPosts = savedPosts.filter(s => s !== slug);
            }

            localStorage.setItem('sk9:savedPosts', JSON.stringify(savedPosts));
        },

        /**
         * Load metrics from localStorage
         */
        loadFromStorage: function(key) {
            try {
                const data = localStorage.getItem(key);
                return data ? JSON.parse(data) : null;
            } catch (e) {
                console.warn('Failed to load metrics from localStorage:', e);
                return null;
            }
        },

        /**
         * Save metrics to localStorage
         */
        saveToStorage: function(key, metrics) {
            try {
                localStorage.setItem(key, JSON.stringify(metrics));
            } catch (e) {
                console.warn('Failed to save metrics to localStorage:', e);
            }
        },

        /**
         * Format number for display (e.g., 1.2K, 3.5K)
         */
        formatCount: function(num) {
            if (num >= 1000) {
                return (num / 1000).toFixed(1) + 'K';
            }
            return num.toString();
        }
    };

    // Export to global scope
    window.SeededMetrics = MetricsManager;

})();
