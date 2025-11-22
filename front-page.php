<?php
/**
 * Front page template
 */

get_header();
?>

<section class="suntsu-hero">
   <img src="wp-content/themes/suntsu-assessment-theme-main/assets/images/Electronic Components.webp" class="new-hero" alt="Suntsu Main Banner showing different electronic components ">
    <div class="container">
        <!-- Candidate will design this hero section -->
        <h1 class="suntsu-hero-title">High-Quality Electrical Components & Supplies</h1>
        <p class="suntsu-hero__subtitle">Streamline Your Entire Electrical Supply Chain, from Procurement to Project Completion</p>
        <div class="center-button"><button class="suntsu-button">Shop Now</button></div>
    </div>
</section>

<section class="suntsu-feature-grid">
    <div class="container">
        <div class="feature-cards">
            <div class="feature-card">
                <h3 class="feature-card_title">Custom Oscillator Solutions</h3>
                <p class="feature-card_text">Tailored frequency control solutions designed to meet your specific application requirements with precision and reliability.</p>
                <div class="center-button"><button class="suntsu-button">Shop Now</button></div>
            </div>
            <div class="feature-card">
                
                <h3 class="feature-card_title">Fastest Lead Times in the Industry</h3>
                <p class="feature-card_text">Our efficient manufacturing processes ensure quick turnaround on orders, keeping your projects on schedule.</p>
                <div class="center-button"><button class="suntsu-button">Shop Now</button></div>
            </div>
            <div class="feature-card">
                <h3 class="feature-card_title">Engineering Support</h3>
                <p class="feature-card_text">Expert technical assistance from our experienced team to help you select the right components for your design.</p>
                <div class="center-button"><button class="suntsu-button">Shop Now</button></div>
            </div>
        </div>
    </div>
</section>

<section class="suntsu-product-highlights">
    <div class="container">
        <h2 class="product-highlights__title">Featured Products</h2>
        <div class="product-grid">
            <div class="product-card">
                <h3 class="product-card__name">Crystal Oscillator</h3>
                <p class="product-card__category">Frequency Control</p>
                <p class="product-card__part-number">Part #: 01 </p>
            </div>
            <div class="product-card">
                <h3 class="product-card__name">TCXO Module</h3>
                <p class="product-card__category">Temperature Compensated</p>
                <p class="product-card__part-number">Part #: 02</p>
            </div>
            <div class="product-card">
                <h3 class="product-card__name">Surface Mount Oscillator</h3>
                <p class="product-card__category">SMD Components</p>
                <p class="product-card__part-number">Part #: 03</p>
            </div>
            <div class="product-card">
                <h3 class="product-card__name">Clock Oscillator</h3>
                <p class="product-card__category">Timing Solutions</p>
                <p class="product-card__part-number">Part #: 04</p>
            </div>
            <div class="product-card">
                <h3 class="product-card__name">VCXO Module</h3>
                <p class="product-card__category">Voltage Controlled</p>
                <p class="product-card__part-number">Part #: 05 </p>
            </div>
            <div class="product-card">
                <h3 class="product-card__name">Programmable Oscillator</h3>
                <p class="product-card__category">Configurable Solutions</p>
                <p class="product-card__part-number">Part #: 06 </p>
            </div>
        </div>
    </div>
</section>

<!-- Dynamic Products Table -->


<section class="suntsu-products-table">
    <div class="container">
        <h2 class="products-table__title">In-Stock Products</h2>
        
        <?php
        if ( function_exists( 'suntsu_get_in_stock_products_by_category' ) && ! empty( $suntsu_products ) ) :
            $oscillators = suntsu_get_in_stock_products_by_category( $suntsu_products, 'Oscillators' );
            
            if ( ! empty( $oscillators ) ) :
        ?>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Manufacturer</th>
                            <th>Category</th>
                            <th>In Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $oscillators as $product ) : ?>
                            <tr>
                                <td data-label="Product Name"><?php echo esc_html( $product['name'] ); ?></td>
                                <td data-label="Manufacturer"><?php echo esc_html( $product['manufacturer'] ); ?>Test</td>
                                <td data-label="Category"><?php echo esc_html( $product['category'] ); ?></td>
                                <td data-label="In Stock"><?php echo ! empty( $product['in_stock'] ) ? 'Yes' : 'No'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>No oscillators currently in stock.</p>
            <?php endif; ?>
        <?php endif; ?>
        
    </div>
</section>

<?php
get_footer();
