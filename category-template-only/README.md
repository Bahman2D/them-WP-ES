# 🎨 تمپلیت صفحه دسته‌بندی - قالب فولاد اقبالی

## 📦 محتویات بسته

این بسته شامل **تمپلیت کامل و ماژولار** برای ساخت صفحات دسته‌بندی فولاد (مثل فولاد بلبرینگ، فنر، نیتراته و...) است.

### ✨ ویژگی‌های کلیدی:
- ✅ **کاملاً داینامیک**: محتوا از گوتنبرگ، آلیاژها از child pages، جزئیات از متافیلدها
- ✅ **ماژولار**: هر بخش در فایل جداگانه و قابل استفاده مجدد
- ✅ **رنگ‌بندی هوشمند**: هر دسته رنگ اختصاصی خودش را دارد
- ✅ **SEO Optimized**: Schema markup، breadcrumbs، متا تگ‌ها
- ✅ **Responsive**: کاملاً واکنش‌گرا برای موبایل و تبلت

---

## 📁 ساختار فایل‌ها

```
eghbali-steel-theme/
│
├── page-category.php                    ← تمپلیت اصلی صفحه دسته‌بندی
│
├── assets/css/
│   └── category.css                     ← استایل‌های اختصاصی دسته‌بندی
│
├── template-parts/category/             ← قطعات تمپلیت (10 فایل)
│   ├── hero.php                         ← بخش Hero
│   ├── alloys-grid.php                  ← لیست آلیاژها (از child pages)
│   ├── comparison-table.php             ← جدول مقایسه (از متافیلدها)
│   ├── features.php                     ← ویژگی‌های برجسته
│   ├── applications.php                 ← کاربردها و صنایع
│   ├── buying-tips.php                  ← نکات خرید
│   ├── faq.php                          ← سوالات متداول (با Schema)
│   ├── table-of-contents.php            ← فهرست مطالب سایدبار
│   ├── sidebar-cta.php                  ← باکس CTA سایدبار
│   └── footer-cta.php                   ← CTA انتهای صفحه
│
├── inc/custom-fields/
│   └── category-fields.php              ← تنظیم Custom Fields (ACF)
│
├── CATEGORY_TEMPLATE_GUIDE.md           ← راهنمای کامل استفاده
│
└── functions.php                        ← (آپدیت شده برای لود CSS)
```

---

## 🚀 نصب سریع (3 دقیقه)

### گام 1: آپلود فایل‌ها
فایل‌های زیر را در قالب خود کپی کنید:
- `page-category.php` → ریشه قالب
- `assets/css/category.css` → پوشه CSS
- `template-parts/category/` → پوشه template-parts
- `inc/custom-fields/category-fields.php` → پوشه inc

### گام 2: آپدیت functions.php
کد زیر را در تابع `eghbal_enqueue_assets()` اضافه کنید:

```php
// Category CSS برای صفحات دسته‌بندی
if (is_page_template('page-category.php')) {
    wp_enqueue_style(
        'eghbal-category',
        get_template_directory_uri() . '/assets/css/category.css',
        array('eghbal-main'),
        '1.0.0'
    );
}
```

و این خط را برای لود Custom Fields اضافه کنید:

```php
require get_template_directory() . '/inc/custom-fields/category-fields.php';
```

### گام 3: نصب پلاگین ACF (توصیه می‌شود)
- نصب **Advanced Custom Fields** (رایگان)
- فیلدها به صورت خودکار ثبت می‌شوند

---

## 📝 نحوه استفاده

### 1. ساخت صفحه دسته‌بندی

**صفحات → افزودن صفحه جدید**

```
عنوان: فولاد بلبرینگ
URL: bearing-steel
Template: صفحه دسته‌بندی فولاد
Parent: بدون والد
```

**محتوای گوتنبرگ** (1500+ کلمه):
- معرفی فولاد بلبرینگ
- تاریخچه
- انواع
- کاربردها
- و...

### 2. تنظیم متافیلدها

اگر **ACF نصب است**:
- همه فیلدها در پنل "تنظیمات دسته‌بندی" نمایش داده می‌شوند
- تب‌های: عمومی، ویژگی‌ها، کاربردها، نکات خرید، FAQ

اگر **ACF نیست**:
- فقط فیلدهای پایه (رنگ، آیکون)
- برای استفاده کامل، ACF را نصب کنید

**متافیلدهای ضروری**:
```php
_category_accent_color: #2563eb (رنگ آبی)
_category_icon: ⚙️
_category_excerpt: "تامین انواع فولاد بلبرینگ..."
```

### 3. اضافه کردن آلیاژها

**صفحات → افزودن صفحه جدید**

```
عنوان: 1.3505 (100Cr6)
URL: 1-3505
Parent: فولاد بلبرینگ ← مهم!
```

**متافیلدهای آلیاژ**:
```php
_din_number: "1.3505"
_material_number: "100Cr6"
_common_name: "فولاد بلبرینگ استاندارد"
_is_popular: true
_stock_status: "in-stock"

// ترکیب شیمیایی
_chemical_carbon: "0.95-1.05"
_chemical_chromium: "1.40-1.60"

// خواص مکانیکی
_mechanical_tensile_strength: "800-1000"
_mechanical_hardness: "60-65"

// معادل‌ها
_equivalent_aisi: "SAE 52100"
_equivalent_jis: "SUJ2"
```

### 4. مشاهده نتیجه! 🎉

صفحه شما خودکار نمایش می‌دهد:
- ✅ Hero با رنگ اختصاصی
- ✅ محتوای گوتنبرگ
- ✅ لیست آلیاژها
- ✅ جدول مقایسه
- ✅ ویژگی‌ها و کاربردها
- ✅ نکات خرید و FAQ

---

## 🎨 سفارشی‌سازی

### تغییر رنگ دسته
```php
// از طریق متافیلد
_category_accent_color: #your_color

// یا از طریق کد در functions.php
function eghbal_get_category_color($slug) {
    $colors = array(
        'bearing-steel' => '#2563eb',
        'spring-steel' => '#16a34a',
        'your-category' => '#YOUR_COLOR',
    );
    return $colors[$slug] ?? '#3b82f6';
}
```

### افزودن/حذف بخش‌ها
در `page-category.php`:

```php
// حذف FAQ
// <?php get_template_part('template-parts/category/faq'); ?>

// افزودن بخش جدید
<?php get_template_part('template-parts/category/your-section'); ?>
```

### تغییر ترتیب
خطوط را در `page-category.php` جابجا کنید.

---

## 📚 مستندات کامل

برای راهنمای دقیق‌تر، فایل **`CATEGORY_TEMPLATE_GUIDE.md`** را مطالعه کنید که شامل:
- توضیحات کامل هر فایل
- لیست کامل متافیلدها
- نمونه کدها
- عیب‌یابی
- نکات پیشرفته

---

## 🔧 متافیلدهای ضروری (خلاصه)

### صفحه دسته‌بندی:
- `_category_accent_color` - رنگ اختصاصی
- `_category_icon` - آیکون (ایموجی)
- `_category_excerpt` - توضیحات کوتاه
- `_category_features` - آرایه ویژگی‌ها
- `_category_applications` - آرایه کاربردها
- `_buying_tips` - آرایه نکات
- `_faq_items` - آرایه سوالات

### صفحات آلیاژ:
- `_din_number` - شماره DIN
- `_material_number` - شماره ماده
- `_is_popular` - محبوب؟
- `_stock_status` - وضعیت موجودی
- `_chemical_*` - عناصر شیمیایی (8 مورد)
- `_mechanical_*` - خواص مکانیکی (4 مورد)
- `_equivalent_*` - معادل‌های بین‌المللی (4 مورد)

---

## ⚠️ الزامات

### حتماً:
1. ✅ Template را "صفحه دسته‌بندی فولاد" انتخاب کنید
2. ✅ آلیاژها باید child صفحه دسته باشند
3. ✅ رنگ دسته را تنظیم کنید

### توصیه می‌شود:
- 📦 نصب پلاگین **ACF** برای مدیریت راحت‌تر
- 📝 محتوای گوتنبرگ 1500+ کلمه برای SEO
- 🎨 آلیاژهای محبوب را مشخص کنید
- 📸 تصویر شاخص برای هر صفحه

---

## 🎯 نتیجه

با این تمپلیت می‌توانید **به سرعت** صفحات دسته‌بندی حرفه‌ای و زیبا بسازید که:
- ✅ کاملاً داینامیک
- ✅ SEO Friendly
- ✅ سریع و بهینه
- ✅ قابل سفارشی‌سازی
- ✅ قابل استفاده مجدد

---

## 📞 پشتیبانی

برای سوالات یا مشکلات، به فایل راهنما (`CATEGORY_TEMPLATE_GUIDE.md`) مراجعه کنید.

**موفق باشید! 🚀**

---

**نسخه:** 1.0.0  
**تاریخ:** 2024  
**سازگار با:** WordPress 6.0+  
**پلاگین توصیه شده:** Advanced Custom Fields
