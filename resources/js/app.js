import './bootstrap';

import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

/* Import TinyMCE */
import tinymce from 'tinymce';

window.tinymce = tinymce;

/* Default icons are required. After that, import custom icons if applicable */
import 'tinymce/icons/default/icons.min.js';

/* Required TinyMCE components */
import 'tinymce/themes/silver/theme.min.js';
import 'tinymce/models/dom/model.min.js';

/* Import a skin (can be a custom skin instead of the default) */
import 'tinymce/skins/ui/oxide/skin.js';
import 'tinymce/skins/ui/oxide-dark/skin.js';

/* Import plugins */
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/code';
import 'tinymce/plugins/emoticons';
import 'tinymce/plugins/emoticons/js/emojis';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/table';
import 'tinymce/plugins/image';
import 'tinymce/plugins/visualchars';
import 'tinymce/plugins/wordcount';

/* content UI CSS is required */
import 'tinymce/skins/ui/oxide/content.js';
import 'tinymce/skins/ui/oxide-dark/content.js';

/* The default content CSS can be changed or replaced with appropriate CSS for the editor content. */
import 'tinymce/skins/content/default/content.js';
import 'tinymce/skins/content/dark/content.js';

import Swal from 'sweetalert2';

document.addEventListener('livewire:navigate', () => {
    destroyTinyMCE();
});

document.addEventListener('livewire:navigated', () => {
    initializeTinyMCE();
});

function initializeTinyMCE() {
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '#textarea-editor',
            plugins: 'lists link image table code visualchars wordcount',
            toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent',
            license_key: 'gpl',
            skin_url: 'default',
            content_css: document.documentElement.getAttribute('data-bs-theme') == 'dark'
                ? "dark"
                : "default",
            setup: function (editor) {
                var max = 100000;

                editor.on('submit', () => {
                    tinymce.activeEditor.setContent('');
                });

                editor.on('input', (e) => {
                    var numChars = tinymce.activeEditor.plugins.wordcount.body.getCharacterCount();
                    if (numChars > max) {
                        alert("Maximum " + max + " characters allowed.");
                        e.preventDefault();
                        return false;
                    }
                })

                editor.on('change', function () {
                    // Emit Livewire event to update the model

                    const content = editor.getContent();

                    Livewire.dispatch('tinymceChange', { content });
                });
            },
        });
    }
}

function destroyTinyMCE() {
    if (typeof tinymce !== 'undefined') {
        tinymce.remove(); // Safely remove all TinyMCE instances
    }
}

document.addEventListener('livewire:navigated', () => {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
})

document.addEventListener('swal', (e) => {
    Swal.fire(e.detail.details).then((result) => {
        if (result.isConfirmed && e.detail.href) {
            window.location.href = e.detail.href;
        }
    });
})