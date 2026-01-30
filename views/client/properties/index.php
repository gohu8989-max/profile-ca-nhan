<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách BĐS</title>
</head>
<body>
<form method="GET" class="filter-form">

    <form method="GET" class="filter-form">

    <!-- ===== GIÁ ===== -->
    <fieldset>
        <legend>Giá</legend>

        <div class="filter-presets">
            <button type="button" data-range="price" data-min="0" data-max="1000000000">Dưới 1 tỷ</button>
            <button type="button" data-range="price" data-min="1000000000" data-max="2000000000">1 – 2 tỷ</button>
            <button type="button" data-range="price" data-min="2000000000" data-max="3000000000">2 – 3 tỷ</button>
            <button type="button" data-range="price" data-min="3000000000">Trên 3 tỷ</button>
        </div>

        <div class="filter-slider">
            <span id="price_label"></span><br>
            <input type="range" id="price_slider" min="0" max="5000000000" step="50000000">
        </div>

        <input type="hidden" name="price_min" id="price_min" value="<?= $_GET['price_min'] ?? 0 ?>">
        <input type="hidden" name="price_max" id="price_max" value="<?= $_GET['price_max'] ?? 5000000000 ?>">
    </fieldset>

    <!-- ===== DIỆN TÍCH ===== -->
    <fieldset>
        <legend>Diện tích</legend>

        <div class="filter-presets">
            <button type="button" data-range="area" data-min="0" data-max="50">Dưới 50 m²</button>
            <button type="button" data-range="area" data-min="50" data-max="80">50 – 80 m²</button>
            <button type="button" data-range="area" data-min="80" data-max="120">80 – 120 m²</button>
            <button type="button" data-range="area" data-min="120">Trên 120 m²</button>
        </div>

        <div class="filter-slider">
            <span id="area_label"></span><br>
            <input type="range" id="area_slider" min="0" max="300" step="5">
        </div>

        <input type="hidden" name="area_min" id="area_min" value="<?= $_GET['area_min'] ?? 0 ?>">
        <input type="hidden" name="area_max" id="area_max" value="<?= $_GET['area_max'] ?? 300 ?>">
    </fieldset>


    <!-- ===== KHU VỰC ===== -->
    <fieldset>
        <legend>Khu vực</legend>
        <select name="location_id">
            <option value="">-- Tất cả --</option>
            <option value="1" <?= (($_GET['location_id'] ?? '') == 1) ? 'selected' : '' ?>>Ninh Kiều</option>
            <option value="2" <?= (($_GET['location_id'] ?? '') == 2) ? 'selected' : '' ?>>Cái Răng</option>
            <option value="3" <?= (($_GET['location_id'] ?? '') == 3) ? 'selected' : '' ?>>Mỹ Tho</option>
        </select>
    </fieldset>

    <button type="submit">Lọc</button>
    <a href="./">Reset</a>
</form>


<h1>Danh sách bất động sản</h1>

<?php if (empty($properties)): ?>
    <p>Chưa có bất động sản nào.</p>
<?php endif; ?>

<?php foreach ($properties as $item): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px">

        <a href="property/<?= $item['slug'] ?>">

            <h3><?= htmlspecialchars($item['title']) ?></h3>
        </a>

        <p>Giá: <?= number_format($item['price']) ?> VNĐ</p>
        <p>Diện tích: <?= $item['area'] ?> m²</p>

    </div>
<?php endforeach; ?>

<script>
function formatNumber(v) {
    return new Intl.NumberFormat('vi-VN').format(v);
}

function initRangeFilter(cfg) {
    const slider = document.getElementById(cfg.slider);
    const minInput = document.getElementById(cfg.minInput);
    const maxInput = document.getElementById(cfg.maxInput);
    const label = document.getElementById(cfg.label);

    // ===== INIT =====
    const min = parseInt(minInput.value || cfg.defaultMin);
    const max = parseInt(maxInput.value || cfg.defaultMax);

    slider.value = max;
    label.innerText = formatNumber(min) + ' – ' + formatNumber(max) + cfg.suffix;

    // ===== PRESET =====
    document.querySelectorAll(`[data-range="${cfg.name}"]`).forEach(btn => {
        btn.onclick = () => {
            const min = parseInt(btn.dataset.min);
            const max = btn.dataset.max ? parseInt(btn.dataset.max) : cfg.max;

            minInput.value = min;
            maxInput.value = max;
            slider.value = max;

            label.innerText =
                formatNumber(min) + ' – ' +
                (btn.dataset.max ? formatNumber(max) + cfg.suffix : '∞');
        };
    });

    // ===== SLIDER =====
    slider.oninput = e => {
        minInput.value = cfg.defaultMin;
        maxInput.value = e.target.value;
        label.innerText = '0 – ' + formatNumber(e.target.value) + cfg.suffix;
    };
}

// ===== KHỞI TẠO =====
initRangeFilter({
    name: 'price',
    slider: 'price_slider',
    minInput: 'price_min',
    maxInput: 'price_max',
    label: 'price_label',
    defaultMin: 0,
    defaultMax: 5000000000,
    max: 5000000000,
    suffix: ' đ'
});

initRangeFilter({
    name: 'area',
    slider: 'area_slider',
    minInput: 'area_min',
    maxInput: 'area_max',
    label: 'area_label',
    defaultMin: 0,
    defaultMax: 300,
    max: 300,
    suffix: ' m²'
});
</script>




</body>
</html>
