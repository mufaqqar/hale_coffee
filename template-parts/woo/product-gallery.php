<?php
/**
 * WooCommerce Product Gallery
 */

if (!is_product())
    return;

global $product;

$attachment_ids = $product->get_gallery_image_ids();
$main_image_id = $product->get_image_id();

// Include featured image first
$images = [];

if ($main_image_id) {
    array_unshift($attachment_ids, $main_image_id);
}

foreach ($attachment_ids as $id) {
    $images[] = [
        'full'  => wp_get_attachment_image_url($id, 'hale_product'),
        'thumb' => wp_get_attachment_image_url($id, 'hale_product_thumbs'),
        'alt'   => get_post_meta($id, '_wp_attachment_image_alt', true),
    ];
}

if (empty($images))
    return;
?>

<div class="content single">
    <div class="container">

        <!-- MAIN SLIDER -->
        <div class="product-slider">
            <?php foreach ($images as $index => $img): ?>
            <div class="w-full h-full object-contain rounded-[12px]">
                <img src="<?php echo esc_url($img['full']); ?>" alt="<?php echo esc_attr($img['alt']); ?>"
                    class="w-full h-full object-cover rounded-[12px] max-h-[605px]" loading="lazy">
            </div>
            <?php endforeach; ?>
        </div>

        <!-- THUMBNAILS -->
        <div class="thumb-wrapper product-thumbs singleproducts">
            <?php foreach ($images as $index => $img): ?>
            <div class="group !h-[150px] min-w-[150px] m-1.5 rounded-[10px] ">
                <img src="<?php echo esc_url($img['thumb']); ?>" alt="<?php echo esc_attr($img['alt']); ?>"
                    class="w-full group-hover:scale-105 rounded-[10px] transition-all duration-100 ease-linear object-cover"
                    loading="lazy">
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<?php get_template_part('template-parts/woo/product-trust'); ?>

<script>
jQuery(document).ready(function($) {

    if (!$('.product-slider').length) {
        return;
    }

    var $slider = $('.product-slider');
    var $thumbs = $('.product-thumbs');

    $slider.slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        infinite: true,
        speed: 500,
        asNavFor: '.product-thumbs',
        lazyLoad: 'ondemand'
    });

    $thumbs.slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.product-slider',
        focusOnSelect: true,
        arrows: false,
        dots: false,
        infinite: true,
        draggable: true,
        swipe: true,
        touchMove: true
    });

    // Sync 'active' class on thumbnails
    function setActiveThumb() {
        var current = $slider.slick('slickCurrentSlide');
        $thumbs.find('.slick-slide').removeClass('active');
        $thumbs.find('.slick-slide').eq(current).addClass('active');
    }

    setActiveThumb();

    $slider.on('beforeChange', function(event, slick, currentSlide, nextSlide) {
        $thumbs.find('.slick-slide').removeClass('active');
        $thumbs.find('.slick-slide').eq(nextSlide).addClass('active');
    });

});
</script>