{{-- ============================================================ --}}
{{-- QUICK INQUIRY POPUP — opens automatically once per visitor, or from any [data-open-inquiry] element --}}
{{-- ============================================================ --}}
<div id="inquiryPopup" class="inquiry-popup fixed inset-0 z-[9990] hidden items-center justify-center p-4 sm:p-6"
     role="dialog" aria-modal="true" aria-labelledby="inquiryPopupTitle" aria-hidden="true">

    <div class="inquiry-popup-backdrop absolute inset-0 bg-black/75 backdrop-blur-sm" data-close-inquiry></div>

    <div class="inquiry-popup-panel relative w-full max-w-4xl max-h-[calc(100dvh-2rem)] overflow-y-auto inquiry-no-scrollbar rounded-3xl border border-white/10 bg-anprix-darker shadow-2xl shadow-black/60 grid md:grid-cols-[5fr_7fr]">

        <button type="button" data-close-inquiry aria-label="Close"
                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full btn-primary flex items-center justify-center text-sm">
            <i class="fas fa-times no-animate"></i>
        </button>

        {{-- LEFT: brand panel --}}
        <div class="relative hidden md:flex hero-gradient p-7 lg:p-8 overflow-hidden">
            <div class="dot-pattern"></div>
            <div class="absolute -top-16 -left-16 w-56 h-56 bg-[#00ffb3]/15 blur-[90px] rounded-full"></div>
            <div class="absolute -bottom-16 -right-10 w-56 h-56 bg-[#00b7ff]/15 blur-[90px] rounded-full"></div>

            <div class="inquiry-frame relative flex flex-col w-full pl-6 py-6">
                <h2 class="text-[1.7rem] lg:text-3xl font-bold leading-tight text-white">
                    Let's Build <br>Something That <br><span class="green-text">Grows</span> Your <span class="blue-text">Business</span>
                </h2>

                <ul class="mt-6 space-y-4">
                    <li class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#00ffb3]/10 border border-[#00ffb3]/20 flex items-center justify-center green-text"><i class="fas fa-laptop-code no-animate"></i></span>
                        <span class="text-sm text-gray-300 font-medium">Website &amp; eCommerce Development</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#00b7ff]/10 border border-[#00b7ff]/20 flex items-center justify-center blue-text"><i class="fas fa-chart-line no-animate"></i></span>
                        <span class="text-sm text-gray-300 font-medium">SEO &amp; Digital Marketing</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#00ffb3]/10 border border-[#00ffb3]/20 flex items-center justify-center green-text"><i class="fas fa-bullhorn no-animate"></i></span>
                        <span class="text-sm text-gray-300 font-medium">Advertising &amp; Branding</span>
                    </li>
                </ul>

                <div class="mt-auto pt-6">
                    <p class="text-sm text-gray-400 leading-relaxed">You can<br>directly connect with us on</p>
                    <a href="tel:{{ preg_replace('/\s+/', '', config('anprix.phone')) }}"
                       class="mt-2 inline-block text-2xl lg:text-[1.65rem] font-bold text-white hover:text-anprix-primary transition-colors">
                        {{ config('anprix.phone') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- RIGHT: form (same fields as the contact page form, posts to the same endpoint) --}}
        <div class="p-5 sm:p-7 flex flex-col justify-center">
            <h2 id="inquiryPopupTitle" class="text-2xl sm:text-[1.7rem] font-bold text-white">
                Get in <span class="services-heading-gradient">touch</span>
            </h2>
            <p class="mt-1 text-sm text-gray-500">Tell us about your project and we'll reply within 24 hours.</p>

            <form id="inquiryPopupForm" class="mt-5 space-y-3" novalidate>
                <input type="hidden" name="form_type" value="contact">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="popupName" class="sr-only">Full Name *</label>
                        <div class="contact-form-input-wrap">
                            <i class="fas fa-user input-icon no-animate"></i>
                            <input id="popupName" type="text" name="name" placeholder="Enter Your Name *" required minlength="3" maxlength="80" autocomplete="name" class="contact-form-input">
                        </div>
                    </div>
                    <div>
                        <label for="popupEmail" class="sr-only">Email *</label>
                        <div class="contact-form-input-wrap">
                            <i class="fas fa-envelope input-icon no-animate"></i>
                            <input id="popupEmail" type="email" name="email" placeholder="Enter Email Address *" required maxlength="120" autocomplete="email" class="contact-form-input">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="popupPhone" class="sr-only">Phone (optional)</label>
                        <div class="contact-form-input-wrap">
                            <i class="fas fa-phone input-icon no-animate"></i>
                            <input id="popupPhone" type="tel" name="phone" placeholder="Phone Number (optional)" maxlength="15" autocomplete="tel" class="contact-form-input">
                        </div>
                    </div>

                    <div>
                        <label for="popupService" class="sr-only">Service Interested In *</label>
                        <div class="contact-form-input-wrap">
                            <i class="fas fa-cogs input-icon no-animate"></i>
                            <select id="popupService" name="service" required class="contact-form-input appearance-none cursor-pointer text-gray-500">
                                <option value="" disabled selected>Select a Service *</option>
                                <option value="Digital Marketing">Digital Marketing</option>
                                <option value="Advertising Services">Advertising Services</option>
                                <option value="Website Development">Website Development</option>
                                <option value="Software Development">Software Development</option>
                                <option value="Branding & Creative Services">Branding &amp; Creative Services</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-500 pointer-events-none no-animate"></i>
                        </div>
                    </div>

                </div>

                <div>
                    <label for="popupMessage" class="sr-only">Message *</label>
                    <div class="contact-form-input-wrap">
                        <textarea id="popupMessage" name="message" rows="4" placeholder="Tell us about your project... *" required minlength="10" maxlength="2000"
                                  class="contact-form-input resize-none"></textarea>
                        <i class="fas fa-comment-dots input-icon no-animate"></i>
                    </div>
                </div>

                <button type="submit" class="contact-submit-btn btn-primary w-full py-3 rounded-xl text-[15px] flex items-center justify-center gap-2 shadow-2xl">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>

                <p class="flex items-center justify-center gap-2 text-[11px] text-gray-500">
                    <i class="fas fa-lock text-[10px] no-animate"></i> Secure &amp; Confidential · No spam ever
                </p>

                <a href="tel:{{ preg_replace('/\s+/', '', config('anprix.phone')) }}" class="md:hidden flex items-center justify-center gap-2 text-sm text-gray-400">
                    Or call us: <span class="font-semibold text-white">{{ config('anprix.phone') }}</span>
                </a>
            </form>
        </div>
    </div>
</div>
