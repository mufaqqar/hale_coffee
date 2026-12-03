<?php
$brand_packaging_cards = [
    [
        'title' => 'Custom Printed Coffee Bags',
        'description' => 'Your logo, colors and roast details, printed sharp on every bag. Packaging that looks great on the shelf and keeps your coffee fresh inside.',
        'tags' => ['Custom print', 'Coffee bags'],
        'button_text' => 'See Custom Bags',
        'button_url' => '#',
        'image' => get_template_directory_uri() . '/assets/images/digital-pingrounds.jpg',
        'image_alt' => 'Custom printed coffee bags',
    ],
    [
        'title' => 'Stand-Up and Flat-Bottom Pouches',
        'description' => 'Pouches that stand tall and give your brand plenty of room. Add a zipper or valve to keep coffee fresh after opening.',
        'tags' => ['Zipper', 'Valve options'],
        'button_text' => 'See Pouches',
        'button_url' => '#',
        'image' => get_template_directory_uri() . '/assets/images/digital-pingrounds.jpg',
        'image_alt' => 'Stand-up and flat-bottom pouches',
    ],
    [
        'title' => 'Eco-Friendly Coffee Pouches',
        'description' => 'Recyclable and compostable options that still protect your beans. A more innocent choice that prints your brand clearly.',
        'tags' => ['Recyclable', 'Compostable'],
        'button_text' => 'See Eco Pouches',
        'button_url' => '#',
        'image' => get_template_directory_uri() . '/assets/images/digital-pingrounds.jpg',
        'image_alt' => 'Eco-friendly coffee pouches',
    ],
    [
        'title' => 'Cups for Every Drink',
        'description' => 'Paper and plastic cups for hot drinks, iced drinks and desserts. Add matching lids, sleeves and carriers, and print your brand on every one.',
        'tags' => ['Cups', 'Lids and sleeves'],
        'button_text' => 'See Cups',
        'button_url' => '#',
        'image' => get_template_directory_uri() . '/assets/images/digital-pingrounds.jpg',
        'image_alt' => 'Printed cups for every drink',
    ],
    [
        'title' => 'Printed Boxes for Coffee Brands',
        'description' => 'Strong, printed boxes for shipping, gifts and subscription orders. Pick a style that protects your coffee and makes opening it feel good.',
        'tags' => ['Mailer boxes', 'Gift packaging'],
        'button_text' => 'See Boxes',
        'button_url' => '#',
        'image' => get_template_directory_uri() . '/assets/images/digital-pingrounds.jpg',
        'image_alt' => 'Printed boxes for coffee brands',
    ],
    [
        'title' => 'Instant and Single-Serve Packs',
        'description' => 'Flat pouches for single servings and instant coffee. Strong barriers keep the powder dry and easy to flow.',
        'tags' => ['Single-serve', 'Instant coffee'],
        'button_text' => 'See Single-Serve Packs',
        'button_url' => '#',
        'image' => get_template_directory_uri() . '/assets/images/digital-pingrounds.jpg',
        'image_alt' => 'Instant and single-serve packs',
    ],
];
?>

<section class="py-16 bg-black">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <span class="font-semibold text-base uppercase tracking-wider text-white">
                brands of all sizes
            </span>
            <h2 class="md:text-4xl text-2xl font-bold text-white capitalize mt-1">
                Custom packaging for brands of all sizes
            </h2>
        </div>
        <div class="grid md:grid-cols-3 grid-cols-1 gap-6">
            <?php foreach ($brand_packaging_cards as $card): ?>
                <div
                    class="bg-white rounded-xl shadow hover:shadow-md transform hover:-translate-y-5 transition-all ease-in-out duration-300">
                    <img src="<?php echo esc_url($card['image']); ?>" alt="<?php echo esc_attr($card['image_alt']); ?>"
                        class="rounded-t-xl" />
                    <div class="p-7">
                        <h3 class="text-2xl font-semibold text-coff_black mb-1.5">
                            <?php echo esc_html($card['title']); ?>
                        </h3>
                        <p class="text-sm font-normal text-coff_black mb-4">
                            <?php echo esc_html($card['description']); ?>
                        </p>
                        <hr />
                        <ul class="my-4 flex flex-wrap gap-3 text-xs font-normal text-coff_black opacity-80">
                            <?php foreach ($card['tags'] as $tag): ?>
                                <li>— <?php echo esc_html(strtoupper($tag)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?php echo esc_url($card['button_url']); ?>"
                            class="text-sm font-medium px-4 py-2 border border-secondary text-white bg-secondary hover:bg-primary hover:border-primary inline-block">
                            <?php echo esc_html($card['button_text']); ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>