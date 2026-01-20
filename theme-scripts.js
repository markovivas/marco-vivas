document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const headerNav = document.querySelector('.header-nav');
    
    if (menuToggle && headerNav) {
        menuToggle.addEventListener('click', () => {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            headerNav.classList.toggle('active');
            
            // Toggle icon
            const icon = menuToggle.querySelector('i');
            if (icon) {
                if (headerNav.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
    }

    const preBlocks = document.querySelectorAll('pre');

    preBlocks.forEach(pre => {
        // 1. Criar Wrapper para posicionamento relativo (Botão de Copiar)
        const wrapper = document.createElement('div');
        wrapper.classList.add('code-wrapper');
        pre.parentNode.insertBefore(wrapper, pre);
        wrapper.appendChild(pre);

        // 2. Botão de Copiar
        const copyBtn = document.createElement('button');
        copyBtn.classList.add('copy-btn');
        // Ícone SVG de Copiar
        copyBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>`;
        copyBtn.setAttribute('aria-label', 'Copiar código');
        wrapper.appendChild(copyBtn);

        copyBtn.addEventListener('click', () => {
            const codeText = pre.querySelector('code') ? pre.querySelector('code').innerText : pre.innerText;
            navigator.clipboard.writeText(codeText).then(() => {
                copyBtn.classList.add('copied');
                // Ícone SVG de Check (Sucesso)
                copyBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#48bb78" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
                setTimeout(() => {
                    copyBtn.classList.remove('copied');
                    copyBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>`;
                }, 2000);
            });
        });

        // 3. Numeração de Linhas
        const codeElem = pre.querySelector('code');
        if (codeElem) {
            const text = codeElem.innerText;
            // Conta as linhas baseando-se nas quebras de linha
            const lines = text.split('\n');
            // Remove a última linha se estiver vazia (comum em <pre>)
            if (lines[lines.length - 1] === '') lines.pop();
            
            const lineNumbers = document.createElement('div');
            lineNumbers.classList.add('line-numbers');
            
            let spans = '';
            for (let i = 1; i <= lines.length; i++) {
                spans += `<span>${i}</span>`;
            }
            lineNumbers.innerHTML = spans;
            
            pre.insertBefore(lineNumbers, codeElem);
            pre.classList.add('has-line-numbers');
        }
    });
});