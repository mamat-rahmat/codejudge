import * as monaco from 'monaco-editor';

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('editor-container');
    if (!container) return;

    const select = document.getElementById('language-select');
    const textarea = document.getElementById('code-textarea');
    const form = document.getElementById('submit-form');

    const editor = monaco.editor.create(container, {
        value: '# Write your code here',
        language: select.options[select.selectedIndex].dataset.mode,
        theme: 'vs-dark',
        fontSize: 14,
        minimap: { enabled: false },
        automaticLayout: true,
        scrollBeyondLastLine: false,
    });

    select.addEventListener('change', () => {
        monaco.editor.setModelLanguage(editor.getModel(), select.options[select.selectedIndex].dataset.mode);
    });

    form.addEventListener('submit', () => {
        textarea.value = editor.getValue();
    });
});
