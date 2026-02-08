<?php
require_once __DIR__ . '/functions.php';
trackPageView('separation');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فصل النفايات - منصة إدارة النفايات</title>
    <link rel="stylesheet" href="../../config/includes/style.css">
    <style>
        /* تصميم متوازن */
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
            background: #27ae60;
            color: white;
            font-size: 1.2em;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .accordion-header:hover {
            background: #229954;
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
        
        .kitchen-example {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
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
                <li><a href="education.php">التوعية البيئية</a></li>
                <li><a href="separation.php" class="active">فصل النفايات</a></li>
                <li><a href="report.php">تقديم بلاغ</a></li>
            </ul>
        </nav>

        <main>
            <h2 class="section-title">♻️ دليل فصل النفايات</h2>

            <div class="warning-box">
                <h4>💡 لماذا نفصل النفايات؟</h4>
                <p>فصل النفايات من المصدر يساعد في:</p>
                <ul style="margin-right: 20px; margin-top: 10px;">
                    <li>تسهيل عملية إعادة التدوير</li>
                    <li>تقليل تكاليف معالجة النفايات</li>
                    <li>حماية البيئة من التلوث</li>
                    <li>خلق فرص عمل في قطاع إعادة التدوير</li>
                </ul>
            </div>

            <!-- أنواع النفايات -->
            <h3 style="margin: 30px 0 15px; text-align: center;">🗑️ أنواع النفايات الرئيسية</h3>
            
            <div class="waste-types">
                <div class="waste-type" style="border-color: #dc3545;">
                    <div class="waste-icon">🏥</div>
                    <h4>النفايات الطبية</h4>
                    <p style="color: #dc3545; font-weight: bold;">خطرة جداً - لا تلمس!</p>
                    <p>إبر، حقن، ضمادات ملوثة، أدوية منتهية</p>
                </div>

                <div class="waste-type" style="border-color: #27ae60;">
                    <div class="waste-icon">🍎</div>
                    <h4>النفايات العضوية</h4>
                    <p>بقايا الطعام والخضروات</p>
                    <p>يمكن تحويلها إلى سماد</p>
                </div>

                <div class="waste-type" style="border-color: #3498db;">
                    <div class="waste-icon">♻️</div>
                    <h4>البلاستيك</h4>
                    <p>عبوات، أكياس، زجاجات</p>
                    <p>قابل لإعادة التدوير</p>
                </div>

                <div class="waste-type" style="border-color: #f39c12;">
                    <div class="waste-icon">📄</div>
                    <h4>الورق والكرتون</h4>
                    <p>جرائد، مجلات، صناديق</p>
                    <p>يُعاد تصنيعه بسهولة</p>
                </div>

                <div class="waste-type" style="border-color: #95a5a6;">
                    <div class="waste-icon">🔧</div>
                    <h4>المعادن</h4>
                    <p>علب، أسلاك، أدوات قديمة</p>
                    <p>ذات قيمة اقتصادية عالية</p>
                </div>

                <div class="waste-type" style="border-color: #9b59b6;">
                    <div class="waste-icon">🍾</div>
                    <h4>الزجاج</h4>
                    <p>زجاجات، برطمانات</p>
                    <p>يُعاد تدويره بلا حدود</p>
                </div>
            </div>

            <!-- التفاصيل في أكورديون -->
            <h3 style="margin: 40px 0 20px; text-align: center;">📂 اضغط لمعرفة تفاصيل كل نوع</h3>

            <!-- النفايات الطبية -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>🏥 النفايات الطبية - التعامل الخاص</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="warning-box critical">
                        <h4>⚠️ تحذير شديد الأهمية</h4>
                        <p><strong>لا تلمس النفايات الطبية مطلقاً!</strong> إذا وجدت أي نفايات طبية في الأماكن العامة:</p>
                        <ul style="margin-right: 20px; margin-top: 10px;">
                            <li>ابتعد عنها فوراً</li>
                            <li>حذر الآخرين خاصة الأطفال</li>
                            <li>قدم بلاغاً فورياً عبر المنصة</li>
                            <li>لا تحاول نقلها أو التخلص منها بنفسك</li>
                        </ul>
                    </div>

                    <h4 style="color: #dc3545; margin-top: 20px;">ما هي النفايات الطبية؟</h4>
                    <ul>
                        <li><strong>حادة:</strong> إبر، حقن، مشارط، أنابيب زجاجية مكسورة</li>
                        <li><strong>معدية:</strong> ضمادات ملوثة، قفازات، كمامات مستعملة، عينات دم</li>
                        <li><strong>كيميائية:</strong> أدوية منتهية، مواد كيميائية، مطهرات</li>
                        <li><strong>تشريحية:</strong> أعضاء، أنسجة، سوائل جسم</li>
                    </ul>
                </div>
            </div>

            <!-- النفايات العضوية -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>🍎 النفايات العضوية</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <h4 style="color: #27ae60;">ما تشمل:</h4>
                    <ul>
                        <li>بقايا الطعام (فواكه، خضروات، خبز)</li>
                        <li>قشور البيض والفواكه</li>
                        <li>بقايا القهوة والشاي</li>
                        <li>أوراق الأشجار والنباتات</li>
                    </ul>

                    <h4 style="color: #27ae60; margin-top: 15px;">كيف تفصلها:</h4>
                    <ul>
                        <li>استخدم حاوية منفصلة في المطبخ</li>
                        <li>يفضل أن تكون مغطاة لمنع الروائح</li>
                        <li>لا تخلطها مع البلاستيك أو الورق</li>
                        <li>أفرغها يومياً أو كل يومين</li>
                    </ul>

                    <h4 style="color: #3498db; margin-top: 15px;">الفوائد:</h4>
                    <ul>
                        <li>يمكن تحويلها إلى سماد عضوي (كومبوست)</li>
                        <li>تُستخدم كسماد طبيعي للنباتات</li>
                        <li>تقلل من كمية النفايات المرسلة للمكبات</li>
                        <li>لا تسبب تلوثاً إذا عولجت بشكل صحيح</li>
                    </ul>
                </div>
            </div>

            <!-- البلاستيك -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>♻️ البلاستيك</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <h4 style="color: #3498db;">أنواع البلاستيك القابلة لإعادة التدوير:</h4>
                    <ul>
                        <li>زجاجات المياه والمشروبات (PET)</li>
                        <li>علب الحليب والعصير (HDPE)</li>
                        <li>أكياس التسوق</li>
                        <li>عبوات المنظفات</li>
                    </ul>

                    <h4 style="color: #3498db; margin-top: 15px;">خطوات الفصل:</h4>
                    <ul>
                        <li><strong>اغسل:</strong> اشطف العبوات لإزالة بقايا الطعام</li>
                        <li><strong>جفف:</strong> اترك العبوات تجف قليلاً</li>
                        <li><strong>اضغط:</strong> اضغط الزجاجات لتوفير المساحة</li>
                        <li><strong>افصل:</strong> ضعها في حاوية منفصلة</li>
                    </ul>

                    <div class="warning-box" style="margin-top: 15px; background: #e3f2fd; border-color: #2196f3;">
                        <h4 style="color: #1976d2;">💡 هل تعلم؟</h4>
                        <p style="color: #1565c0;">البلاستيك يحتاج 500 سنة ليتحلل في الطبيعة!</p>
                    </div>
                </div>
            </div>

            <!-- الورق والكرتون -->
            <div class="accordion">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    <span>📄 الورق والكرتون</span>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <h4 style="color: #f39c12;">ما يمكن إعادة تدويره:</h4>
                    <ul>
                        <li>الجرائد والمجلات</li>
                        <li>صناديق الكرتون</li>
                        <li>أوراق الطباعة والدفاتر</li>
                        <li>أكياس الورق</li>
                    </ul>

                    <h4 style="color: #f39c12; margin-top: 15px;">نصائح:</h4>
                    <ul>
                        <li>أزل الأشرطة اللاصقة والدبابيس</li>
                        <li>افرد الصناديق الكرتونية</li>
                        <li>اجمع الأوراق في حزم</li>
                        <li>احتفظ بالورق جافاً (الورق المبلل لا يُعاد تدويره)</li>
                    </ul>

                    <div class="warning-box" style="margin-top: 15px; background: #e8f5e9; border-color: #27ae60;">
                        <h4 style="color: #27ae60;">🌳 فائدة مذهلة</h4>
                        <p style="color: #2e7d32;">إعادة تدوير طن من الورق ينقذ 17 شجرة!</p>
                    </div>
                </div>
            </div>

            <!-- مثال عملي للمطبخ -->
            <div class="kitchen-example">
                <h3 style="text-align: center; margin-bottom: 25px; font-size: 1.8em;">🏠 مثال عملي: كيف أفصل النفايات في مطبخي؟</h3>
                
                <div class="education-grid">
                    <div class="edu-card" style="background: #d4fc79; border-right-color: #27ae60;">
                        <div style="font-size: 3em; text-align: center;">🍎</div>
                        <h4 style="text-align: center;">حاوية 1</h4>
                        <p style="text-align: center;"><strong>عضوي</strong><br>بقايا الطعام والقشور</p>
                    </div>
                    
                    <div class="edu-card" style="background: #84fab0; border-right-color: #3498db;">
                        <div style="font-size: 3em; text-align: center;">♻️</div>
                        <h4 style="text-align: center;">حاوية 2</h4>
                        <p style="text-align: center;"><strong>بلاستيك</strong><br>زجاجات وعلب (مغسولة)</p>
                    </div>
                    
                    <div class="edu-card" style="background: #ffecd2; border-right-color: #f39c12;">
                        <div style="font-size: 3em; text-align: center;">📄</div>
                        <h4 style="text-align: center;">حاوية 3</h4>
                        <p style="text-align: center;"><strong>ورق وكرتون</strong><br>الصناديق والأوراق</p>
                    </div>
                    
                    <div class="edu-card" style="background: #a8edea; border-right-color: #95a5a6;">
                        <div style="font-size: 3em; text-align: center;">🗑️</div>
                        <h4 style="text-align: center;">حاوية 4</h4>
                        <p style="text-align: center;"><strong>عام</strong><br>باقي الأشياء</p>
                    </div>
                </div>

                <div class="warning-box" style="margin-top: 20px; background: #e8f5e9; border-color: #27ae60;">
                    <h4 style="color: #27ae60;">💡 نصيحة ذهبية</h4>
                    <p style="color: #2c3e50;">ابدأ بحاويتين فقط (عضوي + باقي النفايات) ثم زد تدريجياً! ما تستعجل!</p>
                </div>
            </div>

            <!-- CTA -->
            <div style="text-align: center; margin-top: 40px; padding: 30px; background: #f8f9fa; border-radius: 10px;">
                <h3 style="color: #2c3e50; margin-bottom: 15px;">📸 هل رأيت نفايات غير مفصولة؟</h3>
                <p style="font-size: 1.1em; margin-bottom: 20px;">ساعدنا في تحسين الوضع بتقديم بلاغ</p>
                <a href="report.php" class="btn btn-primary" style="font-size: 1.2em; padding: 15px 40px;">
                    📝 قدم بلاغاً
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