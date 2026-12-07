<?php
defined('ABSPATH') || exit;

/** İkinci grup içerik (Aralık 2026): Balıklıgöl yakını otel, SSS ve 5 rehber yazısı. diib_tr_guides() ile birleştirilir. */
function diib_tr_guides_2() {
    $wa = '<a href="https://wa.me/905052296263">WhatsApp</a>';
    return [
        ['type' => 'page', 'slug' => 'balikligol-yakini-otel', 'title' => 'Balıklıgöl Yakınında Tarihi Taş Konak Otel',
            'excerpt' => 'Balıklıgöl’e yürüme mesafesinde, 175 yıllık taş konakta 11 odalı butik otel. Oda tipleri, başlangıç fiyatları ve rezervasyon.',
            'seo_title' => 'Balıklıgöl Yakını Otel | 175 Yıllık Taş Konak – Diib House',
            'seo_desc' => 'Balıklıgöl’e yürüme mesafesinde 175 yıllık taş konakta butik otel. 11 oda, klima ve özel banyo, güncel başlangıç fiyatları. WhatsApp’tan rezervasyon.',
            'content' => diib_en_blocks([
                ['p', 'Şanlıurfa’ya gelen herkesin ilk durağı Balıklıgöl. Diib House, gölün birkaç dakika yürüme mesafesinde, sit alanı içindeki 175 yıllık bir taş konakta. Sabah gölü kalabalık başlamadan gezebilir, akşam çarşıdan yürüyerek odanıza dönebilirsiniz.'],
                ['h2', 'Neden Balıklıgöl yakınında kalmalı?'],
                ['ul', [
                    '<strong>Her şey yürüme mesafesinde:</strong> Balıklıgöl, Halil-ür Rahman Camii, 300 yıllık cami, tarihi çarşılar, Gümrük Hanı ve Arkeoloji Müzesi.',
                    '<strong>Taksiye daha az ihtiyaç:</strong> Eski şehri gezmek için araca gerek yok. Göbeklitepe’ye otelden araçla yaklaşık 25–30 dakika.',
                    '<strong>Akşamları rahat dönüş:</strong> Sıra gecesinden ya da akşam yemeğinden sonra yürüyerek dönebilirsiniz.',
                ]],
                ['h2', 'Odalarımız ve başlangıç fiyatları'],
                ['p', 'Fiyatlar her gün online rezervasyon sistemimizden güncellenir ve gecelik başlangıç fiyatıdır; tarihe göre değişir.'],
                ['html', '[diib_rooms_prices]'],
                ['ul', [
                    'Odalar 25–35 m²; hepsinde özel banyo ve klima var.',
                    'Kesme taş duvarlar ve tonozlu tavanlar.',
                    'TV yok; sessiz, aile işletmesi bir otel.',
                    'Kahvaltı servisimiz yok, çünkü Urfa’nın kahvaltısı sokakta. <a href="{{trpost:urfada-kahvalti-nerede-yapilir}}">Kahvaltı önerilerimiz</a>.',
                    'Giriş 14:00, çıkış 11:00.',
                ]],
                ['h2', 'Ulaşım ve otopark'],
                ['p', 'Otelimiz eski şehrin dar sokaklarında. Cadde üstünde park yeri var, yoğun günlerde yakındaki otoparkı kullanabilirsiniz. Havalimanı ve otogardan nasıl geleceğinizi <a href="{{trpost:sanliurfa-havalimani-ve-otogardan-otele-ulasim}}">ulaşım rehberimizde</a> anlattık.'],
                ['h2', 'Rezervasyon'],
                ['p', 'Tarihlerinizi ve kişi sayınızı '.$wa.'’tan yazın ya da bizi arayın (+90 505 229 62 63); resepsiyonumuz müsaitliği ve fiyatı hemen onaylar. Tüm oda fotoğrafları için <a href="{{tr:rooms}}">odalar sayfamıza</a> göz atın.'],
            ])],
        ['type' => 'page', 'slug' => 'sikca-sorulan-sorular', 'title' => 'Sıkça Sorulan Sorular',
            'excerpt' => 'Giriş ve çıkış saatleri, kahvaltı, otopark, havalimanı transferi, odalar ve rezervasyon hakkında sık sorulan sorular.',
            'seo_title' => 'Sıkça Sorulan Sorular | Diib House Otel Şanlıurfa',
            'seo_desc' => 'Diib House hakkında sık sorulanlar: giriş 14:00, çıkış 11:00, kahvaltı, otopark, havalimanı transferi, oda tipleri ve WhatsApp ile rezervasyon.',
            'content' => diib_en_blocks([
                ['h2', 'Giriş ve çıkış saatleri nedir?'],
                ['p', 'Giriş 14:00’ten itibaren, çıkış 11:00’e kadar. Erken gelirseniz valizlerinizi bırakıp şehri gezmeye başlayabilirsiniz.'],
                ['h2', 'Kahvaltı var mı?'],
                ['p', 'Kahvaltı servisimiz yok. Urfa’nın kahvaltı kültürü çok zengin ve otelimize yürüme mesafesinde uygun fiyatlı yerler var. <a href="{{trpost:urfada-kahvalti-nerede-yapilir}}">Urfa’da kahvaltı önerilerimiz</a>.'],
                ['h2', 'Otopark var mı?'],
                ['p', 'Otelimizin önünde özel otopark yok. Cadde üstünde park yerleri var, yoğun günlerde yakındaki otoparka park edebilirsiniz.'],
                ['h2', 'Havalimanı servisiniz var mı?'],
                ['p', 'Havalimanı servisimiz yok, ancak bizi ararsanız transfer için fiyat bilgisi verebiliriz. Otogardan ya da otele gelirken taksinizi de biz ayarlayabiliriz. Ayrıntılar <a href="{{trpost:sanliurfa-havalimani-ve-otogardan-otele-ulasim}}">ulaşım rehberimizde</a>.'],
                ['h2', 'Otel Balıklıgöl’e ne kadar uzak?'],
                ['p', 'Balıklıgöl’e birkaç dakikalık yürüme mesafesindeyiz. Tarihi çarşılar ve 300 yıllık cami de yürüme mesafesinde.'],
                ['h2', 'Odalarda neler var?'],
                ['p', 'Odalarımız 25–35 m²; her odada özel banyo ve klima var. TV yok; tarihi taş konakta sessiz bir konaklama sunuyoruz.'],
                ['h2', 'Hangi oda tipleri var?'],
                ['p', 'Standart çift kişilik oda, 3 kişilik oda, 4 kişilik aile odası, 6 kişilik geniş aile odası ve çift kişilik hamamlı taş oda. Toplam 11 odamız var. <a href="{{tr:rooms}}">Odaları ve fiyatları görün</a>.'],
                ['h2', 'Nasıl rezervasyon yapabilirim?'],
                ['p', 'Sitedeki fiyatlar her gün online rezervasyon sistemimizden güncellenen başlangıç fiyatlarıdır. Tarihlerinizi '.$wa.'’tan yazın ya da +90 505 229 62 63’ü arayın; resepsiyonumuz müsaitliği ve fiyatı onaylar.'],
                ['h2', 'Sıra gecesi ayarlayabilir misiniz?'],
                ['p', 'Evet, iş ortağımız Sıra Gecesi Evi’ni öneriyoruz ve rezervasyon için yardımcı oluyoruz. <a href="{{trpost:urfa-sira-gecesi-rehberi}}">Sıra gecesi rehberimiz</a>.'],
                ['h2', 'Göbeklitepe’ye nasıl giderim?'],
                ['p', 'Otelimizden araçla yaklaşık 25–30 dakika. Taksi, kiralık araç, tur ve belediye otobüsü seçenekleri için <a href="{{trpost:gobeklitepeye-nasil-gidilir}}">Göbeklitepe ulaşım yazımıza</a> bakın.'],
            ])],
        ['type' => 'page', 'slug' => 'sanliurfa-hamamli-otel', 'title' => 'Şanlıurfa’da Hamamlı Oda: Tarihi Taş Konakta Hamamlı Taş Oda',
            'excerpt' => 'Diib House’un hamamlı taş odası: taş duvarlı yatak alanı ve geleneksel hamam bölümü bulunan çift kişilik oda, Balıklıgöl’e yürüme mesafesinde.',
            'seo_title' => 'Şanlıurfa Hamamlı Otel Odası | Tarihi Taş Konak – Diib House',
            'seo_desc' => 'Şanlıurfa’da hamamlı oda arıyorsanız: 175 yıllık taş konakta geleneksel hamam bölümü olan çift kişilik oda. Balıklıgöl’e yürüme mesafesi, güncel fiyat.',
            'content' => diib_en_blocks([
                ['p', 'Şanlıurfa’da odasında hamam bulunan otel az. Diib House’un <strong>Hamamlı Taş Oda</strong>’sı, taş duvarlı yatak alanının yanında geleneksel bir hamam bölümü olan çift kişilik bir oda. Konakta bu tipte yalnızca bir oda var.'],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/hamamli-1.jpg')) . '" alt="Hamamlı taş odanın yatak alanı" loading="lazy"></figure>'],
                ['h2', 'Odanın özellikleri'],
                ['ul', [
                    'Çift kişilik; en fazla 2 kişi.',
                    'Geleneksel hamam bölümü ve odaya ait özel banyo.',
                    '175 yıllık konağın kesme taş duvarları ve tonoz tavanı.',
                    'Klima var, TV yok; sessiz bir konaklama için.',
                ]],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/hamamli-2-682x1024.jpg')) . '" alt="Taş duvarlı hamam bölümü" loading="lazy"></figure>'],
                ['h2', 'Güncel başlangıç fiyatı'],
                ['html', '[diib_rooms_prices rooms="hamamli-tas-oda"]'],
                ['p', 'Fiyat her gün online rezervasyon sistemimizden güncellenir ve gecelik başlangıç fiyatıdır.'],
                ['h2', 'Konum'],
                ['p', 'Konak sit alanı içinde, Balıklıgöl’e birkaç dakikalık yürüme mesafesinde. Tarihi çarşılar ve 300 yıllık cami de yürüyerek ulaşılacak yakınlıkta.'],
                ['h2', 'Bilmeniz gerekenler'],
                ['ul', [
                    'Giriş 14:00, çıkış 11:00.',
                    'Kahvaltı servisimiz yok; <a href="{{trpost:urfada-kahvalti-nerede-yapilir}}">kahvaltı önerilerimiz</a>.',
                    'Hamam bölümünün kullanımıyla ilgili sorularınızı rezervasyon sırasında resepsiyona sorabilirsiniz.',
                ]],
                ['p', 'Tek oda olduğu için tarihlerinizi erken sormanızı öneririz: '.$wa.'’tan yazın ya da +90 505 229 62 63’ü arayın. <a href="{{tr:rooms}}hamamli-tas-oda">Odanın tüm fotoğrafları</a>.'],
            ])],
        ['type' => 'page', 'slug' => 'sanliurfa-aile-oteli', 'title' => 'Şanlıurfa’da Aile Oteli: 3, 4 ve 6 Kişilik Aile Odaları',
            'excerpt' => 'Balıklıgöl’e yürüme mesafesinde, sessiz bir aile işletmesi: 3, 4 ve 6 kişilik odalar, güncel fiyatlar ve aileler için pratik bilgiler.',
            'seo_title' => 'Şanlıurfa Aile Oteli | 4 ve 6 Kişilik Aile Odası – Diib House',
            'seo_desc' => 'Şanlıurfa’da aile oteli: Balıklıgöl’e yürüme mesafesinde taş konakta 3, 4 ve 6 kişilik aile odaları. Klima, özel banyo, sessiz ortam ve güncel fiyatlar.',
            'content' => diib_en_blocks([
                ['p', 'Diib House bir aile işletmesi ve misafirlerimizin en çok söylediği şey konağın sessizliği. Kalabalık aileler ya da birlikte seyahat eden gruplar, ayrı odalara bölünmeden aynı odada kalabiliyor.'],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/genis-aile-4-768x1024.jpg')) . '" alt="Geniş aile odasında birden fazla yatak" loading="lazy"></figure>'],
                ['h2', 'Aile odalarımız'],
                ['ul', [
                    '<strong>3 kişilik oda</strong> (konakta 4 oda): tek çocuklu aileler ve üç kişilik gruplar için.',
                    '<strong>4 kişilik aile odası</strong> (1 oda): dört kişilik aileler için.',
                    '<strong>6 kişilik aile odası</strong> (1 oda): altı kişiye kadar geniş aileler ve gruplar için.',
                ]],
                ['html', '[diib_rooms_prices rooms="uc-kisilik-oda,aile-odasi,genis-aile-odasi"]'],
                ['p', 'Fiyatlar her gün online rezervasyon sistemimizden güncellenir ve gecelik başlangıç fiyatıdır. Yatak düzeni odadan odaya değişir; çocuk yatağı ya da yatak düzeniyle ilgili isteklerinizi rezervasyon sırasında sorun.'],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/aile-1-683x1024.jpg')) . '" alt="Dört kişilik aile odasında yataklar ve duvar halısı" loading="lazy"></figure>'],
                ['h2', 'Aileler için neden uygun?'],
                ['ul', [
                    '<strong>Sessiz:</strong> Kalın taş duvarlar dış sesi keser; odalarda TV yok.',
                    '<strong>Yürüme mesafesi:</strong> Balıklıgöl’de balıkları beslemek, çarşıda dolaşmak ve akşam yemeği birkaç dakikalık yürüyüş.',
                    '<strong>Her odada:</strong> Klima ve odaya ait özel banyo; odalar 25–35 m².',
                ]],
                ['h2', 'Bilmeniz gerekenler'],
                ['ul', [
                    'Giriş 14:00, çıkış 11:00.',
                    'Kahvaltı servisimiz yok; çevredeki kahvaltı salonları aileler için de pratik. <a href="{{trpost:urfada-kahvalti-nerede-yapilir}}">Önerilerimiz</a>.',
                    'Cadde üstünde park yeri var, yoğun günlerde yakındaki otoparkı kullanabilirsiniz.',
                    '4 ve 6 kişilik odalardan birer tane olduğu için tarihlerinizi erken sorun.',
                ]],
                ['p', 'Tarihlerinizi ve kişi sayınızı '.$wa.'’tan yazın ya da +90 505 229 62 63’ü arayın. Gezi planı için <a href="{{trpost:sanliurfa-3-gunluk-gezi-rotasi}}">3 günlük rotamız</a>.'],
            ])],
        ['slug' => 'halfeti-gezi-rehberi', 'title' => 'Halfeti Gezi Rehberi: Batık Şehir, Rumkale ve Tekne Turu',
            'excerpt' => 'Şanlıurfa’dan Halfeti’ye ulaşım, tekne turu, Rumkale, Savaşan Köyü ve karagül hakkında pratik bilgiler.',
            'seo_title' => 'Halfeti Gezi Rehberi: Batık Şehir ve Tekne Turu | Diib House',
            'seo_desc' => 'Şanlıurfa’dan Halfeti’ye nasıl gidilir? Tekne turu, Rumkale, batık Savaşan Köyü, karagül ve günübirlik gezi için ipuçları.',
            'content' => diib_en_blocks([
                ['p', 'Fırat’ın kıyısındaki Halfeti, Şanlıurfa gezisinin en sakin ve en fotojenik günü. Birecik Barajı’nın suları ilçenin büyük bölümünü kaplayınca ortaya “batık şehir” manzarası çıktı; bugün bu manzarayı tekneyle geziyorsunuz.'],
                ['h2', 'Halfeti’ye nasıl gidilir?'],
                ['p', 'Halfeti, Şanlıurfa merkezine yaklaşık 112 km uzaklıkta. Araçla yolculuk genelde 1,5–2 saat sürüyor. En rahatı kiralık araç ya da günübirlik tur; sabah erken çıkarsanız akşam Urfa’ya dönebilirsiniz.'],
                ['h2', 'Tekne turu'],
                ['p', 'Halfeti’nin olmazsa olmazı tekne turu. Turlar rotaya göre yaklaşık 1,5–2 saat sürüyor ve genelde şu noktalara uğruyor:'],
                ['ul', [
                    '<strong>Rumkale:</strong> Fırat’a bakan tepedeki, birçok medeniyete ev sahipliği yapmış kale.',
                    '<strong>Savaşan Köyü:</strong> Büyük bölümü sular altında kalan köy; sudan yükselen cami minaresi Halfeti’nin simgesi.',
                    '<strong>Eski Halfeti’nin taş evleri</strong> ve kıyıdaki manzara.',
                ]],
                ['h2', 'Karagül'],
                ['p', 'Halfeti, kendine has siyah gülüyle de tanınıyor. Gülleri görmek istiyorsanız ilkbahar ve sonbaharın sonu iyi zamanlar.'],
                ['h2', 'İpuçları'],
                ['ul', [
                    'Tekne saatlerini ve hava durumunu gitmeden önce teyit edin.',
                    'Yazın öğle sıcağı yorucu; sabah ya da öğleden sonra geç saatlerde tekneye binin.',
                    'Kıyıdaki restoranlarda Fırat balığı deneyebilirsiniz.',
                ]],
                ['h2', 'Nerede kalınır?'],
                ['p', 'Halfeti’yi günübirlik gezip Şanlıurfa’da kalmak, diğer günlerinizi Balıklıgöl ve Göbeklitepe’ye ayırmanızı kolaylaştırır. Diib House, Balıklıgöl’e yürüme mesafesinde 175 yıllık bir taş konak; <a href="{{tr:rooms}}">odalarımıza göz atın</a>. Halfeti’yi de içeren rota için <a href="{{trpost:sanliurfa-3-gunluk-gezi-rotasi}}">3 günlük Şanlıurfa rotamıza</a> bakın.'],
            ])],
        ['slug' => 'sanliurfa-muzeleri', 'title' => 'Şanlıurfa Arkeoloji ve Mozaik Müzesi: Ne Görülür?',
            'excerpt' => 'Balıklıgöl heykeli, Göbeklitepe buluntuları ve Amazon kraliçeleri mozaiği: Şanlıurfa Arkeoloji ve Haleplibahçe Mozaik Müzesi rehberi.',
            'seo_title' => 'Şanlıurfa Arkeoloji ve Mozaik Müzesi Rehberi | Diib House',
            'seo_desc' => 'Şanlıurfa Arkeoloji Müzesi ve Haleplibahçe Mozaik Müzesi’nde ne görülür? Balıklıgöl heykeli, Göbeklitepe buluntuları, Amazon mozaikleri ve ziyaret ipuçları.',
            'content' => diib_en_blocks([
                ['p', 'Göbeklitepe’yi anlamak için en iyi başlangıç, Balıklıgöl’ün hemen yakınındaki Şanlıurfa Arkeoloji ve Mozaik Müzesi. 2015’te açılan kompleks, Arkeoloji Müzesi ile Haleplibahçe Mozaik Müzesi’ni bir araya getiriyor.'],
                ['h2', 'Arkeoloji Müzesi'],
                ['p', 'Eserler kronolojik sırayla ve canlandırmalarla sergileniyor; Neolitik dönemden Osmanlı’ya kadar bölgenin tarihini adım adım izliyorsunuz.'],
                ['ul', [
                    '<strong>Balıklıgöl heykeli:</strong> Yaklaşık MÖ 9.500’e tarihlenen ve gerçek boyutlu en eski insan heykeli olarak bilinen eser.',
                    '<strong>Göbeklitepe ve Karahantepe buluntuları:</strong> Kazılardan çıkan özgün eserler ve T biçimli dikilitaşların canlandırması.',
                ]],
                ['h2', 'Haleplibahçe Mozaik Müzesi'],
                ['p', 'Roma dönemi villalarının zemin mozaikleri, bulundukları yerde büyük bir kubbenin altında korunuyor. En ünlüsü, savaşçı Amazon kraliçelerini av sahnesinde gösteren mozaik; Orfeus mozaiği de müzenin öne çıkan eserlerinden.'],
                ['h2', 'Ziyaret ipuçları'],
                ['ul', [
                    'Müzeyi Göbeklitepe’den önce görmek, alanda gördüklerinizi anlamayı çok kolaylaştırır.',
                    'İki müze için en az 2–3 saat ayırın; gezi güzergâhı uzun.',
                    'Güncel ziyaret saatleri, giriş ücreti ve Müzekart geçerliliği için muze.gov.tr’ye bakın.',
                ]],
                ['h2', 'Otelimizden ulaşım'],
                ['p', 'Müze, Balıklıgöl’ün yakınında, Haleplibahçe’de. Diib House’tan yürüyerek ya da kısa bir taksi yolculuğuyla ulaşabilirsiniz. Gün planı için <a href="{{trpost:sanliurfa-2-gunluk-gezi-rotasi}}">2 günlük</a> ve <a href="{{trpost:sanliurfa-3-gunluk-gezi-rotasi}}">3 günlük</a> rotalarımıza bakın; <a href="{{tr:rooms}}">odalarımız</a>.'],
            ])],
        ['slug' => 'sanliurfa-tarihi-carsilar', 'title' => 'Şanlıurfa Tarihi Çarşıları: Gümrük Hanı, Bedesten ve Bakırcılar',
            'excerpt' => 'Gümrük Hanı, Bedesten (Kazaz Pazarı), Sipahi Pazarı ve Bakırcılar Çarşısı: Balıklıgöl yanındaki tarihi çarşılarda ne yapılır, ne alınır?',
            'seo_title' => 'Şanlıurfa Tarihi Çarşıları ve Gümrük Hanı Rehberi | Diib House',
            'seo_desc' => 'Şanlıurfa’nın tarihi çarşıları: Gümrük Hanı, Bedesten (Kazaz Pazarı), Sipahi Pazarı ve Bakırcılar. Ne alınır, nerede mola verilir?',
            'content' => diib_en_blocks([
                ['p', 'Balıklıgöl’ün hemen yanında, yüzyıllardır aynı işi yapan esnafın dükkânlarıyla dolu bir çarşılar bölgesi var. Burası müze değil; bugün de alışverişin, çayın ve sohbetin döndüğü yaşayan bir çarşı.'],
                ['h2', 'Gümrük Hanı'],
                ['p', 'Kanuni Sultan Süleyman döneminde, 16. yüzyılda yapılan Gümrük Hanı, çarşının kalbi. Haşimiye Meydanı’ndaki hanın avlusunda çay, mırra ya da menengiç kahvesi içmek Urfa gezisinin vazgeçilmezi. Avlu sabahları kahvaltı için de güzel bir yer.'],
                ['h2', 'Bedesten (Kazaz Pazarı)'],
                ['p', 'Gümrük Hanı’nın hemen yanındaki Bedesten, renkli kumaşları, şalları ve yöresel kıyafetleriyle çarşının en canlı köşelerinden.'],
                ['h2', 'Sipahi Pazarı ve Bakırcılar Çarşısı'],
                ['ul', [
                    '<strong>Sipahi Pazarı:</strong> Kilimler, halılar ve eski eşyalar.',
                    '<strong>Bakırcılar Çarşısı:</strong> Ustaların bugün de bakır dövdüğü, çekiç seslerinin eksik olmadığı çarşı.',
                    'Kuyumcular, Kınacı ve Kunduracılar pazarları da aynı bölgede.',
                ]],
                ['h2', 'Ne alınır?'],
                ['ul', [
                    'İsot ve baharatlar',
                    'Bakır kaplar ve el işi ürünler',
                    'Şal, poşu ve yöresel kumaşlar',
                    'Kuruyemiş ve yöresel tatlılar',
                ]],
                ['h2', 'İpuçları'],
                ['ul', [
                    'Çarşı sabahları canlı, öğle sıcağında sakinleşir; yazın sabah gidin.',
                    'Fiyat sormak ve pazarlık etmek çarşı kültürünün parçası.',
                ]],
                ['p', 'Çarşılar Diib House’a yürüme mesafesinde. Kahvaltı için <a href="{{trpost:urfada-kahvalti-nerede-yapilir}}">önerilerimize</a>, yemek için <a href="{{trpost:sanliurfada-ne-yenir}}">Şanlıurfa’da ne yenir</a> yazımıza bakın; <a href="{{tr:rooms}}">odalarımız</a>.'],
            ])],
        ['slug' => 'urfaya-ne-zaman-gidilir', 'title' => 'Şanlıurfa’ya Ne Zaman Gidilir? Mevsim Mevsim Urfa',
            'excerpt' => 'Şanlıurfa’yı gezmek için en iyi ay hangisi? Mevsimlere göre sıcaklıklar, avantajlar ve ipuçları.',
            'seo_title' => 'Şanlıurfa’ya Ne Zaman Gidilir? En İyi Aylar | Diib House',
            'seo_desc' => 'Şanlıurfa’ya ne zaman gidilir? İlkbahar ve sonbahar en rahat dönem; yazın 38 °C’yi aşan sıcaklar, kışın tirit ve sakin şehir. Meteoroloji verileriyle rehber.',
            'content' => diib_en_blocks([
                ['p', 'Şanlıurfa’yı her mevsim gezebilirsiniz, ama hava gezinizi epey etkiler. Aşağıdaki sıcaklıklar Meteoroloji Genel Müdürlüğü’nün uzun dönem ortalamalarına dayanıyor.'],
                ['h2', 'İlkbahar (Mart–Mayıs): en rahat dönem'],
                ['p', 'Nisan’da ortalama en yüksek sıcaklık 22 °C civarında, Mayıs’ta 29 °C civarında. Göbeklitepe, Harran ve Halfeti gibi açık alanları gezmek için en uygun aylar. Halfeti’de karagül zamanı da bu dönem.'],
                ['h2', 'Yaz (Haziran–Ağustos): çok sıcak'],
                ['p', 'Temmuz ve Ağustos’ta ortalama en yüksek sıcaklık 38 °C’yi aşıyor ve neredeyse hiç yağmur yağmıyor. Yazın geliyorsanız açık alanları sabah erken gezin, öğle saatlerini müzede ya da serin taş konağınızda geçirin, akşamları Balıklıgöl ve çarşıların tadını çıkarın. Odalarımızın hepsinde klima var.'],
                ['h2', 'Sonbahar (Eylül–Kasım): ikinci en iyi dönem'],
                ['p', 'Ekim’de ortalama en yüksek sıcaklık 27 °C civarında, Kasım’da 19 °C civarında. Sıcaklar geçmiş, şehir hâlâ canlı; gezmek için çok keyifli.'],
                ['h2', 'Kış (Aralık–Şubat): sakin ve uygun'],
                ['p', 'Ocak’ta gündüz ortalama 10 °C, gece 2 °C civarında; kar nadir. Şehir daha sakin. Kışın Urfa’nın olmazsa olmazı tirit çorbası; <a href="{{trpost:urfada-kahvalti-nerede-yapilir}}">kahvaltı yazımızda</a> önerilerimiz var.'],
                ['h2', 'Kısaca'],
                ['ul', [
                    '<strong>En iyi:</strong> Nisan–Mayıs ve Ekim–Kasım.',
                    '<strong>Yazın:</strong> Sabah erken gezin, öğle sıcağından kaçının.',
                    '<strong>Bayram ve hafta sonları:</strong> Şehir kalabalık olur; odanızı erken ayırtın.',
                ]],
                ['p', 'Tarihlerinizi belirlediyseniz <a href="{{tr:rooms}}">odalarımıza ve başlangıç fiyatlarına</a> bakabilir, '.$wa.'’tan yazabilirsiniz.'],
            ])],
        ['slug' => 'sanliurfa-3-gunluk-gezi-rotasi', 'title' => 'Şanlıurfa’da 3 Günlük Gezi Rotası',
            'excerpt' => 'Üç günde Şanlıurfa: eski şehir ve sıra gecesi, müze ve Göbeklitepe, Halfeti’de tekne turu.',
            'seo_title' => 'Şanlıurfa 3 Günlük Gezi Rotası: Göbeklitepe, Halfeti | Diib House',
            'seo_desc' => 'Şanlıurfa’da 3 gün: 1. gün Balıklıgöl, çarşılar ve sıra gecesi; 2. gün müze ve Göbeklitepe; 3. gün Halfeti tekne turu. Pratik rota ve ipuçları.',
            'content' => diib_en_blocks([
                ['p', 'Üç gününüz varsa Şanlıurfa’nın hem eski şehrini hem de çevresindeki büyük duraklarını acele etmeden görebilirsiniz. İki gününüz varsa <a href="{{trpost:sanliurfa-2-gunluk-gezi-rotasi}}">2 günlük rotamıza</a> bakın.'],
                ['h2', '1. gün: Eski şehir ve sıra gecesi'],
                ['ul', [
                    '<strong>Sabah:</strong> Yerel bir salonda kahvaltı, ardından Balıklıgöl, Halil-ür Rahman Camii ve Ayn Zeliha.',
                    '<strong>Öğle:</strong> Tarihi çarşılar ve Gümrük Hanı’nda çay ya da mırra molası.',
                    '<strong>Akşamüstü:</strong> Urfa Kalesi’nden gün batımı.',
                    '<strong>Akşam:</strong> Sıra gecesi.',
                ]],
                ['h2', '2. gün: Müze ve Göbeklitepe'],
                ['ul', [
                    '<strong>Sabah:</strong> Arkeoloji ve Haleplibahçe Mozaik Müzesi; Göbeklitepe’yi anlamak için en iyi hazırlık.',
                    '<strong>Öğleden sonra:</strong> Göbeklitepe (otelden araçla yaklaşık 25–30 dakika). Vaktiniz kalırsa Karahantepe ya da Harran.',
                    '<strong>Akşam:</strong> Şehirde akşam yemeği.',
                ]],
                ['h2', '3. gün: Halfeti'],
                ['ul', [
                    '<strong>Sabah:</strong> Halfeti’ye yola çıkın (yaklaşık 112 km, 1,5–2 saat).',
                    '<strong>Öğle:</strong> Tekne turu: Rumkale ve batık Savaşan Köyü; kıyıda Fırat balığı.',
                    '<strong>Akşam:</strong> Şanlıurfa’ya dönüş.',
                ]],
                ['h2', 'İpuçları'],
                ['ul', [
                    'Göbeklitepe, Harran ve Halfeti için kiralık araç ya da tur en rahatı.',
                    'Yazın açık alanları sabah erken gezin.',
                    'Müze ve ören yerlerinin güncel saatleri için muze.gov.tr’ye bakın.',
                ]],
                ['p', 'Rotanın ilk günü tamamen yürüyerek geçtiği için eski şehirde kalmak çok zaman kazandırır. Diib House, Balıklıgöl’e yürüme mesafesinde; <a href="{{tr:rooms}}">odalarımıza göz atın</a>. Ayrıntılar için: <a href="{{trpost:sanliurfa-muzeleri}}">müze rehberi</a>, <a href="{{trpost:halfeti-gezi-rehberi}}">Halfeti rehberi</a>, <a href="{{trpost:urfa-sira-gecesi-rehberi}}">sıra gecesi rehberi</a>.'],
            ])],
    ];
}

/** Oda listesi ve güncel başlangıç fiyatları: [diib_rooms_prices] */
add_shortcode('diib_rooms_prices', function ($atts = []) {
    $only = array_filter(array_map('trim', explode(',', (string) (shortcode_atts(['rooms' => ''], $atts)['rooms']))));
    $args = ['post_type' => 'diib_room', 'numberposts' => -1, 'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC']];
    if (function_exists('pll_current_language') && pll_current_language()) {
        $args['lang'] = pll_current_language();
    }
    $out = '';
    foreach (get_posts($args) as $room) {
        if ($only && !in_array(get_post_field('post_name', diib_source_room_id($room->ID)), $only, true)) {
            continue;
        }
        $out .= sprintf('<li><a href="%s"><strong>%s</strong></a> <span class="room-facts">%s</span> %s</li>',
            esc_url(get_permalink($room)), esc_html(get_the_title($room)), esc_html(diib_room_facts($room->ID)), diib_room_price_html($room->ID));
    }
    return $out ? '<ul class="room-prices">' . $out . '</ul>' : '';
});
