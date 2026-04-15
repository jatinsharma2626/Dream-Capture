document.addEventListener('DOMContentLoaded', function () {
    const previewRoot = document.querySelector('[data-customer-preview]');

    if (!previewRoot) {
        return;
    }

    const nameInput = document.getElementById('name');
    const imageInput = document.getElementById('image');
    const previewImage = previewRoot.querySelector('[data-customer-preview-image]');
    const previewText = previewRoot.querySelector('[data-customer-preview-text]');
    const previewStatus = previewRoot.querySelector('[data-customer-preview-status]');

    if (!nameInput || !imageInput || !previewImage || !previewText || !previewStatus) {
        return;
    }

    const updatePreview = function () {
        const name = nameInput.value.trim() || 'Customer Name';
        const image = imageInput.value.trim();

        previewText.textContent = name;

        if (!image) {
            previewImage.style.display = 'none';
            previewImage.removeAttribute('src');
            previewText.style.display = 'inline-flex';
            previewStatus.textContent = 'Showing customer name preview.';
            return;
        }

        previewImage.style.display = 'block';
        previewImage.src = image;
        previewText.style.display = 'none';
        previewStatus.textContent = 'Trying to load logo preview.';
    };

    previewImage.addEventListener('load', function () {
        previewText.style.display = 'none';
        previewStatus.textContent = 'Logo preview loaded.';
    });

    previewImage.addEventListener('error', function () {
        previewImage.style.display = 'none';
        previewText.style.display = 'inline-flex';
        previewStatus.textContent = 'Image not loading. Showing customer name instead.';
    });

    nameInput.addEventListener('input', updatePreview);
    imageInput.addEventListener('input', updatePreview);

    updatePreview();
});
