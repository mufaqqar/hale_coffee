<?php
// Shared card data for all three tabs (same placeholder content as original)
$make_card = function( $title = 'Custom Cake & Pastry Boxes' ) {
    return [
        'min_order'    => 'Min. 5000 units',
        'delivery'     => 'Delivery: 8 - 9 weeks',
        'title'        => $title,
        'button_text'  => 'Request a Quote →',
        'button_url'   => '#',
        'image'        => get_template_directory_uri() . '/assets/images/packaging-partner.jpg',
        'image_alt'    => '',
        'badges'       => ['Best Price', 'Recycle', 'Foodsafe', 'Custom'],
    ];
};

$packaging_tabs = [
    [
        'id'    => 'tab1',
        'label' => 'Noissue Picks',
        'class' => 'noissue',
        'cards' => array_fill( 0, 7, $make_card() ),
    ],
    [
        'id'    => 'tab2',
        'label' => 'Most Popular',
        'class' => 'popular',
        'cards' => array_fill( 0, 7, $make_card() ),
    ],
    [
        'id'    => 'tab3',
        'label' => 'Ready to Ship',
        'class' => 'readytoship',
        'cards' => array_fill( 0, 7, $make_card() ),
    ],
];
?>

<section class="py-16">
    <div class="px-4">
        <div class="container mx-auto mb-8">
            <h2 class="md:text-4xl text-2xl font-bold text-coff_black capitalize">
                Packaging partner to world-leading brands
            </h2>
        </div>
        <!-- Tabs -->
        <div class="container mx-auto flex flex-wrap gap-2 justify-start mb-12">
            <?php foreach ( $packaging_tabs as $index => $tab ) : ?>
                <button class="tab-btn <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-tab="<?php echo esc_attr( $tab['id'] ); ?>">
                    <?php echo esc_html( $tab['label'] ); ?>
                </button>
            <?php endforeach; ?>
        </div>
        <!-- Tab Contents -->
        <?php foreach ( $packaging_tabs as $index => $tab ) : ?>
            <div id="<?php echo esc_attr( $tab['id'] ); ?>"
                 class="tab-content <?php echo $index === 0 ? '' : 'hidden'; ?>">
                <div class="<?php echo esc_attr( $tab['class'] ); ?>">
                    <?php foreach ( $tab['cards'] as $card ) : ?>
                        <div class="p-2">
                            <div class="rounded-xl p-2 hover:shadow-md group transition-all ease-in-out duration-300 overflow-hidden">
                                <img src="<?php echo esc_url( $card['image'] ); ?>"
                                     alt="<?php echo esc_attr( $card['image_alt'] ); ?>"
                                     class="rounded-xl">
                                <div class="mt-1">
                                    <span class="text-sm text-gray-500">
                                        <?php echo esc_html( $card['min_order'] ); ?>
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        .
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        <?php echo esc_html( $card['delivery'] ); ?>
                                    </span>
                                    <h3 class="text-xl font-semibold text-coff_black mt-2">
                                        <?php echo esc_html( $card['title'] ); ?>
                                    </h3>
                                    <a href="<?php echo esc_url( $card['button_url'] ); ?>"
                                       class="text-secondary font-medium mt-2 inline-block mb-4">
                                        <?php echo esc_html( $card['button_text'] ); ?>
                                    </a>
                                    <ul class="items-center gap-1 hidden group-hover:flex pb-3">
                                        <?php foreach ( $card['badges'] as $badge ) : ?>
                                            <li class="bg-primary px-3 py-1 text-xs rounded-full text-[10px] text-white">
                                                <?php echo esc_html( $badge ); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>