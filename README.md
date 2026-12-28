# Yemekhane: Haftalık Menü ve Yemek Puanlama Sistemi

Yemekhanede yemek yiyen öğrenciler için haftalık menüyü yayınlayan ve her yemeğe tekil olarak 1–5 arası puan verilmesini sağlayan web aracı.

Canlı site: https://yemekhane-lime.vercel.app/kayit.php

## Özellikler
- Haftalık yemek menüsünü sitede yayınlama
- Öğrencilerin yemeklere 1–5 arasında puan verebilmesi
- Her öğrencinin aynı yemeğe yalnızca bir kez puan verebilmesi
- Yemek bazlı ortalama puan takibiyle beğenilmeyen yemekleri tespit etme ve israfı azaltmaya yardımcı olma

## Kullanım
1. Siteyi tarayıcıda açın (internet bağlantısı gerekir).
2. Kayıt sayfasından (`kayit.php`) hesap oluşturun.
3. Haftalık menüdeki yemekleri inceleyin.
4. Yemeğe 1–5 arasında puanınızı verin (aynı yemeğe ikinci kez puan verilemez).

## Puanlama ve Kural Mantığı
- Üye tanımlama: Her öğrenci bir `uye_id` ile temsil edilir.
- Puan aralığı: `puan` değeri 1 ile 5 arasında tutulur.
- Tekil oy kuralı: `UNIQUE(uye_id, yemek_id)` kısıtı ile aynı öğrencinin aynı yemeğe birden fazla puan eklemesi engellenir.
- Ortalama puan: Yemeğin beğeni puanı, verilen tekil puanların ortalaması olarak takip edilir.

## Veri
Aşağıdaki menü ve puan bilgileri projede kullanılabilecek örnek verilerdir; gerçek yemekhane verisi değildir.

Örnek tablo yapısı ve içerik:
```text
puanlar (uye_id, yemek_id, puan) · UNIQUE(uye_id, yemek_id)
Pazartesi · Mercimek çorbası, tavuk sote, pilav · ort. 4,1
Salı · Ezogelin, kuru fasulye, pilav · ort. 4,6
```

## Neden tekil oy kısıtı önemli?
Haftalık menü yalnızca panoya asıldığında hangi yemeğin beğenildiğini ölçmek zorlaşır ve israf artar. Ancak bir öğrenci aynı yemeğe birden fazla puan verebilirse ortalama değerler yanıltıcı olur ve menü planlaması hatalı veriye dayanır. `UNIQUE(uye_id, yemek_id)` kısıtı, her öğrenciye yemek başına tek oy hakkı tanıyarak puanlamanın güvenilir kalmasını sağlar.

## Sınırlamalar
- Verilen menü ve ortalama puanlar örnek amaçlıdır; gerçek sonuçlar yeterli sayıda öğrenci oyu toplandıktan sonra değerlendirilmelidir.
- Kayıt aşamasında okul/öğrenci doğrulaması yapılmıyorsa aynı kişi farklı hesaplar açarak birden fazla oy verebilir.
- Ortalama puan tek başına porsiyon, sıcaklık, servis yoğunluğu veya besin/alerjen dengesini yansıtmaz; menü değişikliklerinde yemekhane yönetiminin değerlendirmesi esas alınmalıdır.
  
