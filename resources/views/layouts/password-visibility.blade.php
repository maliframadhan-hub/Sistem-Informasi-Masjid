<script>
    (() => {
        document.querySelectorAll('input[type="password"]').forEach((input) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative w-full';
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            input.classList.add('pr-12');

            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'absolute right-3 top-1/2 -translate-y-1/2 rounded p-1 text-slate-500 hover:text-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700';
            toggle.setAttribute('aria-label', 'Tampilkan password');
            toggle.setAttribute('aria-pressed', 'false');
            toggle.innerHTML = `
                <svg class="h-5 w-5" data-eye-open fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg class="hidden h-5 w-5" data-eye-closed fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 5.2A10.8 10.8 0 0 1 12 5c6 0 9.5 7 9.5 7a17.4 17.4 0 0 1-3 3.7M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 7 9.5 7a10.7 10.7 0 0 0 3.3-.5"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                </svg>
            `;
            toggle.addEventListener('click', () => {
                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                toggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
                toggle.setAttribute('aria-pressed', String(showPassword));
                toggle.querySelector('[data-eye-open]').classList.toggle('hidden', showPassword);
                toggle.querySelector('[data-eye-closed]').classList.toggle('hidden', !showPassword);
            });

            wrapper.appendChild(toggle);
        });
    })();
</script>
