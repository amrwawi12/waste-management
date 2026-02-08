<?php
require_once __DIR__ . '/config/includes/functions.php';
trackPageView('home');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة النفايات الذكية - الضفة الغربية</title>
    <link rel="stylesheet" href="config/includes/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🌍 منصة إدارة النفايات الذكية</h1>
            <p>نحو بيئة نظيفة وصحية للضفة الغربية</p>
        </header>

        <nav>
            <ul>
                <li><a href="index.php" class="active">الرئيسية</a></li>
                <li><a href="config/includes/education.php">التوعية البيئية</a></li>
                <li><a href="config/includes/separation.php">فصل النفايات</a></li>
                <li><a href="config/includes/report.php">تقديم بلاغ</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="section-title">مرحباً بك في منصة إدارة النفايات الذكية</h2>

            <div class="warning-box critical">
                <h4>⚠️ تنبيه هام: النفايات الطبية</h4>
                <p>النفايات الطبية تشكل خطراً كبيراً على الصحة العامة والبيئة. إذا لاحظت أي نفايات طبية (إبر، حقن، ضمادات ملوثة) في الأماكن العامة، يرجى الإبلاغ عنها فوراً.</p>
            </div>

            <div class="education-grid">
                <div class="edu-card">
                    <h3>📚 ما هي هذه المنصة؟</h3>
                    <p>منصة تعليمية وتفاعلية تهدف إلى:</p>
                    <ul>
                        <li>رفع الوعي البيئي حول إدارة النفايات</li>
                        <li>تعليم المواطنين طرق الفصل الصحيح للنفايات</li>
                        <li>تمكين المواطنين من الإبلاغ عن المخالفات البيئية</li>
                        <li>التركيز على خطورة النفايات الطبية</li>
                    </ul>
                </div>

                <div class="edu-card">
                    <h3>🎯 أهدافنا</h3>
                    <p>نسعى لتحقيق:</p>
                    <ul>
                        <li>تقليل التلوث البيئي في الضفة الغربية</li>
                        <li>حماية الصحة العامة من مخاطر النفايات</li>
                        <li>تعزيز ثقافة إعادة التدوير</li>
                        <li>تحسين كفاءة جمع النفايات ومعالجتها</li>
                    </ul>
                </div>

                <div class="edu-card">
                    <h3>💡 كيف تستخدم المنصة؟</h3>
                    <p>خطوات بسيطة:</p>
                    <ul>
                        <li>تصفح الأقسام التعليمية لمعرفة المزيد</li>
                        <li>تعلم كيفية فصل النفايات بشكل صحيح</li>
                        <li>قدم بلاغاً عن أي مخالفات بيئية</li>
                        <li>ساهم في نشر الوعي البيئي</li>
                    </ul>
                </div>
            </div>

            <div class="warning-box" style="margin-top: 30px;">
                <h4>🚨 متى تبلغ عن نفايات طبية؟</h4>
                <p>أبلغ فوراً إذا رأيت:</p>
                <ul style="margin-right: 20px; margin-top: 10px;">
                    <li>إبر أو حقن في الشارع أو الحاويات العامة</li>
                    <li>ضمادات أو قفازات طبية ملوثة بالدماء</li>
                    <li>أدوية منتهية الصلاحية ملقاة في الأماكن العامة</li>
                    <li>أي مخلفات من المستشفيات أو العيادات</li>
                </ul>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="config/includes/report.php" class="btn btn-primary" style="font-size: 1.3em; padding: 15px 40px;">
                    📝 قدم بلاغاً الآن
                </a>
            </div>

            <div class="education-grid" style="margin-top: 40px;">
                <div class="edu-card" style="border-right-color: #e74c3c;">
                    <h3>🏥 النفايات الطبية</h3>
                    <p><strong>خطر كبير على الصحة العامة:</strong></p>
                    <ul>
                        <li>قد تحتوي على فيروسات وبكتيريا خطيرة</li>
                        <li>تسبب أمراضاً مثل التهاب الكبد والإيدز</li>
                        <li>تلوث المياه الجوفية والتربة</li>
                        <li>تحتاج لطرق خاصة للتخلص منها</li>
                    </ul>
                </div>

                <div class="edu-card" style="border-right-color: #27ae60;">
                    <h3>♻️ إعادة التدوير</h3>
                    <p><strong>فوائد اقتصادية وبيئية:</strong></p>
                    <ul>
                        <li>توفير الموارد الطبيعية</li>
                        <li>خلق فرص عمل جديدة</li>
                        <li>تقليل استهلاك الطاقة</li>
                        <li>الحفاظ على نظافة البيئة</li>
                    </ul>
                </div>

                <div class="edu-card" style="border-right-color: #3498db;">
                    <h3>🌱 مسؤوليتنا المشتركة</h3>
                    <p><strong>كل فرد له دور:</strong></p>
                    <ul>
                        <li>فصل النفايات من المنزل</li>
                        <li>عدم رمي النفايات في الشارع</li>
                        <li>تعليم الأطفال السلوك الصحيح</li>
                        <li>الإبلاغ عن المخالفات</li>
                    </ul>
                </div>
            </div>
        </main>

        <footer>
            <p>منصة إدارة النفايات الذكية © 2026 - الضفة الغربية</p>
            <p>من أجل بيئة نظيفة وصحية للأجيال القادمة</p>
        </footer>
    </div>

    <button id="chatbotToggle" class="chatbot-toggle">💬</button>

    <div id="chatbotContainer" class="chatbot-container">
        <div class="chatbot-header">
            <span>🤖 مساعد النفايات</span>
            <button id="closeChatbot" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">✖</button>
        </div>
        <div id="chatbotMessages" class="chatbot-messages"></div>
        <div class="chatbot-input">
            <input type="text" id="chatInput" placeholder="اكتب سؤالك هنا..." style="width: calc(100% - 70px); padding: 8px; border: 1px solid #e0e0e0; border-radius: 3px;">
            <button id="sendMessage" class="btn btn-primary" style="padding: 8px 15px; margin-right: 5px;">إرسال</button>
        </div>
    </div>

    <script src="config/includes/main.js"></script>
</body>
</html>