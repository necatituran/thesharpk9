# SCSS Dosya Rehberi

Bu rehber, projedeki SCSS dosyalarinin ne is yaptigini hic deneyimi olmayan birine anlatir gibi aciklar. Her bolumde dosyanin genel amaci, kullandigi onemli siniflar/mixinler ve gunluk hayattan benzetmeler bulunur.

---

## `assets/scss/abstracts/_variables.scss`

- **Genel Amac:** Tum sitenin renk, yazi boyutu, golge ve bosluk ayarlarini tek yerde toplayan kontrol paneli.
- **Nasil Dusunmeli?** Evinizdeki elektrik panosu gibi: lambalari (renkleri), buzdolabini (yazi tiplerini) buradan kontrol edersiniz.
- **One Cikan Bolumler:**
  - `:root { ... }` icindeki degiskenler (`--primary`, `--text-base` gibi) sitenin geri kalaninda kullanilan hazir ayarlardir.
  - Renkler "kil, krem, yesil" gibi sicak tonlara gore gruplanir; boylece farkli sayfalarda ayni hissi yakalamak kolaylasir.
  - Yazi boyutlari `clamp` fonksiyonu ile tanimlidir; ekran kuculunce metinler de otomatik kuculur.
  - `--elevation-medium` gibi golge paketleri, kartlara yumusak 3D hissi veren hazir kutu efektleridir.
- **Ozet:** Tasarimcilarin "Bu butonun rengi ne olsun?" sorusunu tek satirda cozmesini saglayan basvuru defteri.

---

## `assets/scss/abstracts/_mixins.scss`

- **Genel Amac:** Sik kullanilan gorsel efektleri ve davranislari "tarif" olarak saklayip istenen yerde tekrar kullanmak.
- **Nasil Dusunmeli?** Sutlu kahvenin tarifini bilirsiniz; her seferinde adimlar aynidir. Mixins de "clay yuzeyi hazirla, sonra parlat" gibi tarifleri kopyala-yapistir yapmadan uygulamaya yarar.
- **One Cikan Tarifler:**
  - `@mixin clay-surface` ve `@mixin clay-elevation(...)`: Kartlara kil heykel gibi yumusak kabariklik verir.
  - `@mixin clay-interactive`: Hover (uzerine gelme), fokus ve tiklama durumlarinda butonun nasil davranacagini tarif eder.
  - `@mixin btn-primary`, `btn-secondary`, `btn-ghost`: Uc farkli buton stili icin hazir paketler.
  - `@mixin breakpoint('md') { ... }`: "Bu kod sadece tablet ve uzeri ekranlarda calissin" demenin kisa yolu.
  - `@mixin fade-in`, `@mixin slide-in-left`: Animasyon baslatmak icin hazir dugmeler.
- **Ozet:** "Butonlar hep ayni stilde olsun" veya "Kartlara hafif golge ver" gibi tekrar eden isleri tek cumlede cozmenizi saglayan yardimci.

---

## `assets/scss/base/_reset.scss`

- **Genel Amac:** Tarayicilarin varsayilan (ve cogu zaman uyumsuz) ayarlarini sifirlamak.
- **Nasil Dusunmeli?** Yeni boya yapmadan once duvari zimparalamak gibi. Once zemini duzlestiriyoruz.
- **One Cikan Kurallar:**
  - Tum elementlerde `box-sizing: border-box;` kullanilir, boylece genislik hesaplari daha ongorulebilir olur.
  - `margin` ve `padding` sifirlanir; gercek bosluklar `_typography.scss` gibi dosyalarda yeniden tanimlanir.
  - Gorsel turundeki etiketler (`img`, `video`...) blok halinde davranir ve tasmaz.
  - `:focus-visible` odak halkasi altin tonlarinda belirgin bir cerceve olarak gorunur; erisilebilirlik icin onemlidir.
- **Ozet:** Siteye baslamadan once "sifirdan tertemiz" bir sayfa olusturur.

---

## `assets/scss/base/_typography.scss`

- **Genel Amac:** Paragraflar, basliklar, listeler ve baglantilarin nasil gorunecegini belirlemek.
- **Nasil Dusunmeli?** Kitap yazmaya baslamadan once font ve satir araligini ayarlamak gibi.
- **One Cikan Basliklar:**
  - `body` icinde temel yazi tipi, renk ve okunabilirlik ayarlari yapilir.
  - `h1`-`h6` basliklari icin guclu bir hiyerarsi olusturulur; hepsi ayni yazi ailesinden ama farkli boyutta.
  - `.lead`, `.small` gibi siniflar ozel paragraf tonlari sunar.
  - Baglantilar (`a`) uzerine gelince alt cizgisi kalinlasir; bu da kullaniciya "burada tiklanabilir bir sey var" hissi verir.
  - Blockquote, tablo ve kod blogu gibi icerikler icin estetigi saglayan cerceveler ve altyapilar vardir.
  - `.text-center`, `.font-bold`, `.truncate-2` gibi yardimci siniflar hizli stil vermeyi saglar.
- **Ozet:** Yazilarin "derli toplu tasarim makyaji" burada yapilir.

---

## `assets/scss/layout/_responsive.scss`

- **Genel Amac:** Farkli ekran boyutlarina gore kolon duzenlerini ve grid davranisini yonetmek.
- **Nasil Dusunmeli?** Origami kagidini katlar gibi: Ayni icerigi telefon, tablet ve masaustunde farkli sekilde katlarsiniz.
- **One Cikan Yapitlar:**
  - `:root` icinde `--bp-sm`, `--bp-md` gibi kirilim degerleri bulunur; hangi genislikte hangi duzenin devreye girecegi burada belirlenir.
  - `.l-grid--cols-3`, `.l-grid--md-2` gibi siniflar grid kolon sayisini ayarlar. HTML'e sadece sinif ekleyerek duzeni degistirmeye olanak verir.
  - `.u-col-span-6`, `.u-col-md-span-4` siniflari tek bir kartin grid icinde kac sutun kaplayacagini belirtir.
  - `@media (max-width: var(--bp-md)) { .l-grid--md-stack { ... } }` gibi siniflar genis ekranda yan yana duran bloklari kucuk ekranda alt alta dizer.
- **Ozet:** Icerigi lego parcasi gibi istediginiz duzende tasimaniza yardim eden kurallar.

---

## `assets/scss/components/_animated-gradient.scss`

- **Genel Amac:** Sayfanin belirli bolumlerine canli, hareketli arka planlar eklemek.
- **Nasil Dusunmeli?** Duvara yansitilan bir projektor gibi; yavas hareket eden isiklar ortama enerji katar.
- **One Cikan Noktalar:**
  - `.animated-gradient` sinifi yesil tonlu, hafif hareketli bir degrade olusturur.
  - `::before` ve `::after` katmanlari parlama ve film grenine benzer doku ekler; arka plan duz gorunmez.
  - `.animated-gradient.theme-cream` varyasyonu ayni efekti krem tonlarinda sunar; tema uyumunu korur.
- **Ozet:** Hero gibi onemli alanlara "premium" his veren animasyonlu fonlar saglar.

---

## `assets/scss/components/_hero-interactive.scss`

- **Genel Amac:** Ana sayfanin ust kismini 3D video karti ve animasyonlarla canlandiran hero bolumunu tasarlar.
- **Nasil Dusunmeli?** Vitrin duzenlemek gibi: Ilk karsilasmada dikkat cekmek icin isik, hareket ve duzen birlikte kullanilir.
- **One Cikan Bolumler:**
  - `.c-hero-interactive` kok sinif iki sutunlu duzen kurar: sol tarafta metin, sagda video karti.
  - Pseudo-elementler (`::before`, `::after`) geceyi andiran koyu zemin ve hafif noise dokusu ekler.
  - `&__title`, `&__subtitle`, `&__ctas` sirasiyla animasyonla ekrana gelir; ziyaretci icerigi adim adim okur.
  - `&__video-card` icinde 3D kart efekti, parlama cizgisi ve video oynatici duzeni bulunur.
  - Alt kisimdaki "istatistik kapsulleri" veya "guven rozeti" gibi detaylar hazir sablonlarla guven hissi yaratir.
  - `@media` bloklari ile tablet ve mobilde duzen tek kolona iner, video ustte metin altta gorunur.
  - `@media (prefers-reduced-motion: reduce)` bolumu animasyonlari kapatarak daha sade bir deneyim sunar.
- **Ozet:** Ilk izlenimi guclu tutmak icin hazirlanmis sinematik bir sahne.

---

## `assets/scss/components/_service-cards.scss`

- **Genel Amac:** Hizmetleri anlatan kartlari dort katmanli (ust bolum, video, icerik, dugme) 3D kil tasarimina kavusturmak.
- **Nasil Dusunmeli?** Bir pastanin katlari gibi: Ustte yesil bir kapak, ortada video, altta krem aciklama ve en altta altin renkli cagrı dugmesi var.
- **One Cikan Yapilar:**
  - `.service-card` ana kapsayicidir; hover olunca hafif yukari kalkar ve golgeler derinlesir.
  - `.service-card__top`: Yesil degrade baslik alani, isik vuruyormus gibi parlaklik efekti tasir.
  - `.service-card__video-wrapper`: Videoyu cerceveleyen alan; uzerine seffaf parlama ekler.
  - `.service-card__content`: Baslik, ozet ve ikonlari krem arka plan uzerinde siralar.
  - `.service-card__learn-more`: Altin renkli dugme; uzerine gelince daha canli gorunur.
  - Varyant siniflar (`--featured`, `--compact` gibi) karti farkli senaryolara gore ayarlar.
  - `@keyframes shimmer`: Yukleme veya vurgulama durumlarinda kullanilan parlama animasyonu.
  - Erişilebilirlik (`:focus-visible`) klavye kullanicilarina belirgin cerceve sunar.
- **Ozet:** "Hizmetlerimiz" bolumunde video ve metni bir araya getirip aksiyon dugmesini vurgulayan zengin bir kart sablonu.

---

## `assets/scss/sections/_bento-grid.scss`

- **Genel Amac:** Birden fazla ozelligi "bento kutusu" gibi farkli boyutlarda kartlara dagitan kapsamli bolum.
- **Nasil Dusunmeli?** Piknik sepetini hayal edin; her kapta farkli ama uyumlu yiyecekler var. Bu dosya da farkli icerikleri tek gridde toplar.
- **One Cikan Bolumler:**
  - `.bento-features`: Tum bolumu saran konteyner. Arkadaki animasyonlu degrade, sayfaya hafif hareket katar.
  - `.bento-grid`: 12 sutunlu grid sistemi kullanir; kartlarin yuksekliklerini ayarlayarak asimetrik ama dengeli bir duzen olusturur.
  - `.bento-card`: Her kartta kil golgesi, parlama (`::before`) ve renkli kenar (ornek `.bento-card--primary`) gibi katmanlar bulunur.
  - Kart icindeki baslik (`__title`), aciklama (`__text`), ikon kapsulu (`__icon-wrapper`) gibi alt parcalar net isimlendirilmis.
  - Etkilesim detaylari: Kartin uzerine gelince yavasca yukselir, ikonlar yukari ziplar (`@keyframes iconFloat`), sayaclar artar (`.bento-counter`).
  - Ozel kart tipleri: `--spotlight`, `--testimonial`, `--cta` gibi modifierlar kartin boyutunu ve arka planini degistirir.
  - Responsive ve `prefers-reduced-motion` bolumleri her cihazda ve tercih ayarinda tutarli davransin diye eklenmis.
- **Ozet:** Buyuk bir "ozellik vitrini" olusturmak icin kullanilan en kapsamli SCSS dosyalarindan biri.

---

## `assets/scss/components/_services.scss`

- **Genel Amac:** Projede kullanilmayan (bastaki yorumda belirtilmis) eski bir hizmetler gridi.
- **Nasil Dusunmeli?** Garajda saklanan yedek esya gibi. Su anda aktif degil ama gerekirse tekrar kullanilabilir.
- **One Cikan Yapilar:**
  - `.services__grid`: Basit bir grid yapisi; ekran genisledikce kolon sayisi artar (1 -> 2 -> 4).
  - `.services__card`: Koyu cam efektli kart; hover olunca yukari cikar.
  - `.services__cta`: Altin renkli, kapsul seklinde bir buton.
- **Ozet:** Yeni tasarimlar devreye girmeden onceki temel "hizmetler" bolumu; gelecekte geri donmek gerekirse referans olabilir.

---

## Nasil Kullanilir?

1. **Yeni stil eklemeden once** `_variables.scss` ve `_mixins.scss` dosyalarina bakin. Ihtiyaciniz olan renk veya efekt muhtemelen zaten tanimli.
2. **Buyuk bir bolum tasarlarken** ilgili layout dosyasini (`_hero-interactive.scss`, `_bento-grid.scss`, `_service-cards.scss`) inceleyip hazir siniflari kullanin veya genisletin.
3. **Mobil uyum** icin `_responsive.scss` icindeki siniflari HTML'e ekleyin; ekstra medya sorgusu yazmaniza gerek kalmasin.
4. **Erisilebilirlik ve performans** bolumlerini (ornegin `prefers-reduced-motion`) kopyalayip yeni bilesenlere de eklemek deneyimi tutarli kilacaktir.

---

## Sozluk

- **BEM (Block Element Modifier):** `.service-card__title` gibi iki alt cizgi (`__`) kullanan isimlendirme; hangi parcinin hangi bloga ait oldugunu gosterir.
- **Claymorphism:** Kil gibi yumusak golgelerle 3D gorunum veren tasarim stili.
- **Gradient:** Renk gecisi. Tek renk yerine iki renk arasinda yumusak gecis yapar.
- **Mixin:** SCSS'te tekrar eden kodu bir paket olarak saklama yontemi; "hazir tarif" gibi dusunebilirsiniz.
- **Prefers Reduced Motion:** Kullanici isletim sisteminde "animasyonlari azalt" secenegini acmissa bu bilgi ile animasyonlar kapatilir veya hafifletilir.

Bu rehberi referans alarak tema icindeki SCSS yapilarini hizla kavrayabilir ve yeni eklemeler yaparken mevcut duzenle uyum saglayabilirsiniz.
