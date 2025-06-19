<section class="faq-section">
    <div class="faq-container">
        <div class="flex flex-col items-start justify-start">
            <h1 class="text-green text-lg font-bold">FAQ</h1>
            <p class="text-blue text-5xl font-bold">Answers of common questions</p>
        </div>
        <div class="mt-10">
            <!-- question 1 -->
            <div class="faq">
                <div class="faq-header">
                    <h1 class="faq-title">What types of businesses can use your bots ?</h1>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-body hidden">
                    <p class="faq-paragraph">The main difference between the plans is the number of interactions and the
                        storage capacity. The higher the plan, the more interactions and storage you can have.</p>
                </div>
            </div>
            <!-- question 2 -->
            <div class="faq">
                <div class="faq-header">
                    <h1 class="faq-title">How long does it take to set up a bot ?</h1>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-body hidden">
                    <p class="faq-paragraph">The main difference between the plans is the number of interactions and the
                        storage capacity. The higher the plan, the more interactions and storage you can have.</p>
                </div>
            </div>
            <!-- question 3 -->
            <div class="faq">
                <div class="faq-header">
                    <h1 class="faq-title">How long does it take to set up a bot ?</h1>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-body hidden">
                    <p class="faq-paragraph">The main difference between the plans is the number of interactions and the
                        storage capacity. The higher the plan, the more interactions and storage you can have.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<script type="application/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const faqHeaders = document.querySelectorAll('.faq-header');

        faqHeaders.forEach(header => {
            header.addEventListener('click', function () {
                const faqBody = this.nextElementSibling;
                const icon = this.querySelector('i');
                faqBody.classList.toggle('hidden');
                if (faqBody.classList.contains('hidden')) {
                    faqBody.style.maxHeight = null;
                } else {
                    faqBody.style.maxHeight = faqBody.scrollHeight + 'px';
                }
                icon.classList.toggle('fa-chevron-down');
                icon.classList.toggle('fa-chevron-up');
            });
        });
    });
</script>
