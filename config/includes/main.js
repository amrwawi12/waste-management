/**
 * AI-Powered Waste Management Platform - Enhanced JavaScript
 * المساعد الذكي المطور
 */

// Get user location using GPS
function getLocation() {
    const btn = document.getElementById('gpsButton');
    const latField = document.getElementById('latitude');
    const lngField = document.getElementById('longitude');
    const locationText = document.getElementById('location_text');

    if (!navigator.geolocation) {
        alert('المتصفح لا يدعم تحديد الموقع الجغرافي');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="loading"></span> جاري تحديد الموقع...';

    navigator.geolocation.getCurrentPosition(
        function (position) {
            latField.value = position.coords.latitude;
            lngField.value = position.coords.longitude;

            // Update location text with coordinates
            locationText.value = `خط العرض: ${position.coords.latitude.toFixed(6)}, خط الطول: ${position.coords.longitude.toFixed(6)}`;

            btn.innerHTML = '✓ تم تحديد الموقع';
            btn.style.background = '#27ae60';

            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '📍 تحديد موقعي الحالي';
                btn.style.background = '';
            }, 2000);
        },
        function (error) {
            btn.disabled = false;
            btn.innerHTML = '📍 تحديد موقعي الحالي';

            let errorMsg = 'فشل تحديد الموقع';
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    errorMsg = 'الرجاء السماح بالوصول إلى الموقع';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMsg = 'الموقع غير متاح';
                    break;
                case error.TIMEOUT:
                    errorMsg = 'انتهت مهلة تحديد الموقع';
                    break;
            }
            alert(errorMsg);
        }
    );
}

// Enhanced AI Chatbot مع ذكاء محسّن
class EnhancedWasteChatbot {
    constructor() {
        this.isOpen = false;
        this.conversationHistory = [];
        this.userContext = {
            askedAbout: [],
            reportedBefore: false,
            preferredLanguage: 'ar'
        };

        // قاعدة معرفة موسعة
        this.knowledgeBase = {
            // تحيات ومقدمات
            greetings: {
                patterns: ['مرحبا', 'السلام عليكم', 'صباح', 'مساء', 'هاي', 'هلا', 'أهلا'],
                responses: [
                    'مرحباً! أنا مساعدك الذكي 🤖 كيف بقدر أساعدك اليوم؟',
                    'أهلاً وسهلاً! 👋 شو بدك تعرف عن إدارة النفايات؟',
                    'هلا فيك! 😊 أنا هنا عشان أساعدك في كل شي يخص النفايات'
                ]
            },

            // نفايات طبية
            medical: {
                patterns: ['طب', 'إبر', 'حقن', 'دم', 'مستشفى', 'عيادة', 'دواء', 'ضماد'],
                response: `🏥 النفايات الطبية خطيرة جداً!

⚠️ تشمل:
• إبر وحقن
• ضمادات ملوثة  
• أدوية منتهية
• قفازات طبية

❌ لا تلمسها أبداً!
✅ أبلغ فوراً إذا شفتها

بدك تبلغ الآن؟`,
                action: 'report_medical'
            },

            // فصل النفايات
            separation: {
                patterns: ['فصل', 'افصل', 'تدوير', 'recycl', 'كيف أرمي'],
                response: `♻️ فصل النفايات سهل!

🏠 في البيت استخدم 4 حاويات:
1️⃣ عضوي 🍎 (طعام وقشور)
2️⃣ بلاستيك ♻️ (زجاجات وعلب)
3️⃣ ورق 📄 (كرتون وأوراق)
4️⃣ عام 🗑️ (باقي الأشياء)

💡 نصيحة: ابدأ بحاويتين وزِد تدريجياً!

بدك تفاصيل أكثر عن نوع معين؟`
            },

            // بلاستيك
            plastic: {
                patterns: ['بلاستيك', 'زجاج', 'علب', 'plastic'],
                response: `♻️ البلاستيك:

✅ افصله:
• اغسل العبوات
• جففها
• اضغطها
• حطها بحاوية منفصلة

⏰ البلاستيك يحتاج 500 سنة يتحلل!
🌍 إعادة تدويره ينقذ البيئة

بدك تعرف أكثر عن إعادة التدوير؟`
            },

            // عضوي
            organic: {
                patterns: ['عضو', 'طعام', 'قشور', 'خضار', 'فواكه'],
                response: `🍎 النفايات العضوية:

✅ تشمل:
• بقايا الطعام
• قشور الخضار والفواكه
• بواقي القهوة والشاي

🌱 الفائدة:
تتحول لسماد طبيعي للزراعة!

💡 نصيحة: حطها بحاوية مغطاة وأفرغها يومياً

بدك طريقة عمل كومبوست (سماد)؟`
            },

            // كيفية التبليغ
            reporting: {
                patterns: ['أبلغ', 'بلاغ', 'تقرير', 'report', 'شكوى'],
                response: `📝 تقديم بلاغ سهل وسريع!

الخطوات:
1️⃣ اضغط "تقديم بلاغ" من القائمة
2️⃣ املأ معلوماتك (اسم وتلفون)
3️⃣ اختر نوع النفايات
4️⃣ اكتب وصف دقيق
5️⃣ حدد الموقع (GPS اختياري)
6️⃣ أضف صورة (اختياري)
7️⃣ أرسل!

⚡ النفايات الطبية تُعامل كأولوية قصوى!

بدك تروح لصفحة التبليغ؟`
            },

            // أطفال وسلامة
            children: {
                patterns: ['طفل', 'أطفال', 'ولاد', 'مدرسة', 'روضة'],
                response: `👶 سلامة الأطفال أولوية!

⚠️ علّم أطفالك:
• لا تلمس أي نفايات طبية
• استخدم سلة المهملات
• لا ترمي النفايات في الشارع
• اغسل يديك بعد اللعب

🚨 إذا في نفايات خطرة قرب مدرسة أو ملعب:
بلّغ فوراً! هذا خطر مباشر!

بدك نصائح أكثر للأهل؟`
            },

            // فوائد
            benefits: {
                patterns: ['فائدة', 'ليش', 'why', 'لماذا', 'أهمية'],
                response: `🌟 فوائد إدارة النفايات الصحيحة:

🌍 بيئية:
• تربة وماء نظيف
• هواء أنقى
• حماية الطبيعة

💰 اقتصادية:
• فرص عمل جديدة
• توفير موارد
• صناعات إعادة تدوير

🏥 صحية:
• وقاية من الأمراض
• حماية الأطفال
• مجتمع أصح

معاً نبني مستقبل أفضل! 🇵🇸`
            },

            // مساعدة عامة
            help: {
                patterns: ['مساعدة', 'help', 'ساعد', 'شو بقدر'],
                response: `🤖 أنا مساعدك الذكي!

بقدر أساعدك في:
✅ معلومات عن النفايات الطبية
✅ طرق فصل النفايات
✅ كيفية تقديم بلاغ
✅ نصائح بيئية
✅ أسئلة عامة

اسألني أي شي! 💬

أو اضغط على:
• "التوعية البيئية" للمعلومات
• "تقديم بلاغ" للإبلاغ
• "فصل النفايات" للتعليمات`
            }
        };
    }

    init() {
        const toggleBtn = document.getElementById('chatbotToggle');
        const container = document.getElementById('chatbotContainer');
        const closeBtn = document.getElementById('closeChatbot');
        const sendBtn = document.getElementById('sendMessage');
        const input = document.getElementById('chatInput');

        if (!toggleBtn || !container) return;

        toggleBtn.addEventListener('click', () => this.toggle());
        if (closeBtn) closeBtn.addEventListener('click', () => this.close());
        if (sendBtn) sendBtn.addEventListener('click', () => this.sendMessage());
        if (input) {
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') this.sendMessage();
            });
        }

        // Add intelligent greeting
        setTimeout(() => {
            const greetings = this.knowledgeBase.greetings.responses;
            const randomGreeting = greetings[Math.floor(Math.random() * greetings.length)];
            this.addMessage(randomGreeting, 'bot');
        }, 500);
    }

    toggle() {
        const container = document.getElementById('chatbotContainer');
        const toggleBtn = document.getElementById('chatbotToggle');

        this.isOpen = !this.isOpen;
        container.style.display = this.isOpen ? 'flex' : 'none';
        toggleBtn.style.display = this.isOpen ? 'none' : 'block';

        if (this.isOpen) {
            document.getElementById('chatInput').focus();
        }
    }

    close() {
        this.isOpen = false;
        document.getElementById('chatbotContainer').style.display = 'none';
        document.getElementById('chatbotToggle').style.display = 'block';
    }

    sendMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();

        if (!message) return;

        this.addMessage(message, 'user');
        this.conversationHistory.push({ role: 'user', content: message });
        input.value = '';

        // Typing indicator
        this.showTypingIndicator();

        // Get intelligent response
        setTimeout(() => {
            this.hideTypingIndicator();
            const response = this.getIntelligentResponse(message);
            this.addMessage(response, 'bot');
            this.conversationHistory.push({ role: 'bot', content: response });
        }, 800);
    }

    getIntelligentResponse(message) {
        const lower = message.toLowerCase();

        // Check knowledge base
        for (const [category, data] of Object.entries(this.knowledgeBase)) {
            if (data.patterns) {
                for (const pattern of data.patterns) {
                    if (lower.includes(pattern)) {
                        this.userContext.askedAbout.push(category);

                        if (data.responses) {
                            return data.responses[Math.floor(Math.random() * data.responses.length)];
                        } else {
                            return data.response;
                        }
                    }
                }
            }
        }

        // Context-aware responses
        if (this.userContext.askedAbout.length > 0) {
            const lastTopic = this.userContext.askedAbout[this.userContext.askedAbout.length - 1];
            return this.getContextualResponse(lastTopic, message);
        }

        // Default intelligent response
        return this.getDefaultResponse(lower);
    }

    getContextualResponse(lastTopic, message) {
        const lower = message.toLowerCase();

        if (lower.includes('نعم') || lower.includes('أيوه') || lower.includes('اه') || lower.includes('موافق')) {
            if (lastTopic === 'medical') {
                return '✅ ممتاز! بفتحلك صفحة التبليغ...\n\nاضغط على "تقديم بلاغ" من القائمة أو <a href="config/includes/report.php" style="color: #667eea; font-weight: bold;">اضغط هنا</a>';
            }
        }

        return 'ممكن توضح أكثر؟ أو اسألني شي ثاني! 😊';
    }

    getDefaultResponse(lower) {
        // Smart fallback responses
        const responses = [
            'سؤال مهم! بس ممكن تكون أوضح شوي؟ 🤔',
            'مش متأكد فهمتك صح... ممكن تعيد السؤال بطريقة ثانية؟',
            'هم... خليني أفكر... ممكن تسأل عن شي محدد؟\n\nمثلاً: نفايات طبية، فصل النفايات، كيف أبلغ؟',
            'للأسف ما فهمت سؤالك... بس اسألني عن:\n• النفايات الطبية 🏥\n• طرق الفصل ♻️\n• كيفية التبليغ 📝'
        ];

        return responses[Math.floor(Math.random() * responses.length)];
    }

    showTypingIndicator() {
        const messagesDiv = document.getElementById('chatbotMessages');
        const indicator = document.createElement('div');
        indicator.id = 'typing-indicator';
        indicator.style.cssText = `
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            background: #f1f3f4;
            margin-right: 20px;
            text-align: right;
        `;
        indicator.innerHTML = '<span style="opacity: 0.6;">جاري الكتابة...</span> 💭';
        messagesDiv.appendChild(indicator);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }

    hideTypingIndicator() {
        const indicator = document.getElementById('typing-indicator');
        if (indicator) indicator.remove();
    }

    addMessage(text, sender) {
        const messagesDiv = document.getElementById('chatbotMessages');
        if (!messagesDiv) return;

        const messageDiv = document.createElement('div');
        messageDiv.style.cssText = `
            margin-bottom: 12px;
            padding: 12px 15px;
            border-radius: 15px;
            max-width: 85%;
            word-wrap: break-word;
            line-height: 1.6;
            animation: slideIn 0.3s ease;
            ${sender === 'user'
                ? 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-left: auto; text-align: right; border-radius: 15px 15px 5px 15px;'
                : 'background: #f1f3f4; color: #2c3e50; margin-right: auto; text-align: right; border-radius: 15px 15px 15px 5px; border-right: 3px solid #2ecc71;'}
        `;
        messageDiv.innerHTML = text;
        messagesDiv.appendChild(messageDiv);
        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    }
}

// Form validation
function validateReportForm() {
    const name = document.getElementById('reporter_name').value.trim();
    const phone = document.getElementById('reporter_phone').value.trim();
    const wasteType = document.getElementById('waste_type')?.value;
    const description = document.getElementById('description').value.trim();
    const location = document.getElementById('location_text').value.trim();

    if (name.length < 2) {
        alert('⚠️ الرجاء إدخال اسم صحيح (حرفين على الأقل)');
        return false;
    }

    if (phone.length < 9) {
        alert('⚠️ الرجاء إدخال رقم هاتف صحيح (9 أرقام على الأقل)');
        return false;
    }

    if (!wasteType) {
        alert('⚠️ الرجاء اختيار نوع النفايات');
        return false;
    }

    if (description.length < 10) {
        alert('⚠️ الرجاء إدخال وصف مفصل (10 أحرف على الأقل)');
        return false;
    }

    if (location.length < 5) {
        alert('⚠️ الرجاء إدخال وصف للموقع');
        return false;
    }

    return true;
}

// Enhanced image preview
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (!preview) return;

    if (input.files && input.files[0]) {
        const file = input.files[0];

        // Check file size
        if (file.size > 5 * 1024 * 1024) {
            alert('⚠️ الملف كبير جداً! الحد الأقصى 5 ميجابايت');
            input.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.innerHTML = `
                <img src="${e.target.result}" style="max-width: 100%; border-radius: 10px; margin-top: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);">
                <p style="text-align: center; margin-top: 15px; color: #27ae60; font-weight: bold;">
                    ✅ تم رفع الصورة بنجاح! (${(file.size / 1024).toFixed(0)} KB)
                </p>
            `;
        }

        reader.readAsDataURL(file);
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
    // Initialize enhanced chatbot
    const chatbot = new EnhancedWasteChatbot();
    chatbot.init();

    // Add event listeners for GPS button
    const gpsBtn = document.getElementById('gpsButton');
    if (gpsBtn && !gpsBtn.hasAttribute('data-listener')) {
        gpsBtn.setAttribute('data-listener', 'true');
        gpsBtn.addEventListener('click', getLocation);
    }

    // Add event listener for image preview
    const imageInput = document.getElementById('image');
    if (imageInput && !imageInput.hasAttribute('data-listener')) {
        imageInput.setAttribute('data-listener', 'true');
        imageInput.addEventListener('change', function () {
            previewImage(this);
        });
    }

    // Highlight medical waste selection
    const wasteTypeSelect = document.getElementById('waste_type');
    if (wasteTypeSelect && !wasteTypeSelect.hasAttribute('data-listener')) {
        wasteTypeSelect.setAttribute('data-listener', 'true');
        wasteTypeSelect.addEventListener('change', function () {
            const warningBox = document.getElementById('medicalWarning');
            if (this.value === 'medical' && warningBox) {
                warningBox.style.display = 'block';
                warningBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else if (warningBox) {
                warningBox.style.display = 'none';
            }
        });
    }

    // Add CSS animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    `;
    document.head.appendChild(style);
});