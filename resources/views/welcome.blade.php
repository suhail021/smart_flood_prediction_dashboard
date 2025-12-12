<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام التنبؤ الذكي للسيول</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.7.1/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        * {
            font-family: 'Tajawal', sans-serif;
        }

        :root {
            --primary-color: #5D5CDE;
            --primary-dark: #1e40af;
            --secondary-dark: #181818;
            --light-blue: #dbeafe;
            --danger: #ef4444;
            --warning: #f97316;
            --success: #22c55e;
        }

        /* Dark mode support */
        html.dark {
            background-color: var(--secondary-dark);
        }

        /* تأثيرات حركية */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .slide-in {
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .bounce-in {
            animation: bounceIn 0.6s ease-out;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        .float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        /* تخصيص التمرير */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--secondary-dark);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* خريطة صنعاء */
        #map, #risk-map {
            height: 500px;
            width: 100%;
            border-radius: 0.5rem;
            z-index: 1;
        }

        /* تخصيص الرسوم البيانية */
        .chart-container {
            position: relative;
            width: 100%;
            height: 300px;
        }

        /* تأثيرات للبطاقات */
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* تحريك المؤشرات */
        .progress-bar {
            background: linear-gradient(90deg, var(--primary-color), #a855f7);
            animation: progressAnimation 2s ease-in-out;
        }

        @keyframes progressAnimation {
            0% { width: 0%; }
            100% { width: var(--progress); }
        }

        /* تأثيرات الأزرار */
        .btn-pulse {
            animation: btnPulse 2s infinite;
        }

        @keyframes btnPulse {
            0% { box-shadow: 0 0 0 0 rgba(93, 92, 222, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(93, 92, 222, 0); }
            100% { box-shadow: 0 0 0 0 rgba(93, 92, 222, 0); }
        }

        /* تنسيق الشعار */
        .logo-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .logo-container {
            background: linear-gradient(135deg, #5D5CDE, #8b5cf6);
            border: 3px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(93, 92, 222, 0.3);
        }

        .splash-logo {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #5D5CDE, #8b5cf6);
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 15px 50px rgba(93, 92, 222, 0.5);
        }
    </style>
    <script>
        // شاشة البداية
        window.addEventListener('load', function() {
            const splashScreen = document.getElementById('splash-screen');
            const mainContent = document.getElementById('main-content');
            
            setTimeout(() => {
                splashScreen.style.opacity = '0';
                setTimeout(() => {
                    splashScreen.style.display = 'none';
                    mainContent.style.display = 'block';
                    setTimeout(() => {
                        mainContent.style.opacity = '1';
                    }, 50);
                }, 500);
            }, 2000);
        });

        // إعداد Tailwind CSS
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#5D5CDE',
                        'primary-dark': '#1e40af',
                        'secondary-dark': '#181818',
                        'light-blue': '#dbeafe',
                        danger: '#ef4444',
                        warning: '#f97316',
                        success: '#22c55e',
                    }
                }
            }
        }

        // إعداد النظام والتحكم في الوضع المظلم
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
            if (event.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });

        // إعداد النظام
        document.addEventListener('alpine:init', () => {
            Alpine.store('system', {
                // حالة المستخدم
                user: null,
                isAuthenticated: false,
                darkMode: true,
                sidebarOpen: true,
                currentPage: 'dashboard',
                notifications: [],
                
                // بيانات الخرائط
                mapInstance: null,
                riskMapInstance: null,
                
                // إدارة المستخدمين
                users: [
                    { id: 1, name: 'محمد علي', email: 'mohammed@example.com', role: 'مدير النظام', status: 'نشط' },
                    { id: 2, name: 'أحمد خالد', email: 'ahmed@example.com', role: 'مشغل نظام', status: 'نشط' },
                    { id: 3, name: 'سارة حسن', email: 'sara@example.com', role: 'مراقب', status: 'غير نشط' },
                    { id: 4, name: 'فاطمة محمد', email: 'fatima@example.com', role: 'مراقب', status: 'نشط' },
                    { id: 5, name: 'عبدالله عمر', email: 'abdullah@example.com', role: 'مشغل نظام', status: 'نشط' }
                ],
                
                // بيانات المناطق المعرضة للخطر
                riskAreas: [
                    { id: 1, name: 'وادي السيلة', district: 'مديرية السبعين', level: 'عالي', status: 'نشط', lat: 15.3525, lng: 44.2075 },
                    { id: 2, name: 'وادي الخرابة', district: 'مديرية معين', level: 'متوسط', status: 'نشط', lat: 15.3623, lng: 44.1859 },
                    { id: 3, name: 'شعوب الشمالي', district: 'مديرية شعوب', level: 'عالي', status: 'نشط', lat: 15.3887, lng: 44.2153 },
                    { id: 4, name: 'وادي ظهر', district: 'مديرية الوحدة', level: 'متوسط', status: 'نشط', lat: 15.3418, lng: 44.2390 },
                    { id: 5, name: 'منطقة الحصبة', district: 'مديرية الثورة', level: 'منخفض', status: 'نشط', lat: 15.3802, lng: 44.2061 }
                ],
                
                // بيانات الحساسات
                sensors: [
                    { id: 1, name: 'حساس-001', location: 'وادي السيلة', type: 'مستوى المياه', status: 'متصل', value: 65, unit: 'سم', threshold: 80 },
                    { id: 2, name: 'حساس-002', location: 'وادي الخرابة', type: 'معدل الأمطار', status: 'متصل', value: 28, unit: 'مم/ساعة', threshold: 50 },
                    { id: 3, name: 'حساس-003', location: 'شعوب الشمالي', type: 'سرعة المياه', status: 'متصل', value: 4.7, unit: 'م/ث', threshold: 6 },
                    { id: 4, name: 'حساس-004', location: 'وادي ظهر', type: 'مستوى المياه', status: 'غير متصل', value: null, unit: 'سم', threshold: 75 },
                    { id: 5, name: 'حساس-005', location: 'منطقة الحصبة', type: 'نسبة الانحدار', status: 'متصل', value: 12.3, unit: 'درجة', threshold: 15 }
                ],
                
                // البلاغات
                reports: [
                    { id: 1, type: 'بلاغ عن سيل', location: 'وادي السيلة', status: 'قيد المراجعة', reporter: 'عبدالله محمد', date: '2025-08-25', priority: 'عالية', description: 'ارتفاع خطير في منسوب المياه', coordinates: { lat: 15.3525, lng: 44.2075 } },
                    { id: 2, type: 'بلاغ عن حالة غرق', location: 'وادي السيلة', status: 'تمت المعالجة', reporter: 'فاطمة أحمد', date: '2025-08-24', priority: 'عالية', description: 'وجود اشخاص معرضين لحالة الغرق', coordinates: { lat: 15.3623, lng: 44.1859 } },
                    { id: 3, type: 'بلاغ عن سيل', location: 'شعوب الشمالي', status: 'قيد المعالجة', reporter: 'خالد عمر', date: '2025-08-25', priority: 'عالية', description: 'تجمع مياه في المنطقة السكنية', coordinates: { lat: 15.3887, lng: 44.2153 } },
                    { id: 4, type: 'بلاغ عن سيل', location: 'وادي ظهر', status: 'تمت المعالجة', reporter: 'سمية علي', date: '2025-08-23', priority: 'عالية', description: 'سيل في المنطقة التجارية', coordinates: { lat: 15.3418, lng: 44.2390 } },
                    { id: 5, type: 'تجمع مياه', location: 'منطقة الحصبة', status: 'قيد المراجعة', reporter: 'محمد سعيد', date: '2025-08-24', priority: 'منخفضة', description: 'تسرب بسيط من الشبكة', coordinates: { lat: 15.3802, lng: 44.2061 } }
                ],
                
                // إشعارات النظام
                systemNotifications: [
                    { id: 1, title: 'تنبيه: ارتفاع منسوب المياه', message: 'ارتفاع خطير في منسوب المياه في وادي السيلة', type: 'danger', date: '2025-08-26 09:15', read: false },
                    { id: 2, title: 'تعطل حساس', message: 'الحساس رقم 004 في وادي ظهر غير متصل', type: 'warning', date: '2025-08-26 08:30', read: false },
                    { id: 3, title: 'بلاغ جديد', message: 'تم استلام بلاغ جديد من منطقة شعوب الشمالي', type: 'info', date: '2025-08-25 16:45', read: true },
                    { id: 4, title: 'تحديث النظام', message: 'تم تحديث النظام إلى الإصدار الجديد 2.3.1', type: 'success', date: '2025-08-25 10:20', read: true },
                    { id: 5, title: 'تنبؤ بهطول أمطار', message: 'توقعات بهطول أمطار غزيرة في الساعات القادمة', type: 'warning', date: '2025-08-25 09:00', read: true }
                ],

                // إشعارات الذكاء الصناعي للتنبؤ بالسيول
                aiNotifications: [
                    { 
                        id: 1, 
                        region: 'وادي السيلة', 
                        riskLevel: 'خطر', 
                        riskType: 'سيل محتمل', 
                        description: 'الذكاء الصناعي يتنبأ بخطر سيل عالي في وادي السيلة خلال الساعات القادمة بسبب الأمطار الغزيرة المتوقعة وارتفاع منسوب المياه الجوفية', 
                        confidence: 95, 
                        datetime: '2025-08-26 10:30', 
                        read: false,
                        priority: 'urgent'
                    },
                    { 
                        id: 2, 
                        region: 'شعوب الشمالي', 
                        riskLevel: 'تحذير', 
                        riskType: 'تجمع مياه', 
                        description: 'النموذج التنبؤي يشير إلى احتمالية متوسطة لتجمع المياه في شعوب الشمالي خلال الـ 6 ساعات القادمة بناءً على توقعات الطقس وبيانات الحساسات الحالية', 
                        confidence: 78, 
                        datetime: '2025-08-26 09:45', 
                        read: false,
                        priority: 'medium'
                    },
                    { 
                        id: 3, 
                        region: 'وادي الخرابة', 
                        riskLevel: 'طبيعي', 
                        riskType: 'حالة مستقرة', 
                        description: 'الذكاء الصناعي يظهر أن المنطقة في حالة مستقرة حالياً مع مؤشرات طبيعية لمستوى المياه ومعدل الأمطار، ولا توجد مخاطر متوقعة في الوقت الحالي', 
                        confidence: 92, 
                        datetime: '2025-08-26 08:20', 
                        read: true,
                        priority: 'low'
                    },
                    { 
                        id: 4, 
                        region: 'وادي ظهر', 
                        riskLevel: 'تحذير', 
                        riskType: 'ارتفاع منسوب', 
                        description: 'يتوقع النموذج ارتفاعاً تدريجياً في منسوب المياه بوادي ظهر خلال الـ 12 ساعة القادمة، مع احتمالية وصوله للمستوى التحذيري', 
                        confidence: 83, 
                        datetime: '2025-08-26 07:15', 
                        read: false,
                        priority: 'medium'
                    },
                    { 
                        id: 5, 
                        region: 'منطقة الحصبة', 
                        riskLevel: 'طبيعي', 
                        riskType: 'استقرار عام', 
                        description: 'الوضع مستقر في منطقة الحصبة مع مؤشرات جيدة لجميع أنظمة الرصد والمراقبة، ولا توجد مخاطر متوقعة في الـ 24 ساعة القادمة', 
                        confidence: 89, 
                        datetime: '2025-08-26 06:30', 
                        read: true,
                        priority: 'low'
                    }
                ],
                
                // سجل النشاطات
                activities: [
                    { id: 1, user: 'محمد علي', action: 'تسجيل دخول', target: 'النظام', timestamp: '2025-08-26 09:30:15' },
                    { id: 2, user: 'أحمد خالد', action: 'إضافة مستخدم', target: 'فاطمة محمد', timestamp: '2025-08-26 09:15:22' },
                    { id: 3, user: 'سارة حسن', action: 'تحديث حالة بلاغ', target: 'بلاغ #003', timestamp: '2025-08-26 09:05:47' },
                    { id: 4, user: 'النظام', action: 'إرسال تنبيه', target: 'منطقة وادي السيلة', timestamp: '2025-08-26 08:55:10' },
                    { id: 5, user: 'عبدالله عمر', action: 'تحديث بيانات حساس', target: 'حساس-002', timestamp: '2025-08-26 08:40:32' }
                ],
                
                // إعدادات النظام
                settings: {
                    general: {
                        systemName: 'نظام التنبؤ الذكي للسيول',
                        language: 'ar',
                        timezone: 'Asia/Riyadh',
                        dateFormat: 'dd/mm/yyyy'
                    },
                    notifications: {
                        emailEnabled: true,
                        smsEnabled: true,
                        pushEnabled: true,
                        soundEnabled: true,
                        emergencyOnly: false
                    },
                    sensors: {
                        updateInterval: 30,
                        dataRetention: 365,
                        autoCalibration: true,
                        alertThreshold: 80
                    },
                    security: {
                        sessionTimeout: 60,
                        passwordComplexity: true,
                        twoFactorAuth: false,
                        loginAttempts: 3
                    },
                    backup: {
                        autoBackup: true,
                        backupInterval: 24,
                        retentionPeriod: 30,
                        cloudStorage: true
                    }
                },
                
                // دوال تسجيل الدخول
                login(username, password) {
                    // في الواقع يجب التحقق من قاعدة البيانات
                    if (username === 'admin' && password === 'admin123') {
                        this.user = {
                            id: 1,
                            name: 'مدير النظام',
                            email: 'admin@example.com',
                            role: 'مدير النظام'
                        };
                        this.isAuthenticated = true;
                        return true;
                    }
                    return false;
                },
                
                logout() {
                    this.user = null;
                    this.isAuthenticated = false;
                    this.currentPage = 'dashboard';
                },
                
                // التنقل بين الصفحات
                navigate(page) {
                    this.currentPage = page;
                    this.sidebarOpen = false;
                    
                    // تهيئة الخرائط والرسوم البيانية حسب الصفحة
                    setTimeout(() => {
                        if (page === 'dashboard') {
                            this.initDashboardMap();
                            this.initDashboardCharts();
                        } else if (page === 'risk-areas') {
                            this.initRiskAreasMap();
                        } else if (page === 'sensors') {
                            this.initSensorCharts();
                        } else if (page === 'reports') {
                            this.initReportsCharts();
                        }
                    }, 100);
                },
                
                // إضافة إشعار جديد
                addNotification(title, message, type = 'info') {
                    const notification = {
                        id: this.systemNotifications.length + 1,
                        title,
                        message,
                        type,
                        date: new Date().toISOString().replace('T', ' ').substring(0, 16),
                        read: false
                    };
                    this.systemNotifications.unshift(notification);
                },

                // دالة إضافة المنطقة للمناطق الخطرة
                addToRiskAreas(reportId) {
                    const report = this.reports.find(r => r.id === reportId);
                    if (report && report.type === 'بلاغ عن سيل' && report.coordinates) {
                        const existingArea = this.riskAreas.find(area => area.name === report.location);
                        if (!existingArea) {
                            const newArea = {
                                id: this.riskAreas.length + 1,
                                name: report.location,
                                district: 'مديرية جديدة',
                                level: report.priority === 'عالية' ? 'عالي' : 'متوسط',
                                status: 'نشط',
                                lat: report.coordinates.lat,
                                lng: report.coordinates.lng
                            };
                            this.riskAreas.push(newArea);
                            this.addNotification('تم إضافة منطقة جديدة', `تم إضافة ${report.location} إلى المناطق المعرضة للخطر`, 'success');
                        }
                    }
                },

                // تحديث حالة البلاغ
                updateReportStatus(reportId, newStatus) {
                    const report = this.reports.find(r => r.id === reportId);
                    if (report) {
                        report.status = newStatus;
                        this.addNotification('تم تحديث حالة البلاغ', `تم تحديث حالة البلاغ #${reportId} إلى ${newStatus}`, 'info');
                    }
                },
                
                // إحصائيات لوحة التحكم
                getStats() {
                    return {
                        totalReports: this.reports.length,
                        pendingReports: this.reports.filter(r => r.status === 'قيد المراجعة').length,
                        criticalAreas: this.riskAreas.filter(a => a.level === 'عالي').length,
                        activeSensors: this.sensors.filter(s => s.status === 'متصل').length,
                        totalSensors: this.sensors.length
                    };
                },
                
                // تهيئة خريطة لوحة التحكم
                initDashboardMap() {
                    if (this.mapInstance) {
                        this.mapInstance.remove();
                    }
                    
                    const mapElement = document.getElementById('map');
                    if (!mapElement) return;
                    
                    // إحداثيات صنعاء
                    this.mapInstance = L.map('map').setView([15.3525, 44.2075], 11);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors'
                    }).addTo(this.mapInstance);
                    
                    // إضافة المناطق المعرضة للخطر
                    this.riskAreas.forEach(area => {
                        const color = area.level === 'عالي' ? 'red' : 
                                     area.level === 'متوسط' ? 'orange' : 'green';
                        
                        const marker = L.circleMarker([area.lat, area.lng], {
                            radius: 10,
                            fillColor: color,
                            color: '#fff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.8
                        }).addTo(this.mapInstance);
                        
                        marker.bindPopup(`
                            <div class="p-2">
                                <h3 class="font-bold">${area.name}</h3>
                                <p>المديرية: ${area.district}</p>
                                <p>مستوى الخطر: ${area.level}</p>
                                <p>الحالة: ${area.status}</p>
                            </div>
                        `);
                    });
                },
                
                // تهيئة خريطة المناطق المعرضة للخطر
                initRiskAreasMap() {
                    if (this.riskMapInstance) {
                        this.riskMapInstance.remove();
                    }
                    
                    const mapElement = document.getElementById('risk-map');
                    if (!mapElement) return;
                    
                    this.riskMapInstance = L.map('risk-map').setView([15.3525, 44.2075], 11);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors'
                    }).addTo(this.riskMapInstance);
                    
                    // إضافة خط السيلة الأحمر
                    const sailaPath = [
                        [15.3800, 44.1900], // نقطة البداية من الشمال
                        [15.3750, 44.1950],
                        [15.3700, 44.2000],
                        [15.3650, 44.2050],
                        [15.3600, 44.2100],
                        [15.3550, 44.2150],
                        [15.3525, 44.2075], // وادي السيلة (المنطقة الرئيسية)
                        [15.3500, 44.2100],
                        [15.3450, 44.2150],
                        [15.3400, 44.2200],
                        [15.3350, 44.2250],
                        [15.3300, 44.2300]  // نقطة النهاية جنوباً
                    ];
                    
                    // رسم خط السيلة باللون الأحمر
                    const sailaLine = L.polyline(sailaPath, {
                        color: '#ef4444',
                        weight: 6,
                        opacity: 0.8,
                        smoothFactor: 1,
                        dashArray: '10, 5' // خط متقطع لإظهار تدفق المياه
                    }).addTo(this.riskMapInstance);
                    
                    // إضافة popup لخط السيلة
                    sailaLine.bindPopup(`
                        <div class="p-3">
                            <h4 class="font-bold text-red-600 mb-2">مسار السيلة الرئيسي</h4>
                            <p class="text-sm">هذا هو المسار الرئيسي لتدفق مياه السيل عبر صنعاء</p>
                            <div class="mt-2 text-xs text-gray-600">
                                <p>• يبدأ من المناطق المرتفعة شمالاً</p>
                                <p>• يمر عبر وادي السيلة</p>
                                <p>• ينتهي في المناطق المنخفضة جنوباً</p>
                            </div>
                        </div>
                    `);
                    
                    // إضافة المناطق مع تفاصيل أكثر
                    this.riskAreas.forEach(area => {
                        const color = area.level === 'عالي' ? '#ef4444' : 
                                     area.level === 'متوسط' ? '#f97316' : '#22c55e';
                        
                        // إضافة دائرة لتمثيل منطقة التأثير
                        const circle = L.circle([area.lat, area.lng], {
                            radius: 1000, // نصف قطر بالمتر
                            fillColor: color,
                            color: color,
                            weight: 2,
                            opacity: 0.8,
                            fillOpacity: 0.2
                        }).addTo(this.riskMapInstance);
                        
                        // إضافة علامة
                        const marker = L.marker([area.lat, area.lng]).addTo(this.riskMapInstance);
                        
                        marker.bindPopup(`
                            <div class="p-4 min-w-[200px]">
                                <h3 class="font-bold text-lg mb-2">${area.name}</h3>
                                <div class="space-y-1">
                                    <p><strong>المديرية:</strong> ${area.district}</p>
                                    <p><strong>مستوى الخطر:</strong> 
                                        <span class="px-2 py-1 rounded text-xs font-bold text-white" style="background-color: ${color}">
                                            ${area.level}
                                        </span>
                                    </p>
                                    <p><strong>الحالة:</strong> ${area.status}</p>
                                    <div class="mt-3 flex space-x-2">
                                        <button class="bg-blue-500 text-white px-2 py-1 rounded text-xs">عرض التفاصيل</button>
                                        <button class="bg-green-500 text-white px-2 py-1 rounded text-xs">إرسال تنبيه</button>
                                    </div>
                                </div>
                            </div>
                        `);
                    });
                },
                
                // تهيئة رسوم لوحة التحكم
                initDashboardCharts() {
                    // رسم توزيع الحالات
                    const statusCtx = document.getElementById('status-chart');
                    if (statusCtx) {
                        const reports = this.reports;
                        const statusData = {
                            'قيد المراجعة': reports.filter(r => r.status === 'قيد المراجعة').length,
                            'قيد المعالجة': reports.filter(r => r.status === 'قيد المعالجة').length,
                            'تمت المعالجة': reports.filter(r => r.status === 'تمت المعالجة').length
                        };
                        
                        new ApexCharts(statusCtx, {
                            chart: {
                                type: 'donut',
                                height: 300,
                                animations: {
                                    enabled: true,
                                    easing: 'easeinout',
                                    speed: 800
                                }
                            },
                            series: Object.values(statusData),
                            labels: Object.keys(statusData),
                            colors: ['#f97316', '#3b82f6', '#22c55e'],
                            legend: {
                                position: 'bottom'
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '70%'
                                    }
                                }
                            }
                        }).render();
                    }
                },
                
                // تهيئة رسوم الحساسات
                initSensorCharts() {
                    // رسم معدل الأمطار
                    this.createRainfallChart();
                    this.createWaterLevelChart();
                    this.createWaterSpeedChart();
                    this.createSlopeChart();
                },
                
                createRainfallChart() {
                    const ctx = document.getElementById('rainfall-chart');
                    if (!ctx) return;
                    
                    const data = [];
                    const categories = [];
                    const now = new Date();
                    
                    for (let i = 23; i >= 0; i--) {
                        const hour = new Date(now.getTime() - i * 60 * 60 * 1000);
                        categories.push(hour.getHours() + ':00');
                        data.push(Math.floor(Math.random() * 50) + 5);
                    }
                    
                    new ApexCharts(ctx, {
                        chart: {
                            type: 'area',
                            height: 300,
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 1500
                            },
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true,
                                    zoom: true,
                                    pan: true
                                }
                            }
                        },
                        series: [{
                            name: 'معدل الأمطار (مم/ساعة)',
                            data: data
                        }],
                        xaxis: {
                            categories: categories,
                            title: {
                                text: 'الوقت',
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            title: {
                                text: 'مم/ساعة',
                                style: {
                                    fontSize: '12px'
                                }
                            },
                            min: 0
                        },
                        colors: ['#3b82f6'],
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.7,
                                opacityTo: 0.1,
                                stops: [0, 100]
                            }
                        },
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        markers: {
                            size: 4,
                            hover: {
                                size: 6
                            }
                        },
                        tooltip: {
                            theme: 'dark',
                            x: {
                                format: 'HH:mm'
                            }
                        },
                        grid: {
                            borderColor: '#e0e4e7',
                            strokeDashArray: 5
                        }
                    }).render();
                },
                
                createWaterLevelChart() {
                    const ctx = document.getElementById('water-level-chart');
                    if (!ctx) return;
                    
                    const data = [];
                    const categories = [];
                    const now = new Date();
                    const threshold = 80; // حد التنبيه
                    
                    for (let i = 23; i >= 0; i--) {
                        const hour = new Date(now.getTime() - i * 60 * 60 * 1000);
                        categories.push(hour.getHours() + ':00');
                        data.push(Math.floor(Math.random() * 100) + 20);
                    }
                    
                    new ApexCharts(ctx, {
                        chart: {
                            type: 'line',
                            height: 300,
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 1500
                            },
                            toolbar: {
                                show: true
                            }
                        },
                        series: [{
                            name: 'مستوى المياه (سم)',
                            data: data
                        }],
                        xaxis: {
                            categories: categories,
                            title: {
                                text: 'الوقت',
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            title: {
                                text: 'سم',
                                style: {
                                    fontSize: '12px'
                                }
                            },
                            min: 0,
                            max: 120
                        },
                        colors: ['#22c55e'],
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        markers: {
                            size: 5,
                            hover: {
                                size: 7
                            }
                        },
                        annotations: {
                            yaxis: [{
                                y: threshold,
                                borderColor: '#ef4444',
                                borderWidth: 2,
                                strokeDashArray: 5,
                                label: {
                                    text: `حد التنبيه: ${threshold} سم`,
                                    style: {
                                        color: '#fff',
                                        background: '#ef4444',
                                        fontSize: '12px'
                                    }
                                }
                            }]
                        },
                        tooltip: {
                            theme: 'dark',
                            custom: function({series, seriesIndex, dataPointIndex, w}) {
                                const value = series[seriesIndex][dataPointIndex];
                                const time = w.globals.labels[dataPointIndex];
                                const status = value > threshold ? 'تحذير!' : 'طبيعي';
                                const color = value > threshold ? '#ef4444' : '#22c55e';
                                
                                return '<div style="padding: 10px; color: ' + color + '">' +
                                       '<strong>' + time + '</strong><br/>' +
                                       'المستوى: ' + value + ' سم<br/>' +
                                       'الحالة: ' + status +
                                       '</div>';
                            }
                        },
                        grid: {
                            borderColor: '#e0e4e7',
                            strokeDashArray: 5
                        }
                    }).render();
                },
                
                createWaterSpeedChart() {
                    const ctx = document.getElementById('water-speed-chart');
                    if (!ctx) return;
                    
                    const data = [];
                    const categories = [];
                    const now = new Date();
                    
                    for (let i = 23; i >= 0; i--) {
                        const hour = new Date(now.getTime() - i * 60 * 60 * 1000);
                        categories.push(hour.getHours() + ':00');
                        data.push(Math.floor(Math.random() * 8) + 1);
                    }
                    
                    new ApexCharts(ctx, {
                        chart: {
                            type: 'line',
                            height: 300,
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 1500
                            },
                            toolbar: {
                                show: true
                            }
                        },
                        series: [{
                            name: 'سرعة المياه (م/ث)',
                            data: data
                        }],
                        xaxis: {
                            categories: categories,
                            title: {
                                text: 'الوقت',
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            title: {
                                text: 'م/ث',
                                style: {
                                    fontSize: '12px'
                                }
                            },
                            min: 0,
                            max: 10
                        },
                        colors: ['#f97316'],
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        markers: {
                            size: 5,
                            hover: {
                                size: 7
                            }
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.3,
                                opacityTo: 0.1,
                                stops: [0, 100]
                            }
                        },
                        tooltip: {
                            theme: 'dark',
                            x: {
                                format: 'HH:mm'
                            },
                            y: {
                                formatter: function(value) {
                                    return value + ' م/ث';
                                }
                            }
                        },
                        grid: {
                            borderColor: '#e0e4e7',
                            strokeDashArray: 5
                        }
                    }).render();
                },
                
                createSlopeChart() {
                    const ctx = document.getElementById('slope-chart');
                    if (!ctx) return;
                    
                    const slopeValue = Math.floor(Math.random() * 20) + 5; // قيمة عشوائية
                    
                    new ApexCharts(ctx, {
                        chart: {
                            type: 'radialBar',
                            height: 300,
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 2000
                            }
                        },
                        series: [slopeValue * 4], // تحويل إلى نسبة مئوية (25 درجة = 100%)
                        plotOptions: {
                            radialBar: {
                                startAngle: -135,
                                endAngle: 135,
                                hollow: {
                                    size: '70%',
                                    background: 'transparent',
                                },
                                track: {
                                    background: '#e0e4e7',
                                    strokeWidth: '67%',
                                    margin: 5
                                },
                                dataLabels: {
                                    name: {
                                        show: true,
                                        fontSize: '16px',
                                        fontWeight: 600,
                                        color: '#374151',
                                        offsetY: 10
                                    },
                                    value: {
                                        show: true,
                                        fontSize: '24px',
                                        fontWeight: 700,
                                        color: '#ef4444',
                                        offsetY: -10,
                                        formatter: function(val) {
                                            return Math.round(val / 4) + '°';
                                        }
                                    }
                                }
                            }
                        },
                        colors: ['#ef4444'],
                        labels: ['نسبة الانحدار'],
                        stroke: {
                            curve: 'smooth',
                            lineCap: 'round'
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shade: 'dark',
                                type: 'horizontal',
                                shadeIntensity: 0.5,
                                gradientToColors: ['#f97316'],
                                inverseColors: true,
                                opacityFrom: 1,
                                opacityTo: 1,
                                stops: [0, 100]
                            }
                        }
                    }).render();
                },
                
                // تهيئة رسوم التقارير
                initReportsCharts() {
                    this.createReportsChart();
                    this.createMonthlyRainfallChart();
                },
                
                createReportsChart() {
                    const ctx = document.getElementById('reports-chart');
                    if (!ctx) return;
                    
                    const reportTypes = {};
                    this.reports.forEach(report => {
                        reportTypes[report.type] = (reportTypes[report.type] || 0) + 1;
                    });
                    
                    new ApexCharts(ctx, {
                        chart: {
                            type: 'pie',
                            height: 300,
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 800
                            }
                        },
                        series: Object.values(reportTypes),
                        labels: Object.keys(reportTypes),
                        colors: ['#ef4444', '#f97316', '#3b82f6', '#22c55e', '#8b5cf6'],
                        legend: {
                            position: 'bottom'
                        }
                    }).render();
                },
                
                createMonthlyRainfallChart() {
                    const ctx = document.getElementById('monthly-rainfall-chart');
                    if (!ctx) return;
                    
                    const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 
                                   'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
                    const data = months.map(() => Math.floor(Math.random() * 150) + 50);
                    
                    new ApexCharts(ctx, {
                        chart: {
                            type: 'bar',
                            height: 300,
                            animations: {
                                enabled: true,
                                easing: 'easeinout',
                                speed: 1200,
                                animateGradually: {
                                    enabled: true,
                                    delay: 150
                                }
                            },
                            toolbar: {
                                show: true,
                                tools: {
                                    download: true,
                                    zoom: true
                                }
                            }
                        },
                        series: [{
                            name: 'معدل الأمطار (مم)',
                            data: data
                        }],
                        xaxis: {
                            categories: months,
                            title: {
                                text: 'الأشهر',
                                style: {
                                    fontSize: '12px'
                                }
                            }
                        },
                        yaxis: {
                            title: {
                                text: 'معدل الأمطار (مم)',
                                style: {
                                    fontSize: '12px'
                                }
                            },
                            min: 0
                        },
                        colors: ['#3b82f6'],
                        plotOptions: {
                            bar: {
                                borderRadius: 6,
                                columnWidth: '70%',
                                distributed: false,
                                dataLabels: {
                                    position: 'top'
                                }
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: function(val) {
                                return val + ' مم';
                            },
                            offsetY: -25,
                            style: {
                                fontSize: '10px',
                                colors: ['#333']
                            }
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shade: 'light',
                                type: 'vertical',
                                shadeIntensity: 0.25,
                                gradientToColors: ['#1e40af'],
                                inverseColors: true,
                                opacityFrom: 0.85,
                                opacityTo: 0.55,
                                stops: [50, 0, 100]
                            }
                        },
                        tooltip: {
                            theme: 'dark',
                            y: {
                                formatter: function(value) {
                                    return value + ' مم';
                                }
                            }
                        },
                        grid: {
                            borderColor: '#e0e4e7',
                            strokeDashArray: 5,
                            yaxis: {
                                lines: {
                                    show: true
                                }
                            }
                        }
                    }).render();
                },
                
                // تحديث البيانات تلقائياً كل فترة
                updateSensorData() {
                    this.sensors.forEach(sensor => {
                        if (sensor.status === 'متصل') {
                            // توليد قيم عشوائية محاكاة للقراءات الواردة من الحساسات
                            const variation = Math.random() * 10 - 5; // -5 to +5
                            let newValue = sensor.value + variation;
                            
                            // التأكد من أن القيمة إيجابية
                            if (newValue < 0) newValue = 0;
                            
                            // إضافة تنبيه إذا تجاوزت القيمة الحد
                            if (newValue > sensor.threshold && sensor.value <= sensor.threshold) {
                                this.addNotification(
                                    'تنبيه: تجاوز الحد الآمن',
                                    `الحساس ${sensor.name} في ${sensor.location} تجاوز الحد الآمن (${sensor.threshold} ${sensor.unit})`,
                                    'danger'
                                );
                            }
                            
                            sensor.value = parseFloat(newValue.toFixed(1));
                        }
                    });
                }
            });
        });

        // تحديث البيانات كل 30 ثانية
        setInterval(() => {
            if (Alpine.store('system')) {
                Alpine.store('system').updateSensorData();
            }
        }, 30000);
    </script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200" x-data="{ showLogin: true }" x-cloak>
    <!-- شاشة البداية -->
    <div id="splash-screen" class="fixed inset-0 bg-gradient-to-br from-primary to-secondary-dark flex items-center justify-center z-50 transition-opacity duration-500">
        <div class="text-center">
            <div class="mb-8 flex justify-center">
                <div class="splash-logo rounded-full flex items-center justify-center logo-container bounce-in">
                    <img src="https://pfst.cf2.poecdn.net/base/image/982b7fdeb5d7051d239e0de0569d47813c010a9ad843586fdb81cd7e66f0e4d3?w=568&h=383" alt="شعار النظام" class="logo-image">
                </div>
            </div>
            <h1 class="text-3xl font-bold text-white mb-4 fade-in">نظام التنبؤ الذكي للسيول</h1>
            <p class="text-white/80 mb-8 fade-in" style="animation-delay: 0.2s;"></p>
            <div class="flex justify-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white"></div>
            </div>
        </div>
    </div>

    <!-- المحتوى الرئيسي -->
    <div id="main-content" style="display: none; opacity: 0; transition: opacity 0.5s ease-in-out;">
    <!-- شاشة تسجيل الدخول -->
    <div x-show="!$store.system.isAuthenticated" class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary to-secondary-dark p-4">
        <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden bounce-in">
            <div class="p-6 sm:p-8">
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary mb-4 float logo-container">
                        <img src="https://pfst.cf2.poecdn.net/base/image/982b7fdeb5d7051d239e0de0569d47813c010a9ad843586fdb81cd7e66f0e4d3?w=568&h=383" alt="شعار النظام" class="logo-image">
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">نظام التنبؤ الذكي للسيول</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">الرجاء تسجيل الدخول للمتابعة</p>
                </div>
                
                <form id="loginForm" class="space-y-6" x-data="{ showError: false }" @submit.prevent="
                    const result = $store.system.login(document.getElementById('username').value, document.getElementById('password').value);
                    if (!result) {
                        showError = true;
                        setTimeout(() => showError = false, 5000);
                    }
                ">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">اسم المستخدم</label>
                        <input id="username" type="text" value="admin" class="w-full px-4 py-2 border rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary text-base" required>
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">كلمة المرور</label>
                        <input id="password" type="password" value="admin123" class="w-full px-4 py-2 border rounded-md text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary text-base" required>
                    </div>
                    
                    <div>
                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded-md transition duration-300 flex items-center justify-center btn-pulse">
                            <span>تسجيل الدخول</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">للمساعدة، يرجى التواصل مع مسؤول النظام</p>
                    </div>
                    
                    <!-- نافذة رسالة الخطأ -->
                    <div x-show="showError" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
                        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-sm w-full mx-4 bounce-in">
                            <div class="text-center">
                                <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">خطأ في تسجيل الدخول</h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-4">اسم المستخدم أو كلمة المرور غير صحيحة</p>
                                <button @click="showError = false" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition duration-200">حسناً</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- واجهة لوحة التحكم الرئيسية -->
    <div x-show="$store.system.isAuthenticated" class="min-h-screen flex flex-col bg-gray-100 dark:bg-gray-900">
        <!-- الشريط العلوي -->
        <header class="bg-white dark:bg-gray-800 shadow-md z-10">
            <div class="flex items-center justify-between px-4 py-3">
                <div class="flex items-center">
                    <button @click="$store.system.sidebarOpen = !$store.system.sidebarOpen" class="text-gray-600 dark:text-gray-300 hover:text-primary focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="flex items-center mr-4">
                        <div class="w-8 h-8 rounded-full mr-3 logo-container">
                            <img src="https://pfst.cf2.poecdn.net/base/image/982b7fdeb5d7051d239e0de0569d47813c010a9ad843586fdb81cd7e66f0e4d3?w=568&h=383" alt="شعار النظام" class="logo-image">
                        </div>
                        <h1 class="text-xl font-bold text-primary-dark dark:text-primary">نظام التنبؤ الذكي للسيول</h1>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 space-x-reverse">
                    <!-- زر الإشعارات -->
                    <div class="relative" x-data="{ showNotifications: false }">
                        <button @click="showNotifications = !showNotifications" class="text-gray-600 dark:text-gray-300 hover:text-primary focus:outline-none relative">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span x-show="$store.system.systemNotifications.filter(n => !n.read).length > 0" class="absolute -top-1 -right-1 bg-danger text-white rounded-full w-5 h-5 flex items-center justify-center text-xs pulse">
                                <span x-text="$store.system.systemNotifications.filter(n => !n.read).length"></span>
                            </span>
                        </button>
                        
                        <!-- قائمة الإشعارات -->
                        <div x-show="showNotifications" @click.away="showNotifications = false" class="absolute left-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 z-20 fade-in" style="max-height: 80vh; overflow-y: auto;">
                            <h3 class="px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 border-b dark:border-gray-700">الإشعارات</h3>
                            
                            <div x-show="$store.system.systemNotifications.length === 0" class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">لا توجد إشعارات</div>
                            
                            <template x-for="notification in $store.system.systemNotifications" :key="notification.id">
                                <div :class="notification.read ? 'bg-gray-50 dark:bg-gray-800' : 'bg-primary-50 dark:bg-gray-700'" class="px-4 py-2 border-b dark:border-gray-700 last:border-b-0">
                                    <div class="flex items-start">
                                        <div :class="{
                                            'text-danger': notification.type === 'danger',
                                            'text-warning': notification.type === 'warning',
                                            'text-primary': notification.type === 'info',
                                            'text-success': notification.type === 'success'
                                        }" class="flex-shrink-0 mt-0.5">
                                            <template x-if="notification.type === 'danger'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            </template>
                                            <template x-if="notification.type === 'warning'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </template>
                                            <template x-if="notification.type === 'info'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </template>
                                            <template x-if="notification.type === 'success'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </template>
                                        </div>
                                        <div class="mr-3 flex-1">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="notification.title"></div>
                                            <div class="text-xs text-gray-600 dark:text-gray-400 mt-0.5" x-text="notification.message"></div>
                                            <div class="text-xs text-gray-500 dark:text-gray-500 mt-1" x-text="notification.date"></div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            
                            <div class="px-4 py-2 text-center">
                                <button class="text-xs text-primary hover:text-primary-dark dark:hover:text-light-blue">عرض كل الإشعارات</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- معلومات المستخدم -->
                    <div class="relative" x-data="{ showUserMenu: false }">
                        <button @click="showUserMenu = !showUserMenu" class="flex items-center text-gray-700 dark:text-gray-300 hover:text-primary focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-primary-dark text-white flex items-center justify-center text-sm font-bold" x-text="$store.system.user ? $store.system.user.name.charAt(0) : 'م'">
                            </div>
                            <span class="mr-2 hidden md:block" x-text="$store.system.user ? $store.system.user.name : 'مستخدم'"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        
                        <!-- قائمة المستخدم -->
                        <div x-show="showUserMenu" @click.away="showUserMenu = false" class="absolute left-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 z-20 fade-in">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">الملف الشخصي</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">الإعدادات</a>
                            <div class="border-t border-gray-200 dark:border-gray-700"></div>
                            <a href="#" @click.prevent="$store.system.logout()" class="block px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700">تسجيل الخروج</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex flex-1 overflow-hidden">
            <!-- الشريط الجانبي -->
            <aside :class="$store.system.sidebarOpen ? 'translate-x-0' : 'translate-x-full'" 
                   class="fixed top-0 left-0 h-full w-64 bg-white dark:bg-gray-800 shadow-lg z-20 transform transition-transform duration-300 md:relative md:translate-x-0 mt-16 md:mt-0">
                <div class="py-4">
                    <div class="px-4 py-2">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full logo-container">
                                <img src="https://pfst.cf2.poecdn.net/base/image/982b7fdeb5d7051d239e0de0569d47813c010a9ad843586fdb81cd7e66f0e4d3?w=568&h=383" alt="شعار النظام" class="logo-image">
                            </div>
                            <div class="mr-3">
                                <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="$store.system.user ? $store.system.user.name : 'مستخدم'"></div>
                                <div class="text-xs text-gray-500 dark:text-gray-400" x-text="$store.system.user ? $store.system.user.role : ''"></div>
                            </div>
                        </div>
                    </div>
                    
                    <nav class="mt-5 px-2">
                        <button @click="$store.system.navigate('dashboard')" 
                                :class="$store.system.currentPage === 'dashboard' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                            </svg>
                            لوحة التحكم
                        </button>
                        
                        <button @click="$store.system.navigate('risk-areas')" 
                                :class="$store.system.currentPage === 'risk-areas' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            المناطق المعرضة للخطر
                        </button>
                        
                        <button @click="$store.system.navigate('sensors')" 
                                :class="$store.system.currentPage === 'sensors' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            مراقبة الحساسات
                        </button>
                        
                        <button @click="$store.system.navigate('reports')" 
                                :class="$store.system.currentPage === 'reports' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            التقارير
                        </button>
                        
                        <button @click="$store.system.navigate('reports-management')" 
                                :class="$store.system.currentPage === 'reports-management' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.168 18.477 18.582 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            إدارة البلاغات
                        </button>
                        
                        <button @click="$store.system.navigate('users')" 
                                :class="$store.system.currentPage === 'users' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            إدارة المستخدمين
                        </button>
                        
                        <button @click="$store.system.navigate('notifications')" 
                                :class="$store.system.currentPage === 'notifications' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            الإشعارات
                            <span x-show="$store.system.systemNotifications.filter(n => !n.read).length > 0" class="mr-2 bg-danger text-white rounded-full w-5 h-5 flex items-center justify-center text-xs pulse">
                                <span x-text="$store.system.systemNotifications.filter(n => !n.read).length"></span>
                            </span>
                        </button>
                        
                        <button @click="$store.system.navigate('settings')" 
                                :class="$store.system.currentPage === 'settings' ? 'bg-primary-50 dark:bg-gray-700 text-primary dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'" 
                                class="flex items-center px-4 py-2 text-sm font-medium rounded-md w-full mb-1 transition duration-150">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            الإعدادات
                        </button>
                    </nav>
                </div>
            </aside>

            <!-- المحتوى الرئيسي -->
            <main class="flex-1 overflow-y-auto p-4 bg-gray-100 dark:bg-gray-900">
                <!-- لوحة التحكم -->
                <div x-show="$store.system.currentPage === 'dashboard'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">لوحة التحكم</h2>
                        <p class="text-gray-600 dark:text-gray-400">نظرة عامة على حالة النظام وأهم المؤشرات</p>
                    </div>
                    
                    <!-- البطاقات الإحصائية -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-primary slide-in card-hover">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-primary-50 dark:bg-gray-700 text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">إجمالي البلاغات</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.getStats().totalReports"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-warning slide-in card-hover" style="animation-delay: 0.1s;">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-warning-50 dark:bg-gray-700 text-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">البلاغات قيد المراجعة</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.getStats().pendingReports"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-danger slide-in card-hover" style="animation-delay: 0.2s;">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-danger-50 dark:bg-gray-700 text-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">المناطق عالية الخطورة</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.getStats().criticalAreas"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-success slide-in card-hover" style="animation-delay: 0.3s;">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-success-50 dark:bg-gray-700 text-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">الحساسات النشطة</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                        <span x-text="$store.system.getStats().activeSensors"></span>/<span x-text="$store.system.getStats().totalSensors"></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- الخريطة والإحصائيات -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 lg:col-span-2 slide-up">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">خريطة صنعاء - المناطق المعرضة للسيول</h3>
                            <div id="map" class="h-80"></div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up" style="animation-delay: 0.2s;">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">توزيع الحالات</h3>
                            <div id="status-chart" class="chart-container h-80"></div>
                        </div>
                    </div>
                    
                    <!-- آخر البلاغات والنشاطات -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">آخر البلاغات</h3>
                                <a href="#" @click.prevent="$store.system.navigate('reports')" class="text-sm text-primary hover:text-primary-dark">عرض الكل</a>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">النوع</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الموقع</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الحالة</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">التاريخ</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <template x-for="report in $store.system.reports.slice(0, 4)" :key="report.id">
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.type"></td>
                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.location"></td>
                                                <td class="px-4 py-3 text-sm">
                                                    <span :class="{
                                                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': report.status === 'قيد المراجعة',
                                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': report.status === 'تمت المعالجة',
                                                        'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': report.status === 'قيد المعالجة'
                                                    }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="report.status"></span>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.date"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up" style="animation-delay: 0.1s;">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">آخر النشاطات</h3>
                                <a href="#" @click.prevent="$store.system.navigate('activities')" class="text-sm text-primary hover:text-primary-dark">عرض الكل</a>
                            </div>
                            
                            <div class="space-y-4">
                                <template x-for="activity in $store.system.activities.slice(0, 5)" :key="activity.id">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 rounded-full bg-primary-50 dark:bg-gray-700 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="mr-3 flex-1">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                <span x-text="activity.user"></span>
                                                <span class="text-gray-600 dark:text-gray-400 font-normal" x-text="' ' + activity.action + ' ' + activity.target"></span>
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-500" x-text="activity.timestamp"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- صفحة إدارة البلاغات -->
                <div x-show="$store.system.currentPage === 'reports-management'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">إدارة البلاغات</h2>
                        <p class="text-gray-600 dark:text-gray-400">استعراض وإدارة البلاغات الواردة من المواطنين</p>
                    </div>
                    
                    <!-- بطاقات إحصائية -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-blue-500 slide-in">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-50 dark:bg-gray-700 text-blue-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.168 18.477 18.582 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">إجمالي البلاغات</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.reports.length"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-yellow-500 slide-in" style="animation-delay: 0.1s;">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-yellow-50 dark:bg-gray-700 text-yellow-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">قيد المراجعة</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.reports.filter(r => r.status === 'قيد المراجعة').length"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-blue-500 slide-in" style="animation-delay: 0.2s;">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-50 dark:bg-gray-700 text-blue-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">بلاغات السيول</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.reports.filter(r => r.type === 'بلاغ عن سيل').length"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 border-r-4 border-red-500 slide-in" style="animation-delay: 0.3s;">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-red-50 dark:bg-gray-700 text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">أولوية عالية</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white" x-text="$store.system.reports.filter(r => r.priority === 'عالية').length"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- أدوات التحكم -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6 slide-in">
                        <div class="flex flex-wrap items-center justify-between mb-4">
                            <div class="flex space-x-4 space-x-reverse">
                                <div class="relative">
                                    <input type="text" placeholder="بحث في البلاغات..." class="w-64 border border-gray-300 dark:border-gray-600 rounded-md pr-8 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <div class="absolute top-2.5 right-2.5 text-gray-500 dark:text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                </div>
                                
                                <select class="border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option value="">كل الأنواع</option>
                                    <option value="بلاغ عن سيل">بلاغ عن سيل</option>
                                    <option value="بلاغ عن حالة غرق">بلاغ عن حالة غرق</option>
                                    <option value="تجمع مياه">تجمع  مياه</option>
                                </select>
                                
                                <select class="border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option value="">كل الحالات</option>
                                    <option value="قيد المراجعة">قيد المراجعة</option>
                                    <option value="قيد المعالجة">قيد المعالجة</option>
                                    <option value="تمت المعالجة">تمت المعالجة</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- جدول البلاغات -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">قائمة البلاغات</h3>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">رقم البلاغ</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">النوع</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الموقع</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">المبلغ</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">التاريخ</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الأولوية</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الحالة</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="report in $store.system.reports" :key="report.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-200" x-text="'#' + report.id.toString().padStart(4, '0')"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <div class="flex items-center">
                                                    <div :class="report.type === 'بلاغ عن سيل' ? 'text-red-500' : report.type === 'بلاغ عن حالة غرق' ? 'text-orange-500' : 'text-blue-500'" class="mr-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                        </svg>
                                                    </div>
                                                    <span class="text-gray-900 dark:text-gray-200" x-text="report.type"></span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.location"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.reporter"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.date"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="{
                                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': report.priority === 'عالية',
                                                    'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200': report.priority === 'متوسطة',
                                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': report.priority === 'منخفضة'
                                                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="report.priority"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="{
                                                    'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': report.status === 'قيد المراجعة',
                                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': report.status === 'تمت المعالجة',
                                                    'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': report.status === 'قيد المعالجة'
                                                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="report.status"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                                <div class="flex space-x-2 space-x-reverse">
                                                    <!-- زر عرض التفاصيل -->
                                                    <button class="text-blue-600 hover:text-blue-800 transition-colors" title="عرض التفاصيل">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </button>
                                                    
                                                    <!-- زر تحديث الحالة -->
                                                    <div class="relative" x-data="{ showStatusMenu: false }">
                                                        <button @click="showStatusMenu = !showStatusMenu" class="text-green-600 hover:text-green-800 transition-colors" title="تحديث الحالة">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                            </svg>
                                                        </button>
                                                        <div x-show="showStatusMenu" @click.away="showStatusMenu = false" class="absolute left-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 z-10">
                                                            <button @click="$store.system.updateReportStatus(report.id, 'قيد المراجعة'); showStatusMenu = false" class="block w-full text-right px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">قيد المراجعة</button>
                                                            <button @click="$store.system.updateReportStatus(report.id, 'قيد المعالجة'); showStatusMenu = false" class="block w-full text-right px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">قيد المعالجة</button>
                                                            <button @click="$store.system.updateReportStatus(report.id, 'تمت المعالجة'); showStatusMenu = false" class="block w-full text-right px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">تمت المعالجة</button>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- زر إضافة إلى المناطق الخطرة (يظهر فقط لبلاغات السيول) -->
                                                    <template x-if="report.type === 'بلاغ عن سيل'">
                                                        <button @click="$store.system.addToRiskAreas(report.id)" class="text-red-600 hover:text-red-800 transition-colors" title="إضافة إلى المناطق الخطرة">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </button>
                                                    </template>
                                                    
                                                    <!-- زر الموقع على الخريطة -->
                                                    <button class="text-purple-600 hover:text-purple-800 transition-colors" title="عرض على الخريطة">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-gray-700 dark:text-gray-400">
                                عرض 1-<span x-text="$store.system.reports.length"></span> من <span x-text="$store.system.reports.length"></span> سجلات
                            </div>
                            <div class="flex space-x-2 space-x-reverse">
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">السابق</button>
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-white bg-primary">1</button>
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">التالي</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- المناطق المعرضة للخطر -->
                <div x-show="$store.system.currentPage === 'risk-areas'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">المناطق المعرضة للخطر</h2>
                        <p class="text-gray-600 dark:text-gray-400">استعراض وإدارة المناطق المعرضة لخطر السيول في صنعاء</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="md:col-span-2">
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">خريطة تفاعلية - المناطق الخطرة في صنعاء</h3>
                                <div id="risk-map" class="h-[500px]"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6 slide-in" style="animation-delay: 0.1s;">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">تصنيف المناطق</h3>
                                <ul class="space-y-4">
                                    <li class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <span class="w-4 h-4 inline-block bg-red-500 rounded-full mr-2 pulse"></span>
                                        <span>خطر عالي:</span>
                                        <span class="mr-1 font-semibold text-gray-900 dark:text-white" x-text="$store.system.riskAreas.filter(a => a.level === 'عالي').length"></span>
                                        <span>مناطق</span>
                                    </li>
                                    <li class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <span class="w-4 h-4 inline-block bg-orange-500 rounded-full mr-2"></span>
                                        <span>خطر متوسط:</span>
                                        <span class="mr-1 font-semibold text-gray-900 dark:text-white" x-text="$store.system.riskAreas.filter(a => a.level === 'متوسط').length"></span>
                                        <span>مناطق</span>
                                    </li>
                                    <li class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <span class="w-4 h-4 inline-block bg-green-500 rounded-full mr-2"></span>
                                        <span>خطر منخفض:</span>
                                        <span class="mr-1 font-semibold text-gray-900 dark:text-white" x-text="$store.system.riskAreas.filter(a => a.level === 'منخفض').length"></span>
                                        <span>مناطق</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.2s;">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">المناطق المراقبة</h3>
                                <ul class="space-y-2">
                                    <template x-for="area in $store.system.riskAreas" :key="area.id">
                                        <li :class="{
                                            'border-red-500': area.level === 'عالي',
                                            'border-orange-500': area.level === 'متوسط',
                                            'border-green-500': area.level === 'منخفض'
                                        }" class="border-r-4 bg-gray-50 dark:bg-gray-700 p-3 rounded-md hover:shadow-md transition-shadow card-hover">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <h4 class="font-semibold text-gray-900 dark:text-white" x-text="area.name"></h4>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400" x-text="area.district"></p>
                                                </div>
                                                <div>
                                                    <span :class="{
                                                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': area.level === 'عالي',
                                                        'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200': area.level === 'متوسط',
                                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': area.level === 'منخفض'
                                                    }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="'خطر ' + area.level"></span>
                                                </div>
                                            </div>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">قائمة المناطق المعرضة للخطر</h3>
                            <button class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm flex items-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                إضافة منطقة
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">المنطقة</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">المديرية</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">مستوى الخطر</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الحالة</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="area in $store.system.riskAreas" :key="area.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-200" x-text="area.name"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="area.district"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="{
                                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': area.level === 'عالي',
                                                    'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200': area.level === 'متوسط',
                                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': area.level === 'منخفض'
                                                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="area.level"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="area.status === 'نشط' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="area.status"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                                <div class="flex space-x-2 space-x-reverse">
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </button>
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                    <button class="text-danger hover:text-red-700 transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- مراقبة الحساسات -->
                <div x-show="$store.system.currentPage === 'sensors'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">مراقبة الحساسات</h2>
                        <p class="text-gray-600 dark:text-gray-400">متابعة وتحليل بيانات الحساسات في الوقت الفعلي</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">معدل الأمطار (مم/ساعة)</h3>
                            <div id="rainfall-chart" class="chart-container"></div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.1s;">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">مستوى المياه (سم)</h3>
                            <div id="water-level-chart" class="chart-container"></div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.2s;">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">سرعة المياه (م/ث)</h3>
                            <div id="water-speed-chart" class="chart-container"></div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.3s;">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">نسبة الانحدار (درجة)</h3>
                            <div id="slope-chart" class="chart-container"></div>
                        </div>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">الحساسات المثبتة</h3>
                            <button class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm flex items-center transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                إضافة حساس
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">رقم الحساس</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الموقع</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">النوع</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">القراءة الحالية</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الحالة</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="sensor in $store.system.sensors" :key="sensor.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-200" x-text="sensor.name"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="sensor.location"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="sensor.type"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200">
                                                <template x-if="sensor.value !== null">
                                                    <div :class="sensor.value > sensor.threshold * 0.8 ? 'text-danger pulse' : ''" class="font-medium">
                                                        <span x-text="sensor.value"></span>
                                                        <span x-text="sensor.unit"></span>
                                                    </div>
                                                </template>
                                                <template x-if="sensor.value === null">
                                                    <span class="text-gray-500 dark:text-gray-400">--</span>
                                                </template>
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="sensor.status === 'متصل' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="sensor.status"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                                <div class="flex space-x-2 space-x-reverse">
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                        </svg>
                                                    </button>
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                    </button>
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- صفحة التقارير -->
                <div x-show="$store.system.currentPage === 'reports'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">التقارير والإحصائيات</h2>
                        <p class="text-gray-600 dark:text-gray-400">استعراض وتحليل البيانات التاريخية للسيول</p>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6 slide-in">
                        <div class="flex flex-wrap items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">تصفية التقارير</h3>
                            <div class="flex space-x-4 space-x-reverse mt-4 md:mt-0">
                                <button class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm flex items-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    تحميل PDF
                                </button>
                                <button class="bg-success hover:bg-green-700 text-white py-2 px-4 rounded-md text-sm flex items-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    تحميل Excel
                                </button>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الفترة الزمنية</label>
                                <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option>اليوم</option>
                                    <option>آخر 7 أيام</option>
                                    <option selected>آخر 30 يوم</option>
                                    <option>آخر 3 أشهر</option>
                                    <option>السنة الحالية</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المنطقة</label>
                                <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option>كل المناطق</option>
                                    <option>وادي السيلة</option>
                                    <option>وادي الخرابة</option>
                                    <option>شعوب الشمالي</option>
                                    <option>وادي ظهر</option>
                                    <option>منطقة الحصبة</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نوع البيانات</label>
                                <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option>كل البيانات</option>
                                    <option>معدل الأمطار</option>
                                    <option>مستوى المياه</option>
                                    <option>البلاغات</option>
                                    <option>الإنذارات</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">توزيع البلاغات حسب النوع</h3>
                            <div id="reports-chart" class="chart-container"></div>
                        </div>
                        
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.1s;">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">معدل الأمطار الشهري</h3>
                            <div id="monthly-rainfall-chart" class="chart-container"></div>
                        </div>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">سجل البلاغات</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">رقم البلاغ</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">النوع</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الموقع</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">المبلغ</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">التاريخ</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الأولوية</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الحالة</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="report in $store.system.reports" :key="report.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-200" x-text="'#' + report.id"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.type"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.location"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.reporter"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="report.date"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="{
                                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': report.priority === 'عالية',
                                                    'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200': report.priority === 'متوسطة',
                                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': report.priority === 'منخفضة'
                                                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="report.priority"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="{
                                                    'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': report.status === 'قيد المراجعة',
                                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': report.status === 'تمت المعالجة',
                                                    'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200': report.status === 'قيد المعالجة'
                                                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="report.status"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-gray-700 dark:text-gray-400">عرض 1-5 من 5 سجلات</div>
                            <div class="flex space-x-2 space-x-reverse">
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">السابق</button>
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-white bg-primary">1</button>
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">التالي</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- إدارة المستخدمين -->
                <div x-show="$store.system.currentPage === 'users'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">إدارة المستخدمين</h2>
                        <p class="text-gray-600 dark:text-gray-400">إضافة وتعديل وإدارة مستخدمي النظام</p>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6 slide-in">
                        <div class="flex flex-wrap items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">قائمة المستخدمين</h3>
                            <div class="flex space-x-4 space-x-reverse mt-4 md:mt-0">
                                <div class="relative">
                                    <input type="text" placeholder="بحث..." class="w-64 border border-gray-300 dark:border-gray-600 rounded-md pr-8 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <div class="absolute top-2.5 right-2.5 text-gray-500 dark:text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                </div>
                                <button class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm flex items-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    إضافة مستخدم
                                </button>
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الاسم</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">البريد الإلكتروني</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الدور</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الحالة</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="user in $store.system.users" :key="user.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-4 py-3 text-sm">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 rounded-full bg-primary-dark text-white flex items-center justify-center text-sm font-bold" x-text="user.name.charAt(0)"></div>
                                                    <div class="mr-3">
                                                        <p class="font-medium text-gray-900 dark:text-gray-200" x-text="user.name"></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="user.email"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="user.role"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <span :class="user.status === 'نشط' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" x-text="user.status"></span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                                <div class="flex space-x-2 space-x-reverse">
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                    <button class="text-primary hover:text-primary-dark transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                                        </svg>
                                                    </button>
                                                    <button class="text-danger hover:text-red-700 transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-gray-700 dark:text-gray-400">عرض 1-5 من 5 سجلات</div>
                            <div class="flex space-x-2 space-x-reverse">
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">السابق</button>
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-white bg-primary">1</button>
                                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded-md text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">التالي</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- الإشعارات -->
                <div x-show="$store.system.currentPage === 'notifications'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">إدارة الإشعارات</h2>
                        <p class="text-gray-600 dark:text-gray-400">استعراض وإرسال الإشعارات للمستخدمين</p>
                    </div>
                    
                    <!-- إشعارات الذكاء الصناعي للتنبؤ بالسيول -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6 slide-in">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">تنبؤات الذكاء الصناعي</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">التنبؤات الذكية لمخاطر السيول في المناطق المختلفة</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            <template x-for="aiNotification in $store.system.aiNotifications" :key="aiNotification.id">
                                <div :class="{
                                    'border-red-500 bg-red-50 dark:bg-red-900/20': aiNotification.riskLevel === 'خطر',
                                    'border-orange-500 bg-orange-50 dark:bg-orange-900/20': aiNotification.riskLevel === 'تحذير',
                                    'border-green-500 bg-green-50 dark:bg-green-900/20': aiNotification.riskLevel === 'طبيعي'
                                }" class="p-4 rounded-lg border-r-4 hover:shadow-md transition-shadow">
                                    <div class="flex items-start">
                                        <div :class="{
                                            'text-red-600': aiNotification.riskLevel === 'خطر',
                                            'text-orange-600': aiNotification.riskLevel === 'تحذير',
                                            'text-green-600': aiNotification.riskLevel === 'طبيعي'
                                        }" class="flex-shrink-0 mt-0.5">
                                            <template x-if="aiNotification.riskLevel === 'خطر'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            </template>
                                            <template x-if="aiNotification.riskLevel === 'تحذير'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </template>
                                            <template x-if="aiNotification.riskLevel === 'طبيعي'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </template>
                                        </div>
                                        <div class="mr-3 flex-1">
                                            <div class="flex justify-between items-start mb-2">
                                                <div>
                                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white" x-text="aiNotification.region"></h4>
                                                    <div class="flex items-center space-x-2 space-x-reverse">
                                                        <span :class="{
                                                            'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': aiNotification.riskLevel === 'خطر',
                                                            'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200': aiNotification.riskLevel === 'تحذير',
                                                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': aiNotification.riskLevel === 'طبيعي'
                                                        }" class="px-2 py-1 rounded text-xs font-bold" x-text="aiNotification.riskLevel"></span>
                                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400" x-text="aiNotification.riskType"></span>
                                                    </div>
                                                </div>
                                                <div class="text-left">
                                                    <div class="text-xs text-gray-500 dark:text-gray-500" x-text="aiNotification.datetime"></div>
                                                    <div class="text-xs mt-1">
                                                        <span class="text-gray-600 dark:text-gray-400">دقة التنبؤ: </span>
                                                        <span :class="{
                                                            'text-green-600': aiNotification.confidence >= 90,
                                                            'text-yellow-600': aiNotification.confidence >= 70 && aiNotification.confidence < 90,
                                                            'text-red-600': aiNotification.confidence < 70
                                                        }" class="font-bold" x-text="aiNotification.confidence + '%'"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="text-sm text-gray-700 dark:text-gray-300 mb-3" x-text="aiNotification.description"></div>
                                            
                                            <div class="mt-3 flex items-center justify-between">
                                                <div class="flex space-x-2 space-x-reverse">
                                                    <button :class="aiNotification.read ? 'text-gray-500' : 'text-primary hover:text-primary-dark'" class="text-xs font-medium">
                                                        <span x-text="aiNotification.read ? 'تمت القراءة' : 'تأكيد القراءة'"></span>
                                                    </button>
                                                    <button class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                                        عرض على الخريطة
                                                    </button>
                                                    <button class="text-xs text-green-600 hover:text-green-800 font-medium">
                                                        إرسال تنبيه عام
                                                    </button>
                                                </div>
                                                <div :class="{
                                                    'text-red-600': aiNotification.priority === 'urgent',
                                                    'text-orange-600': aiNotification.priority === 'medium',
                                                    'text-green-600': aiNotification.priority === 'low'
                                                }" class="text-xs font-medium">
                                                    <span x-text="aiNotification.priority === 'urgent' ? 'عاجل' : aiNotification.priority === 'medium' ? 'متوسط' : 'منخفض'"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">الإشعارات العامة</h3>
                                
                                <div class="space-y-4">
                                    <template x-for="notification in $store.system.systemNotifications" :key="notification.id">
                                        <div :class="notification.read ? 'bg-gray-50 dark:bg-gray-800' : 'bg-primary-50 dark:bg-gray-700'" class="p-4 rounded-lg border dark:border-gray-700 hover:shadow-md transition-shadow">
                                            <div class="flex items-start">
                                                <div :class="{
                                                    'text-danger': notification.type === 'danger',
                                                    'text-warning': notification.type === 'warning',
                                                    'text-primary': notification.type === 'info',
                                                    'text-success': notification.type === 'success'
                                                }" class="flex-shrink-0 mt-0.5">
                                                    <template x-if="notification.type === 'danger'">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                        </svg>
                                                    </template>
                                                    <template x-if="notification.type === 'warning'">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </template>
                                                    <template x-if="notification.type === 'info'">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </template>
                                                    <template x-if="notification.type === 'success'">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </template>
                                                </div>
                                                <div class="mr-3 flex-1">
                                                    <div class="flex justify-between items-start">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-white" x-text="notification.title"></div>
                                                        <div class="text-xs text-gray-500 dark:text-gray-500" x-text="notification.date"></div>
                                                    </div>
                                                    <div class="text-sm text-gray-600 dark:text-gray-400 mt-1" x-text="notification.message"></div>
                                                    <div class="mt-2 flex space-x-2 space-x-reverse">
                                                        <button class="text-xs text-primary hover:text-primary-dark">
                                                            تأكيد القراءة
                                                        </button>
                                                        <button class="text-xs text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                                                            أرشفة
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.1s;">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">إرسال إشعار يدوي</h3>
                                
                                <form class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نوع الإشعار</label>
                                        <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                            <option value="info">معلومات</option>
                                            <option value="warning">تحذير</option>
                                            <option value="danger">خطر</option>
                                            <option value="success">نجاح</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان الإشعار</label>
                                        <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base" placeholder="أدخل عنوان الإشعار">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المنطقة المستهدفة</label>
                                        <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                            <option value="all">كل المناطق</option>
                                            <option value="area1">وادي السيلة</option>
                                            <option value="area2">وادي الخرابة</option>
                                            <option value="area3">شعوب الشمالي</option>
                                            <option value="area4">وادي ظهر</option>
                                            <option value="area5">منطقة الحصبة</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نص الإشعار</label>
                                        <textarea class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base" rows="4" placeholder="أدخل نص الإشعار هنا..."></textarea>
                                    </div>
                                    
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" class="h-4 w-4 text-primary border-gray-300 rounded">
                                            <span class="mr-2 text-sm text-gray-700 dark:text-gray-300">إرسال إشعار عاجل</span>
                                        </label>
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <button type="button" class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm transition-colors">
                                            إرسال الإشعار
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-in" style="animation-delay: 0.2s;">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">إحصائيات الإشعارات</h3>
                                
                                <ul class="space-y-3">
                                    <li class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">إجمالي الإشعارات العامة</span>
                                        <span class="font-semibold text-gray-900 dark:text-white" x-text="$store.system.systemNotifications.length"></span>
                                    </li>
                                    <li class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">تنبؤات الذكاء الصناعي</span>
                                        <span class="font-semibold text-blue-600" x-text="$store.system.aiNotifications.length"></span>
                                    </li>
                                    <li class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">إشعارات غير مقروءة</span>
                                        <span class="font-semibold text-danger pulse" x-text="$store.system.systemNotifications.filter(n => !n.read).length + $store.system.aiNotifications.filter(n => !n.read).length"></span>
                                    </li>
                                    <li class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">تنبيهات خطر</span>
                                        <span class="font-semibold text-danger" x-text="$store.system.systemNotifications.filter(n => n.type === 'danger').length + $store.system.aiNotifications.filter(n => n.riskLevel === 'خطر').length"></span>
                                    </li>
                                    <li class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">تحذيرات</span>
                                        <span class="font-semibold text-warning" x-text="$store.system.systemNotifications.filter(n => n.type === 'warning').length + $store.system.aiNotifications.filter(n => n.riskLevel === 'تحذير').length"></span>
                                    </li>
                                    <li class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">حالات طبيعية</span>
                                        <span class="font-semibold text-success" x-text="$store.system.aiNotifications.filter(n => n.riskLevel === 'طبيعي').length"></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- سجل النشاطات -->
                <div x-show="$store.system.currentPage === 'activities'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">سجل النشاطات</h2>
                        <p class="text-gray-600 dark:text-gray-400">متابعة جميع النشاطات والإجراءات في النظام</p>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 mb-6 slide-in">
                        <div class="flex flex-wrap items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">تصفية النشاطات</h3>
                            <div class="flex space-x-4 space-x-reverse mt-4 md:mt-0">
                                <button class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm flex items-center transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    تصدير السجل
                                </button>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الفترة الزمنية</label>
                                <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option>اليوم</option>
                                    <option selected>آخر 7 أيام</option>
                                    <option>آخر 30 يوم</option>
                                    <option>آخر 3 أشهر</option>
                                    <option>السنة الحالية</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المستخدم</label>
                                <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option>كل المستخدمين</option>
                                    <option>محمد علي</option>
                                    <option>أحمد خالد</option>
                                    <option>سارة حسن</option>
                                    <option>النظام</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نوع الإجراء</label>
                                <select class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                    <option>كل الإجراءات</option>
                                    <option>تسجيل دخول</option>
                                    <option>إضافة مستخدم</option>
                                    <option>تحديث بيانات</option>
                                    <option>إرسال تنبيه</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 slide-up">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">سجل النشاطات</h3>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الوقت</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">المستخدم</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الإجراء</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">الهدف</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">التفاصيل</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="activity in $store.system.activities" :key="activity.id">
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="activity.timestamp"></td>
                                            <td class="px-4 py-3 text-sm">
                                                <div class="flex items-center">
                                                    <div class="w-6 h-6 rounded-full bg-primary-dark text-white flex items-center justify-center text-xs font-bold" x-text="activity.user.charAt(0)"></div>
                                                    <div class="mr-2 font-medium text-gray-900 dark:text-gray-200" x-text="activity.user"></div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="activity.action"></td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-200" x-text="activity.target"></td>
                                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                                <button class="text-primary hover:text-primary-dark transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- صفحة الإعدادات -->
                <div x-show="$store.system.currentPage === 'settings'" class="fade-in">
                    <div class="mb-6">
                        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white">إعدادات النظام</h2>
                        <p class="text-gray-600 dark:text-gray-400">تخصيص وإدارة إعدادات النظام العامة</p>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                        <!-- الإعدادات العامة -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 slide-in">
                            <div class="flex items-center mb-4">
                                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">الإعدادات العامة</h3>
                            </div>
                            
                            <form class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">اسم النظام</label>
                                    <input type="text" x-model="$store.system.settings.general.systemName" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">اللغة</label>
                                    <select x-model="$store.system.settings.general.language" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                        <option value="ar">العربية</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المنطقة الزمنية</label>
                                    <select x-model="$store.system.settings.general.timezone" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                        <option value="Asia/Riyadh">آسيا/الرياض</option>
                                        <option value="Asia/Dubai">آسيا/دبي</option>
                                        <option value="Africa/Cairo">أفريقيا/القاهرة</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">تنسيق التاريخ</label>
                                    <select x-model="$store.system.settings.general.dateFormat" class="w-full border border-gray-300 dark:border-gray-600 rounded-md px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-base">
                                        <option value="dd/mm/yyyy">يوم/شهر/سنة</option>
                                        <option value="mm/dd/yyyy">شهر/يوم/سنة</option>
                                        <option value="yyyy-mm-dd">سنة-شهر-يوم</option>
                                    </select>
                                </div>
                                
                                <div class="pt-4">
                                    <button type="button" class="bg-primary hover:bg-primary-dark text-white py-2 px-4 rounded-md text-sm transition-colors">
                                        حفظ الإعدادات العامة
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- إعدادات الإشعارات -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 slide-in" style="animation-delay: 0.1s;">
                            <div class="flex items-center mb-4">
                                <div class="w-8 h-8 rounded-full bg-warning flex items-center justify-center mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">إعدادات الإشعارات</h3>
                            </div>
                            
                            <form class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">إشعارات البريد الإلكتروني</label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="$store.system.settings.notifications.emailEnabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">إشعارات الرسائل النصية</label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="$store.system.settings.notifications.smsEnabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">الإشعارات المنبثقة</label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="$store.system.settings.notifications.pushEnabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">الأصوات</label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="$store.system.settings.notifications.soundEnabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">الطوارئ فقط</label>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" x-model="$store.system.settings.notifications.emergencyOnly" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                
                                <div class="pt-4">
                                    <button type="button" class="bg-warning hover:bg-orange-600 text-white py-2 px-4 rounded-md text-sm transition-colors">
                                        حفظ إعدادات الإشعارات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- معلومات النظام -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 slide-up">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">معلومات النظام</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-primary">v2.3.1</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">إصدار النظام</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-success">99.9%</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">وقت التشغيل</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-warning">856 MB</div>
                                <div class="text-sm text-gray-600 dark:text-gray-400">استخدام التخزين</div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    </div>
</body>
</html> 