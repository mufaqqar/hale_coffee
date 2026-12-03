<?php
$section = [
    'badge' => 'Wholesale & Custom Coffee Packaging',
    'title' => 'Why Specialty Roasters Choose Our Custom Coffee Bags',
    'intro' => 'Engineered to protect roasted beans from oxygen, moisture and light. High-barrier materials, custom branding, and low minimum order quantities tailored for independent coffee roasters worldwide.',

    'features' => [
        [
            'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>',
            'title' => 'Multi-Layer Aroma & Oxygen Barrier Protection',
            'desc' => 'Preserve freshly roasted coffee flavor and aroma for 6-12 months. Our packaging features advanced EVOH barriers, food-grade aluminum foil, and one-way degassing valves that allow CO2 to escape while blocking oxygen and moisture.',
            'tags' => [
                ['label' => '12-Month Freshness'],
                ['label' => 'Swiss One-Way Valves'],
                ['label' => 'Zero Oxygen Intake'],
            ],
        ],
        [
            'icon' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line>',
            'title' => 'Sustainable, Compostable & Recyclable Pouch Options',
            'desc' => 'Align your brand with eco-conscious consumers. Choose from certified biodegradable kraft paper pouches, 100% recyclable mono-material LDPE, or high-barrier recyclable mono-material PE bags that don\'t compromise on barrier protection.',
            'tags' => [
                ['label' => 'Certified Compostable'],
                ['label' => 'Recyclable Mono-PE'],
                ['label' => 'Earth-Friendly Kraft'],
            ],
        ],
        [
            'icon' => '<circle cx="12" cy="12" r="10"></circle><path d="M12 8v4l3 3"></path>',
            'title' => 'Low Minimums (500 MOQ) & Custom Print Finishes',
            'desc' => 'Perfect for startups and micro-lot releases. Low minimums of 500 pouches per design. High-definition digital and flexographic options. Choose premium custom finishes including soft-touch matte, spot UV, hot foil stamping, and tactile textures.',
            'tags' => [
                ['label' => 'From 500 Bags'],
                ['label' => 'Soft-Touch Matte & Spot UV'],
                ['label' => 'Digital Printing'],
            ],
        ],
    ],

    'ctas' => [
        [
            'label' => 'Request Custom Quote',
            'href' => '#',
            'icon' => '<line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline>',
            'class' => 'bg-secondary hover:bg-[#853a1d] text-white',
        ],
        [
            'label' => 'Read Full Packaging Guide',
            'href' => '#',
            'icon' => '<line x1="12" y1="5" x2="12" y2="19"></line><polyline points="19 12 12 19 5 12"></polyline>',
            'class' => 'bg-white hover:bg-gray-50 text-title_Clr border border-gray-300',
        ],
    ],

    'image' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=800&auto=format&fit=crop',

    'specs' => [
        ['label' => 'Material', 'value' => 'Kraft Paper / Foil / Mono-PE, Compostable'],
        ['label' => 'Degassing Valve', 'value' => 'Swiss One-Way Valve (Standard/Optional)'],
        ['label' => 'Bag Styles', 'value' => 'Flat Bottom, Stand-up Pouch, Side-Seal'],
        ['label' => 'Sizes & Capacity', 'value' => '250g, 500g, 1kg, 5kg (Custom sizes available)'],
        ['label' => 'Minimum Order', 'value' => 'From 500 Units (Digital Print)'],
        ['label' => 'Lead Time', 'value' => '7 - 15 Days (Express options available)'],
    ],
];
?>

<!-- Main Browser Window Container -->
<section class="py-16">
    <!-- Content Area -->
    <div class="container mx-auto px-4 ">
        <!-- Header Section -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span
                class="inline-block bg-badge_bg text-badge_text text-[10px] PoppinsMedium uppercase tracking-wider px-3 py-1 rounded-full border border-secondary/20 mb-4">
                <?= esc_html($section['badge']); ?>
            </span>
            <h2 class="text-3xl md:text-4xl PoppinsBold text-title_Clr font-semibold mb-4 leading-tight">
                <?= esc_html($section['title']); ?>
            </h2>
            <p class="text-sm PoppinsRegular text-text_muted leading-relaxed">
                <?= esc_html($section['intro']); ?>
            </p>
        </div>
        <!-- Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left Column: Features List -->
            <div class="lg:col-span-8 flex flex-col gap-4">
                <?php foreach ($section['features'] as $feature): ?>
                    <div class="bg-bg_card rounded-xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
                        <div class="text-secondary mt-1 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <?= $feature['icon']; ?>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg PoppinsBold text-title_Clr mb-2">
                                <?= esc_html($feature['title']); ?>
                            </h3>
                            <p class="text-sm PoppinsRegular text-title_Clr leading-relaxed mb-3">
                                <?= esc_html($feature['desc']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4 mt-4">
                    <?php foreach ($section['ctas'] as $cta): ?>
                        <a href="<?= esc_url($cta['href']); ?>"
                            class="<?= esc_attr($cta['class']); ?> text-sm PoppinsMedium py-2.5 px-6 rounded-full flex items-center gap-2 transition-colors shadow-md">
                            <?= esc_html($cta['label']); ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <?= $cta['icon']; ?>
                            </svg>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Right Column: Image & Specs -->
            <div class="lg:col-span-4 flex flex-col gap-6">
                <!-- Product Image -->
                <div
                    class="rounded-xl overflow-hidden h-[260px] w-full bg-gray-100 relative shadow-sm border border-gray-200">
                    <img src="<?= esc_url($section['image']); ?>" alt="Coffee Bags" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/10"></div>
                </div>
                <!-- Quick Tech Specs Card -->
                <div class="bg-[#fcf7f2] rounded-xl p-5 border border-[#f0e6db]">
                    <h4 class="font-bold text-sm PoppinsBold text-title_Clr mb-4">Quick Technical Specs</h4>
                    <div class="flex flex-col gap-2 text-xs">
                        <?php foreach ($section['specs'] as $spec): ?>
                            <div class="flex justify-between items-start">
                                <span class="text-xs PoppinsRegular text-text_muted w-1/3">
                                    <?= esc_html($spec['label']); ?>
                                </span>
                                <span class="text-xs PoppinsMedium text-title_Clr font-medium w-2/3 text-right">
                                    <?= esc_html($spec['value']); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>