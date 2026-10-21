<!-- Contact Start -->
<section id="contact" class="py-20 bg-gray-50">
    <div class="container">
        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <div>
                <div>
                    <span class="text-sm text-primary uppercase font-semibold tracking-wider text-default-950 mb-6">Contact Us</span>
                </div>
                <h2 class="text-3xl md:text-4xl/tight font-semibold mt-4">Questions about Softtools AI Folders? We're here to help.</h2>
                <p class="text-base text-muted mt-4">Email us directly or use the form — we typically respond within one business day.</p>

                <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-start mt-10">
                    <div class="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <i data-lucide="mail" class="text-2xl text-primary"></i>
                    </div>
                    <div>
                        <h5 class="text-base text-muted font-medium mb-1">{{ config('contact.email') }}</h5>
                        <a href="mailto:{{ config('contact.email') }}" class="text-xs text-primary font-bold uppercase">Say hello</a>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-5 text-center sm:text-start mt-6">
                    <div class="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                        <i data-lucide="lightbulb" class="text-2xl text-primary"></i>
                    </div>
                    <div>
                        <h5 class="text-base text-muted font-medium mb-1">{{ config('contact.suggest_feature') }}</h5>
                        <p class="text-sm text-muted mb-1">Got an idea for Softtools AI Folders? Email us your feature suggestions.</p>
                        <a href="mailto:{{ config('contact.suggest_feature') }}" class="text-xs text-primary font-bold uppercase">Suggest a feature</a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 lg:ms-24">
                <div class="p-6 md:p-12 rounded-md shadow-lg bg-white">
                    @if (session('success'))
                        <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            <p class="font-semibold mb-1">Please fix the following:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="formFirstName" class="block text-sm/normal font-semibold text-black mb-2">First Name</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" class="block w-full text-sm rounded-md py-3 px-4 border-gray-200 focus:border-gray-300 focus:ring-transparent @error('first_name') border-red-400 @enderror" id="formFirstName" placeholder="Your first name..." required>
                            </div>

                            <div>
                                <label for="formLastName" class="block text-sm/normal font-semibold text-black mb-2">Last Name</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" class="block w-full text-sm rounded-md py-3 px-4 border-gray-200 focus:border-gray-300 focus:ring-transparent @error('last_name') border-red-400 @enderror" id="formLastName" placeholder="Your last name..." required>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="formEmail" class="block text-sm/normal font-semibold text-black mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="block w-full text-sm rounded-md py-3 px-4 border-gray-200 focus:border-gray-300 focus:ring-transparent @error('email') border-red-400 @enderror" id="formEmail" placeholder="Your email..." required>
                            </div>

                            <div class="sm:col-span-2">
                                <div class="mb-4">
                                    <label for="formMessages" class="block text-sm/normal font-semibold text-black mb-2">Message</label>
                                    <textarea name="message" class="block w-full text-sm rounded-md py-3 px-4 border-gray-200 focus:border-gray-300 focus:ring-transparent @error('message') border-red-400 @enderror" id="formMessages" rows="4" placeholder="How can we help?" required>{{ old('message') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="py-2 px-6 rounded-md text-base items-center justify-center border border-primary text-white bg-primary hover:bg-primaryDark transition-all duration-500 font-medium">Send Message <i class="mdi mdi-send ms-1"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact End -->
