# 📖 راهنمای استفاده از تمپلیت صفحه دسته‌بندی

## 📋 فهرست مطالب
1. [معرفی](#معرفی)
2. [نصب و راه‌اندازی](#نصب-و-راه‌اندازی)
3. [ساختار فایل‌ها](#ساختار-فایل‌ها)
4. [متافیلدهای مورد نیاز](#متافیلدهای-مورد-نیاز)
5. [نحوه استفاده](#نحوه-استفاده)
6. [سفارشی‌سازی](#سفارشی‌سازی)

---

## 🎯 معرفی

این تمپلیت برای ساخت صفحات دسته‌بندی فولاد (مثل فولاد بلبرینگ، فنر، نیتراته و...) طراحی شده است.

### ✨ ویژگی‌ها:
- ✅ **محتوای داینامیک**: محتوای اصلی از گوتنبرگ
- ✅ **لیست آلیاژها**: خودکار از صفحات child
- ✅ **مقایسه آلیاژها**: از متافیلدها
- ✅ **قطعه‌قطعه**: تمام بخش‌ها جداگانه و قابل استفاده مجدد
- ✅ **رنگ‌بندی خودکار**: هر دسته رنگ اختصاصی خودش
- ✅ **SEO Friendly**: Schema markup و structure data
- ✅ **Responsive**: کاملاً واکنش‌گرا

---

## 🚀 نصب و راه‌اندازی

### گام 1: آپلود فایل‌ها
همه فایل‌های زیر را در قالب خود قرار دهید:

```
eghbal-steel-theme/
├── page-category.php                    ← تمپلیت اصلی
├── assets/css/category.css              ← استایل‌های دسته
└── template-parts/category/             ← قطعات تمپلیت
    ├── hero.php
    ├── alloys-grid.php
    ├── comparison-table.php
    ├── features.php
    ├── applications.php
    ├── buying-tips.php
    ├── faq.php
    ├── table-of-contents.php
    ├── sidebar-cta.php
    └── footer-cta.php
```

### گام 2: بارگذاری CSS
فایل `functions.php` به‌روز شده و فایل CSS category را لود می‌کند.

### گام 3: ساخت صفحات
در پنل مدیریت وردپرس:
1. **صفحات** > **افزودن صفحه جدید**
2. عنوان: `فولاد بلبرینگ` (یا هر دسته دیگر)
3. Permalink: `bearing-steel`
4. **Template**: انتخاب `صفحه دسته‌بندی فولاد`
5. انتشار

---

## 📁 ساختار فایل‌ها

### `page-category.php` (تمپلیت اصلی)
فایل اصلی که تمام بخش‌ها را لود می‌کند:
- دریافت اطلاعات صفحه جاری
- تنظیم رنگ دسته
- دریافت آلیاژها (child pages)
- لود کردن قطعات تمپلیت

### `template-parts/category/` (قطعات)
هر بخش صفحه در یک فایل جداگانه:

| فایل | توضیح |
|------|------|
| `hero.php` | بخش Hero با عنوان و دکمه‌های CTA |
| `alloys-grid.php` | لیست کارتی آلیاژها |
| `comparison-table.php` | جدول مقایسه آلیاژها |
| `features.php` | ویژگی‌های برجسته دسته |
| `applications.php` | کاربردها و صنایع |
| `buying-tips.php` | نکات مهم در خرید |
| `faq.php` | سوالات متداول |
| `table-of-contents.php` | فهرست مطالب سایدبار |
| `sidebar-cta.php` | باکس تماس سایدبار |
| `footer-cta.php` | CTA انتهای صفحه |

---

## 🔧 متافیلدهای مورد نیاز

### متافیلدهای صفحه دسته‌بندی (Parent Page)

```php
// رنگ اختصاصی دسته
_category_accent_color          // string: #2563eb

// آیکون دسته
_category_icon                  // string: ⚙️

// توضیحات کوتاه
_category_excerpt               // string

// آمار
_applications_count             // string: "10+"
_industries_count               // string: "15+"

// ویژگی‌های دسته
_category_features              // array
[
    [
        'icon' => '💎',
        'title' => 'کیفیت برتر',
        'description' => 'تولید با استانداردهای جهانی'
    ],
    ...
]

// کاربردها
_category_applications          // array
[
    [
        'icon' => '⚙️',
        'title' => 'یاتاقان‌های صنعتی',
        'description' => 'ساخت بلبرینگ‌های صنعتی'
    ],
    ...
]

// نکات خرید
_buying_tips                    // array
[
    [
        'title' => 'گواهینامه تست را دریافت کنید',
        'description' => 'گواهی آنالیز شیمیایی ضروری است'
    ],
    ...
]

// سوالات متداول
_faq_items                      // array
[
    [
        'question' => 'تفاوت 100Cr6 با SAE 52100 چیست؟',
        'answer' => 'این دو یک فولاد هستند...'
    ],
    ...
]
```

### متافیلدهای صفحات آلیاژ (Child Pages)

```php
// اطلاعات عمومی
_din_number                     // string: "1.3505"
_material_number                // string: "100Cr6"
_common_name                    // string: "فولاد بلبرینگ"
_is_popular                     // boolean: true/false
_stock_status                   // string: "in-stock" | "on-order" | "custom"

// ترکیب شیمیایی (%)
_chemical_carbon                // string: "0.95-1.05"
_chemical_chromium              // string: "1.40-1.60"
_chemical_manganese             // string: "0.25-0.45"
_chemical_silicon               // string: "0.15-0.35"
_chemical_nickel                // string
_chemical_molybdenum            // string
_chemical_phosphorus            // string: "≤0.025"
_chemical_sulfur                // string: "≤0.015"

// خواص مکانیکی
_mechanical_tensile_strength    // string: "800-1000"
_mechanical_yield_strength      // string: "500-650"
_mechanical_hardness            // string: "60-65"
_mechanical_elongation          // string: "≥10"

// کاربردها
_applications                   // array یا string

// معادل‌های بین‌المللی
_equivalent_aisi                // string: "SAE 52100"
_equivalent_jis                 // string: "SUJ2"
_equivalent_bs                  // string: "535A99"
_equivalent_astm                // string: "A295"
```

---

## 💡 نحوه استفاده

### 1️⃣ ساخت صفحه دسته اصلی

```
عنوان: فولاد بلبرینگ
Permalink: bearing-steel
Template: صفحه دسته‌بندی فولاد
Parent: بدون والد
```

**محتوای گوتنبرگ** (متن اصلی صفحه):
```
فولاد بلبرینگ یا Bearing Steel نوعی فولاد آلیاژی است که...

## معرفی فولاد بلبرینگ
این نوع فولاد برای ساخت یاتاقان‌ها...

## ویژگی‌ها
- سختی بالا
- مقاومت در برابر سایش
- ...
```

### 2️⃣ تنظیم متافیلدهای دسته

در **Custom Fields** یا با پلاگین ACF:

```php
_category_accent_color: #2563eb
_category_icon: ⚙️
_category_excerpt: "تامین انواع فولاد بلبرینگ با بهترین قیمت"
_applications_count: "10+"
_industries_count: "15+"
```

### 3️⃣ ساخت صفحات آلیاژ (Child Pages)

```
عنوان: 1.3505 (100Cr6)
Permalink: 1-3505
Parent: فولاد بلبرینگ ← این مهم است!
Template: صفحه آلیاژ (یا Page عادی)
```

**تنظیم متافیلدهای آلیاژ**:
```php
_din_number: "1.3505"
_material_number: "100Cr6"
_common_name: "فولاد بلبرینگ استاندارد"
_is_popular: true
_stock_status: "in-stock"

_chemical_carbon: "0.95-1.05"
_chemical_chromium: "1.40-1.60"

_mechanical_tensile_strength: "800-1000"
_mechanical_hardness: "60-65"

_applications: ["یاتاقان‌های صنعتی", "خودرو", "هواپیما"]

_equivalent_aisi: "SAE 52100"
_equivalent_jis: "SUJ2"
```

### 4️⃣ مشاهده نتیجه

✅ صفحه دسته‌بندی خودکار نمایش می‌دهد:
- Hero با رنگ اختصاصی دسته
- محتوای گوتنبرگ در قسمت معرفی
- لیست تمام آلیاژهای child
- جدول مقایسه با اطلاعات از متافیلدها
- ویژگی‌ها، کاربردها، نکات، FAQ

---

## 🎨 سفارشی‌سازی

### تغییر رنگ دسته

**روش 1: از طریق متافیلد**
```php
_category_accent_color: #ff6b6b
```

**روش 2: از طریق کد**
در `functions.php`:
```php
function eghbal_get_category_color($category_slug) {
    $colors = array(
        'bearing-steel' => '#2563eb',
        'spring-steel' => '#16a34a',
        'your-category' => '#YOUR_COLOR',
    );
    return isset($colors[$category_slug]) ? $colors[$category_slug] : '#3b82f6';
}
```

### افزودن بخش جدید

1. ساخت فایل در `template-parts/category/your-section.php`
2. افزودن به `page-category.php`:
```php
<?php get_template_part('template-parts/category/your-section'); ?>
```

### حذف یک بخش

کامنت کردن در `page-category.php`:
```php
<?php // get_template_part('template-parts/category/faq'); ?>
```

### تغییر ترتیب بخش‌ها

جابجایی خطوط در `page-category.php`:
```php
// ابتدا FAQ، سپس Features
<?php get_template_part('template-parts/category/faq'); ?>
<?php get_template_part('template-parts/category/features'); ?>
```

---

## 📝 نکات مهم

### ⚠️ الزامات:
1. **حتماً Template را انتخاب کنید**: "صفحه دسته‌بندی فولاد"
2. **Parent-Child صحیح**: آلیاژها باید child صفحه دسته باشند
3. **متافیلدها**: برای عملکرد کامل، متافیلدها را تنظیم کنید

### 💡 پیشنهادها:
- از پلاگین **Advanced Custom Fields (ACF)** برای مدیریت راحت‌تر متافیلدها استفاده کنید
- برای SEO بهتر، محتوای گوتنبرگ را کامل پر کنید (1500+ کلمه)
- آلیاژهای محبوب را با `_is_popular: true` مشخص کنید
- عکس شاخص برای هر صفحه تنظیم کنید

### 🔍 عیب‌یابی:

**مشکل: آلیاژها نمایش داده نمی‌شوند**
- بررسی کنید Parent-Child صحیح تنظیم شده باشد
- وضعیت صفحات را چک کنید (باید Published باشند)

**مشکل: رنگ دسته نمایش داده نمی‌شود**
- متافیلد `_category_accent_color` را چک کنید
- یا تابع `eghbal_get_category_color()` را بررسی کنید

**مشکل: جدول مقایسه خالی است**
- متافیلدهای آلیاژها را چک کنید
- حداقل 2 آلیاژ child داشته باشید

---

## 🎉 پایان

با این تمپلیت می‌توانید هر تعداد دسته‌بندی ایجاد کنید و هر کدام به صورت خودکار رنگ، محتوا و آلیاژهای اختصاصی خودش را نمایش می‌دهند!

**موفق باشید! 🚀**
