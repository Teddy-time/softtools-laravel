@extends('layouts.base')

@section('title', 'Privacy Policy')
@section('meta_description', 'How Softtools AI Folders handles your data: folders and chats stay in your browser, and SoftTools servers only receive license activation details for Pro.')
@section('breadcrumb', 'Privacy Policy')

@section('content')
    <!-- Navbar Start -->
    @include('partials.nav-dark')
    <!-- Navbar End -->

    <!-- Header Section Start -->
    <section class="relative pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden bg-gradient-to-b from-slate-100 via-white to-white">
        <div
            class="absolute inset-0 bg-no-repeat bg-cover bg-center opacity-50 pointer-events-none"
            style="background-image: url('/images/home/hero-atmosphere.jpg');"
            aria-hidden="true"
        ></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white pointer-events-none" aria-hidden="true"></div>

        <div class="container relative">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-semibold bg-primary/10 text-primary uppercase tracking-wider">
                    Local-First Architecture
                </span>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-4">
                    Privacy Policy
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 max-w-2xl mx-auto">
                    Softtools AI Folders stores organization data locally in your browser. SoftTools servers receive only the minimum data needed to validate Pro licenses (license key and device ID)—not your chats, prompts, or AI-account credentials.
                </p>
                <div class="mt-4 flex items-center justify-center gap-2 text-sm text-gray-500">
                    <i data-lucide="shield-check" class="h-4 w-4 text-emerald-600"></i>
                    <span>Effective Date: October 7, 2026</span>
                    <span class="text-gray-300">•</span>
                    <span>Version 1.2</span>
                </div>
            </div>
        </div>
    </section>
    <!-- Header Section End -->

    <!-- Privacy Content Section Start -->
    <section class="pb-24 pt-4 bg-gray-50/50">
        <div class="container max-w-4xl mx-auto">

            <!-- Privacy at a Glance -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 mb-12">
                <div class="flex items-center gap-3 mb-6">
                    <div class="size-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                        <i data-lucide="shield" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Privacy at a Glance</h2>
                        <p class="text-sm text-muted">How data is handled on your device versus SoftTools servers</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="hard-drive" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">Local Browser Storage</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                Folders, chat identifiers/titles/URLs, saved prompt text, UI preferences, license entitlement, and a locally generated device ID are stored in Chrome local storage on your device.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="server" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">Servers Do Not Receive Chats</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                SoftTools production servers at www.softtools.dev receive license activation traffic only (license key + device ID). Chat content, prompts, AI-account emails, and cookies are not uploaded to SoftTools.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="ban" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">No Ad Trackers in the Extension</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                The extension does not include third-party advertising networks, tracking pixels, or behavioral analytics SDKs.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="user-x" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">No SoftTools Account Required</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                You can install and use the free extension without creating a SoftTools account. Optional Pro purchases are handled by Polar; license checks use only a key and device ID.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Policy Content -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 md:p-12 space-y-10 text-gray-700 leading-relaxed">

                <!-- 1. Introduction -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">01.</span> Introduction
                    </h2>
                    <p class="mb-3">
                        SoftTools ("we," "our," or "us") develops <strong>Softtools AI Folders</strong>, a browser extension that helps you organize conversations and prompt libraries across ChatGPT, Claude, and Google Gemini.
                    </p>
                    <p class="mb-3">
                        This Privacy Policy describes what the extension processes on your device, what (if anything) is sent to SoftTools servers, and how optional Pro payments are handled. It is intended to be consistent with the Chrome Web Store data-safety disclosures for this product, which indicate that certain categories of data—personally identifiable information, authentication-related information, personal communications, and website content—may be handled <em>locally</em> for product features, while SoftTools servers receive only licensing data as described below.
                    </p>
                    <p>
                        This page is public and does not require login.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 2. Data processed locally -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">02.</span> Data Processed and Stored Locally
                    </h2>
                    <p class="mb-4">
                        To provide folder organization and related features, Softtools AI Folders may process and store the following information <strong>in your browser’s local extension storage</strong> (<code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">chrome.storage</code>). This data remains on your device unless you export it yourself:
                    </p>

                    <ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">
                        <li><strong>Folder structures and UI preferences</strong> used to organize chats and prompts.</li>
                        <li><strong>Chat metadata</strong> such as chat identifiers, titles, and URLs needed to place conversations into folders.</li>
                        <li><strong>Saved prompt text</strong> that you choose to store in the extension’s prompt library.</li>
                        <li><strong>Account identity fields</strong> (for example email, display name, profile picture URL, and account ID) read from ChatGPT, Claude, or Gemini solely to scope folders to the signed-in account on that platform. This identity data is stored locally and is <strong>not</strong> sent to SoftTools servers.</li>
                        <li><strong>SoftTools license entitlement state</strong> (for example whether Pro is active on this installation).</li>
                        <li><strong>A stable device / installation ID</strong> generated locally with a random UUID (<code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">crypto.randomUUID</code>). It is used only to enforce Pro seat / device limits and is not a hardware fingerprint derived from your machine.</li>
                    </ul>

                    <p class="text-sm text-muted mb-3">
                        Separately, on Claude, the extension may use the browser’s <code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">cookies</code> API for <strong>claude.ai only</strong> to make authenticated account API calls needed for identity resolution. Those cookies are not transmitted to SoftTools.
                    </p>
                    <p class="text-sm text-muted">
                        The extension may also run content scripts (including in the page’s main world) on supported AI sites to observe certain fetch/XHR responses for identity resolution and product features. This processing happens in your browser for local functionality; SoftTools does not receive AI conversation content through these mechanisms.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 3. What SoftTools servers receive -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">03.</span> What SoftTools Servers Receive
                    </h2>
                    <p class="mb-4">
                        In production, network requests from the extension to SoftTools go only to <strong>https://www.softtools.dev</strong>. For Pro licensing, the extension may <code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">POST</code> license activate, status, and deactivate requests with a payload limited to:
                    </p>
                    <ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">
                        <li><strong>license key</strong></li>
                        <li><strong>device_id</strong> (the locally generated UUID described above)</li>
                    </ul>
                    <p class="mb-4">
                        SoftTools license endpoints do <strong>not</strong> receive chat messages, prompt library contents, AI-platform account emails, cookies, browsing history, or other website content from ChatGPT, Claude, or Gemini.
                    </p>

                    <div class="space-y-3 bg-slate-50 border border-slate-100 rounded-xl p-5 mb-4">
                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-slate-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Not uploaded to SoftTools:</span>
                                <p class="text-sm text-gray-600">Conversation message bodies, answers, attachments, or code snippets from AI platforms.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-slate-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Not uploaded to SoftTools:</span>
                                <p class="text-sm text-gray-600">Saved prompt text and folder notes stored in local extension storage.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-slate-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Not uploaded to SoftTools:</span>
                                <p class="text-sm text-gray-600">AI-platform account email/name/picture used for local folder scoping, or Claude cookies used for Claude account API calls.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-slate-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Not collected by SoftTools for analytics:</span>
                                <p class="text-sm text-gray-600">Behavioral telemetry about which folders you click, keystrokes, or time spent in the extension.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100" />

                <!-- 4. Local control & export -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">04.</span> Local Control, Export & Backup
                    </h2>
                    <p class="mb-3">
                        Organizational data for folders and prompts lives in your browser. You can:
                    </p>
                    <ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">
                        <li><strong>Export / backup</strong> folders and prompt configurations (for example as a JSON file) and import them on another browser or computer without sending that file through SoftTools servers.</li>
                        <li><strong>Clear or reset</strong> local folder and prompt data from the extension’s settings.</li>
                        <li><strong>Uninstall</strong> the extension, which removes the extension’s local storage on that browser profile (subject to normal browser behavior).</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <!-- 5. Browser permissions -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">05.</span> Browser Permissions in Plain English
                    </h2>
                    <p class="mb-4">
                        Chrome requires extensions to declare permissions. Softtools AI Folders requests the following:
                    </p>

                    <div class="space-y-4">
                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">storage</code>
                                <span>Storage</span>
                            </div>
                            <p class="text-sm text-muted">
                                Saves folders, chat metadata, saved prompts, UI preferences, license entitlement, and the local device ID on your device so they persist between browser sessions.
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">cookies</code>
                                <span>Cookies</span>
                            </div>
                            <p class="text-sm text-muted">
                                Used only for <strong>claude.ai</strong> so the extension can make authenticated Claude account API calls needed for identity resolution. SoftTools does not receive these cookies.
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">tabs</code>
                                <span>Tabs</span>
                            </div>
                            <p class="text-sm text-muted">
                                Lets the extension detect and work with relevant AI-platform tabs (for example to open or focus a chat and associate it with a folder). It is not used to build a general browsing-history profile for SoftTools.
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">sidePanel</code>
                                <span>Side Panel</span>
                            </div>
                            <p class="text-sm text-muted">
                                Displays the Softtools AI Folders side panel UI in Chrome so you can manage folders and prompts alongside the AI site.
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">alarms</code>
                                <span>Alarms</span>
                            </div>
                            <p class="text-sm text-muted">
                                Schedules periodic background tasks such as license status checks. Alarms do not grant SoftTools access to your chat content.
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">Host permissions</code>
                                <span>Supported sites</span>
                            </div>
                            <p class="text-sm text-muted mb-2">
                                The extension declares host access only to these origins:
                            </p>
                            <ul class="list-disc list-inside text-sm text-muted space-y-1 mb-2">
                                <li><code class="text-xs font-mono bg-white px-1.5 py-0.5 rounded border border-gray-100">https://chatgpt.com/*</code> — inject UI and resolve ChatGPT account/chat context for folders.</li>
                                <li><code class="text-xs font-mono bg-white px-1.5 py-0.5 rounded border border-gray-100">https://claude.ai/*</code> — inject UI, resolve Claude account/chat context, and (with cookies) call Claude account APIs as needed.</li>
                                <li><code class="text-xs font-mono bg-white px-1.5 py-0.5 rounded border border-gray-100">https://gemini.google.com/*</code> — inject UI and resolve Gemini account/chat context for folders.</li>
                                <li><code class="text-xs font-mono bg-white px-1.5 py-0.5 rounded border border-gray-100">https://www.softtools.dev/*</code> — license activate / status / deactivate requests with <code class="text-xs font-mono">{ key, device_id }</code> only.</li>
                            </ul>
                            <p class="text-sm text-muted">
                                The extension does not request host access to arbitrary unrelated websites beyond these declared origins.
                            </p>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100" />

                <!-- 6. Payments -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">06.</span> Pro Subscriptions, Payments & Licensing
                    </h2>
                    <p class="mb-4">
                        Softtools AI Folders offers optional paid plans (Softtools AI Folders Pro). Transactions and licensing work as follows:
                    </p>

                    <div class="space-y-4 text-sm text-gray-700">
                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">Payment Processing (Polar as Merchant of Record)</h3>
                            <p class="text-muted leading-relaxed">
                                Checkout is handled by <strong>Polar</strong> (<strong>Polar Software, Inc.</strong>), our Merchant of Record. Polar processes payment, taxes, and related compliance. <strong>SoftTools does not store your card numbers</strong> (card data is handled by Polar under its own policies and PCI obligations).
                            </p>
                        </div>

                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">Customer Email & Order Information</h3>
                            <p class="text-muted leading-relaxed">
                                When a purchase succeeds, Polar provides SoftTools with order information such as your email address, order ID, and plan so we can deliver your license key, send receipts, and help you recover a lost key.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">License Activation & Device ID</h3>
                            <p class="text-muted leading-relaxed">
                                When you activate a Pro key in the extension, the extension sends your <strong>license key</strong> and a <strong>random, locally generated installation/device ID (UUID)</strong> to SoftTools so we can enforce your plan’s seat/device limit. That identifier is not described as a cryptographic hash of hardware attributes; it is a UUID created on the device for licensing only and is not used to track your AI conversations.
                            </p>
                        </div>

                        @if (config('affiliates.enabled'))
                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">Affiliate Referral Links (Website Only)</h3>
                            <p class="text-muted leading-relaxed">
                                If you reach our website through an affiliate's link (for example <code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">?ref=…</code>), we set a first-party cookie named <code class="text-xs font-mono bg-slate-100 px-1.5 py-0.5 rounded">{{ config('affiliates.cookie.name') }}</code> that holds only the affiliate's code, for {{ config('affiliates.cookie.days') }} days. If you then buy Pro, the code is passed to Polar with your order so we can pay that affiliate a commission. We also log the visit (the page you landed on, the referring site, your browser's user agent and a one-way hashed visitor ID derived from your IP address) to count clicks and prevent fraud. Affiliates see totals and commission amounts only, never your email address or other personal details. This cookie is not used by the extension and is not used for advertising.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">Affiliate Accounts</h3>
                            <p class="text-muted leading-relaxed">
                                If you apply to our <a href="{{ route('affiliate-program') }}" class="text-primary font-medium hover:underline">affiliate program</a>, we store your name, email address, website, application answers and, once you add them, your payout details (stored encrypted). We use this to review your application, track your referrals and pay your commissions, and keep payment records for as long as tax and accounting law requires.
                            </p>
                        </div>
                        @endif
                    </div>
                </section>

                <hr class="border-gray-100" />

                <!-- 7. Support -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">07.</span> Customer Support Communications
                    </h2>
                    <p class="mb-3">
                        If you contact us through our contact form or email (<a href="mailto:{{ config('contact.email') }}" class="text-primary font-medium hover:underline">{{ config('contact.email') }}</a>), we collect your email address and message contents solely to respond and troubleshoot.
                    </p>
                    <p>
                        We do not sell, rent, or share your contact details with third parties for marketing campaigns.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 8. Retention -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">08.</span> Data Retention, Control & Deletion
                    </h2>
                    <p class="mb-3">
                        Local folder and prompt data remain under your control on your device as described in section 04.
                    </p>
                    <ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">
                        <li><strong>License records:</strong> SoftTools retains license keys, associated order/email information from Polar, and device activation records as needed to provide the product and meet tax or legal recordkeeping requirements.</li>
                        <li><strong>Deletion requests:</strong> If you purchased Pro and want your transaction or email record removed from our active systems where legally permitted, email <a href="mailto:{{ config('contact.email') }}" class="text-primary hover:underline">{{ config('contact.email') }}</a> and we will process the request subject to applicable law.</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <!-- 9. Third-party AI platforms -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">09.</span> Third-Party AI Platforms
                    </h2>
                    <p class="mb-3">
                        Softtools AI Folders is an organizational layer used alongside ChatGPT (OpenAI), Claude (Anthropic), and Google Gemini. When you chat with those services, you interact with those providers under their own privacy policies and terms.
                    </p>
                    <p class="mb-3">
                        On supported sites, the extension may locally inspect certain page network responses and account APIs to resolve which account is signed in and which chat is open, so folders can work correctly. SoftTools does <strong>not</strong> receive your AI conversation content as a result of that local processing, and SoftTools does not operate as a relay for your chats to those providers.
                    </p>
                    <p class="text-sm text-muted">
                        Your use of ChatGPT, Claude, and Gemini continues to be governed by those companies’ policies; SoftTools is not responsible for their independent data practices.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 10. Children -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">10.</span> Children's Privacy
                    </h2>
                    <p>
                        Our extension and website are not directed to individuals under the age of 13 (or under 16 in certain jurisdictions), and we do not knowingly solicit or collect personal information from children.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 11. GDPR / CCPA -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">11.</span> Your Rights (GDPR & CCPA/CPRA)
                    </h2>
                    <p class="mb-3">
                        Depending on where you live (including the EEA, United Kingdom, and California), you may have rights to access, correct, delete, or restrict certain personal information we hold, and to object to or limit certain processing.
                    </p>
                    <p class="mb-3">
                        For standard free use, SoftTools typically does not hold your AI-platform account data or chat content on our servers—those items, when used by the extension, remain local. For Pro customers, SoftTools may hold licensing and purchase-related personal data (such as email and device activation IDs). You may exercise applicable privacy rights by contacting us at the address below.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 12. Changes -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">12.</span> Changes to This Privacy Policy
                    </h2>
                    <p>
                        We may update this Privacy Policy to reflect product changes, store requirements, or law. When we publish changes, we will update the Effective Date and version at the top of this page. Continued use of the extension after an update constitutes acceptance of the revised policy where permitted by law.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 13. Contact -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">13.</span> Contact Us
                    </h2>
                    <p class="mb-4">
                        Questions or privacy requests regarding this policy or Softtools AI Folders:
                    </p>
                    <div class="p-5 rounded-xl bg-slate-50 border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-900">SoftTools Support & Privacy Desk</p>
                            <p class="text-sm text-muted mt-0.5">Email: <a href="mailto:{{ config('contact.email') }}" class="text-primary font-medium hover:underline">{{ config('contact.email') }}</a></p>
                        </div>
                        <a href="{{ route('contact') }}" class="py-2 px-4 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primaryDark transition-all inline-flex items-center gap-2 self-start sm:self-auto">
                            <span>Contact Support</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </section>

            </div>

        </div>
    </section>
    <!-- Privacy Content Section End -->

    @include('partials.footer')
@endsection
