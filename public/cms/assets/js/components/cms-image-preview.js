document.addEventListener('DOMContentLoaded', function () {
    const previewRoot = document.querySelector('[data-cms-image-preview]');
    const imageFileInput = document.getElementById('image_file');
    const previewImage = previewRoot ? previewRoot.querySelector('[data-cms-image-preview-image]') : null;

    if (!previewRoot || !imageFileInput || !previewImage) {
        return;
    }

    let objectUrl = null;

    const hidePreview = function () {
        previewImage.style.display = 'none';
    };

    const revokeObjectUrl = function () {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
    };

    const updatePreview = function () {
        const selectedFile = imageFileInput.files ? imageFileInput.files[0] : null;

        if (selectedFile) {
            revokeObjectUrl();
            objectUrl = URL.createObjectURL(selectedFile);
            previewImage.style.display = 'block';
            previewImage.src = objectUrl;
            return;
        }

        revokeObjectUrl();
    };

    previewImage.addEventListener('error', function () {
        hidePreview();
    });

    imageFileInput.addEventListener('change', updatePreview);

    updatePreview();

    window.addEventListener('beforeunload', revokeObjectUrl);
});
