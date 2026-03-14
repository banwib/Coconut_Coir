<aside class="col-md-3">
    <div class="list-group">
        <a href="<?= base_url('products') ?>"
              class="list-group-item list-group-item-action <?= empty($activeSlug) ? 'active' : '' ?>">
                All Products
        </a>

        <?php foreach ($categories as $cat) : ?>
            <?php 
                $queryParams = request()->getGet();
                $queryParams['category'] = $cat['slug'];
                $catUrl = base_url('products') . '?' . http_build_query($queryParams);
            ?>
            <a href="<?= $catUrl ?>" 
                class="list-group-item list-group-item-action <?= (isset($activeSlug) && $activeSlug === $cat['slug']) ? 'active' : '' ?>">
                <i class="fa-solid fa-tag me-2"></i><?= esc($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</aside>