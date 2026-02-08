
<?php
require_once __DIR__ . '/functions.php';

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقديم بلاغ - منصة إدارة النفايات</title>
    <link rel="stylesheet" href="../../config/includes/style.css">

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
                <li><a href="separation.php">فصل النفايات</a></li>
                <li><a href="report.php" class="active">تقديم بلاغ</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="section-title">📝 تقديم بلاغ عن النفايات</h2>

            <div class="warning-box">
                <h4>💡 كيف تساعد بلاغاتك؟</h4>
                <p>بلاغاتك تساعدنا في:</p>
                <ul style="margin-right: 20px; margin-top: 10px;">
                    <li>تحديد المناطق التي تحتاج لتدخل سريع</li>
                    <li>حماية المجتمع من المخاطر الصحية</li>
                    <li>تحسين كفاءة خدمات النظافة</li>
                    <li>بناء قاعدة بيانات لمتابعة المشاكل</li>
                </ul>
            </div>

            <div class="warning-box critical" id="medicalWarning" style="display: none;">
                <h4>⚠️ تنبيه: نفايات طبية خطرة</h4>
                <p><strong>شكراً لإبلاغك عن نفايات طبية!</strong> هذا البلاغ سيُعامل كأولوية قصوى.</p>
                <p>تذكر: <strong>لا تلمس النفايات الطبية مطلقاً</strong> واحرص على إبعاد الأطفال عنها.</p>
            </div>

            <form action="submit_report.php" method="POST" enctype="multipart/form-data" onsubmit="return validateReportForm()">
                
                <!-- Reporter Information -->
                <div class="edu-card" style="margin-top: 30px;">
                    <h3>👤 معلومات المبلِّغ</h3>
                    
                    <div class="form-group">
                        <label for="reporter_name">الاسم الكامل *</label>
                        <input type="text" id="reporter_name" name="reporter_name" required placeholder="أدخل اسمك الكامل">
                    </div>

                    <div class="form-group">
                        <label for="reporter_phone">رقم الهاتف *</label>
                        <input type="tel" id="reporter_phone" name="reporter_phone" required placeholder="مثال: 0599123456">
                        <small>سنتصل بك إذا احتجنا لمزيد من المعلومات</small>
                    </div>

                    <div class="form-group">
                        <label for="reporter_email">البريد الإلكتروني (اختياري)</label>
                        <input type="email" id="reporter_email" name="reporter_email" placeholder="example@email.com">
                    </div>
                </div>

                <!-- Waste Information -->
                <div class="edu-card" style="margin-top: 30px;">
                    <h3>🗑️ معلومات النفايات</h3>
                    
                    <div class="form-group">
                        <label for="waste_type">نوع النفايات *</label>
                        <select id="waste_type" name="waste_type" required>
                            <option value="">-- اختر نوع النفايات --</option>
                            <option value="medical">🏥 نفايات طبية (إبر، حقن، ضمادات ملوثة)</option>
                            <option value="plastic">♻️ بلاستيك</option>
                            <option value="organic">🍎 نفايات عضوية</option>
                            <option value="general">🗑️ نفايات عامة</option>
                            <option value="hazardous">⚠️ نفايات خطرة أخرى</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">وصف المشكلة *</label>
                        <textarea id="description" name="description" required placeholder="صف المشكلة بالتفصيل... مثال: تراكم نفايات طبية بالقرب من المدرسة، يوجد إبر وحقن ملقاة على الأرض"></textarea>
                        <small>كن دقيقاً في الوصف - هذا يساعدنا في معالجة المشكلة بشكل أفضل</small>
                    </div>
                </div>

                <!-- Location Information -->
                <div class="edu-card" style="margin-top: 30px;">
                    <h3>📍 الموقع</h3>
                    
                    <div class="form-group">
                        <label for="location_text">وصف الموقع *</label>
                        <input type="text" id="location_text" name="location_text" required placeholder="مثال: شارع الاستقلال بالقرب من مدرسة الأمل - رام الله">
                        <small>اذكر معالم قريبة لتسهيل الوصول إلى الموقع</small>
                    </div>

                    <button type="button" id="gpsButton" class="gps-button">
                        📍 تحديد موقعي الحالي
                    </button>
                    <small style="display: block; margin-top: 5px; color: #7f8c8d;">اضغط لاستخدام GPS هاتفك (اختياري)</small>

                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">
                </div>

                <!-- Image Upload -->
                <div class="edu-card" style="margin-top: 30px;">
                    <h3>📸 صورة المشكلة (اختياري)</h3>
                    
                    <div class="form-group">
                        <label for="image">رفع صورة</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">
                        <small>الصورة تساعد في فهم المشكلة بشكل أفضل (الحد الأقصى: 5 ميجابايت)</small>
                        <div id="imagePreview"></div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div style="text-align: center; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary btn-block" style="max-width: 500px; margin: 0 auto;">
                        ✅ إرسال البلاغ
                    </button>
                </div>

                <div class="warning-box" style="margin-top: 20px; background: #e3f2fd; border-color: #2196f3;">
                    <h4 style="color: #1976d2;">🔒 خصوصية المعلومات</h4>
                    <p style="color: #1565c0;">معلوماتك الشخصية محمية ولن تُستخدم إلا لمتابعة البلاغ والتواصل معك إذا لزم الأمر.</p>
                </div>
            </form>

            <!-- Help Section -->
            <div class="edu-card" style="margin-top: 40px; background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%); border-right-color: #ff9800;">
                <h3>❓ نصائح لتقديم بلاغ فعّال</h3>
                <ul>
                    <li><strong>كن دقيقاً:</strong> صف الموقع والمشكلة بوضوح</li>
                    <li><strong>أضف صورة:</strong> الصورة تساوي ألف كلمة</li>
                    <li><strong>حدد النوع:</strong> اختر نوع النفايات بدقة</li>
                    <li><strong>استخدم GPS:</strong> يساعد في الوصول للموقع بسرعة</li>
                    <li><strong>اذكر المخاطر:</strong> خاصة إذا كان الموقع بالقرب من مدارس أو أماكن عامة</li>
                </ul>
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