<?php $__env->startSection('content'); ?>
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="">
            <!-- Header -->
            <div class="px-6 ">
                <h1 class="text-2xl font-semibold text-slate-900">Help & Support</h1>
            </div>

            <div class="p-6 space-y-8">
                <!-- Slideshow -->
                <section aria-label="Help slideshow">
                    <div id="help-slideshow" class="relative h-[240px] sm:h-[320px] lg:h-[420px] overflow-hidden rounded-3xl bg-slate-900">
                        <div id="help-slides" class="flex h-full gap-4 px-4 sm:px-6 transition-transform duration-700 ease-out will-change-transform">
                            <article class="relative h-full w-[88%] sm:w-[84%] lg:w-[82%] flex-none overflow-hidden rounded-2xl" data-carousel-slide>
                                <img src="<?php echo e(asset('images/slide1.jpg')); ?>" alt="Team reviewing performance dashboard" class="h-full w-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 sm:p-6">
                                    <p class="text-sm sm:text-base font-medium text-white">Get quick answers for common platform tasks</p>
                                </div>
                            </article>
                            <article class="relative h-full w-[88%] sm:w-[84%] lg:w-[82%] flex-none overflow-hidden rounded-2xl" data-carousel-slide>
                                <img src="<?php echo e(asset('images/slide2.jpg')); ?>" alt="Supervisor discussing tasks with student" class="h-full w-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 sm:p-6">
                                    <p class="text-sm sm:text-base font-medium text-white">Navigate support links faster from one page</p>
                                </div>
                            </article>
                            <article class="relative h-full w-[88%] sm:w-[84%] lg:w-[82%] flex-none overflow-hidden rounded-2xl" data-carousel-slide>
                                <img src="<?php echo e(asset('images/slide3.jpg')); ?>" alt="Office team collaborating at workstations" class="h-full w-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 sm:p-6">
                                    <p class="text-sm sm:text-base font-medium text-white">Search FAQs instantly with keywords</p>
                                </div>
                            </article>
                        </div>

                        <div id="help-dots" class="absolute inset-x-0 bottom-4 z-10 flex items-center justify-center gap-2">
                            <button type="button" class="h-3 w-3 rounded-full bg-white/50 transition-all duration-300" aria-label="Slide 1" data-dot="0"></button>
                            <button type="button" class="h-3 w-3 rounded-full bg-white/50 transition-all duration-300" aria-label="Slide 2" data-dot="1"></button>
                            <button type="button" class="h-3 w-3 rounded-full bg-white/50 transition-all duration-300" aria-label="Slide 3" data-dot="2"></button>
                        </div>
                    </div>
                </section>

                <!-- Search -->
                <div class="relative">
                    <input id="help-search" type="text" placeholder="Search FAQs..." class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-1 focus:ring-slate-900 focus:border-slate-900"/>
                    <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <!-- Quick Links -->
                <section>
                    <h2 class="text-lg font-medium text-slate-900 mb-4">Quick Links</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:bg-slate-50">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Profile & Settings</div>
                                <div class="text-sm text-slate-500">Update your account</div>
                            </div>
                        </a>
                        <a href="mailto:support@example.com" class="flex items-center gap-3 p-4 rounded-lg border border-slate-200 hover:bg-slate-50">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Email Support</div>
                                <div class="text-sm text-slate-500">support@example.com</div>
                            </div>
                        </a>
                    </div>
                </section>

                <!-- FAQs -->
                <section>
                    <h2 class="text-lg font-medium text-slate-900 mb-4">Frequently Asked Questions</h2>
                    <div id="faq-list" class="divide-y divide-slate-200 border border-slate-200 rounded-lg">
                        <details class="group" data-keywords="password reset change account">
                            <summary class="flex items-center justify-between p-4 cursor-pointer select-none">
                                <span class="font-medium text-slate-900">How do I reset my password?</span>
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-slate-600">
                                Go to Profile & Settings, then choose Change Password. Enter your current password and a new strong password.
                            </div>
                        </details>
                        <details class="group" data-keywords="contact support email help">
                            <summary class="flex items-center justify-between p-4 cursor-pointer select-none">
                                <span class="font-medium text-slate-900">How do I contact support?</span>
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-slate-600">
                                Email us at support@example.com with your account email and a description of the issue.
                            </div>
                        </details>
                        <details class="group" data-keywords="student add create profile data">
                            <summary class="flex items-center justify-between p-4 cursor-pointer select-none">
                                <span class="font-medium text-slate-900">How do I add a new student?</span>
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-slate-600">
                                Navigate to Personal Information, click Add Student, complete the required fields, and save.
                            </div>
                        </details>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slideshow = document.getElementById('help-slideshow');
    const slidesTrack = document.getElementById('help-slides');
    const slides = Array.from(document.querySelectorAll('[data-carousel-slide]'));
    const dots = Array.from(document.querySelectorAll('[data-dot]'));
    let activeIndex = 0;
    let autoSlideTimer = null;

    function setActiveDot(index) {
        dots.forEach((dot, i) => {
            const isActive = i === index;
            dot.classList.toggle('w-10', isActive);
            dot.classList.toggle('bg-white', isActive);
            dot.classList.toggle('bg-white/50', !isActive);
        });
    }

    function moveToSlide(index) {
        if (!slideshow || !slidesTrack || slides.length === 0) return;
        activeIndex = (index + slides.length) % slides.length;

        const activeSlide = slides[activeIndex];
        const trackPaddingLeft = parseFloat(window.getComputedStyle(slidesTrack).paddingLeft) || 0;
        const centeredOffset = activeSlide.offsetLeft - ((slideshow.clientWidth - activeSlide.clientWidth) / 2) - trackPaddingLeft;
        slidesTrack.style.transform = `translateX(${-Math.max(centeredOffset, 0)}px)`;
        setActiveDot(activeIndex);
    }

    function startAutoSlide() {
        if (slides.length <= 1) return;
        stopAutoSlide();
        autoSlideTimer = window.setInterval(() => {
            moveToSlide(activeIndex + 1);
        }, 4500);
    }

    function stopAutoSlide() {
        if (autoSlideTimer) {
            window.clearInterval(autoSlideTimer);
            autoSlideTimer = null;
        }
    }

    if (slideshow && slidesTrack && slides.length > 0) {
        moveToSlide(0);
        startAutoSlide();

        dots.forEach((dot, i) => {
            dot.addEventListener('click', function () {
                moveToSlide(i);
                startAutoSlide();
            });
        });

        slideshow.addEventListener('mouseenter', stopAutoSlide);
        slideshow.addEventListener('mouseleave', startAutoSlide);
        window.addEventListener('resize', function () {
            moveToSlide(activeIndex);
        });
    }

    const input = document.getElementById('help-search');
    const items = Array.from(document.querySelectorAll('#faq-list details'));
    if (!input) return;
    input.addEventListener('input', function () {
        const q = input.value.trim().toLowerCase();
        items.forEach(d => {
            const text = (d.textContent || '').toLowerCase();
            const keys = (d.getAttribute('data-keywords') || '').toLowerCase();
            const match = !q || text.includes(q) || keys.includes(q);
            d.style.display = match ? '' : 'none';
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\parpa\Documents\Project-System\01-CapstoneProject\resources\views/help.blade.php ENDPATH**/ ?>