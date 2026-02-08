<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: report.php');
    exit;
}

$errors = [];
$success = false;

$reporterName = sanitize($_POST['reporter_name'] ?? '');
$reporterPhone = sanitize($_POST['reporter_phone'] ?? '');
$reporterEmail = sanitize($_POST['reporter_email'] ?? '');
$wasteType = sanitize($_POST['waste_type'] ?? '');
$description = sanitize($_POST['description'] ?? '');
$locationText = sanitize($_POST['location_text'] ?? '');
$latitude = $_POST['latitude'] ?? null;
$longitude = $_POST['longitude'] ?? null;

if (strlen($reporterName) < 2) {
    $errors[] = 'الاسم يجب أن يكون حرفين على الأقل';
}

if (!validatePhone($reporterPhone)) {
    $errors[] = 'رقم الهاتف غير صحيح';
}

if (!empty($reporterEmail) && !validateEmail($reporterEmail)) {
    $errors[] = 'البريد الإلكتروني غير صحيح';
}

if (empty($wasteType)) {
    $errors[] = 'يجب اختيار نوع النفايات';
}

if (strlen($description) < 10) {
    $errors[] = 'الوصف يجب أن يكون 10 أحرف على الأقل';
}

if (strlen($locationText) < 5) {
    $errors[] = 'يجب إدخال وصف للموقع';
}

$imagePath = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadResult = handleFileUpload($_FILES['image']);
    if (is_array($uploadResult) && isset($uploadResult['error'])) {
        $errors[] = $uploadResult['error'];
    } else {
        $imagePath = $uploadResult;
    }
}

if (empty($errors)) {
    try {
        $aiResult = classifyWaste($description, $wasteType);
        $conn = getDBConnection();

        $sql = "INSERT INTO reports (
            reporter_name, reporter_phone, reporter_email, waste_type,
            description, location_text, latitude, longitude, image_path,
            priority, ai_classification, ai_confidence, is_medical_waste
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $reporterName,
            $reporterPhone,
            $reporterEmail,
            $wasteType,
            $description,
            $locationText,
            $latitude,
            $longitude,
            $imagePath,
            $aiResult['priority'],
            $aiResult['classification'],
            $aiResult['confidence'],
            $aiResult['is_medical'] ? 1 : 0
        ]);

        $reportId = $conn->lastInsertId();
        $success = true;

    } catch (Exception $e) {
        $errors[] = 'حدث خطأ أثناء حفظ البلاغ: ' . $e->getMessage();
        error_log("Report submission error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتيجة البلاغ - منصة إدارة النفايات</title>
    <link rel="stylesheet" href="../../config/includes/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🌍 منصة إدارة النفايات الذكية</h1>
            <p>نحو بيئة نظيفة وصحية للضفة الغربية</p>
        </header>

        <nav>
            <ul>
                 <li><a href="../../index.php">الرئيسية</a></li>
                <li><a href="education.php">التوعية البيئية</a></li>
                <li><a href="separation.php" class="active">فصل النفايات</a></li>
                <li><a href="report.php">تقديم بلاغ</a></li>
            </ul>
        </nav>

        <main>
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <h2 style="color: #155724; margin-bottom: 15px;">✅ تم استلام بلاغك بنجاح!</h2>
                    <p>رقم البلاغ: <strong>#<?php echo $reportId; ?></strong></p>
                </div>

                <div class="edu-card" style="margin-top: 30px;">
                    <h3>📊 تفاصيل البلاغ</h3>
                    
                    <div style="margin-top: 20px;">
                        <p><strong>نوع النفايات:</strong> <?php 
                            $types = [
                                'medical' => '🏥 نفايات طبية',
                                'plastic' => '♻️ بلاستيك',
                                'organic' => '🍎 نفايات عضوية',
                                'general' => '🗑️ نفايات عامة',
                                'hazardous' => '⚠️ نفايات خطرة'
                            ];
                            echo $types[$wasteType] ?? $wasteType;
                        ?></p>
                        
                        <p><strong>الموقع:</strong> <?php echo htmlspecialchars($locationText); ?></p>
                        
                        <p><strong>الأولوية:</strong> <?php echo getPriorityBadge($aiResult['priority']); ?></p>
                        
                        <?php if ($aiResult['is_medical']): ?>
                            <div class="warning-box critical" style="margin-top: 15px;">
                                <h4>⚠️ تم تصنيف هذا البلاغ كنفايات طبية</h4>
                                <p>سيتم معالجة هذا البلاغ كأولوية قصوى من قبل الفريق المختص.</p>
                                <p><strong>مستوى الثقة:</strong> <?php echo $aiResult['confidence']; ?>%</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($imagePath)): ?>
                        <div style="margin-top: 20px;">
                            <p><strong>الصورة المرفقة:</strong></p>
                            <img src="uploads/reports/<?php echo htmlspecialchars($imagePath); ?>" alt="صورة البلاغ" style="max-width: 100%; border-radius: 5px; margin-top: 10px;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="warning-box" style="margin-top: 30px; background: #e3f2fd; border-color: #2196f3;">
                    <h4 style="color: #1976d2;">📱 ماذا بعد؟</h4>
                    <ul style="margin-right: 20px; margin-top: 10px; color: #1565c0;">
                        <li>سيتم مراجعة بلاغك من قبل الفريق المختص</li>
                        <li>قد نتصل بك على الرقم <?php echo htmlspecialchars($reporterPhone); ?> للمزيد من التفاصيل</li>
                        <li>سيتم اتخاذ الإجراءات اللازمة حسب أولوية البلاغ</li>
                        <li>يمكنك متابعة حالة البلاغ في صفحة "البلاغات المقدمة"</li>
                    </ul>
                </div>

                <?php if ($aiResult['is_medical']): ?>
                    <div class="warning-box critical" style="margin-top: 20px;">
                        <h4>🚨 تحذير هام</h4>
                        <p><strong>لا تقترب من النفايات الطبية!</strong></p>
                        <ul style="margin-right: 20px; margin-top: 10px;">
                            <li>ابق على مسافة آمنة من الموقع</li>
                            <li>حذر الآخرين خاصة الأطفال</li>
                            <li>لا تحاول نقل أو لمس النفايات</li>
                            <li>انتظر وصول الفريق المختص</li>
                        </ul>
                    </div>
                <?php endif; ?>

                <div style="text-align: center; margin-top: 40px;">
                    <a href="config/includes/report.php" class="btn btn-primary" style="margin-left: 10px;">
                        📝 تقديم بلاغ جديد
                    </a>
                 
                </div>

            <?php else: ?>
                <div class="alert alert-error">
                    <h2 style="color: #721c24; margin-bottom: 15px;">❌ حدثت أخطاء</h2>
                    <ul style="margin-right: 20px; color: #721c24;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div style="text-align: center; margin-top: 30px;">
                    <a href="config/includes/report.php" class="btn btn-primary">
                        ↩️ العودة لصفحة البلاغات
                    </a>
                </div>
            <?php endif; ?>

            <div class="edu-card" style="margin-top: 40px; text-align: center; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);">
                <h3 style="color: #27ae60;">🙏 شكراً لمساهمتك!</h3>
                <p style="font-size: 1.1em; color: #2c3e50;">
                    بلاغك يساهم في جعل الضفة الغربية مكاناً أنظف وأكثر صحة.<br>
                    معاً نحو بيئة أفضل للأجيال القادمة.
                </p>
            </div>
        </main>

        <footer>
            <p>منصة إدارة النفايات الذكية © 2026 - الضفة الغربية</p>
            <p>من أجل بيئة نظيفة وصحية للأجيال القادمة</p>
        </footer>
    </div>

    <script src="../../config/includes/main.js"></script>
</body>
</html>
