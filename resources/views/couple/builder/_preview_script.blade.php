{{-- Script injected into the Invitation iframe when running inside the Visual Builder --}}
<style>
    /* Builder Interactive Hover & Highlight Styles */
    .builder-editable-hover {
        outline: 2px dashed #f59e0b !important;
        outline-offset: 4px !important;
        cursor: pointer !important;
        position: relative !important;
        transition: outline 0.15s ease-in-out;
    }
    .builder-editable-hover::after {
        content: "✏️ Klik untuk ubah";
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #1c1917;
        color: #ffffff;
        font-size: 10px;
        font-family: system-ui, -apple-system, sans-serif;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        pointer-events: none;
        z-index: 99999;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
    }
    /* Prevent default click actions on links when inside builder mode */
    a[href^="http"]:not([data-builder-allow]),
    a[href^="https"]:not([data-builder-allow]) {
        pointer-events: auto;
    }
</style>

<script>
(function() {
    // Intercept clicks on links inside the iframe preview so the user doesn't leave the preview
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (link && !link.hasAttribute('data-builder-allow')) {
            const href = link.getAttribute('href');
            if (href && (href.startsWith('http') || href.startsWith('mailto:') || href.startsWith('tel:'))) {
                e.preventDefault();
                console.log('[TemanHidup Builder] Intercepted navigation to:', href);
            }
        }
    }, true);

    // Auto-detect and bind editable elements
    function initEditableElements() {
        const brideName = "{{ addslashes($couple->bride_name ?? '') }}";
        const groomName = "{{ addslashes($couple->groom_name ?? '') }}";
        const coverTitle = "{{ addslashes($couple->cover_title_text ?? '') }}";
        const greetingBadge = "{{ addslashes($couple->greeting_badge_text ?? '') }}";

        const elements = document.querySelectorAll('h1, h2, h3, h4, p, span, a, img, div');
        elements.forEach(el => {
            if (el.children.length === 0 && el.innerText.trim()) {
                const text = el.innerText.trim();
                if (brideName && text.includes(brideName)) {
                    el.dataset.builderField = 'bride_name';
                } else if (groomName && text.includes(groomName)) {
                    el.dataset.builderField = 'groom_name';
                } else if (coverTitle && text === coverTitle) {
                    el.dataset.builderField = 'cover_title';
                } else if (greetingBadge && text === greetingBadge) {
                    el.dataset.builderField = 'greeting_badge';
                }
            }
        });
    }

    // Attach click-to-focus listeners
    document.addEventListener('mouseover', function(e) {
        const target = e.target.closest('[data-builder-field], [data-builder-section]');
        if (target) {
            target.classList.add('builder-editable-hover');
        }
    });

    document.addEventListener('mouseout', function(e) {
        const target = e.target.closest('[data-builder-field], [data-builder-section]');
        if (target) {
            target.classList.remove('builder-editable-hover');
        }
    });

    document.addEventListener('click', function(e) {
        const target = e.target.closest('[data-builder-field], [data-builder-section]');
        if (target && window.parent) {
            const field = target.dataset.builderField || null;
            const section = target.dataset.builderSection || null;
            window.parent.postMessage({
                type: 'builder_element_clicked',
                field: field,
                section: section
            }, '*');
        }
    });

    // Listen to live update messages from parent Visual Builder Shell
    window.addEventListener('message', function(event) {
        if (!event.data || !event.data.type) return;

        if (event.data.type === 'update_field') {
            const { field, value } = event.data;
            handleLiveFieldUpdate(field, value);
        } else if (event.data.type === 'update_theme') {
            const { primary_color, secondary_color, accent_color, font_family } = event.data;
            const root = document.documentElement;
            if (primary_color) root.style.setProperty('--c-primary', primary_color);
            if (secondary_color) root.style.setProperty('--c-secondary', secondary_color);
            if (accent_color) root.style.setProperty('--c-accent', accent_color);
            if (font_family) {
                root.style.setProperty('--font-invitation', `'${font_family}', serif`);
                document.body.style.fontFamily = `'${font_family}', serif`;
            }
        } else if (event.data.type === 'update_photo') {
            const { photo_type, url } = event.data;
            if (photo_type === 'bride_photo') {
                document.querySelectorAll('img[alt*="Bride"], img[alt*="Mempelai Wanita"], [data-builder-field="bride_photo"]').forEach(img => img.src = url);
            } else if (photo_type === 'groom_photo') {
                document.querySelectorAll('img[alt*="Groom"], img[alt*="Mempelai Pria"], [data-builder-field="groom_photo"]').forEach(img => img.src = url);
            } else if (photo_type === 'couple_photo') {
                document.querySelectorAll('img[alt*="Couple"], img[alt*="Cover"], [data-builder-field="couple_photo"]').forEach(img => img.src = url);
            }
        } else if (event.data.type === 'reload_preview') {
            window.location.reload();
        }
    });

    function handleLiveFieldUpdate(field, value) {
        if (!value && value !== '') return;

        // Find elements mapped with data-builder-field
        const mapped = document.querySelectorAll(`[data-builder-field="${field}"]`);
        if (mapped.length > 0) {
            mapped.forEach(el => {
                if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                    el.value = value;
                } else {
                    el.innerText = value;
                }
            });
            return;
        }

        // Generic text match fallback
        if (field === 'bride_name') {
            replaceTextContent("{{ addslashes($couple->bride_name ?? '') }}", value);
        } else if (field === 'groom_name') {
            replaceTextContent("{{ addslashes($couple->groom_name ?? '') }}", value);
        } else if (field === 'cover_title') {
            replaceTextContent("{{ addslashes($couple->cover_title_text ?? '') }}", value);
        } else if (field === 'greeting_badge') {
            replaceTextContent("{{ addslashes($couple->greeting_badge_text ?? '') }}", value);
        }
    }

    function replaceTextContent(oldText, newText) {
        if (!oldText || !newText || oldText === newText) return;
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        let node;
        while (node = walker.nextNode()) {
            if (node.nodeValue && node.nodeValue.includes(oldText)) {
                node.nodeValue = node.nodeValue.replace(oldText, newText);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', initEditableElements);
    window.addEventListener('load', initEditableElements);
})();
</script>
