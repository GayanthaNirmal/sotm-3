/* Local file: videolazyload.js
   Separated from user-provided source. */

// Robust lazy-loading for `.video-lazy-load` blocks
// - Better mobile behaviour (muted + playsInline)
// - Safer if markup changes (null checks)
// - Uses data-src on <source> if present, otherwise falls back to container `data-src`
function initializeVideoLazyLoad() {
    const lazyVideos = document.querySelectorAll('.video-lazy-load');
    if (!lazyVideos.length) return;

    const supportsIO = 'IntersectionObserver' in window;

    const loadVideo = (videoContainer) => {
        if (!videoContainer) return;

        const videoElement = videoContainer.querySelector('video');
        if (!videoElement) return;

        // Mobile autoplay requirements
        videoElement.muted = true;
        videoElement.playsInline = true;
        videoElement.autoplay = true;

        const sources = Array.from(videoElement.querySelectorAll('source'));

        // If not yet loaded, add sources now
        if (videoContainer.dataset.loaded !== 'true') {
            // Prefer per-source data-src, fallback to container data-src
            if (sources.length) {
                sources.forEach((source) => {
                    const dataSrc = source.getAttribute('data-src') || videoContainer.getAttribute('data-src');
                    if (dataSrc && !source.getAttribute('src')) {
                        source.setAttribute('src', dataSrc);
                    }
                });
            } else {
                const containerSrc = videoContainer.getAttribute('data-src');
                if (containerSrc && !videoElement.getAttribute('src')) {
                    videoElement.setAttribute('src', containerSrc);
                }
            }

            videoElement.load();
            videoContainer.dataset.loaded = 'true';
        }

        // Always try to play when in view
        const playPromise = videoElement.play();
        if (playPromise && typeof playPromise.then === 'function') {
            playPromise.catch(() => {
                // iOS / Safari may block autoplay; just fail silently
            });
        }
    };

    const unloadVideo = (videoContainer) => {
        if (!videoContainer) return;

        const videoElement = videoContainer.querySelector('video');
        if (!videoElement) return;

        // Pause when fully out of view to save some battery,
        // and remove sources so it truly unloads from memory/CPU.
        videoElement.pause();
        const sources = Array.from(videoElement.querySelectorAll('source'));
        if (sources.length) {
            sources.forEach((source) => {
                source.removeAttribute('src');
            });
        } else {
            videoElement.removeAttribute('src');
        }
        // Mark as not loaded so it will be re-added next time
        delete videoContainer.dataset.loaded;
    };

    if (!supportsIO) {
        // Older browsers / odd WebViews: just eagerly load all
        lazyVideos.forEach(loadVideo);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const videoContainer = entry.target;

                if (entry.isIntersecting) {
                    loadVideo(videoContainer);
                } else {
                    unloadVideo(videoContainer);
                }
            });
        },
        {
            rootMargin: '300px 0px', // Start a bit before entering the viewport
            threshold: 0.25          // When ~25% visible
        }
    );

    lazyVideos.forEach((video) => {
        observer.observe(video);
    });
}

// Expose optimized version for any legacy callers
window.__videoLazyLoadOptimized = initializeVideoLazyLoad;
