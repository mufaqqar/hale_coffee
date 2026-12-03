<?php if( have_rows('faqs_sections') ): ?>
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

            <?php $index = 0; ?>
            <?php while ( have_rows('faqs_sections') ) : the_row(); ?>
                <?php 
                $question = get_sub_field('title');
                $answer   = get_sub_field('description');
                $isActive = $index === 0;
                ?>
                <div class="faq-item <?php echo $isActive ? 'active' : ''; ?>">
                    <button class="faq-title">
                        <span>
                            <?php echo esc_html($question); ?>
                        </span>
                        <i class="fa-solid fa-chevron-down faq-icon"></i>
                    </button>
                    <div class="faq-content <?php echo $isActive ? 'open' : ''; ?>">
                        <div class="faq-body">
                            <?php echo esc_html($answer); ?>
                        </div>
                    </div>
                </div>
                <?php $index++; ?>
            <?php endwhile; ?>

        </div>
    </div>
</section>
<?php else: ?>

<?php endif; ?>
