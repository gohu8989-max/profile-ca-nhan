<?php
// Đảm bảo session tồn tại (an toàn khi render view)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($property['title']) ?></title>
</head>
<body>

<a href="../">← Quay lại</a>

<h1><?= htmlspecialchars($property['title']) ?></h1>

<p>Giá: <?= number_format($property['price']) ?> VNĐ</p>
<p>Diện tích: <?= $property['area'] ?> m²</p>
<p>Khu vực: <?= htmlspecialchars($property['location_name'] ?? '') ?></p>
<p><strong>Lượt xem:</strong> <?= (int)$property['views'] ?></p>

<hr>

<div>
    <?= nl2br(htmlspecialchars($property['description'])) ?>
</div>

<!-- ===== THÔNG BÁO THÀNH CÔNG ===== -->
<?php if (isset($_GET['sent'])): ?>
    <div style="margin:10px 0; padding:8px; background:#d1fae5; color:#065f46;">
        ✔️ Gửi yêu cầu tư vấn thành công
    </div>
<?php endif; ?>

<!-- ===== FORM TƯ VẤN ===== -->
<form method="POST" action="../consultation/store"
      style="margin-top:20px; padding:15px; border:1px solid #ccc;">

    <!-- GẮN BĐS -->
    <input type="hidden" name="property_id" value="<?= (int)$property['id'] ?>">

    <!-- CSRF -->
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf'] ?? '' ?>">

    <div style="margin-bottom:10px;">
        <label>Họ tên *</label><br>
        <input type="text" name="contact_name" required
               style="width:100%; padding:6px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Số điện thoại *</label><br>
        <input type="text" name="contact_phone" required
               style="width:100%; padding:6px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Email (không bắt buộc)</label><br>
        <input type="email" name="contact_email"
               style="width:100%; padding:6px;">
    </div>

    <div style="margin-bottom:10px;">
        <label>Ghi chú</label><br>
        <textarea name="note" rows="4"
                  style="width:100%; padding:6px;"></textarea>
    </div>

    <button type="submit"
            style="padding:8px 16px; background:#2563eb; color:#fff; border:none;">
        Gửi yêu cầu tư vấn
    </button>
</form>

</body>
</html>
