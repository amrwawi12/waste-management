<?php
/**
 * Helper Functions for Waste Management Platform - Updated
 */

require_once __DIR__ . '/../database.php';

/**
 * Sanitize user input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number (basic)
 */
function validatePhone($phone) {
    return preg_match('/^[0-9\+\-\(\)\s]{9,20}$/', $phone);
}

/**
 * AI Classification Engine - Enhanced Rule-based medical waste detection
 * Returns: array with classification, confidence, priority, and detailed analysis
 */
function classifyWaste($description, $wasteType) {
    $conn = getDBConnection();
    
    // Get medical keywords from database
    $stmt = $conn->prepare("SELECT keyword, weight, category FROM medical_keywords");
    $stmt->execute();
    $keywords = $stmt->fetchAll();
    
    $score = 0;
    $matchedKeywords = [];
    $categories = [];
    $description_lower = mb_strtolower($description, 'UTF-8');
    
    // Check for keyword matches with category tracking
    foreach ($keywords as $kw) {
        $keyword_lower = mb_strtolower($kw['keyword'], 'UTF-8');
        if (mb_strpos($description_lower, $keyword_lower) !== false) {
            $score += $kw['weight'];
            $matchedKeywords[] = $kw['keyword'];
            $categories[$kw['category']] = ($categories[$kw['category']] ?? 0) + 1;
        }
    }
    
    // Enhanced danger detection patterns
    $dangerPatterns = [
        'إبر' => 1.2,
        'حقن' => 1.2,
        'دم' => 1.0,
        'ملوث' => 0.8,
        'عدوى' => 1.0,
        'مستشفى' => 0.7,
        'عيادة' => 0.7,
        'أطفال' => 0.3, // Higher risk if children nearby
        'مدرسة' => 0.3,
        'ملعب' => 0.3
    ];
    
    foreach ($dangerPatterns as $pattern => $weight) {
        if (mb_strpos($description_lower, $pattern) !== false) {
            $score += $weight;
        }
    }
    
    // Determine classification with enhanced logic
    $isMedical = false;
    $priority = 'medium';
    $confidence = 0;
    $classification = 'general';
    $riskLevel = 'منخفض';
    $recommendedAction = 'مراجعة عادية';
    
    if ($wasteType === 'medical' || $score >= 2.0) {
        $isMedical = true;
        $priority = 'critical';
        $classification = 'medical_confirmed';
        $confidence = min(98, 70 + ($score * 8));
        $riskLevel = 'عالي جداً';
        $recommendedAction = 'تدخل فوري - خطر صحي مباشر';
    } elseif ($score >= 1.2) {
        $isMedical = true;
        $priority = 'high';
        $classification = 'medical_probable';
        $confidence = min(90, 60 + ($score * 10));
        $riskLevel = 'عالي';
        $recommendedAction = 'استجابة سريعة - احتمال خطر';
    } elseif ($score >= 0.5) {
        $priority = 'medium';
        $classification = 'medical_possible';
        $confidence = min(70, 40 + ($score * 12));
        $riskLevel = 'متوسط';
        $recommendedAction = 'تحقق ميداني مطلوب';
    } else {
        $priority = 'low';
        $classification = 'non_medical';
        $confidence = 30;
        $riskLevel = 'منخفض';
        $recommendedAction = 'معالجة عادية';
    }
    
    // Additional priority rules
    if ($wasteType === 'hazardous') {
        $priority = 'high';
        $riskLevel = 'عالي';
    }
    
    // Location-based priority boost
    $locationKeywords = ['مدرسة', 'روضة', 'حضانة', 'ملعب', 'حديقة', 'مسجد', 'كنيسة'];
    foreach ($locationKeywords as $locKeyword) {
        if (mb_strpos($description_lower, $locKeyword) !== false) {
            if ($priority === 'high') $priority = 'critical';
            elseif ($priority === 'medium') $priority = 'high';
            break;
        }
    }
    
    return [
        'is_medical' => $isMedical,
        'classification' => $classification,
        'confidence' => round($confidence, 2),
        'priority' => $priority,
        'score' => round($score, 2),
        'matched_keywords' => $matchedKeywords,
        'categories' => $categories,
        'risk_level' => $riskLevel,
        'recommended_action' => $recommendedAction
    ];
}

/**
 * Handle file upload with enhanced validation
 */
function handleFileUpload($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['error' => 'الملف كبير جداً. الحد الأقصى 5 ميجابايت'];
    }
    
    // Check file extension
    $filename = $file['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['error' => 'نوع الملف غير مسموح. استخدم: jpg, png, gif'];
    }
    
    // Validate MIME type for extra security
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mimeType, $allowedMimes)) {
        return ['error' => 'نوع الملف غير صالح'];
    }
    
    // Generate unique filename
    $newFilename = uniqid() . '_' . time() . '.' . $ext;
    $uploadPath = UPLOAD_DIR . $newFilename;
    
    // Create directory if not exists
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $newFilename;
    }
    
    return ['error' => 'فشل رفع الملف'];
}

/**
 * Track page view with session tracking
 */
function trackPageView($pageName) {
    try {
        $conn = getDBConnection();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        $stmt = $conn->prepare("INSERT INTO content_views (page_name, user_ip) VALUES (?, ?)");
        $stmt->execute([$pageName, $ip]);
    } catch (Exception $e) {
        error_log("Failed to track page view: " . $e->getMessage());
    }
}

/**
 * Get priority badge HTML with enhanced styling
 */
function getPriorityBadge($priority) {
    $badges = [
        'low' => '<span style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; box-shadow: 0 3px 10px rgba(40,167,69,0.3);">منخفضة ✓</span>',
        'medium' => '<span style="background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%); color: #000; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; box-shadow: 0 3px 10px rgba(255,193,7,0.3);">متوسطة ⚡</span>',
        'high' => '<span style="background: linear-gradient(135deg, #fd7e14 0%, #ff6b6b 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; box-shadow: 0 3px 10px rgba(253,126,20,0.3);">عالية ⚠️</span>',
        'critical' => '<span style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold; box-shadow: 0 3px 10px rgba(220,53,69,0.4); animation: pulse-badge 2s infinite;">حرجة 🚨</span>'
    ];
    
    return $badges[$priority] ?? $badges['medium'];
}

/**
 * Get status badge HTML with enhanced styling
 */
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold;">⏳ قيد الانتظار</span>',
        'in_progress' => '<span style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold;">🔄 قيد المعالجة</span>',
        'resolved' => '<span style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold;">✅ تم الحل</span>',
        'rejected' => '<span style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 8px 15px; border-radius: 20px; font-size: 13px; font-weight: bold;">❌ مرفوض</span>'
    ];
    
    return $badges[$status] ?? $badges['pending'];
}

/**
 * Format date in Arabic with relative time
 */
function formatArabicDate($datetime) {
    $timestamp = strtotime($datetime);
    $now = time();
    $diff = $now - $timestamp;
    
    // Relative time for recent reports
    if ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "منذ $minutes دقيقة";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "منذ $hours ساعة";
    } elseif ($diff < 172800) {
        return "أمس";
    }
    
    return date('Y/m/d - H:i', $timestamp);
}

/**
 * Get waste type icon and name
 */
function getWasteTypeInfo($type) {
    $types = [
        'medical' => ['icon' => '🏥', 'name' => 'نفايات طبية', 'color' => '#dc3545'],
        'plastic' => ['icon' => '♻️', 'name' => 'بلاستيك', 'color' => '#3498db'],
        'organic' => ['icon' => '🍎', 'name' => 'نفايات عضوية', 'color' => '#27ae60'],
        'general' => ['icon' => '🗑️', 'name' => 'نفايات عامة', 'color' => '#95a5a6'],
        'hazardous' => ['icon' => '⚠️', 'name' => 'نفايات خطرة', 'color' => '#e67e22']
    ];
    
    return $types[$type] ?? $types['general'];
}
?>