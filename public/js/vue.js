// Animation des chiffres au chargement
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-count]').forEach((element) => {
        const total = Number(element.dataset.count);
        const debut = performance.now();

        function animer(maintenant) {
            const progression = Math.max(0, Math.min((maintenant - debut) / 800, 1));
            element.textContent = Math.round(total * progression);
            if (progression < 1) requestAnimationFrame(animer);
        }

        requestAnimationFrame(animer);
    });
}