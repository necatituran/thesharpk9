# PetCare - Netlify Deployment Rehberi

## Hazırlanan Statik Site

WordPress siteniz başarıyla statik HTML'e dönüştürüldü!

**Konum**: `static-export/dist/` klasörü

## Netlify'a Yükleme (3 Yöntem)

### 🚀 Yöntem 1: Netlify Drop (EN KOLAY - ÖNERİLEN)

1. [https://app.netlify.com/](https://app.netlify.com/) adresine gidin
2. Hesabınıza giriş yapın (veya ücretsiz hesap oluşturun)
3. Dashboard'da **"Add new site"** butonuna tıklayın
4. **"Deploy manually"** seçeneğini seçin
5. `static-export/dist/` klasörünün **TAMAMINI** sürükleyip Netlify arayüzüne bırakın
6. Netlify otomatik olarak deploy edecek (1-2 dakika sürer)
7. Size `https://random-name.netlify.app` gibi bir URL verecek
8. Site yayında! 🎉

### 🌐 Yöntem 2: Netlify CLI ile Deploy

```bash
# 1. Netlify CLI'yi yükleyin (Node.js gerekli)
npm install -g netlify-cli

# 2. Netlify'a giriş yapın
netlify login

# 3. dist klasörüne gidin
cd "c:\Users\nhtur\Local Sites\petcare\app\public\wp-content\themes\petcare-wp-theme\static-export\dist"

# 4. Deploy edin
netlify deploy --prod

# İlk deployment için sorular:
# - "Create & configure a new site" seçin
# - Team seçin
# - Site name girin (opsiyonel)
# - Publish directory: "." yazın (enter)
```

### 📦 Yöntem 3: Git ile Sürekli Deploy (Advanced)

1. `dist` klasörünü bir Git repository'sine dönüştürün:
```bash
cd dist
git init
git add .
git commit -m "Initial commit - Static PetCare site"
```

2. GitHub/GitLab'a push edin:
```bash
# GitHub örneği
git remote add origin https://github.com/kullaniciadi/petcare-static.git
git push -u origin main
```

3. Netlify'da:
   - "Import from Git" seçin
   - Repository'nizi seçin
   - Build settings:
     - **Build command**: (boş)
     - **Publish directory**: `.`
   - "Deploy" butonuna tıklayın

## Domain Bağlama (fastwix.co.uk)

### Adım 1: Netlify'da Domain Ekle

1. Netlify dashboard'da sitenize tıklayın
2. **"Domain settings"** > **"Add custom domain"** butonuna tıklayın
3. `fastwix.co.uk` yazın
4. "Verify" butonuna tıklayın

### Adım 2: DNS Ayarları

Netlify size 2 seçenek sunacak:

#### Seçenek A: Netlify DNS (Önerilen)
- Domain'in nameserver'larını Netlify'ınkilere çevirin
- Netlify size 4 nameserver verecek
- Domain sağlayıcınızda (GoDaddy, Namecheap, vb.) nameserver'ları değiştirin
- Yayılma süresi: 24-48 saat

#### Seçenek B: Harici DNS
Domain sağlayıcınızda şu DNS kayıtlarını ekleyin:

```
A Record:
Host: @
Value: 75.2.60.5 (Netlify Load Balancer IP)

CNAME Record:
Host: www
Value: your-site-name.netlify.app
```

## URL Yapısı

Deploy edildikten sonra:

```
https://fastwix.co.uk/              → Ana sayfa (homepage)
https://fastwix.co.uk/homepage      → Ana sayfa (alternatif)
https://fastwix.co.uk/our-services/ → Our Services sayfası
https://fastwix.co.uk/about-us/     → About Us sayfası
https://fastwix.co.uk/trainers/     → Trainers sayfası
https://fastwix.co.uk/careers/      → Careers sayfası
https://fastwix.co.uk/service-area/ → Service Area sayfası
https://fastwix.co.uk/blog/         → Blog sayfası
```

## Dahil Edilen Sayfalar

✅ Homepage (index.html)
✅ About Us
✅ Our Services
✅ Trainers
✅ Careers
✅ Service Area
✅ Blog

## Özellikler

✅ Tüm sayfalar ve tasarımlar
✅ CSS ve JavaScript dosyaları
✅ Tüm görseller
✅ Navigasyon linkleri
✅ Responsive tasarım
❌ Formlar (statik sitede çalışmaz)
❌ WordPress admin paneli (statik sitede yok)

## Form Çözümleri (Opsiyonel)

Eğer formların çalışmasını isterseniz:

1. **Netlify Forms**: Netlify'ın kendi form hizmetini kullanın
2. **Formspree**: [https://formspree.io](https://formspree.io)
3. **Google Forms**: Embed Google Form
4. **Typeform**: [https://www.typeform.com](https://www.typeform.com)

## Güvenlik Notları

✅ Orijinal WordPress sitenize **HİÇBİR** zarar verilmedi
✅ Hiçbir dosya silinmedi veya değiştirilmedi
✅ Sadece statik bir kopyası alındı
✅ Local WordPress siteniz aynen çalışmaya devam edebilir

## Sorun Giderme

### Sayfalar 404 veriyor
- `netlify.toml` dosyasının `dist` klasöründe olduğundan emin olun
- Netlify'da "Site settings" > "Build & deploy" > "Post processing" > "Pretty URLs" aktif edin

### CSS/JS yüklenmiyor
- Browser cache'inizi temizleyin (Ctrl + Shift + R)
- Deploy loglarını kontrol edin

### Görseller görünmüyor
- Görsellerin `wp-content/themes/petcare-wp-theme/assets/` klasöründe olduğunu doğrulayın
- Console'da hata olup olmadığını kontrol edin (F12)

## Test Checklist

Deployment sonrası test edin:

- [ ] Ana sayfa açılıyor
- [ ] Tüm linkler çalışıyor
- [ ] Görseller yükleniyor
- [ ] CSS düzgün görünüyor
- [ ] Mobilde responsive
- [ ] Header/Footer düzgün
- [ ] Sayfalar arası navigasyon

## İletişim & Destek

Sorun yaşarsanız:
1. Netlify loglarını kontrol edin
2. Browser console'u kontrol edin (F12)
3. `dist` klasöründe `netlify.toml` olduğundan emin olun

## Güncelleme

Eğer WordPress sitesinde değişiklik yaparsanız:

1. Local WordPress sitenizi açın (http://localhost:10030/)
2. `static-export` klasöründe tekrar export edin:
```bash
cd static-export
rm -rf dist
node crawl-site.js
```
3. Netlify'da yeni `dist` klasörünü tekrar yükleyin (sürükle-bırak)

---

**Başarılar! 🚀** Netlify'a yükledikten sonra siteniz 1-2 dakika içinde yayında olacak.
