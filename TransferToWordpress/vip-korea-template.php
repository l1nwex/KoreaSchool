<?php
/*
Template Name: VIP-Пакет "От нуля до Кореи"
*/
get_header();
$hero_title = get_field('hero_title');
$hero_subtitle = get_field('hero_subtitle');
$course_start_text = get_field('course_start_text');
$camp_date_text = get_field('camp_date_text');
$button_text = get_field('button_text');
$whatsapp_link = get_field('whatsapp_link');
$telegram_link = get_field('telegram_link');
$about_title = get_field('about_title');
$about_heading = get_field('about_heading');
$about_description = get_field('about_description');
$about_subheading = get_field('about_subheading');
$packet_title = get_field('packet_title');
$individual_format_title = get_field('individual_format_title');
$mini_group_title = get_field('mini_group_title');
$section_title = get_field('pricing_section_title');
$individual_section = get_field('individual_pricing_section');
$group_section = get_field('group_pricing_section');
// $payment_title = get_field('payment_title', 'options') ?: 'Удобные варианты оплаты:';
// $payment_options = get_field('payment_options', 'options');
// $installment_option = get_field('installment_option', 'options');
// $partners = get_field('payment_partners', 'options');

?>

<?php get_template_part('section-breadcrumbs'); ?>
    <div class="page">
        <section class="hero">
            <div class="container hero-container">
                <div class="content-hero">
                    <div class="hero-details">
                        <?php if ($hero_title) : ?>
                        <h1>
                            <?php echo ($hero_title); ?>
                        </h1>
                        <?php endif; ?>
        
                        <div class="hero-info">
                            <?php if ($hero_subtitle) : ?>
                            <h2>
                                <?php echo esc_html($hero_subtitle); ?>
                            </h2>
                            <?php endif; ?>
        
                            <ul class="hero-list">
                                <?php if ($course_start_text) : ?>
                                <li class="hero-list-item">
                                    <img style="margin-right: 8px;"
                                        src="<?php echo get_template_directory_uri(); ?>/images/calendar-korea.webp" alt="">
                                    <?php echo esc_html($course_start_text); ?>
                                </li>
                                <?php endif; ?>
        
                                <?php if ($camp_date_text) : ?>
                                <li class="hero-list-item">
                                    <img style="margin-right: 8px;"
                                        src="<?php echo get_template_directory_uri(); ?>/images/tent-korea.webp" alt="">
                                    <?php echo esc_html($camp_date_text); ?>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div> 
                        <div class="cta-hero">
                            <?php if ($button_text) : ?>
                            <button class="btn-hero js-show-popup" data-langid="40" data-popup="event-header-singup" aria-label="Записаться на курсы" tabindex="0">
                                <?php echo esc_html($button_text); ?>
                            </button>
                            <?php endif; ?>
        
                            <div class="hero-social">
                                <?php if ($whatsapp_link) : ?>
                                <a href="<?php echo esc_url($whatsapp_link); ?>">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/whatsapp-tokyo.svg"
                                        alt="whatsapp">
                                </a>
                                <?php endif; ?>
        
                                <?php if ($telegram_link) : ?>
                                <a href="<?php echo esc_url($telegram_link); ?>">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/telegram-tokyo.svg"
                                        alt="telegram">
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="about-block">
            <div class="container">
                <?php if ($about_title) : ?>
                <h2 class="about-title">
                    <?php echo esc_html($about_title); ?>
                </h2>
                <?php endif; ?>
                    
                <div class="about_content">
                    <div class="about_content-top">
                        <div class="about_content-text">
                            <?php if ($main_heading = get_field('main_heading')): ?>
                            <h3>
                                <?php echo esc_html($main_heading); ?>
                            </h3>
                            <?php endif; ?>
                        
                            <ul>
                                <div class="about_content-list-text">
                                    <span>
                                        <?php echo esc_html(get_field('package_description') ?: 'Тогда этот пакет для вас.'); ?>
                                    </span>
                                    <?php echo esc_html(get_field('package_benefits_intro') ?: 'С VIP-пакетом вы получаете:'); ?>
                                </div>
                        
                                <?php if (have_rows('benefits_list')): ?>
                                <?php while (have_rows('benefits_list')): the_row(); ?>
                                <li class="about_content-list-text-item">
                                    <?php echo esc_html(get_sub_field('benefit')); ?>
                                </li>
                                <?php endwhile; ?>
                                <?php endif; ?>
                            </ul>
                        
                            <?php if ($sub_heading = get_field('sub_heading')): ?>
                            <h4>
                                <?php echo esc_html($sub_heading); ?>
                            </h4>
                            <?php endif; ?>
                        
                            <?php if ($conclusion_text = get_field('conclusion_text')): ?>
                            <p>
                                <?php echo wp_kses_post($conclusion_text); ?>
                            </p>
                            <?php endif; ?>
                        </div> <!-- Закрывающий тег для about_content-text -->
                        <div class="img-mobile"><img src="<?php echo get_template_directory_uri(); ?>/images/girl-korea.png"
                                    alt=""></div>
                    </div> <!-- Закрывающий тег для about_content-top -->
                
                    <div class="about_content-cards">
                        <?php if (have_rows('cards')): ?>
                        <?php while (have_rows('cards')): the_row(); 
                                            $card_image = get_sub_field('card_image');
                                            $card_text = get_sub_field('card_text');
                                        ?>
                        <div class="about_content-card">
                            <?php if ($card_image): ?>
                            <img src="<?php echo esc_url($card_image['url']); ?>" alt="<?php echo esc_attr($card_image['alt']); ?>">
                            <?php endif; ?>
                    
                            <?php if ($card_text): ?>
                            <p>
                                <?php echo esc_html($card_text); ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
            </div>
        </section>
        <section class="packet">
            <div class="container">
                <?php if ($packet_title) : ?>
                <h2 class="packet-title">
                    <?php echo esc_html($packet_title); ?>
                </h2>
                <?php endif; ?>
        
                <div class="packet-content">
                    <div class="packet-buttons">
                        <?php if ($individual_format_title) : ?>
                        <button class="packet-btn" data-id="1">
                            <?php echo esc_html($individual_format_title); ?>
                        </button>
                        <?php endif; ?>
        
                        <?php if ($mini_group_title) : ?>
                        <button class="packet-btn" data-id="2">
                            <?php echo esc_html($mini_group_title); ?>
                        </button>
                        <?php endif; ?>
                    </div>
        
                    <div class="packet-packets">
                        <!-- Индивидуальный формат -->
                        <div class="packet-accordion">
                            <button class="accordion-btn mobile-only accordion-open">
                                <span>
                                    <?php echo esc_html($individual_format_title); ?>
                                </span>
                                <svg class="accordion-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
        
                            <div class="individualPacket packet-cards accordion-content accordion-open" id="1">
                                <div class="packet-packets-item">
                                    <?php if ($individual_main_title = get_field('individual_main_title')) : ?>
                                    <h3>
                                        <?php echo esc_html($individual_main_title); ?>
                                    </h3>
                                    <?php endif; ?>
        
                                    <?php if (have_rows('individual_main_list')) : ?>
                                    <ul class="packet-packets-item-desc">
                                        <?php while (have_rows('individual_main_list')) : the_row(); ?>
                                        <li class="packets-item-desc-items">
                                            <?php echo wp_kses_post(get_sub_field('item_text')); ?>
                                            <?php if (have_rows('sub_items')) : ?>
                                            <ul>
                                                <?php while (have_rows('sub_items')) : the_row(); ?>
                                                <li>
                                                    <?php echo esc_html(get_sub_field('sub_item_text')); ?>
                                                </li>
                                                <?php endwhile; ?>
                                            </ul>
                                            <?php endif; ?>
                                        </li>
                                        <?php endwhile; ?>
                                    </ul>
                                    <?php endif; ?>
                                </div>
        
                                <div class="packet-packets-item-sub">
                                    <?php if ($individual_why_title = get_field('individual_why_title')) : ?>
                                    <h3>
                                        <?php echo esc_html($individual_why_title); ?>
                                    </h3>
                                    <?php endif; ?>
        
                                    <?php if (have_rows('individual_why_list')) : ?>
                                    <ul class="packet-packets-item-desc-sub">
                                        <?php while (have_rows('individual_why_list')) : the_row(); ?>
                                        <li class="packets-item-desc-items-sub">
                                            <?php echo esc_html(get_sub_field('why_item_text')); ?>
                                        </li>
                                        <?php endwhile; ?>
                                    </ul>
                                    <?php endif; ?>
                                </div>
        
                                <div class="collapse-wrapper" style="margin-top: 16px;">
                                    <button class="collapse-btn">
                                        <span>Свернуть</span>
                                        <svg class="collapse-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 6.5L6 1.5L11 6.5" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
        
                        <!-- Мини-группа -->
                        <div class="packet-accordion">
                            <button class="accordion-btn mobile-only">
                                <span>
                                    <?php echo esc_html($mini_group_title); ?>
                                </span>
                                <svg class="accordion-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 1.5L6 6.5L11 1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
        
                            <div class="miniPacket packet-cards accordion-content" id="2">
                                <div class="packet-packets-item">
                                    <?php if ($mini_group_main_title = get_field('mini_group_main_title')) : ?>
                                    <h3>
                                        <?php echo esc_html($mini_group_main_title); ?>
                                    </h3>
                                    <?php endif; ?>
        
                                    <?php if (have_rows('mini_group_main_list')) : ?>
                                    <ul class="packet-packets-item-desc">
                                        <?php while (have_rows('mini_group_main_list')) : the_row(); ?>
                                        <li class="packets-item-desc-items">
                                            <?php echo esc_html(get_sub_field('item_text')); ?>
                                        </li>
                                        <?php endwhile; ?>
                                    </ul>
                                    <?php endif; ?>
                                </div>
        
                                <div class="packet-packets-item-sub">
                                    <?php if ($mini_group_why_title = get_field('mini_group_why_title')) : ?>
                                    <h3>
                                        <?php echo esc_html($mini_group_why_title); ?>
                                    </h3>
                                    <?php endif; ?>
        
                                    <?php if (have_rows('mini_group_why_list')) : ?>
                                    <ul class="packet-packets-item-desc-sub">
                                        <?php while (have_rows('mini_group_why_list')) : the_row(); ?>
                                        <li class="packets-item-desc-items-sub">
                                            <?php echo esc_html(get_sub_field('why_item_text')); ?>
                                        </li>
                                        <?php endwhile; ?>
                                    </ul>
                                    <?php endif; ?>
                                </div>
        
                                <div class="collapse-wrapper" style="margin-top: 16px;">
                                    <button class="collapse-btn">
                                        <span>Свернуть</span>
                                        <svg class="collapse-icon" width="12" height="8" viewBox="0 0 12 8" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 6.5L6 1.5L11 6.5" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="camp">
            <div class="container">
                <h2 class="camp-title">
                    <?php echo esc_html(get_field('camp_title', 'option') ?: 'Летний лагерь в Корее'); ?>
                </h2>
        
                <div class="first_content">
                    <div class="first_content-img">
                        <?php if ($city_heading = get_field('city_heading')): ?>
                        <h3>
                            <?php echo esc_html($city_heading); ?>
                        </h3>
                        <?php endif; ?>
        
                        <?php if ($city_description = get_field('city_description')): ?>
                        <p>
                            <?php echo esc_html($city_description); ?>
                        </p>
                        <?php endif; ?>
        
                        <?php 
                        $camp_image = get_field('camp_image');
                        if ($camp_image): ?>
                        <img src="<?php echo esc_url($camp_image['url']); ?>" alt="<?php echo esc_attr($camp_image['alt']); ?>">
                        <?php endif; ?>
                    </div>
        
                    <div class="first_content-cards">
                        <?php if ($package_heading = get_field('package_heading')): ?>
                        <h3>
                            <?php echo esc_html($package_heading); ?>
                        </h3>
                        <?php endif; ?>
        
                        <div class="first_content-card">
                            <?php if (have_rows('package_includes')): ?>
                            <?php while (have_rows('package_includes')): the_row(); 
                                    $item_text = get_sub_field('item_text');
                                    $item_icon = get_sub_field('item_icon');
                                ?>
                            <div class="first_content-card-item">
                                <?php if ($item_text): ?>
                                <p>
                                    <?php echo esc_html($item_text); ?>
                                </p>
                                <?php endif; ?>
        
                                <?php if ($item_icon): ?>
                                <img src="<?php echo esc_url($item_icon['url']); ?>"
                                    alt="<?php echo esc_attr($item_icon['alt']); ?>">
                                <?php endif; ?>
                            </div>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
        
                <div class="second_content">
                    <?php if ($support_heading = get_field('support_heading')): ?>
                    <h3>
                        <?php echo esc_html($support_heading); ?>
                    </h3>
                    <?php endif; ?>
        
                    <?php 
                        get_template_part('section-foto');
                    ?>
        
                    <div class="camp_download-btn">
                        <?php if (have_rows('camp_buttons')): ?>
                        <?php while (have_rows('camp_buttons')): the_row(); 
                                $button_text = get_sub_field('button_text');
                                $button_link = get_sub_field('button_link');
                            ?>
                        <a href="<?php echo esc_url($button_link); ?>" class="download-btn" target="_blank" rel="noopener noreferrer">
                            <?php echo esc_html($button_text); ?>
                        </a>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <section class="pricing-container">
            <div class="container">
                <div class="pricing-block">
                    <?php if ($section_title) : ?>
                    <h2 class="section-title">
                        <?php echo esc_html($section_title); ?>
                    </h2>
                    <?php endif; ?>
                
                    <!-- Индивидуальные занятия -->
                    <?php if ($individual_section) : ?>
                    <div class="pricing-section">
                        <div class="pricing-subtitle">
                            <?php if ($individual_section['subtitle']) : ?>
                            <h3 class="subtitle-group">
                                <?php echo esc_html($individual_section['subtitle']); ?>
                            </h3>
                            <?php endif; ?>
                
                            <?php if ($individual_section['subtitle_image']) : ?>
                            <img src="<?php echo esc_url($individual_section['subtitle_image']['url']); ?>" class="subtitle-image"
                                alt="<?php echo esc_attr($individual_section['subtitle_image']['alt']); ?>">
                            <?php endif; ?>
                        </div>
                
                        <table class="pricing-table">
                            <thead class="pricing-service">
                                <tr class="service-table">
                                    <th class="service-stroke service-stroke-name">Услуга</th>
                                    <th class="service-stroke">Стоимость по отдельности</th>
                                    <th class="service-stroke">Входит в пакет</th>
                                </tr>
                            </thead>
                            <tbody class="pricing-body">
                                <?php foreach ($individual_section['services'] as $service) : ?>
                                <tr class="body-table">
                                    <td class="body-name">
                                        <?php echo esc_html($service['name']); ?>
                                    </td>
                                    <td class="body-price">
                                        <?php echo esc_html($service['price']); ?>
                                    </td>
                                    <td class="<?php echo $service['included'] ? 'included' : 'not-included'; ?>">
                                        <img src="<?php echo $service['included'] 
                                                    ? esc_url($individual_section['check_icon']['url']) 
                                                    : esc_url($individual_section['present_icon']['url']); ?>" alt="">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                
                        <table class="total-table">
                            <tbody class="total-body">
                                <?php foreach ($individual_section['total_prices'] as $total) : ?>
                                <tr class="total-row">
                                    <td class="total-label">
                                        <?php echo esc_html($total['label']); ?>
                                        <?php if (!empty($total['note'])) : ?>
                                        <p class="total-note">
                                            <?php echo esc_html($total['note']); ?>
                                        </p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="total-price">
                                        <?php echo esc_html($total['price']); ?>
                                    </td>
                                    <td class="total-empty"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                
                        <div class="book-container">
                            <?php if ($individual_section['button_text']) : ?>
                            <button class="book-button js-show-popup" data-langid="40" data-popup="event-header-singup" aria-label="Записаться на курсы" tabindex="0">
                                <?php echo esc_html($individual_section['button_text']); ?>
                            </button>
                            <?php endif; ?>
                            <div class="book-link-items">
                                <?php if ($individual_section['whatsapp_link']) : ?>
                            <a href="<?php echo esc_url($individual_section['whatsapp_link']); ?>" class="book-link">
                                <img src="<?php echo esc_url($individual_section['whatsapp_icon']['url']); ?>" class="book-image"
                                    alt="WhatsApp">
                            </a>
                            <?php endif; ?>
                
                            <?php if ($individual_section['telegram_link']) : ?>
                            <a href="<?php echo esc_url($individual_section['telegram_link']); ?>" class="book-link">
                                <img src="<?php echo esc_url($individual_section['telegram_icon']['url']); ?>" class="book-image"
                                    alt="Telegram">
                            </a>
                            <?php endif; ?>
                            </div>
                            
                        </div>
                    </div>
                    <?php endif; ?>
                
                    <!-- Мини-группы -->
                    <?php if ($group_section) : ?>
                    <div class="pricing-section">
                        <div class="pricing-subtitle">
                            <?php if ($group_section['subtitle']) : ?>
                            <h3 class="subtitle-group">
                                <?php echo esc_html($group_section['subtitle']); ?>
                            </h3>
                            <?php endif; ?>
                
                            <?php if ($group_section['subtitle_image']) : ?>
                            <img src="<?php echo esc_url($group_section['subtitle_image']['url']); ?>" class="subtitle-image"
                                alt="<?php echo esc_attr($group_section['subtitle_image']['alt']); ?>">
                            <?php endif; ?>
                        </div>
                
                        <table class="pricing-table">
                            <thead class="pricing-service">
                                <tr class="service-table">
                                    <th class="service-stroke service-stroke-name">Услуга</th>
                                    <th class="service-stroke">Стоимость по отдельности</th>
                                    <th class="service-stroke">Входит в пакет</th>
                                </tr>
                            </thead>
                            <tbody class="pricing-body">
                                <?php foreach ($group_section['services'] as $service) : ?>
                                <tr class="body-table">
                                    <td class="body-name">
                                        <?php echo esc_html($service['name']); ?>
                                    </td>
                                    <td class="body-price">
                                        <?php echo esc_html($service['price']); ?>
                                    </td>
                                    <td class="<?php echo $service['included'] ? 'included' : 'not-included'; ?>">
                                        <img src="<?php echo $service['included'] 
                                                    ? esc_url($group_section['check_icon']['url']) 
                                                    : esc_url($group_section['present_icon']['url']); ?>" alt="">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                
                        <table class="total-table">
                            <tbody class="total-body">
                                <?php foreach ($group_section['total_prices'] as $total) : ?>
                                <tr class="total-row">
                                    <td class="total-label">
                                        <?php echo esc_html($total['label']); ?>
                                        <?php if (!empty($total['note'])) : ?>
                                        <p class="total-note">
                                            <?php echo esc_html($total['note']); ?>
                                        </p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="total-price">
                                        <?php echo esc_html($total['price']); ?>
                                    </td>
                                    <td class="total-empty"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                
                        <div class="book-container">
                            <?php if ($group_section['button_text']) : ?>
                            <button class="book-button js-show-popup" data-langid="40" data-popup="event-header-singup" aria-label="Записаться на курсы" tabindex="0">
                                <?php echo esc_html($group_section['button_text']); ?>
                            </button>
                            <?php endif; ?>
                            <div class="book-link-items">
                                <?php if ($group_section['whatsapp_link']) : ?>
                            <a href="<?php echo esc_url($group_section['whatsapp_link']); ?>" class="book-link">
                                <img src="<?php echo esc_url($group_section['whatsapp_icon']['url']); ?>" class="book-image"
                                    alt="WhatsApp">
                            </a>
                            <?php endif; ?>
                
                            <?php if ($group_section['telegram_link']) : ?>
                            <a href="<?php echo esc_url($group_section['telegram_link']); ?>" class="book-link">
                                <img src="<?php echo esc_url($group_section['telegram_icon']['url']); ?>" class="book-image"
                                    alt="Telegram">
                            </a>
                            <?php endif; ?>
                            </div>

                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="payment-block">
                    <?php if ($title = get_field('payment_title')): ?>
                    <h3>
                        <?php echo esc_html($title); ?>
                    </h3>
                    <?php else: ?>
                    <h3>Удобные варианты оплаты:</h3>
                    <?php endif; ?>
                
                    <?php if (have_rows('payment_options')): 
                        // Разделим элементы на две группы
                        $first_group = [];
                        $second_group = [];
                        $total_items = count(get_field('payment_options'));
                        
                        while (have_rows('payment_options')): the_row();
                            $item = [
                                'icon' => get_sub_field('icon'),
                                'text' => get_sub_field('text'),
                                'is_secondary' => get_sub_field('is_secondary') // Добавьте это поле в ACF (true/false)
                            ];
                            
                            if ($item['is_secondary']) {
                                $second_group[] = $item;
                            } else {
                                $first_group[] = $item;
                            }
                        endwhile;
                        ?>
                
                    <div class="payment_plus">
                        <?php foreach ($first_group as $item): ?>
                        <div class="payment_plus-item">
                            <?php if ($item['icon']): ?>
                            <img src="<?php echo esc_url($item['icon']['url']); ?>" style="width: 40px; height: 40px;"
                                alt="<?php echo esc_attr($item['icon']['alt']); ?>">
                            <?php endif; ?>
                
                            <div>
                                <?php if (strpos($item['text'], '<br>') !== false): ?>
                                <span>
                                    <?php echo wp_kses_post($item['text']); ?>
                                </span>
                                <?php else: ?>
                                <?php echo wp_kses_post($item['text']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                
                    <div class="payment_plus2">
                        <?php foreach ($second_group as $item): ?>
                        <div class="payment_plus-item">
                            <?php if ($item['icon']): ?>
                            <img src="<?php echo esc_url($item['icon']['url']); ?>" style="width: 40px; height: 40px;"
                                alt="<?php echo esc_attr($item['icon']['alt']); ?>">
                            <?php endif; ?>
                
                            <div>
                                <?php echo wp_kses_post($item['text']); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                
                        <?php 
                            $alfa = get_field('bank_partner_alfa');
                            $tinkoff = get_field('bank_partner_tinkoff');
                            ?>
                
                        <?php if ($alfa || $tinkoff): ?>
                        <div class="payment_plus-item-parther">
                            <?php if ($alfa): ?>
                            <img class="parther-alfa" style="width: 145px; height: 30px;" src="<?php echo esc_url($alfa['url']); ?>"
                                alt="<?php echo esc_attr($alfa['alt']); ?>">
                            <?php endif; ?>
                
                            <?php if ($tinkoff): ?>
                            <img class="parther-tbank" style="width: 114px; height: 35px;" src="<?php echo esc_url($tinkoff['url']); ?>"
                                alt="<?php echo esc_attr($tinkoff['alt']); ?>">
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="discount-block">
                    <svg class="discount-border" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                        <defs>
                            <linearGradient id="discountGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="rgba(74, 86, 157, 0.7)"/>
                                <stop offset="100%" stop-color="rgba(225, 22, 22, 0.7)"/>
                            </linearGradient>
                        </defs>
                        <rect x="0" y="0" width="100%" height="100%" rx="40" ry="40" fill="none" stroke="url(#discountGrad)" stroke-width="1" stroke-dasharray="32 32"/>
                    </svg>
                    <?php if ($title = get_field('discount_title')): ?>
                    <h3>
                        <?php echo esc_html($title); ?>
                    </h3>
                    <?php endif; ?>
                
                    <div class="discount-cards">
                        <?php if (have_rows('discount_cards')): ?>
                        <?php while (have_rows('discount_cards')): the_row(); ?>
                        <div class="discount-card discount-card<?php echo get_row_index(); ?>">
                            <?php if ($main_text = get_sub_field('main_text')): ?>
                            <?php echo $main_text; // Разрешает HTML (например, <span>) ?>
                            <?php endif; ?>
                
                            <?php if ($secondary_text = get_sub_field('secondary_text')): ?>
                            <div>
                                <?php echo $secondary_text; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <section class="whyisbest">
            <div class="container">
                <?php if ($title = get_field('whyisbest_title')) : ?>
                <h2 class="whyisbest-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <?php endif; ?>
        
                <div class="whyisbest-content">
                    <?php if (have_rows('cards_group_1')) : ?>
                    <div class="whyisbest-content-cards1">
                        <?php while (have_rows('cards_group_1')) : the_row(); ?>
                        <div class="whyisbest-content-card">
                            <?php if ($icon = get_sub_field('icon')) : ?>
                            <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                            <?php endif; ?>
                            <?php if ($text = get_sub_field('text')) : ?>
                            <div>
                                <?php echo esc_html($text); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endif; ?>
        
                    <?php if (have_rows('cards_group_2')) : ?>
                    <div class="whyisbest-content-cards2">
                        <?php while (have_rows('cards_group_2')) : the_row(); ?>
                        <div class="whyisbest-content-card">
                            <?php if ($icon = get_sub_field('icon')) : ?>
                            <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                            <?php endif; ?>
                            <?php if ($text = get_sub_field('text')) : ?>
                            <div>
                                <?php echo esc_html($text); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php get_template_part('section-reviews') ?>
        <section class="consultation">
            <div class="container">
                <div class="consultation_content">
                    <div class="consultation_content-block">
                        <div class="consultation_content-info">
                            <h2>Нужна консультация?</h2>
                            <span>Оставьте заявку и мы свяжемся с вами в течение 30 минут</span>
                        </div>
                        <form class="childBanner__form" onsubmit="return validateForm()">
                            <div class="consultation_content-form">
                                <input class="consultation_content-form-input" name="fio" type="text" placeholder="Имя" id="nameInput">
                                <input class="consultation_content-form-input" name="phone" type="text" placeholder="+7 999 999-99-99"
                                    inputmode="text" id="phoneInput">
                                <button class="consultation_content-form-btn js-submit" type="submit">получить консультацию</button>
                                <div class="free-form-row-check">
                                    <div class="checkbox checkbox-legal">
                                        <a href="#" aria-label="Потвердить согласие с политикой конфиденциальности">
                                            <div class="checkbox-label">
                                                Согласен с <a class="label-underline" href="<?php the_field('footer__bottom__personal__url', 'option') ?>"
                                                    target="_blank">политикой
                                                    конфиденциальности</a>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/korea-men.png'); ?>"
                        alt="korea-men">
                </div>
            </div>
        </section>
        <section class="timeout-tokyo">
            <div class="container">
                <?php if ($title = get_field('timeout_title')): ?>
                <h2 class="timeout-tokyo-title">
                    <?php echo esc_html($title); ?>
                </h2>
                <?php endif; ?>
        
                <div class="timeout-tokyo-content">
                    <div class="timeout-tokyo-content-blocks" id="countdown-timer">
                        <!-- Таймер будет вставлен сюда через JavaScript -->
                        <div class="timeout-tokyo-content-item">
                            <div class="timeout-tokyo-content-item-block" aria-label="Days">
                                <span id="countdown-days">00</span>
                            </div>
                            <span class="timeout-tokyo-content-item-oclock">
                                <?php echo esc_html(get_field('days_label') ?: 'дней'); ?>
                            </span>
                        </div>
                        <div class="timeout-tokyo-content-item">
                            <div class="timeout-tokyo-content-item-block" aria-label="Hours">
                                <span id="countdown-hours">00</span>
                            </div>
                            <span class="timeout-tokyo-content-item-oclock">
                                <?php echo esc_html(get_field('hours_label') ?: 'часов'); ?>
                            </span>
                        </div>
                        <div class="timeout-tokyo-content-item">
                            <div class="timeout-tokyo-content-item-block" aria-label="Minutes">
                                <span id="countdown-minutes">00</span>
                            </div>
                            <span class="timeout-tokyo-content-item-oclock">
                                <?php echo esc_html(get_field('minutes_label') ?: 'минут'); ?>
                            </span>
                        </div>
                    </div>
        
                    <?php if ($message = get_field('left_message')): ?>
                    <div class="timeout-tokyo-content-leftspace" role="status">
                        <?php echo esc_html($message); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const buttons = document.querySelectorAll('.packet-btn');
                const packets = document.querySelectorAll('.packet-cards');

                // По умолчанию активируем первую кнопку и карточку (индивидуальный формат)
                buttons[0].classList.add('active-packet-btn');
                packets[0].classList.add('active-packet');

                buttons.forEach(button => {
                    button.addEventListener('click', function () {
                        // Убираем активность у всех кнопок
                        buttons.forEach(btn => btn.classList.remove('active-packet-btn'));
                        // Делаем активной текущую кнопку
                        this.classList.add('active-packet-btn');

                        // Получаем data-id кнопки
                        const packetId = this.getAttribute('data-id');

                        // Скрываем все карточки и убираем класс активности
                        packets.forEach(packet => {
                            packet.classList.remove('active-packet');
                        });

                        // Показываем нужную карточку
                        document.getElementById(packetId).classList.add('active-packet');
                    });
                });
            });
            document.addEventListener('DOMContentLoaded', function () {
                const mql = window.matchMedia('(max-width: 600px)');

                function handleViewportChange(e) {
                    if (e.matches) {
                        // Мобильный вид: аккордеон
                        document.querySelectorAll('.accordion-btn').forEach(btn => {
                            btn.addEventListener('click', function () {
                                toggleAccordion(this);
                            });
                        });

                        // Обработчик для кнопки "Свернуть"
                        document.querySelectorAll('.collapse-btn').forEach(btn => {
                            btn.addEventListener('click', function (e) {
                                e.stopPropagation();
                                const accordionBtn = this.closest('.packet-accordion').querySelector('.accordion-btn');
                                toggleAccordion(accordionBtn);
                            });
                        });

                        // Открываем первую карточку по умолчанию в мобильном виде
                        const firstAccordionBtn = document.querySelector('.accordion-btn');
                        if (firstAccordionBtn && !firstAccordionBtn.classList.contains('accordion-open')) {
                            firstAccordionBtn.classList.add('accordion-open');
                            firstAccordionBtn.nextElementSibling.classList.add('accordion-open');
                        }
                    } else {
                        // Десктоп: переключение табов
                        document.querySelectorAll('.packet-btn').forEach(btn => {
                            btn.addEventListener('click', function () {
                                const id = this.getAttribute('data-id');
                                document.querySelectorAll('.packet-btn').forEach(b => b.classList.remove('active'));
                                document.querySelectorAll('.packet-cards').forEach(card => {
                                    card.classList.remove('active', 'accordion-open');
                                });
                                this.classList.add('active');
                                document.getElementById(id).classList.add('active');
                            });
                        });
                        // Активируем первую карточку по умолчанию
                        document.querySelector('.packet-btn').classList.add('active');
                        document.querySelector('.packet-cards').classList.add('active');
                    }
                }

                function toggleAccordion(btn) {
                    const isOpen = btn.classList.contains('accordion-open');
                    const container = btn.nextElementSibling;

                    // Закрываем все другие аккордеоны
                    document.querySelectorAll('.accordion-btn').forEach(otherBtn => {
                        if (otherBtn !== btn) {
                            otherBtn.classList.remove('accordion-open');
                            otherBtn.nextElementSibling.classList.remove('accordion-open');
                        }
                    });

                    // Переключаем текущий
                    btn.classList.toggle('accordion-open');
                    container.classList.toggle('accordion-open');
                }

                // Запускаем при загрузке и при изменении размера
                mql.addListener(handleViewportChange);
                handleViewportChange(mql);
            });
            window.addEventListener('scroll', () => {
                const cards = document.querySelectorAll('.about_content-card');
                const scrollY = window.scrollY;
                const stackOffset = 8; // Отступ между карточками в стопке
                const maxScrollForEffect = 300; // Максимальный скролл, после которого анимация завершена

                cards.forEach((card, index) => {
                    // Исходная позиция (развернутое состояние)
                    const originalY = 120 + (index * 220);

                    // Целевая позиция (схлопнутое состояние)
                    const targetYBase = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--target-y-base'));
                    const targetY = targetYBase + (index * stackOffset);

                    // Прогресс скролла (0–1), определяет, насколько карточка схлопнута
                    const scrollProgress = Math.min(scrollY / maxScrollForEffect, 1);

                    // Плавное перемещение между originalY и targetY
                    const newY = originalY - (originalY - targetY) * scrollProgress;
                    card.style.top = `${newY}px`;

                    // Плавное усиление тени
                    // const shadowBlur = 3 + (12 * scrollProgress);
                    // const shadowY = 3 + (10 * scrollProgress);
                    // card.style.boxShadow = `0 ${shadowY}px ${shadowBlur}px rgba(0,0,0,0.2)`;
                });
            });
            document.addEventListener('DOMContentLoaded', function () {
                const mediaQuery500 = window.matchMedia('(max-width: 500px)');
                const mediaQuery820 = window.matchMedia('(max-width: 820px)');
                const pricingBlock = document.querySelector('.pricing-block');
                if (!pricingBlock) return;

                let sliderContainer = null;
                let sliderTrack = null;
                let currentIndex = 0;
                let originalSections = [];

                function activatePricingSlider() {
                    if (sliderContainer) return;
                    // Берём только прямых детей .pricing-block
                    originalSections = Array.from(pricingBlock.children).filter(function (
                        child
                    ) {
                        return child.classList && child.classList.contains("pricing-section");
                    });
                    if (originalSections.length < 2) return;

                    sliderContainer = document.createElement("div");
                    sliderContainer.className = "pricing-slider-container";

                    sliderTrack = document.createElement("div");
                    sliderTrack.className = "pricing-slider-track";

                    originalSections.forEach(function (section) {
                        const slide = document.createElement("div");
                        slide.className = "pricing-slider-slide";
                        slide.appendChild(section);
                        sliderTrack.appendChild(slide);
                    });

                    sliderContainer.appendChild(sliderTrack);

                    // Создаем контейнер для стрелок
                    const arrowsContainer = document.createElement("div");
                    arrowsContainer.className = "pricing-slider-arrows";

                    // Создаем кнопки "назад" и "вперед"
                    const prevBtn = document.createElement("button");
                    prevBtn.type = "button";
                    prevBtn.className = "pricing-slider-arrow prev";
                    prevBtn.textContent = "";

                    const nextBtn = document.createElement("button");
                    nextBtn.type = "button";
                    nextBtn.className = "pricing-slider-arrow next";
                    nextBtn.textContent = "";

                    // Добавляем кнопки в контейнер
                    arrowsContainer.appendChild(prevBtn);
                    arrowsContainer.appendChild(nextBtn);

                    // Добавляем контейнер со стрелками в слайдер
                    sliderContainer.appendChild(arrowsContainer); // Замени sliderContainer на ваш элемент слайдера

                    // Вставляем слайдер на место первой секции
                    pricingBlock.insertBefore(
                        sliderContainer,
                        pricingBlock.querySelector(".pricing-section")
                    );

                    currentIndex = 0;
                    updateTransform();

                    prevBtn.addEventListener("click", function () {
                        slideTo(currentIndex - 1);
                    });
                    nextBtn.addEventListener("click", function () {
                        slideTo(currentIndex + 1);
                    });
                }

                function slideTo(index) {
                    const total = sliderTrack ? sliderTrack.children.length : 0;
                    if (!total) return;
                    if (index < 0) index = total - 1;
                    if (index >= total) index = 0;
                    currentIndex = index;
                    updateTransform();
                }

                function updateTransform() {
                    if (!sliderTrack) return;
                    sliderTrack.style.transform = 'translateX(' + (-currentIndex * 100) + '%)';
                }

                function destroyPricingSlider() {
                    if (!sliderContainer) return;
                    // Возвращаем секции обратно в .pricing-block в исходном порядке
                    Array.from(sliderTrack.children).forEach(function (slide) {
                        const section = slide.querySelector('.pricing-section');
                        if (section) {
                            pricingBlock.appendChild(section);
                        }
                    });
                    sliderContainer.remove();
                    sliderContainer = null;
                    sliderTrack = null;
                    currentIndex = 0;
                }

                function handleViewportChange500(e) {
                    if (e.matches) {
                        activatePricingSlider();
                    } else {
                        // Проверяем, не нужно ли активировать слайдер для 820px
                        if (!mediaQuery820.matches) {
                            destroyPricingSlider();
                        }
                    }
                }

                function handleViewportChange820(e) {
                    if (e.matches) {
                        activatePricingSlider();
                    } else {
                        // Проверяем, не нужно ли активировать слайдер для 500px
                        if (!mediaQuery500.matches) {
                            destroyPricingSlider();
                        }
                    }
                }

                mediaQuery500.addListener(handleViewportChange500);
                mediaQuery820.addListener(handleViewportChange820);

                // Проверяем текущее состояние при загрузке
                handleViewportChange500(mediaQuery500);
                handleViewportChange820(mediaQuery820);

                window.addEventListener('resize', function () {
                    if (sliderTrack) updateTransform();
                });
            });
            document.addEventListener('DOMContentLoaded', function () {
                // Получаем дату окончания из ACF
                const endDateString = '<?php echo esc_js(get_field('end_date')); ?>';

                if (!endDateString) {
                    console.error('Дата окончания не указана в ACF');
                    return;
                }

                // Преобразуем дату из формата ACF (YYYYMMDD) в объект Date
                const year = endDateString.substr(0, 4);
                const month = endDateString.substr(4, 2) - 1; // Месяцы в JS: 0-11
                const day = endDateString.substr(6, 2);
                const endDate = new Date(year, month, day, 23, 59, 59);

                function updateCountdown() {
                    const now = new Date();
                    const diff = endDate - now;

                    if (diff <= 0) {
                        // Таймер истек
                        document.getElementById('countdown-days').textContent = '00';
                        document.getElementById('countdown-hours').textContent = '00';
                        document.getElementById('countdown-minutes').textContent = '00';
                        return;
                    }

                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));

                    document.getElementById('countdown-days').textContent = days.toString().padStart(2, '0');
                    document.getElementById('countdown-hours').textContent = hours.toString().padStart(2, '0');
                    document.getElementById('countdown-minutes').textContent = minutes.toString().padStart(2, '0');
                }

                updateCountdown();
                setInterval(updateCountdown, 1000); // Обновлять каждую секунду
            });
            function validateForm() {
                // Сбрасываем предыдущие ошибки
                const inputs = document.querySelectorAll('.consultation_content-form-input');
                const checkboxContainer = document.querySelector('.consultation_content-form-checkbox');

                inputs.forEach(input => {
                    input.classList.remove('error');
                });
                checkboxContainer.classList.remove('error');

                let hasError = false;

                // Проверяем поле имени
                const nameInput = document.getElementById('nameInput');
                if (!nameInput.value.trim()) {
                    nameInput.classList.add('error');
                    hasError = true;
                }

                // Проверяем поле телефона
                const phoneInput = document.getElementById('phoneInput');
                if (!phoneInput.value.trim()) {
                    phoneInput.classList.add('error');
                    hasError = true;
                }

                // Проверяем чекбокс
                const checkbox = document.getElementById('checkbox');
                if (!checkbox.checked) {
                    checkboxContainer.classList.add('error');
                    hasError = true;
                }

                // Если ошибок нет, отправляем форму
                if (!hasError) {
                    // Ваш код для отправки формы
                    dataLayer.push({
                        'event': 'event-get-consultation',
                        'eventCategory': 'form',
                        'eventAction': 'send_form',
                        'eventLabel': 'event-get-consultation'
                    });
                    console.log('Форма отправлена!');
                }
            }
        </script>
    </div>
<?php
get_footer();
?>
