# My Admin – Task Management System

**A PHP-based task management and administration panel.**

[English](#english) | [Türkçe](#türkçe)

---

<a name="english"></a>
## 🇬🇧 English

### About the Project

My Admin is a web-based task management system developed using PHP. It provides a centralized administration panel where users can manage their tasks and administrators can manage users and assign tasks.

The project uses the AdminLTE 2 dashboard template with Bootstrap 3 and jQuery to provide an organized and user-friendly interface.

The application follows a traditional PHP structure, using reusable PHP layout files and server-side form processing.

### Features

- **User Authentication:** Login and session-based authentication.
- **Role-Based Access Control:** Separate permissions for administrators and regular users.
- **User Management:** Add, edit, activate, deactivate and delete user accounts.
- **Task Management:** Create, edit, view and delete tasks.
- **Task Assignment:** Assign tasks to users.
- **Task Status Tracking:** Track tasks as To Do, In Progress and Completed.
- **Priority Management:** Set task priorities as High, Medium and Low.
- **Due Date Tracking:** Monitor deadlines and overdue tasks.
- **Dashboard:** View task statistics, including total, pending, completed and overdue tasks.
- **Security Measures:** Password hashing, CSRF protection and prepared SQL statements.

### User Roles and Permissions

The application supports two different user roles with separate interfaces and access permissions.

**Administrator (Admin)**
- Access to the administration dashboard.
- View and manage user accounts.
- Activate or deactivate user accounts.
- Assign tasks to users.
- Monitor overall task and user statistics.

**Regular User**
- Access to their own task management interface.
- View and manage assigned tasks.
- Create and update tasks.
- Track task priorities, deadlines and completion status.

Role-based access control ensures that administrative pages are accessible only to authorized administrators.

---

### Kullanıcı Rolleri ve Yetkilendirme

Uygulamada farklı arayüzlere ve erişim yetkilerine sahip iki kullanıcı rolü bulunmaktadır.

**Yönetici (Admin)**
- Yönetim paneline erişim.
- Kullanıcı hesaplarını görüntüleme ve yönetme.
- Kullanıcı hesaplarını aktif/pasif yapma.
- Kullanıcılara görev atama.
- Genel görev ve kullanıcı istatistiklerini görüntüleme.

**Normal Kullanıcı**
- Kendisine ait görev yönetim arayüzüne erişim.
- Atanan görevleri görüntüleme ve yönetme.
- Görev oluşturma ve güncelleme.
- Görev önceliklerini, son tarihlerini ve tamamlanma durumlarını takip etme.

Rol bazlı yetkilendirme sayesinde yönetim panelindeki özel sayfalara yalnızca yetkili yöneticiler erişebilir.

### Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Server-side development |
| PDO | Database operations |
| SQLite | Database management |
| AdminLTE 2 | Admin dashboard template |
| Bootstrap 3.3.7 | Responsive interface |
| jQuery 3.4.1 | JavaScript interactions |
| HTML5 | Page structure |
| CSS3 | Styling |
| JavaScript | Client-side functionality |
| SweetAlert2 | Notifications and confirmation dialogs |

### Project Structure

```text
my-admin/
│
├── app/
│   ├── auth.php
│   ├── db.php
│   └── helpers.php
│
├── public/
│   ├── admin/
│   ├── assets/
│   ├── giris.php
│   ├── cikis.php
│   ├── gorevler.php
│   ├── gorev-ekle.php
│   ├── gorev-duzenle.php
│   ├── takvim.php
│   └── mailbox.php
│
├── views/
│   ├── dashboard.php
│   └── layout/
│
├── database/
│
├── setup.php
├── olustur-admin.php
└── .gitignore
```

### Development Notes

The project was developed as a task management application and expanded with user authentication, administrative controls and task assignment functionality.

The current repository contains the PHP and SQLite implementation.

### Project Status

The core user and task management features are implemented. Calendar and Mailbox pages are currently placeholders and are planned for further development.

---

<a name="türkçe"></a>
## 🇹🇷 Türkçe

### Proje Hakkında

My Admin, PHP kullanılarak geliştirilen web tabanlı bir görev yönetim sistemidir. Kullanıcıların kendi görevlerini yönetebildiği, yöneticilerin ise kullanıcıları kontrol edebildiği ve görev atayabildiği merkezi bir yönetim paneli sunar.

Projenin arayüzünde AdminLTE 2 yönetim paneli şablonu, Bootstrap 3 ve jQuery kullanılmıştır.

Uygulama, tekrar kullanılabilir PHP arayüz dosyaları ve sunucu tarafında gerçekleştirilen form işlemleri üzerine kuruludur.

### Özellikler

- **Kullanıcı Girişi:** Oturum tabanlı kullanıcı doğrulama sistemi.
- **Rol Bazlı Yetkilendirme:** Yönetici ve normal kullanıcılar için farklı erişim izinleri.
- **Kullanıcı Yönetimi:** Kullanıcı ekleme, düzenleme, aktif/pasif yapma ve silme.
- **Görev Yönetimi:** Görev oluşturma, düzenleme, görüntüleme ve silme.
- **Görev Atama:** Görevleri kullanıcılara atayabilme.
- **Görev Durumu Takibi:** Yapılacak, devam ediyor ve tamamlandı durumlarını takip etme.
- **Öncelik Yönetimi:** Görevleri yüksek, orta ve düşük önceliklere ayırma.
- **Son Tarih Takibi:** Görevlerin bitiş tarihlerini ve geciken görevleri takip etme.
- **Dashboard:** Toplam, bekleyen, tamamlanan ve geciken görevleri görüntüleme.
- **Güvenlik Önlemleri:** Şifrelerin hash yöntemiyle saklanması, CSRF koruması ve parametreli SQL sorguları.

### Kullanılan Teknolojiler

| Teknoloji | Kullanım Amacı |
|---|---|
| PHP | Sunucu tarafı geliştirme |
| PDO | Veritabanı işlemleri |
| SQLite | Veritabanı yönetimi |
| AdminLTE 2 | Yönetim paneli şablonu |
| Bootstrap 3.3.7 | Responsive arayüz |
| jQuery 3.4.1 | JavaScript etkileşimleri |
| HTML5 | Sayfa yapısı |
| CSS3 | Tasarım ve stillendirme |
| JavaScript | İstemci tarafı işlemler |
| SweetAlert2 | Bildirim ve onay pencereleri |

### Proje Yapısı

- `app/`: Veritabanı bağlantısı, kullanıcı doğrulama ve yardımcı fonksiyonlar.
- `public/`: Kullanıcıya sunulan sayfalar, yönetim paneli ve statik dosyalar.
- `views/`: Dashboard ve ortak arayüz bileşenleri.
- `database/`: SQLite veritabanı dosyalarının tutulduğu klasör.
- `setup.php`: Görev tablosunu ve örnek görevleri oluşturan kurulum dosyası.
- `olustur-admin.php`: Yönetici veya normal kullanıcı hesabı oluşturma betiği.

### Geliştirme Süreci

Proje, görevlerin dijital ortamda düzenli şekilde takip edilebilmesi amacıyla geliştirildi. İlk aşamada görev yönetimi işlevleri oluşturuldu; daha sonra kullanıcı girişi, rol bazlı yetkilendirme, yönetici paneli ve kullanıcılara görev atama özellikleri eklendi.

Bu depoda PHP ve SQLite kullanılarak geliştirilen sürüm bulunmaktadır.

### Proje Durumu

Kullanıcı ve görev yönetiminin temel özellikleri geliştirilmiştir. Takvim ve Mailbox sayfaları henüz tamamlanmamış olup sonraki geliştirmeler için planlanmaktadır.
