/*
 * Shared behaviour of the document pages (Downloads and Media):
 *  - the file LegiTrack sent inline, read from <script type="application/json" id="doc-file">
 *  - "Open in new tab" [data-doc-open] and "Download" [data-doc-download]
 *  - the flip-book reader in #flipbookContainer and the page count in [data-doc-pages]
 *  - folding long text [data-fold] with its toggle [data-fold-toggle]
 *  - "Copy link" buttons [data-copy-link]
 */
jQuery(function ($) {
    var configTag = document.getElementById('doc-file');
    var file = configTag ? JSON.parse(configTag.textContent) : null;
    var blobUrl = null;

    // Decode the document once; the same Blob URL serves "Open in new tab" and "Download".
    function fileUrl() {
        if (!blobUrl) {
            var bytes = atob(file.base64);
            var buffer = new Uint8Array(bytes.length);
            for (var i = 0; i < bytes.length; i++) {
                buffer[i] = bytes.charCodeAt(i);
            }
            blobUrl = URL.createObjectURL(new Blob([buffer], { type: file.mime }));
        }
        return blobUrl;
    }

    if (file) {
        $('[data-doc-open]').on('click', function () {
            window.open(fileUrl(), '_blank', 'noopener');
        });

        $('[data-doc-download]').on('click', function () {
            var link = document.createElement('a');
            link.href = fileUrl();
            link.download = file.file_name;
            document.body.appendChild(link);
            link.click();
            link.remove();
        });
    }

    var $book = $('#flipbookContainer');
    if (file && file.extension === 'pdf' && $book.length && $.fn.flipBook) {
        // On phones a page is narrow, so size the reader to the width rather than the screen height.
        var height = window.innerWidth < 768
            ? Math.round(Math.min($book.width() * 1.5, window.innerHeight - 120))
            : Math.max(520, Math.min(window.innerHeight - 160, 860));

        $book.flipBook('data:application/pdf;base64,' + file.base64, {
            height: height,
            duration: 700,
            backgroundColor: '#eef1f5',
        });

        // Page count, read with the PDF.js that the flip-book reader loads.
        var $pages = $('[data-doc-pages]');
        var tries = 0;
        (function countPages() {
            if (window.pdfjsLib && pdfjsLib.getDocument) {
                pdfjsLib.getDocument({ data: atob(file.base64) }).promise
                    .then(function (pdf) { $pages.text(pdf.numPages); })
                    .catch(function () { $pages.text('—'); });
            } else if (++tries < 40) {
                setTimeout(countPages, 250);
            } else {
                $pages.text('—');
            }
        })();
    }

    // Long text starts folded so the document stays near the top.
    $('[data-fold]').each(function () {
        var $text = $(this);
        var $toggle = $('[data-fold-toggle="' + this.id + '"]');
        if (this.scrollHeight <= 260 || !$toggle.length) {
            return;
        }
        $text.addClass('is-folded');
        $toggle.prop('hidden', false).on('click', function () {
            var folded = $text.toggleClass('is-folded').hasClass('is-folded');
            $toggle.html(folded
                ? 'Read more <i class="fa fa-angle-down" aria-hidden="true"></i>'
                : 'Show less <i class="fa fa-angle-up" aria-hidden="true"></i>');
        });
    });

    $('[data-copy-link]').on('click', function () {
        var $btn = $(this);
        var url = $btn.data('copy-link');
        var $label = $btn.find('span');
        var original = $label.text();
        var done = function () {
            $btn.addClass('is-done');
            $label.text('Link copied');
            setTimeout(function () { $btn.removeClass('is-done'); $label.text(original); }, 2500);
        };
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(done);
        } else {
            window.prompt('Copy this link:', url);
        }
    });
});
