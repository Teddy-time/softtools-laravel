@extends('layouts.base')

@section('title', 'Privacy Policy — Local-First AI Organization')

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
                    Privacy by Design
                </span>
                <h1 class="md:text-5xl/tight text-4xl text-dark tracking-normal font-bold mb-4 mt-4">
                    Privacy Policy
                </h1>
                <p class="text-base md:text-lg font-medium text-muted leading-7 max-w-2xl mx-auto">
                    AI Folders is engineered with a strict local-first architecture. We do not collect, read, store, or sell your AI conversations, prompts, or personal information.
                </p>
                <div class="mt-4 flex items-center justify-center gap-2 text-sm text-gray-500">
                    <i data-lucide="shield-check" class="h-4 w-4 text-emerald-600"></i>
                    <span>Effective Date: {{ date('F d, Y') }}</span>
                    <span class="text-gray-300">•</span>
                    <span>Version 1.0</span>
                </div>
            </div>
        </div>
    </section>
    <!-- Header Section End -->

    <!-- Privacy Content Section Start -->
    <section class="pb-24 pt-4 bg-gray-50/50">
        <div class="container max-w-4xl mx-auto">

            <!-- Privacy at a Glance Highlights Card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 mb-12">
                <div class="flex items-center gap-3 mb-6">
                    <div class="size-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                        <i data-lucide="shield" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Privacy at a Glance</h2>
                        <p class="text-sm text-muted">A quick summary of our core privacy commitments</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="hard-drive" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">100% Local Storage</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                Your folder structures, tags, bookmarks, and custom prompts are stored strictly locally on your device.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="eye-off" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">Zero Chat Collection</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                We never view, intercept, transmit, or store your chat messages, prompts, or answers from ChatGPT, Claude, or Gemini.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="ban" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">No Trackers or Analytics</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                No tracking pixels, behavioral telemetry, fingerprinting scripts, or third-party ad networks in the extension.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="size-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="user-x" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">No Account Required</h3>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                Install and begin organizing right away. No sign-up, email registration, password, or profile creation needed.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Policy Content Card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 md:p-12 space-y-10 text-gray-700 leading-relaxed">

                <!-- 1. Introduction -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">01.</span> Introduction & Core Philosophy
                    </h2>
                    <p class="mb-3">
                        SoftTools ("we," "our," or "us") develops <strong>AI Folders</strong>, a browser extension designed to help you organize conversations, build prompt libraries, and boost productivity across AI platforms including ChatGPT, Claude, and Google Gemini.
                    </p>
                    <p>
                        We operate on a simple principle: <strong>your AI workflow belongs exclusively to you</strong>. Users manage confidential work, proprietary code, creative writing, and personal thoughts with AI. We believe that privacy should not be a premium option or an afterthought — it is built directly into the software architecture by keeping all organizational data local to your computer.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 2. What We Do Not Collect -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">02.</span> What We Do NOT Collect
                    </h2>
                    <p class="mb-4">
                        To remove any ambiguity, here is an explicit list of the information AI Folders <strong>never</strong> accesses, transmits, or stores on our servers:
                    </p>

                    <div class="space-y-3 bg-red-50/50 border border-red-100 rounded-xl p-5 mb-4">
                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-red-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Conversation Content:</span>
                                <p class="text-sm text-gray-600">We do not read, process, intercept, copy, or log your conversation messages, questions, responses, attachments, or code snippets.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-red-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Custom Prompts & Notes:</span>
                                <p class="text-sm text-gray-600">Your prompt library and internal folder notes are never sent to our servers or accessible by our team.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-red-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Browsing History & Activity:</span>
                                <p class="text-sm text-gray-600">We do not monitor your web browsing, visited URLs, tabs, bookmarks, or actions outside the supported AI platform sidebars.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-red-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Analytics & Behavioral Telemetry:</span>
                                <p class="text-sm text-gray-600">We do not track which folders you click, how long you work, keystrokes, or how often you interact with the extension.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i data-lucide="x-circle" class="h-5 w-5 text-red-500 shrink-0 mt-0.5"></i>
                            <div>
                                <span class="font-semibold text-gray-900">Personal Identity Profiles:</span>
                                <p class="text-sm text-gray-600">We do not require or collect your name, physical address, or phone number to install and use the free extension.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100" />

                <!-- 3. Local-First Storage -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">03.</span> How Your Data Is Stored Locally
                    </h2>
                    <p class="mb-3">
                        When you create folders, assign colors, organize chats, or write custom prompts, that information is stored locally on your device.
                    </p>
                    <ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">
                        <li><strong>Stored Locally:</strong> Your folder hierarchy, custom prompts, and preferences remain strictly on your personal device.</li>
                        <li><strong>No Cloud Sync Requirement:</strong> AI Folders does not synchronize your chats to external third-party cloud servers.</li>
                        <li><strong>Full Data Portability:</strong> You can export all your folders and prompt configurations to a standard JSON backup file at any time, and import that file into another computer or browser without involving any remote servers.</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <!-- 4. Browser Permissions -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">04.</span> Browser Permissions in Plain English
                    </h2>
                    <p class="mb-4">
                        Modern web browsers (such as Google Chrome and Microsoft Edge) require extensions to declare permissions upfront. We adhere strictly to the principle of least privilege:
                    </p>

                    <div class="space-y-4">
                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">storage</code>
                                <span>Storage Permission</span>
                            </div>
                            <p class="text-sm text-muted">
                                Allows the extension to save your folder names, colors, hierarchy, and prompt templates to your local machine so they remain available between browser restarts.
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-xl p-4 bg-slate-50/50">
                            <div class="flex items-center gap-2 font-semibold text-gray-900 mb-1">
                                <code class="text-xs font-mono bg-primary/10 text-primary px-2 py-0.5 rounded">Host Permissions</code>
                                <span>Specific AI Sites (chatgpt.com, claude.ai, gemini.google.com)</span>
                            </div>
                            <p class="text-sm text-muted">
                                Allows the extension to inject the folder management sidebar UI into these specific websites and detect when you open an existing chat so you can assign it to a folder. The extension has no access to any other websites or domains.
                            </p>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100" />

                <!-- 5. Paid Subscriptions and Licensing -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">05.</span> Pro Subscriptions, Payments & Licensing
                    </h2>
                    <p class="mb-4">
                        AI Folders offers optional paid plans (AI Folders Pro) for advanced power users. Here is how transactions and licensing work:
                    </p>

                    <div class="space-y-4 text-sm text-gray-700">
                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">Payment Processing (Paddle as Merchant of Record)</h3>
                            <p class="text-muted leading-relaxed">
                                Financial transactions are securely handled by <strong>Paddle.com</strong>, our authorized Merchant of Record. Paddle processes checkout, currency conversions, applicable taxes (VAT/sales tax), and fraud prevention under strict PCI-DSS Level 1 compliance. <strong>SoftTools never receives, sees, or stores your credit card number, CVV, or banking credentials.</strong>
                            </p>
                        </div>

                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">Customer Email</h3>
                            <p class="text-muted leading-relaxed">
                                When a purchase succeeds, Paddle transmits your order information (email address, order ID, and chosen plan) to our licensing system. We use this email address exclusively to email your license key, send receipt documentation, and allow you to retrieve lost keys.
                            </p>
                        </div>

                        <div class="p-4 rounded-xl border border-gray-100 bg-white">
                            <h3 class="font-semibold text-gray-900 mb-1">License Activation & Anonymous Device Hash</h3>
                            <p class="text-muted leading-relaxed">
                                When you activate your Pro key inside the extension, your license key and an anonymous, cryptographic hash of an installation identifier are sent to our verification server. This ensures compliance with your plan's maximum seat limit (e.g., up to 4 devices per license). This token contains no personal data and cannot be used to track your activities or identify your hardware profile.
                            </p>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100" />

                <!-- 6. Support Inquiries -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">06.</span> Customer Support Communications
                    </h2>
                    <p class="mb-3">
                        If you reach out to our team through our contact form or via email (<a href="mailto:{{ config('contact.email') }}" class="text-primary font-medium hover:underline">{{ config('contact.email') }}</a>), we collect your email address and message contents solely to troubleshoot your issue and provide support.
                    </p>
                    <p>
                        We do not sell, rent, or share your contact details with external third parties for marketing or promotional campaigns.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 7. Data Retention & Deletion -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">07.</span> Data Retention, Control & Deletion
                    </h2>
                    <p class="mb-3">
                        Because your folders and organizational metadata reside exclusively on your machine, you maintain complete and permanent authority over your data:
                    </p>
                    <ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">
                        <li><strong>Manual Reset:</strong> You can clear your folder categories, tags, or prompt snippets anytime from the extension settings menu.</li>
                        <li><strong>Extension Removal:</strong> Uninstalling the extension immediately wipes all local records and settings stored by the extension on your device.</li>
                        <li><strong>License Record Requests:</strong> If you purchased a Pro license and wish to have your transaction record or email removed from our active database, you may email us at <a href="mailto:{{ config('contact.email') }}" class="text-primary hover:underline">{{ config('contact.email') }}</a> and we will process your request in accordance with applicable tax and legal recordkeeping laws.</li>
                    </ul>
                </section>

                <hr class="border-gray-100" />

                <!-- 8. Third-Party Platforms -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">08.</span> Third-Party AI Platforms
                    </h2>
                    <p class="mb-3">
                        AI Folders operates as an organizational layer on top of ChatGPT (OpenAI), Claude (Anthropic), and Google Gemini. When you converse with these platforms, you are interacting directly with those respective providers according to their own privacy policies and terms of service.
                    </p>
                    <p class="text-sm text-muted">
                        AI Folders does not alter, intercept, or reroute the API communications or data practices established between your browser and those AI providers.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 9. Children's Privacy -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">09.</span> Children's Privacy
                    </h2>
                    <p>
                        Our extension and website are not directed to individuals under the age of 13 (or under 16 in certain jurisdictions), and we do not knowingly solicit or collect personal information from minors.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 10. Rights Under GDPR & CCPA/CPRA -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">10.</span> Your Rights (GDPR & CCPA/CPRA)
                    </h2>
                    <p class="mb-3">
                        Whether you are located in the European Economic Area (EEA), the United Kingdom, California, or elsewhere, you possess legal rights regarding your personal information, including rights of access, rectification, deletion, and restriction.
                    </p>
                    <p class="mb-3">
                        Because AI Folders adopts an uncompromising policy of <strong>data minimization</strong> and zero user tracking, we do not hold personal data for standard extension users. For Pro license holders whose email is recorded for license delivery, you may exercise any statutory privacy rights by contacting our Data Protection contact.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 11. Policy Changes -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">11.</span> Changes to This Privacy Policy
                    </h2>
                    <p>
                        We may update this Privacy Policy periodically to reflect enhancements to our features, browser platform requirements, or statutory amendments. Whenever modifications are published, the "Effective Date" at the top of this document will be updated. We encourage you to review this page periodically.
                    </p>
                </section>

                <hr class="border-gray-100" />

                <!-- 12. Contact Information -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <span class="text-primary text-lg font-mono">12.</span> Contact Us
                    </h2>
                    <p class="mb-4">
                        If you have any questions, concerns, or requests regarding this Privacy Policy or our local-first data practices, please reach out to our team:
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
