<?php
require_once __DIR__ . '/functions.php';
trackPageView('education');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التوعية البيئية - منصة إدارة النفايات</title>
    <link rel="stylesheet" href="../../config/includes/style.css">
    <style>
        /* تصميم متوازن - إبداعي بدون مبالغة */
        .accordion {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            margin: 20px 0;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .accordion:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .accordion-header {
            padding: 20px;
            cursor: pointer;
            background: #667eea;
            color: white;
            font-size: 1.2em;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .accordion-header:hover {
            background: #5568d3;
        }
        
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
            padding: 0 20px;
        }
        
        .accordion-content.active {
            max-height: 2000px;
            padding: 25px 20px;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 15px 0;
            border-right: 4px solid #667eea;
        }
        
        .video-container {
            background: #000;
            border-radius: 10px;
            overflow: hidden;
            max-width: 800px;
            margin: 30px auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .quick-fact {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            font-size: 1.1em;
        }
    </style>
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
                <li><a href="education.php" class="active">التوعية البيئية</a></li>
                <li><a href="separation.php">فصل النفايات</a></li>
                <li><a href="report.php">تقديم بلاغ</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="section-title">📚 التوعية البيئية</h2>

            <div class="warning-box critical">
                <h4>⚠️ النفايات الطبية: خطر يهدد الصحة العامة</h4>
                <p>النفايات الطبية تشكل 10-25% من إجمالي النفايات الناتجة عن المنشآت الصحية، وهي خطرة للغاية على الصحة العامة والبيئة.</p>
            </div>

            <div class="quick-fact">
                <strong>💡 هل تعلم؟</strong> إبرة واحدة ملوثة يمكن أن تنقل الأمراض لـ 20 شخص!
            </div>

            <!-- اضغط لمعرفة المزيد -->
            <h3 style="margin: 30px 0 15px; text-align: center;">📂 اضغط على أي قسم لمعرفة المزيد</h3>

            <!-- التلوث البيئي -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>🏭 التلوث البيئي: المشكلة والحلول</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <h4 style="color: #e74c3c; margin-top: 15px;">ما هو التلوث البيئي؟</h4>
                    <p>التلوث البيئي هو إدخال مواد ضارة إلى البيئة الطبيعية مما يسبب اضطراباً في النظام البيئي وأضراراً للكائنات الحية.</p>

                    <div class="education-grid" style="margin-top: 20px;">
                        <div class="info-card">
                            <div style="font-size: 2.5em; text-align: center; margin-bottom: 10px;">🌱</div>
                            <h4 style="color: #27ae60; text-align: center;">تلوث التربة</h4>
                            <p style="text-align: center;">النفايات تفسد التربة وتقلل خصوبتها</p>
                        </div>
                        
                        <div class="info-card">
                            <div style="font-size: 2.5em; text-align: center; margin-bottom: 10px;">💧</div>
                            <h4 style="color: #3498db; text-align: center;">تلوث المياه</h4>
                            <p style="text-align: center;">تسرب السوائل يلوث المياه الجوفية</p>
                        </div>
                        
                        <div class="info-card">
                            <div style="font-size: 2.5em; text-align: center; margin-bottom: 10px;">💨</div>
                            <h4 style="color: #95a5a6; text-align: center;">تلوث الهواء</h4>
                            <p style="text-align: center;">حرق النفايات ينتج غازات سامة</p>
                        </div>
                    </div>

                    <div class="warning-box" style="margin-top: 20px; background: #e8f5e9; border-color: #27ae60;">
                        <h4 style="color: #27ae60;">💡 حلول عملية:</h4>
                        <ul style="margin-right: 20px; color: #2c3e50;">
                            <li>فصل النفايات من المصدر (في المنزل)</li>
                            <li>استخدام حاويات مخصصة لكل نوع</li>
                            <li>تقليل استهلاك البلاستيك</li>
                            <li>الإبلاغ عن مواقع تراكم النفايات</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- النفايات الطبية -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>🏥 النفايات الطبية - الخطر الأكبر</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="warning-box critical">
                        <h4>🚨 خطر فوري!</h4>
                        <p>النفايات الطبية تشمل كل ما يخرج من المستشفيات والعيادات والمختبرات</p>
                    </div>

                    <h4 style="color: #dc3545; margin-top: 20px;">لماذا هي خطيرة؟</h4>
                    <div class="education-grid">
                        <div class="edu-card" style="border-right-color: #e74c3c;">
                            <div style="font-size: 2.5em; text-align: center;">🦠</div>
                            <h4 style="color: #c0392b; text-align: center;">معدية</h4>
                            <ul style="margin-right: 20px;">
                                <li>فيروس التهاب الكبد B & C</li>
                                <li>فيروس نقص المناعة (الإيدز)</li>
                                <li>بكتيريا التيفوئيد والكوليرا</li>
                            </ul>
                        </div>
                        
                        <div class="edu-card" style="border-right-color: #e67e22;">
                            <div style="font-size: 2.5em; text-align: center;">💉</div>
                            <h4 style="color: #d35400; text-align: center;">حادة</h4>
                            <ul style="margin-right: 20px;">
                                <li>إبر وحقن</li>
                                <li>مشارط جراحية</li>
                                <li>أنابيب زجاجية مكسورة</li>
                            </ul>
                        </div>
                        
                        <div class="edu-card" style="border-right-color: #9b59b6;">
                            <div style="font-size: 2.5em; text-align: center;">☢️</div>
                            <h4 style="color: #8e44ad; text-align: center;">سامة</h4>
                            <ul style="margin-right: 20px;">
                                <li>كيماويات خطرة</li>
                                <li>أدوية منتهية</li>
                                <li>مواد مشعة</li>
                            </ul>
                        </div>
                    </div>

                    <div class="warning-box critical" style="margin-top: 20px;">
                        <h4>⚠️ حماية الأطفال واجب!</h4>
                        <p>الأطفال أكثر عرضة للخطر - يجب تعليمهم:</p>
                        <ul style="margin-right: 20px; margin-top: 10px;">
                            <li><strong>لا تلمس</strong> أي إبرة أو حقنة نهائياً</li>
                            <li>ابتعد فوراً وأخبر شخص كبير</li>
                            <li>لا تلعب قرب حاويات النفايات</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- الفوائد الاقتصادية -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>💰 الفوائد الاقتصادية لإعادة التدوير</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="quick-fact">
                        <strong>📊 رقم مذهل:</strong> إعادة تدوير طن واحد من الورق ينقذ 17 شجرة!
                    </div>

                    <h4 style="color: #f39c12; margin-top: 20px;">فوائد على مستوى الفرد:</h4>
                    <ul>
                        <li><strong>توفير المال:</strong> إعادة استخدام المواد يقلل من المشتريات</li>
                        <li><strong>فرص عمل:</strong> يمكن بيع المواد القابلة لإعادة التدوير</li>
                        <li><strong>صحة أفضل:</strong> بيئة نظيفة تقلل تكاليف العلاج</li>
                    </ul>

                    <h4 style="color: #f39c12; margin-top: 20px;">فوائد على مستوى المجتمع:</h4>
                    <ul>
                        <li><strong>خلق وظائف جديدة:</strong> صناعة إعادة التدوير توفر آلاف الوظائف</li>
                        <li><strong>توفير الموارد:</strong> حماية الموارد الطبيعية للأجيال القادمة</li>
                        <li><strong>تقليل التكاليف:</strong> معالجة النفايات المفصولة أرخص بكثير</li>
                    </ul>

                    <div class="info-card" style="background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); border-right-color: #27ae60;">
                        <h4>♻️ أمثلة على إعادة التدوير:</h4>
                        <ul style="margin-right: 20px;">
                            <li>البلاستيك → ملابس، أثاث، مواد بناء</li>
                            <li>الورق → ورق جديد، كرتون، عبوات</li>
                            <li>المعادن → قطع غيار، أدوات جديدة</li>
                            <li>الزجاج → يُعاد تشكيله بلا حدود</li>
                            <li>العضوي → سماد طبيعي للزراعة</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- نصائح عملية -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>✅ نصائح عملية لإدارة النفايات</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="education-grid">
                        <div class="info-card">
                            <h4 style="color: #3498db;">🏠 في البيت</h4>
                            <ul style="margin-right: 20px;">
                                <li>استخدم 3 حاويات على الأقل</li>
                                <li>اغسل العلب البلاستيكية قبل رميها</li>
                                <li>لا ترمي الزيوت في المجاري</li>
                                <li>قلل من الأكياس البلاستيكية</li>
                            </ul>
                        </div>
                        
                        <div class="info-card">
                            <h4 style="color: #3498db;">🚶 في الشارع</h4>
                            <ul style="margin-right: 20px;">
                                <li>استخدم سلال المهملات العامة</li>
                                <li>لا تترك أكياس خارج الحاويات</li>
                                <li>أبلغ عن الحاويات الممتلئة</li>
                                <li>علّم أطفالك السلوك الصحيح</li>
                            </ul>
                        </div>
                        
                        <div class="info-card" style="background: #ffebee; border-right-color: #e74c3c;">
                            <h4 style="color: #dc3545;">🏥 مع النفايات الطبية</h4>
                            <ul style="margin-right: 20px; font-weight: bold; color: #c0392b;">
                                <li>❌ لا تلمس أي نفايات طبية</li>
                                <li>💊 الأدوية المنتهية للصيدلية</li>
                                <li>📞 أبلغ فوراً عن النفايات الطبية</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- فيديو تعليمي -->
            <div class="edu-card" style="margin: 40px 0; padding: 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                <h3 style="text-align: center; margin-bottom: 25px; color: white; font-size: 1.8em;">🎥 شاهد الفيديو التعليمي</h3>
                <div style="background: #000; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.4);">
                    <video controls preload="metadata" style="width: 100%; display: block; outline: none;">
                        <source src="../../video/video.mp4" type="video/mp4">
                        <p style="color: white; padding: 20px; text-align: center;">
                            متصفحك لا يدعم تشغيل الفيديو
                        </p>
                    </video>
                </div>
                <div style="text-align: center; margin-top: 20px;">
                    <p style="color: white; font-size: 1.1em; margin-bottom: 15px;">
                        💡 فيديو توعوي عن خطورة النفايات الطبية وطرق التعامل الآمن
                    </p>
                    <a href="../../video/video.mp4" download class="btn" style="background: white; color: #667eea; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block; font-weight: bold;">
                        📥 تحميل الفيديو
                    </a>
                </div>
            </div>

            <!-- CTA -->
            <div style="text-align: center; margin-top: 40px; padding: 30px; background: #f8f9fa; border-radius: 10px;">
                <h3 style="color: #2c3e50; margin-bottom: 20px;">💡 هل لاحظت نفايات خطرة؟</h3>
                <p style="font-size: 1.1em; margin-bottom: 20px;">ساهم في حماية مجتمعك بالإبلاغ عن النفايات الخطرة</p>
                <a href="report.php" class="btn btn-primary" style="font-size: 1.2em; padding: 15px 40px;">
                    📝 قدم بلاغاً الآن
                </a>
            </div>
        </main>

        <footer>
            <p>منصة إدارة النفايات الذكية © 2026 - الضفة الغربية</p>
            <p>من أجل بيئة نظيفة وصحية للأجيال القادمة</p>
        </footer>
    </div>

    <script src="../../config/includes/main.js"></script>
    <script>
        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const arrow = header.querySelector('.arrow');
            
            // Close other accordions
            document.querySelectorAll('.accordion-content').forEach(item => {
                if (item !== content && item.classList.contains('active')) {
                    item.classList.remove('active');
                    item.previousElementSibling.querySelector('.arrow').textContent = '▼';
                }
            });
            
            // Toggle current
            const isActive = content.classList.toggle('active');
            arrow.textContent = isActive ? '▲' : '▼';
        }
    </script>
</body>
</html>