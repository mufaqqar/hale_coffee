<?php
$faq_items = [
    [
        'question' => 'Which custom coffee cups can I order?',
        'answer' => 'Single-wall, double-wall, and ripple-wall paper cups. Lids, sleeves, and carriers are available too. All of it can carry your branding.',
    ],
    [
        'question' => 'What cup sizes do you make?',
        'answer' => 'Our range starts at 4oz for espresso and goes up to 20oz. Need something in between, or a different size? Tell us, and we\'ll see what we can do.',
    ],
    [
        'question' => 'What is the minimum order quantity (MOQ)?',
        'answer' => 'You can start with 1,000 cups. That keeps custom printing within reach for a new cafe or a small business, and the price per cup drops as your order gets bigger.',
    ],
    [
        'question' => 'Can I put my own logo on the cups?',
        'answer' => 'Yes, you can. Send over your logo, colours, or full artwork, and we\'ll print it on any cup in our range. No design ready? Our team can put one together with you.',
    ],
    [
        'question' => 'Are your coffee cups eco-friendly?',
        'answer' => 'Yes. We offer recyclable and compostable options made from sustainably sourced paper and plant-based PLA lining, so you can serve great coffee while caring for the planet.',
    ],
    [
        'question' => 'Are your cups safe for hot and cold drinks?',
        'answer' => 'Absolutely. Our cups are food-safe and built to handle hot drinks like coffee and tea as well as cold drinks like iced coffee and smoothies. Double-wall and ripple cups keep hands comfortable even with very hot drinks.',
    ],
    [
        'question' => 'Do you supply lids, sleeves, and other accessories?',
        'answer' => 'Yes. We provide matching lids, cup sleeves, stirrers, and carriers, so you can get your whole takeaway range from one supplier.',
    ],
    [
        'question' => 'How long do production and delivery take?',
        'answer' => 'Most custom orders arrive within 2 to 3 weeks after you approve the artwork. Plain stock cups are quicker. We deliver across the UK.',
    ],
    [
        'question' => 'Can I see a sample before ordering in bulk?',
        'answer' => 'Sure. Ask for a sample, and you can check the size, feel, and finish yourself. For custom designs, you get a digital proof first. Nothing goes to print until you approve it.',
    ],
    [
        'question' => 'How are single, double, and ripple wall cups different?',
        'answer' => 'Single-wall cups are thin and light, good for quick drinks. Double-wall cups have a second layer that holds the heat in. Ripple wall cups have a ridged outer layer, so your hands stay comfortable, and you can skip the sleeve.',
    ],
    [
        'question' => 'How do I place an order or get a quote?',
        'answer' => 'Click the "Get Free Quote" button, tell us your cup type, size, quantity, and design, and our team will reply with a quote within 24 hours.',
    ],
    [
        'question' => 'Do you offer discounts on bulk or repeat orders?',
        'answer' => 'We do. Bigger orders bring the price per cup down, and if you order from us regularly, we\'re happy to offer better rates.',
    ],
];
?>

<section class="py-20 bg-coff_black relative overflow-hidden">

    <!-- Background Overlay -->
    <div class="absolute inset-0 opacity-20">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/faq-bg.jpg"
            class="w-full h-full object-cover object-center" alt="">
    </div>

    <div class="container mx-auto px-4 relative z-10">

        <div class="max-w-4xl mx-auto">

            <div class="text-center mb-14">

                <h2 class="text-5xl font-bold text-white mb-4">
                    FAQs
                </h2>

                <p class="text-white text-lg">
                    Don't see your question?
                    <a href="#" class="text-white transition">
                        Visit our FAQ page
                    </a>
                    or
                    <a href="#" class="text-white transition">
                        Contact us
                    </a>.
                </p>

            </div>

            <?php foreach ($faq_items as $index => $faq): ?>
                <div class="faq-item <?php echo $index === 0 ? 'active' : ''; ?>">
                    <button class="faq-title">
                        <span>
                            <?php echo esc_html($faq['question']); ?>
                        </span>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </button>
                    <div class="faq-content <?php echo $index === 0 ? 'open' : ''; ?>">
                        <div class="faq-body">
                            <?php echo esc_html($faq['answer']); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>