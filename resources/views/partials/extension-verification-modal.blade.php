{{-- Temporary gate while the Chrome extension awaits Google verification --}}
<div id="extension-verification-modal"
     class="fixed inset-0 hidden"
     style="z-index: 1100;"
     role="dialog"
     aria-modal="true"
     aria-labelledby="extension-verification-modal-title"
     aria-hidden="true">
    <div class="absolute inset-0"
         style="background-color: rgba(0, 0, 0, 0.5);"
         data-verification-modal-close
         aria-hidden="true"></div>
    <div class="relative z-10 flex min-h-full items-center justify-center p-4 pointer-events-none">
        <div class="pointer-events-auto w-full bg-white border border-slate-200 shadow-lg rounded-xl"
             style="max-width: 22rem;">
            <div class="flex justify-between items-center py-3 px-4 border-b border-slate-200">
                <h3 id="extension-verification-modal-title" class="font-semibold text-black">
                    Almost ready
                </h3>
                <button type="button"
                        class="size-8 inline-flex justify-center items-center rounded-full bg-slate-100 text-slate-800 hover:bg-slate-200 focus:outline-none"
                        aria-label="Close"
                        data-verification-modal-close>
                    <span class="sr-only">Close</span>
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <p class="text-sm text-muted">
                    Extension currently undergoing verification by Google. Please check again in a few days.
                </p>
            </div>
            <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-slate-200">
                <button type="button"
                        class="py-2 px-3 inline-flex items-center text-sm font-semibold rounded-md bg-primary text-white hover:bg-primaryDark focus:outline-none"
                        data-verification-modal-close>
                    Got it
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('extension-verification-modal');
    if (!modal) return;

    function openModal() {
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-verification-modal-open]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            openModal();
        });
    });

    modal.querySelectorAll('[data-verification-modal-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
})();
</script>
