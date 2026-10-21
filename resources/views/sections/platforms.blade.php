<!-- Platforms Start -->
<section id="platforms" class="py-14 border-y border-slate-100 bg-slate-50/60">
    <div class="container">
        <div class="max-w-3xl mx-auto text-center">
            <p class="text-sm text-primary uppercase font-semibold tracking-wider">One extension</p>
            <h2 class="text-2xl md:text-3xl font-semibold text-black mt-3">
                Works inside ChatGPT, Gemini, and Claude
            </h2>
            <p class="text-base text-muted mt-3">
                No separate app to learn. Softtools AI Folders appears in the sidebar of each site you already use. Folders and chats stay on that platform — back them up to move the same site’s structure to another computer.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-10 max-w-4xl mx-auto">
            <div class="flex flex-col items-center text-center py-6 px-4">
                <div class="flex items-center justify-center h-14 w-14 rounded-full bg-primary/10 border border-primary/20">
                    <i data-lucide="message-square" class="h-7 w-7 text-primary"></i>
                </div>
                <h3 class="text-lg font-semibold text-black mt-4">ChatGPT</h3>
                <p class="text-sm text-muted mt-2">Folders and prompts right in the ChatGPT sidebar.</p>
                <a href="{{ route('platform', 'chatgpt') }}" class="text-sm font-medium text-primary hover:underline underline-offset-4 mt-3">ChatGPT folders →</a>
            </div>
            <div class="flex flex-col items-center text-center py-6 px-4">
                <div class="flex items-center justify-center h-14 w-14 rounded-full bg-primary/10 border border-primary/20">
                    <i data-lucide="sparkles" class="h-7 w-7 text-primary"></i>
                </div>
                <h3 class="text-lg font-semibold text-black mt-4">Gemini</h3>
                <p class="text-sm text-muted mt-2">The same organizer for Google Gemini chats.</p>
                <a href="{{ route('platform', 'gemini') }}" class="text-sm font-medium text-primary hover:underline underline-offset-4 mt-3">Gemini folders →</a>
            </div>
            <div class="flex flex-col items-center text-center py-6 px-4">
                <div class="flex items-center justify-center h-14 w-14 rounded-full bg-primary/10 border border-primary/20">
                    <i data-lucide="bot" class="h-7 w-7 text-primary"></i>
                </div>
                <h3 class="text-lg font-semibold text-black mt-4">Claude</h3>
                <p class="text-sm text-muted mt-2">Keep Claude conversations structured and findable.</p>
                <a href="{{ route('platform', 'claude') }}" class="text-sm font-medium text-primary hover:underline underline-offset-4 mt-3">Claude folders →</a>
            </div>
        </div>
    </div>
</section>
<!-- Platforms End -->
