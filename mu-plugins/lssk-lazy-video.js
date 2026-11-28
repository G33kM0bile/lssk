(() => {
    function loadVideo(video) {
        const source = video.querySelector('source[data-lssk-video-src]');
        if (!source) return;
        source.src = source.dataset.lsskVideoSrc;
        source.removeAttribute('data-lssk-video-src');
        video.load();
    }
    const videos = document.querySelectorAll('video[data-lssk-lazy-video]');
    if (!('IntersectionObserver' in window)) {
        videos.forEach(loadVideo);
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting && entry.intersectionRatio >= 0.1) {
                loadVideo(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    videos.forEach((video) => observer.observe(video));
})();
