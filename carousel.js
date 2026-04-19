// Simple lightbox/carousel for images
// Requires: images have class 'carousel-img' and data-group attribute

(function() {
    let currentGroup = null;
    let currentIndex = 0;
    let images = [];

    function createModal() {
        const modal = document.createElement('div');
        modal.id = 'carousel-modal';
        modal.style.position = 'fixed';
        modal.style.top = 0;
        modal.style.left = 0;
        modal.style.width = '100vw';
        modal.style.height = '100vh';
        modal.style.background = 'rgba(0,0,0,0.85)';
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        modal.style.zIndex = 9999;
        modal.innerHTML = `
            <button id="carousel-close" style="position:absolute;top:2rem;right:2rem;font-size:2rem;background:none;border:none;color:#fff;cursor:pointer;">&times;</button>
            <button id="carousel-prev" style="position:absolute;left:2rem;top:50%;transform:translateY(-50%);font-size:2.5rem;background:none;border:none;color:#fff;cursor:pointer;">&#8592;</button>
            <img id="carousel-img" src="" alt="" style="max-width:90vw;max-height:80vh;border-radius:12px;box-shadow:0 0 24px #000;">
            <button id="carousel-next" style="position:absolute;right:2rem;top:50%;transform:translateY(-50%);font-size:2.5rem;background:none;border:none;color:#fff;cursor:pointer;">&#8594;</button>
        `;
        document.body.appendChild(modal);
        return modal;
    }

    function showModal(group, index) {
        if (!document.getElementById('carousel-modal')) createModal();
        const modal = document.getElementById('carousel-modal');
        images = Array.from(document.querySelectorAll('.carousel-img[data-group="'+group+'"]'));
        currentGroup = group;
        currentIndex = index;
        updateModal();
        modal.style.display = 'flex';
    }

    function updateModal() {
        const modal = document.getElementById('carousel-modal');
        if (!modal) return;
        const img = modal.querySelector('#carousel-img');
        if (images[currentIndex]) {
            img.src = images[currentIndex].src;
            img.alt = images[currentIndex].alt;
        }
    }

    function closeModal() {
        const modal = document.getElementById('carousel-modal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('click', function(e) {
        const target = e.target;
        if (target.classList.contains('carousel-img')) {
            e.preventDefault();
            const group = target.getAttribute('data-group');
            const groupImages = Array.from(document.querySelectorAll('.carousel-img[data-group="'+group+'"]'));
            const idx = groupImages.indexOf(target);
            showModal(group, idx);
        }
        if (target.id === 'carousel-close') closeModal();
        if (target.id === 'carousel-prev') {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateModal();
        }
        if (target.id === 'carousel-next') {
            currentIndex = (currentIndex + 1) % images.length;
            updateModal();
        }
        if (target.id === 'carousel-modal') closeModal();
    });

    // Close on ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
        if (!document.getElementById('carousel-modal') || document.getElementById('carousel-modal').style.display === 'none') return;
        if (e.key === 'ArrowLeft') {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            updateModal();
        }
        if (e.key === 'ArrowRight') {
            currentIndex = (currentIndex + 1) % images.length;
            updateModal();
        }
    });
})();
