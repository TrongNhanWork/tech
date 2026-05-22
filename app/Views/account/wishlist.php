<section class="page-title reveal"><span class="eyebrow">Yêu thích</span><h1>Sản phẩm yêu thích</h1></section>
<section class="section reveal">
    <div class="product-grid stagger">
        <?php foreach ($products as $product): require dirname(__DIR__) . '/products/card.php'; endforeach; ?>
    </div>
</section>
