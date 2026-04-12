document.addEventListener("DOMContentLoaded", function () {
    var toolbarOptions = [
        [{ font: [] }, { size: [] }],
        ["bold", "italic", "underline", "strike"],
        [{ color: [] }, { background: [] }],
        [{ script: "super" }, { script: "sub" }],
        [{ header: [false, 1, 2, 3, 4, 5, 6] }, "blockquote", "code-block"],
        [{ list: "ordered" }, { list: "bullet" }, { indent: "-1" }, { indent: "+1" }],
        ["direction", { align: [] }],
        ["link", "image", "video"],
        ["clean"]
    ];

    document.querySelectorAll('textarea[data-quill="snow"]').forEach(function (textarea, index) {
        var editor = document.createElement("div");
        editor.className = "quill-snow-editor";
        editor.id = textarea.id ? textarea.id + "-quill" : "quill-editor-" + index;
        editor.innerHTML = textarea.value || "";

        textarea.style.display = "none";
        textarea.insertAdjacentElement("afterend", editor);

        var quill = new Quill(editor, {
            theme: "snow",
            modules: {
                toolbar: toolbarOptions
            }
        });

        // Keep the CMS editor compact so it doesn't create large empty space
        // below short content blocks.
        quill.container.style.height = "auto";
        quill.root.style.height = "auto";
        quill.root.style.minHeight = "150px";
        quill.root.style.maxHeight = "220px";

        var syncEditorValue = function () {
            var html = quill.root.innerHTML;

            if (html === "<p><br></p>") {
                textarea.value = "";
                return;
            }

            var singleParagraphMatch = html.match(/^<p>([\s\S]*)<\/p>$/i);
            var hasMultipleParagraphs = /<\/p>\s*<p>/i.test(html);
            var hasBlockElements = /<(h[1-6]|blockquote|pre|ol|ul|li|div)\b/i.test(html);

            if (singleParagraphMatch && !hasMultipleParagraphs && !hasBlockElements) {
                textarea.value = singleParagraphMatch[1]
                    .replace(/<br\s*\/?>/gi, "\n")
                    .trim();
                return;
            }

            textarea.value = html;
        };

        quill.on("text-change", syncEditorValue);

        var form = textarea.closest("form");
        if (form) {
            form.addEventListener("submit", syncEditorValue);
        }

        syncEditorValue();
    });

    var bubbleEditor = document.querySelector("#bubble-editor");
    if (bubbleEditor) {
        new Quill(bubbleEditor, { theme: "bubble" });
    }
});
