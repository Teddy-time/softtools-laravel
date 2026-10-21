<!-- Features Deep Dive Start -->
<section id="features" class="py-20">
    <div class="container">
        <div class="max-w-2xl mx-auto text-center">
            <span class="text-sm text-primary uppercase font-semibold tracking-wider">Under the hood</span>
            <h2 class="text-3xl md:text-4xl/tight font-semibold text-black mt-4">
                Six surfaces. One organizer.
            </h2>
            <p class="text-base font-medium mt-4 text-muted">
                Each block below maps to a real part of the extension — not a marketing teaser.
            </p>
        </div>

        {{-- Sidebar panel --}}
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mt-16">
            <div>
                <span class="text-sm font-semibold text-primary uppercase tracking-wider">01 — Sidebar panel</span>
                <h3 class="text-2xl md:text-3xl font-semibold text-black mt-3">The panel that sits above your chat list</h3>
                <p class="text-muted mt-4">
                    After install, Softtools AI Folders loads in the host sidebar. From the header you add folders, toggle title search, open floating or organize views, and manage sort and rename actions on each row.
                </p>
                <ul class="mt-6 space-y-3 text-muted">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Color-coded folders and nested levels you expand from the panel header</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Filter the tree by chat or folder title with the search toggle</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Folder menus for manual order, A–Z / recent auto-sort, rename, and delete</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Drag the resize handle or collapse the body when you need chat-list room</span>
                    </li>
                </ul>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                <img src="/images/product/sidebar-panel.png" width="599" height="501" loading="lazy" decoding="async" alt="Softtools AI Folders nested, color-coded folders in the Claude sidebar" class="w-full h-auto max-h-[420px] object-contain object-top bg-slate-50">
            </div>
        </div>

        {{-- Floating panel --}}
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mt-20">
            <div class="order-2 lg:order-1 rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                <img src="/images/product/floating-panel.png" width="1330" height="713" loading="lazy" decoding="async" alt="Softtools AI Folders floating folders popup opened from the Claude sidebar" class="w-full h-auto max-h-[420px] object-contain object-top bg-slate-50">
            </div>
            <div class="order-1 lg:order-2">
                <span class="text-sm font-semibold text-primary uppercase tracking-wider">02 — Floating panel</span>
                <h3 class="text-2xl md:text-3xl font-semibold text-black mt-3">Detach the tree when the sidebar feels cramped</h3>
                <p class="text-muted mt-4">
                    The floating window mirrors the sidebar folder tree in a movable popup. Use it when the host column is too tight but you still want drag handles and the same organize tools.
                </p>
                <ul class="mt-6 space-y-3 text-muted">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Launch from the floating-panel icon in the Softtools AI Folders header</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Double-click the chrome to expand or collapse; pull edges or corners to resize</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Six-dot grips stay available for chats and folders, just like the sidebar</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Open any chat in a new browser tab from the square-with-arrow icon on the chat row</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Open chat in new tab supporting visual --}}
        <div class="mt-10 max-w-4xl mx-auto rounded-2xl overflow-hidden shadow-lg border border-slate-200 bg-white">
            <img src="/images/product/open-chat-new-tab.png" width="814" height="670" loading="lazy" decoding="async" alt="Open a Gemini chat in a new tab from the Softtools AI Folders floating panel" class="w-full h-auto max-h-[420px] object-contain object-top bg-slate-50">
        </div>

        {{-- Organize modal --}}
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mt-20">
            <div>
                <span class="text-sm font-semibold text-primary uppercase tracking-wider">03 — Organize</span>
                <h3 class="text-2xl md:text-3xl font-semibold text-black mt-3">Two columns: folders on the left, chats on the right</h3>
                <p class="text-muted mt-4">
                    Select a folder on the left to load its chats on the right. Drop a chat onto another folder to move it; nest folders by dragging one onto another.
                </p>
                <ul class="mt-6 space-y-3 text-muted">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Reorder the tree or nest a folder under a parent in one drag</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Inline rename, promote nested folders to root, or remove a branch</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Available from the header More menu and from each folder’s menu</span>
                    </li>
                </ul>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                <img src="/images/product/organize-modal.png" width="1657" height="659" loading="lazy" decoding="async" alt="Organize folders and chats with drag and drop" class="w-full h-auto max-h-[420px] object-contain object-top bg-slate-50">
            </div>
        </div>

        {{-- Extension manager --}}
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mt-20">
            <div class="order-2 lg:order-1 rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                <img src="/images/product/extension-manager.png" width="1156" height="949" loading="lazy" decoding="async" alt="Softtools AI Folders extension manager with unassigned chats" class="w-full h-auto max-h-[420px] object-contain object-top bg-slate-50">
            </div>
            <div class="order-1 lg:order-2">
                <span class="text-sm font-semibold text-primary uppercase tracking-wider">04 — Extension manager</span>
                <h3 class="text-2xl md:text-3xl font-semibold text-black mt-3">Toolbar popup for filing the leftover chats</h3>
                <p class="text-muted mt-4">
                    Pin the extension and open the manager when you want more width than the site sidebar. Unassigned chats land in their own list so you can search titles and file them into the tree.
                </p>
                <ul class="mt-6 space-y-3 text-muted">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Dedicated unassigned list for chats not yet in a folder</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Title filter on that list before you assign anything</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Same folder tree and drag-and-drop behavior as the sidebar</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Prompts --}}
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mt-20">
            <div>
                <span class="text-sm font-semibold text-primary uppercase tracking-wider">05 — Prompts</span>
                <h3 class="text-2xl md:text-3xl font-semibold text-black mt-3">Harvest prompts, then find where you used them</h3>
                <p class="text-muted mt-4">
                    Pull prompts out of conversations you already ran, keep them with a chat, or open All Prompts for a library across chats on that site. Search through chats for references to a prompt when you need the original thread.
                </p>
                <ul class="mt-6 space-y-3 text-muted">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Open prompts stored against the current chat from its menu</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Harvest existing user messages into Softtools AI Folders storage</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Search chats for references to a saved prompt</span>
                    </li>
                </ul>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                <img src="/images/product/extension-manager.png" width="1156" height="949" loading="lazy" decoding="async" alt="Softtools AI Folders prompts and manager workspace" class="w-full h-auto max-h-[420px] object-contain object-top bg-slate-50">
            </div>
        </div>

        {{-- Settings & backup --}}
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mt-20">
            <div class="order-2 lg:order-1 space-y-6">
                <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                    <img src="/images/product/settings.png" width="743" height="374" loading="lazy" decoding="async" alt="Softtools AI Folders settings and theme options" class="w-full h-auto max-h-[280px] object-contain object-top bg-slate-50">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 bg-white">
                    <img src="/images/product/backup-restore.png" width="693" height="665" loading="lazy" decoding="async" alt="Export and import Softtools AI Folders backup" class="w-full h-auto max-h-[280px] object-contain object-top bg-slate-50">
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <span class="text-sm font-semibold text-primary uppercase tracking-wider">06 — Settings &amp; backup</span>
                <h3 class="text-2xl md:text-3xl font-semibold text-black mt-3">Theme preference plus a portable backup file</h3>
                <p class="text-muted mt-4">
                    Settings lives under the header More menu. Pick how the panel looks, then export or import a backup when you switch computers. Backups restore folders and chats for that AI platform — they do not move chats between ChatGPT, Gemini, and Claude.
                </p>
                <ul class="mt-6 space-y-3 text-muted">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Default (follow host), forced dark, or forced light</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>Download a backup that includes folders, chats, and related preferences</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check" class="h-5 w-5 text-primary shrink-0 mt-0.5"></i>
                        <span>On import, choose merge with what you have or replace it entirely</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- Features Deep Dive End -->
