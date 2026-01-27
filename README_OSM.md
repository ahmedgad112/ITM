# نظام إدارة المكاتب والموظفين (OSM)

## المتطلبات

- PHP >= 8.2
- Composer
- SQLite أو MySQL
- ملحقات PHP: PDO, PDO_SQLite (أو PDO_MySQL), mbstring, zip

## التثبيت

1. تثبيت المكتبات:
```bash
composer install
```

2. تثبيت PHPSpreadsheet (للتعامل مع Excel):
```bash
composer require phpoffice/phpspreadsheet
```

3. تشغيل Migrations:
```bash
php artisan migrate
```

4. تشغيل Seeders (لإنشاء البيانات الافتراضية):
```bash
php artisan db:seed
```

## المستخدمون الافتراضيون

- **مدير**: username: `admin`, password: `admin123`
- **دعم 1**: username: `user1`, password: `user123`
- **دعم 2**: username: `user2`, password: `user123`

## الميزات

- نظام صلاحيات (Admin/Support)
- إدارة كاملة للبيانات (إضافة، تعديل، حذف)
- تصدير واستيراد البيانات من/إلى Excel
- إدارة المستخدمين
- إدارة الإعدادات (المباني، أنواع الأجهزة)
- واجهة مستخدم عصرية وسريعة الاستجابة (RTL)

## الصفحات الرئيسية

- `/login` - تسجيل الدخول
- `/register` - التسجيل
- `/dashboard/admin` - لوحة تحكم المدير
- `/dashboard/support` - لوحة تحكم الدعم
- `/data/collect` - إدخال البيانات
- `/data/table` - جدول البيانات (Admin فقط)
- `/import` - استيراد Excel (Admin فقط)
- `/users` - إدارة المستخدمين (Admin فقط)
- `/settings` - الإعدادات (Admin فقط)

## ملاحظات

- تأكد من تفعيل ملحق zip في PHP لتشغيل PHPSpreadsheet
- النظام يستخدم SQLite افتراضياً، يمكن تغييره في ملف `.env`
- جميع الصفحات تدعم اللغة العربية (RTL)
