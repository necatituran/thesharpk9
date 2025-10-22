# Hero Interactive - Debug Checklist

## Sorun: Köpek state geçişleri çalışmıyor

## Adım 1: Hard Refresh (Cache Temizleme)

**Windows/Linux:**
```
Ctrl + Shift + R
veya
Ctrl + F5
```

**Mac:**
```
Cmd + Shift + R
```

---

## Adım 2: Browser Console Kontrol

1. **Chrome DevTools aç:**
   - Windows: `F12` veya `Ctrl + Shift + I`
   - Mac: `Cmd + Option + I`

2. **Console tab'ına git**

3. **Sayfa yüklendiğinde şu mesajları görmeli misiniz:**
   ```
   HeroInteractive initialized
   Dog images found: {sad: true, neutral: true, happy: true}
   Floating items found: 6
   Changing dog state: sad -> neutral
     ✓ neutral is now ACTIVE
     ✗ sad is now INACTIVE
     ✗ happy is now INACTIVE
   Changing dog state: neutral -> happy
     ✓ happy is now ACTIVE
     ✗ sad is now INACTIVE
     ✗ neutral is now INACTIVE
   ```

4. **Eğer hiçbir mesaj görmüyorsanız:**
   - JavaScript yüklenmemiş demektir
   - Adım 3'e geçin

5. **Eğer "Dog images found: {sad: false, ...}" görüyorsanız:**
   - HTML yapısı yanlış veya PNG dosyaları eksik
   - Adım 4'e geçin

---

## Adım 3: JavaScript Yüklendi Mi?

Console'da şunu çalıştırın:
```javascript
document.querySelector('.c-hero-interactive')
```

**Sonuç:**
- `null` dönerse: HTML yapısı yok (front-page.php güncel değil)
- `<section>` dönerse: HTML tamam, JavaScript yüklenmemiş

**JavaScript yüklenmiş mi kontrol et:**
```javascript
document.querySelector('script[src*="hero-interactive"]')
```

**Sonuç:**
- `null` dönerse: JavaScript enqueue edilmemiş
- `<script>` dönerse: JavaScript yüklenmiş ama çalışmıyor

---

## Adım 4: PNG Dosyaları Var Mı?

Console'da şunu çalıştırın:
```javascript
document.querySelectorAll('.c-hero-interactive__dog-image').forEach(img => {
  console.log(img.className, img.src, img.complete, img.naturalWidth > 0);
});
```

**Beklenen Çıktı:**
```
c-hero-interactive__dog-image c-hero-interactive__dog-image--sad active
http://...dog_sad.png true true

c-hero-interactive__dog-image c-hero-interactive__dog-image--neutral
http://...dog_neutral.png true true

c-hero-interactive__dog-image c-hero-interactive__dog-image--happy
http://...dog_happy.png true true
```

**Eğer `false false` görüyorsanız:**
- PNG dosyaları eksik veya yol yanlış
- 404 hatası alıyor olabilirsiniz

---

## Adım 5: Network Tab Kontrol

1. **DevTools > Network tab**
2. **Sayfayı yenile (F5)**
3. **Filter: "hero"**
4. **Şunları arayın:**
   - `hero-interactive.js` - Status: 200 (Yeşil)
   - `dog_sad.png` - Status: 200
   - `dog_neutral.png` - Status: 200
   - `dog_happy.png` - Status: 200
   - `item_*.png` (6 adet) - Status: 200

**404 (Kırmızı) görüyorsanız:**
- Dosyalar eksik veya yol yanlış
- `assets/hero/` klasörüne dosyaları ekleyin

---

## Adım 6: CSS Styles Kontrol

Console'da:
```javascript
const dog = document.querySelector('.c-hero-interactive__dog-image--sad');
const styles = window.getComputedStyle(dog);
console.log('Opacity:', styles.opacity);
console.log('Transition:', styles.transition);
```

**Beklenen:**
```
Opacity: 1
Transition: opacity 0.8s ...
```

**Eğer transition yoksa:**
- CSS derlenmemiş
- `npm run build:css` çalıştırın

---

## Adım 7: Manuel Test

Console'da manuel olarak state değiştirin:
```javascript
// Find hero instance (if exists)
const heroEl = document.querySelector('.c-hero-interactive');

// Manuel state değiştirme kodu ekle
const dogSad = heroEl.querySelector('.c-hero-interactive__dog-image--sad');
const dogNeutral = heroEl.querySelector('.c-hero-interactive__dog-image--neutral');
const dogHappy = heroEl.querySelector('.c-hero-interactive__dog-image--happy');

// Neutral'e geç
dogSad.classList.remove('active');
dogSad.classList.add('inactive');
dogNeutral.classList.remove('inactive');
dogNeutral.classList.add('active');

// 2 saniye sonra happy'e geç
setTimeout(() => {
  dogNeutral.classList.remove('active');
  dogNeutral.classList.add('inactive');
  dogHappy.classList.remove('inactive');
  dogHappy.classList.add('active');
}, 2000);
```

**Eğer bu çalışıyorsa:**
- CSS tamam
- PNG'ler tamam
- JavaScript çalışmıyor veya init olmuyor

---

## Çözüm Önerileri

### Sorun 1: JavaScript hiç yüklenmiyor
```bash
# Cache temizle
rm -rf wp-content/cache/*

# Hard refresh
Ctrl + Shift + R
```

### Sorun 2: PNG dosyaları 404
```bash
cd assets/hero

# Dosyaları kontrol et
ls -la dogs/*.png
ls -la items/*.png

# Yoksa placeholder oluştur (ImageMagick gerekli)
convert -size 800x800 xc:transparent -fill "#1B4332" -draw "circle 400,400 400,100" dogs/dog_sad.png
convert -size 800x800 xc:transparent -fill "#2A5F47" -draw "circle 400,400 400,100" dogs/dog_neutral.png
convert -size 800x800 xc:transparent -fill "#3A7B5C" -draw "circle 400,400 400,100" dogs/dog_happy.png

for item in collar treats toy brush bowl leash; do
  convert -size 300x300 xc:transparent -fill "#FFD700" -draw "roundrectangle 50,50 250,250 30,30" items/item_$item.png
done
```

### Sorun 3: CSS derlenmemiş
```bash
cd C:\Users\nhtur\Local Sites\petcare\app\public\wp-content\themes\petcare-wp-theme

# SCSS derle
npm run build:css

# Başarılı olmalı
echo $?  # 0 dönmeli
```

### Sorun 4: WordPress cache
```bash
# WordPress CLI ile cache temizle
wp cache flush

# Veya plugin kullanıyorsanız
# WP Admin > Cache Plugin > Clear All Cache
```

---

## Hızlı Test Komutları

Terminal'de çalıştır:
```bash
# Dosyaların varlığını kontrol et
cd "C:\Users\nhtur\Local Sites\petcare\app\public\wp-content\themes\petcare-wp-theme"

echo "=== JavaScript ==="
ls -lh assets/js/hero-interactive.js

echo "=== CSS Compiled ==="
grep -c "c-hero-interactive" assets/css/main.css

echo "=== Dog PNGs ==="
ls -lh assets/hero/dogs/*.png 2>/dev/null || echo "NONE FOUND"

echo "=== Item PNGs ==="
ls -lh assets/hero/items/*.png 2>/dev/null || echo "NONE FOUND"
```

---

## Beklenen Console Çıktısı (Tamamen Çalışıyorsa)

```
HeroInteractive initialized
Dog images found: {sad: true, neutral: true, happy: true}
Floating items found: 6
Changing dog state: sad -> neutral
  ✓ neutral is now ACTIVE
  ✗ sad is now INACTIVE
  ✗ happy is now INACTIVE
Changing dog state: neutral -> happy
  ✓ happy is now ACTIVE
  ✗ sad is now INACTIVE
  ✗ neutral is now INACTIVE
```

**2 saniye sonra neutral, 4 saniye sonra happy olmalı!**

---

## Destek

Hala çalışmıyorsa, console çıktısını paylaşın:
1. Browser console'u aç (F12)
2. Sayfayı yenile (Ctrl+Shift+R)
3. Tüm console çıktısını kopyala
4. Hata mesajlarını (kırmızı) özellikle not et

**Gerekli bilgiler:**
- Browser versiyonu (Chrome/Firefox/Safari)
- Console çıktısı (tamamı)
- Network tab'da 404 hatası var mı?
- Manuel test çalıştı mı? (Adım 7)
