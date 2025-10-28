# PetCare Static Site - Netlify Deployment

Bu klasör, WordPress sitenizin GÜNCEL statik HTML versiyonunu içerir.

## İçerik

- **Homepage**: `/` veya `/homepage` (index.html)
- **About Us**: `/about-us/`
- **Our Services**: `/our-services/`
- **Trainers**: `/trainers/`
- **Caretakers**: `/caretakers/`
- **Careers**: `/careers/`
- **Service Area**: `/service-area/`
- **Blog**: `/blog/`
  - Service Dog Benefits: `/blog/service-dog-benefits/`
  - Dog Training Signs: `/blog/dog-training-signs/`
  - Exotic Pet Care Guide: `/blog/exotic-pet-care-guide/`

## Yeni Eklenenler

✅ **Caretakers sayfası** eklendi
✅ **3 Blog postu** eklendi
✅ **Video dosyaları** (dog.mp4 ve diğerleri) eklendi

## Netlify'a Yükleme

### Yöntem 1: Netlify Drop (Sürükle-Bırak) - ÖNERİLEN

1. [Netlify](https://app.netlify.com/) hesabınıza giriş yapın
2. "Add new site" > "Deploy manually" seçin
3. Bu `dist-new` klasörünün **TAMAMINI** sürükleyip bırakın
4. Netlify otomatik olarak siteyi deploy edecek

### Yöntem 2: Netlify CLI

```bash
# Netlify CLI'yi kurun (eğer yoksa)
npm install -g netlify-cli

# Netlify'a giriş yapın
netlify login

# Bu dizinden deploy edin
cd dist-new
netlify deploy --prod
```

## Domain Ayarları

Netlify'da siteniz yayınlandıktan sonra:

1. Site settings > Domain management'a gidin
2. "Add custom domain" butonuna tıklayın
3. `fastwix.co.uk` domain'inizi ekleyin
4. Netlify size DNS kayıtlarını gösterecek
5. Domain sağlayıcınızda bu DNS kayıtlarını ekleyin

## URL Yapısı

Netlify'da deploy edildikten sonra:

- **Ana sayfa**: `https://fastwix.co.uk/` veya `https://fastwix.co.uk/homepage`
- **Our Services**: `https://fastwix.co.uk/our-services/`
- **Caretakers**: `https://fastwix.co.uk/caretakers/`
- **Blog Post Örnek**: `https://fastwix.co.uk/blog/service-dog-benefits/`
- **Diğer sayfalar**: `https://fastwix.co.uk/[sayfa-adi]/`

## Notlar

- Bu statik bir site olduğu için formlar ve dinamik özellikler çalışmayacak
- Navigasyon ve linkler düzgün çalışacak
- Tüm CSS, JS, görseller ve **videolar** dahil edilmiştir
- Kaynak WordPress sitesine hiçbir zarar verilmemiştir

## Sorun Giderme

Eğer sayfalar açılmıyorsa:

1. Netlify'da "Site settings" > "Build & deploy" > "Post processing" bölümünden "Pretty URLs" seçeneğini aktif edin
2. `netlify.toml` dosyasının mevcut olduğundan emin olun
3. Browser cache'inizi temizleyin
