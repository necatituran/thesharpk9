# Petcare WP Theme - Deployment Guide

## Hosting'e Yükleme Adımları

### 1. Temayı ZIP Dosyası Olarak Hazırlama

Tema şu anda production build ile hazırlandı. ZIP dosyası oluşturmak için:

**Dahil Edilmesi Gereken Dosya ve Klasörler:**
- ✅ assets/ (CSS, JS, images, fonts)
- ✅ dist/ (React islands build)
- ✅ inc/ (PHP includes)
- ✅ *.php dosyaları (tüm template dosyaları)
- ✅ style.css
- ✅ functions.php
- ✅ screenshot.png (varsa)

**Dahil Edilmemesi Gereken Dosya ve Klasörler:**
- ❌ .git/
- ❌ .claude/
- ❌ node_modules/
- ❌ react-islands/src/ (sadece build edilmiş dist/ gerekli)
- ❌ assets/scss/ (sadece derlenmiş CSS gerekli)
- ❌ package.json
- ❌ package-lock.json
- ❌ .gitignore
- ❌ *.md dosyaları (BLOG-IMPLEMENTATION.md, FLICKERING-FIX.md, vb.)
- ❌ EXTRA/ klasörü
- ❌ Geliştirme dosyaları (build-react-islands.js, design-system-demo.html, vb.)

### 2. WordPress Admin Panel'den Yükleme

1. Hosting sağlayıcınızın WordPress yönetim paneline giriş yapın
2. **Görünüm → Temalar** menüsüne gidin
3. **Yeni Ekle** butonuna tıklayın
4. **Tema Yükle** butonuna tıklayın
5. **Dosya Seç** butonuna tıklayın ve hazırladığınız ZIP dosyasını seçin
6. **Şimdi Yükle** butonuna tıklayın
7. Yükleme tamamlandıktan sonra **Etkinleştir** butonuna tıklayın

### 3. Tema Aktifleştirme Sonrası Kontroller

Tema aktifleştirildikten sonra şunları kontrol edin:

1. **Ana Sayfa**: Tüm içeriklerin ve görsellerin doğru göründüğünü kontrol edin
2. **Sayfalar**: About Us, Our Services, Trainers, Caretakers sayfalarını kontrol edin
3. **Blog**: Blog sayfası ve yazılarının düzgün çalıştığını kontrol edin
4. **Menüler**: Menülerin doğru göründüğünü kontrol edin (Görünüm → Menüler)
5. **Widgets**: Widget alanlarının çalıştığını kontrol edin (Görünüm → Widgets)

### 4. Gerekli Eklentiler (Varsa)

Bu tema özel eklentilere ihtiyaç duymaz, ancak aşağıdakiler önerilir:
- Contact Form 7 (iletişim formları için)
- Yoast SEO (SEO optimizasyonu için)

### 5. Medya ve Görseller

Temada kullanılan görseller `/assets/` klasöründe bulunmaktadır. Eğer lokal ortamda farklı görseller kullandıysanız:

1. **Araçlar → İçe Aktar → WordPress** üzerinden içeriği dışa aktarabilirsiniz
2. Veya görselleri **Medya → Yeni Ekle** üzerinden manuel olarak yükleyebilirsiniz

### 6. Performans Optimizasyonu

Production build ile:
- ✅ CSS dosyaları minify edildi
- ✅ React islands production modu ile build edildi
- ✅ Source map'ler kaldırıldı

Ek optimizasyon için:
- Caching eklentisi kullanabilirsiniz (WP Super Cache, W3 Total Cache)
- CDN kullanabilirsiniz
- Image optimization eklentisi kullanabilirsiniz (Smush, ShortPixel)

### 7. Sorun Giderme

**Stil dosyaları yüklenmiyor:**
- Tema klasörü adının `petcare-wp-theme` olduğundan emin olun
- WordPress ayarlarından permalinkleri yeniden kaydedin

**Sayfalar 404 hatası veriyor:**
- Ayarlar → Kalıcı Bağlantılar'a gidip "Değişiklikleri Kaydet" butonuna tıklayın

**React bileşenleri çalışmıyor:**
- `dist/` klasörünün ZIP'e dahil edildiğinden emin olun
- Tarayıcı konsolunda JavaScript hatası olup olmadığını kontrol edin

### 8. Yedekleme

Deployment öncesi ve sonrası mutlaka yedek alın:
- Tema dosyalarını yedekleyin
- Veritabanını yedekleyin (phpMyAdmin veya hosting panelinden)
- Medya dosyalarını yedekleyin

## Hızlı Checklist

- [ ] Production build yapıldı (`npm run build:all`)
- [ ] Gereksiz dosyalar ZIP'den çıkarıldı
- [ ] ZIP dosyası oluşturuldu
- [ ] WordPress admin panel'den tema yüklendi
- [ ] Tema aktifleştirildi
- [ ] Tüm sayfalar kontrol edildi
- [ ] Mobil görünüm test edildi
- [ ] Tarayıcı konsolu hata kontrolü yapıldı
- [ ] Yedek alındı

## Destek

Herhangi bir sorun yaşarsanız:
1. Tarayıcı konsolunu kontrol edin (F12)
2. WordPress Debug modunu açın (wp-config.php'de `WP_DEBUG` true yapın)
3. Hata loglarını kontrol edin
