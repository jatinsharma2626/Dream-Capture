document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-slug-source]").forEach(function (sourceInput) {
        var targetSelector = sourceInput.getAttribute("data-slug-target");
        var targetInput = targetSelector ? document.querySelector(targetSelector) : null;

        if (!targetInput) {
            return;
        }

        var slugify = function (value) {
            return value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, "")
                .replace(/\s+/g, "-")
                .replace(/-+/g, "-");
        };

        var initialSlug = slugify(sourceInput.value);
        var targetTouched = targetInput.value.trim() !== "" && targetInput.value !== initialSlug;

        targetInput.addEventListener("input", function () {
            targetTouched = true;
        });

        sourceInput.addEventListener("input", function () {
            if (targetTouched) {
                return;
            }

            targetInput.value = slugify(sourceInput.value);
        });
    });
});
