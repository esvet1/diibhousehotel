<?php
defined('ABSPATH') || exit;

/**
 * Yeni Türkçe rehber yazıları (ulaşım, sıra gecesi, kahvaltı). diib_en_import() içinde,
 * İngilizce çevirilerden önce bir kez oluşturulur; aynı adlı yazı varsa dokunulmaz.
 * Bağlantılar: {{tr:rooms}}, {{tr:contact}}, {{trpost:ad}}.
 */
function diib_tr_guides() {
    $wa = '<a href="https://wa.me/905052296263">WhatsApp’tan</a>';
    return [
        ['slug' => 'sanliurfa-havalimani-ve-otogardan-otele-ulasim', 'title' => 'Şanlıurfa Havalimanı ve Otogardan Otelimize Nasıl Gelinir?',
            'excerpt' => 'GAP Havalimanı ve Şanlıurfa Otogarı’ndan Balıklıgöl yakınındaki Diib House’a Havaş, taksi ve araçla ulaşım.',
            'seo_title' => 'Şanlıurfa Havalimanı ve Otogardan Balıklıgöl’e Ulaşım | Diib House',
            'seo_desc' => 'GAP Havalimanı ve Şanlıurfa Otogarı’ndan Balıklıgöl yakınındaki otelimize Havaş, taksi ya da araçla nasıl gelinir? Mesafeler ve pratik ipuçları.',
            'content' => diib_en_blocks([
                ['p', 'Diib House, Şanlıurfa’nın tarihi merkezinde, Balıklıgöl’e yürüme mesafesinde. Şehre uçakla ya da otobüsle gelenler için otelimize ulaşmanın en kolay yollarını derledik.'],
                ['h2', 'GAP Havalimanı’ndan'],
                ['p', 'Şanlıurfa GAP Havalimanı, Karaköprü yönünde, şehir merkezine yaklaşık 35 km uzaklıkta. Normal trafikte araçla yolculuk 30–40 dakika sürer.'],
                ['ul', [
                    '<strong>Havaş:</strong> İç hat uçuşlarının inişine göre şehir merkezine servis kalkar ve Abide çevresi ile otogar kavşağı gibi noktalarda yolcu indirir. Yolculuk yaklaşık 45 dakika sürer. Abide’den otelimize kısa bir taksi yolculuğuyla gelebilirsiniz. Güncel saat ve ücreti Havaş’tan teyit edin.',
                    '<strong>Taksi:</strong> Havalimanı çıkışında taksi bulunur. Doğrudan otelimize gelmenin en rahat yolu budur. Ücreti binmeden önce sorun ya da taksimetre kullanılmasını isteyin.',
                    '<strong>Kiralık araç:</strong> Havalimanında araç kiralama firmaları var. Göbeklitepe ve Harran gibi şehir dışı gezileri planlıyorsanız pratik bir seçenek.',
                ]],
                ['p', "Havalimanı servisimiz yok, ancak ".$wa." ya da telefonla sorarsanız transfer için fiyat bilgisi verebiliriz."],
                ['h2', 'Şanlıurfa Otogarı’ndan'],
                ['p', 'Şanlıurfa Şehirlerarası Otobüs Terminali, şehrin kuzeyinde, Karaköprü’de; tarihi merkeze yaklaşık 6 km uzaklıkta.'],
                ['ul', [
                    '<strong>Taksi:</strong> Şoföre otelimizin adresini göstermeniz yeterli. Ücret yaklaşık 300 TL civarında. İsterseniz bizi arayın, gelişiniz ya da dönüşünüz için taksinizi biz ayarlayalım.',
                    '<strong>Otobüs:</strong> Otogardan şehir merkezine giden belediye otobüsleriyle Toplama Merkezi’ne gelin, burada 63 numaralı otobüse aktarma yapın. Yıldız Meydanı durağında inip yaklaşık 100 metre yürüyerek otelimize ulaşırsınız.',
                ]],
                ['h2', 'Kendi aracınızla'],
                ['ul', [
                    'Navigasyona “Diib House Otel” yazmanız yeterli; Google Haritalar sizi doğrudan getirir.',
                    'Otelimiz eski şehrin dar sokaklarında. Cadde üstünde park yerleri var, yoğun günlerde yakındaki otoparkı kullanabilirsiniz.',
                    'Valizlerinizi kapıya yakın bir noktada indirip aracı sonra park etmek işinizi kolaylaştırır.',
                ]],
                ['h2', 'Taksi için küçük ipuçları'],
                ['ul', [
                    'Şoföre “Balıklıgöl, Yusufpaşa Mahallesi, Diib House Otel” demeniz yeterli.',
                    'Dar sokaklarda araç kapıya kadar giremeyebilir. Bizi ararsanız sizi bilinen bir noktada karşılayalım.',
                    'Geliş ya da dönüş için taksinizi önceden ayarlamak isterseniz bizi aramanız yeterli.',
                ]],
                ['p', 'Giriş saatimiz 14:00, çıkış saatimiz 11:00. Erken geliyorsanız valizlerinizi bırakıp Balıklıgöl’ü gezmeye başlayabilirsiniz. Odalarımızı ve başlangıç fiyatlarını <a href="{{tr:rooms}}">odalar sayfamızda</a> görebilirsiniz.'],
            ])],
        ['slug' => 'urfa-sira-gecesi-rehberi', 'title' => 'Urfa Sıra Gecesi Rehberi: Nedir, Nasıl Katılınır?',
            'excerpt' => 'Şanlıurfa’nın müzik, sohbet ve ikram geleneği sıra gecesi nedir, nasıl katılınır ve nelere dikkat edilmeli?',
            'seo_title' => 'Urfa Sıra Gecesi Rehberi: Nedir, Nasıl Katılınır? | Diib House',
            'seo_desc' => 'Şanlıurfa’nın müzik, sohbet ve ikram geleneği sıra gecesi nedir? Rezervasyon, yemekli ve yemeksiz seçenekler ve sıra gecesi sonrası konaklama önerisi.',
            'content' => diib_en_blocks([
                ['p', 'Şanlıurfa’ya gelip sıra gecesine katılmadan dönmek, şehrin yarısını görmemek gibi. Gündüz Balıklıgöl’ü ve Göbeklitepe’yi gezen misafirlerimizin çoğu akşamı bir sıra gecesinde bitiriyor.'],
                ['h2', 'Sıra gecesi nedir?'],
                ['p', 'Sıra gecesi, Urfa’nın yüzyıllardır yaşayan müzik, sohbet ve edebiyat geleneğidir. Eskiden arkadaş grupları her hafta sırayla birinin evinde toplanırdı; adı da buradan gelir. Gecede türküler söylenir, sohbet edilir, ikramlar bol tutulur. Geleneksel oyunlar da gecenin parçasıdır.'],
                ['p', 'Bugün turistlere yönelik sıra gecelerinde canlı müzik, yöresel yemekler ve Urfa misafirperverliği bir arada sunuluyor. Çiğ köfte yoğurma, şıllık tatlısı ve mırra gibi ikramlara sık rastlanır.'],
                ['h2', 'Nasıl katılınır?'],
                ['ul', [
                    '<strong>Önceden yer ayırtın.</strong> Hafta sonları, bayramlar ve yoğun sezonda yerler çabuk doluyor.',
                    '<strong>Yemekli mi, yemeksiz mi?</strong> Birçok mekânda iki seçenek de var. Akşam yemeğini gecede yemek istiyorsanız yemekli paketi seçin.',
                    '<strong>Saatleri teyit edin.</strong> Program genelde akşam yemeği saatinde başlar ve geç saate kadar sürer.',
                    '<strong>Aileler için:</strong> Çocuklu gelecekseniz rezervasyonda belirtin.',
                ]],
                ['h2', 'Sıra gecesi için iş ortağımız'],
                ['p', 'Misafirlerimize sıra gecesi için iş ortağımız <a href="https://siragecesievi.com">Sıra Gecesi Evi</a>’ni öneriyoruz. Program, menü ve fiyat bilgisi için doğrudan onlara ulaşabilir ya da konaklamanız sırasında resepsiyonumuzdan yardım isteyebilirsiniz; rezervasyonunuzu ayarlamanıza seve seve yardımcı oluruz.'],
                ['h2', 'Sıra gecesinden sonra'],
                ['p', 'Gece genelde geç bitiyor. Tarihi merkezde, Balıklıgöl’e yürüme mesafesinde kalmak dönüşü kolaylaştırır. Diib House, 175 yıllık bir taş konak; odalarımızda klima ve özel banyo var, TV yok, yani gecenin ardından sessiz bir uyku sizi bekliyor. <a href="{{tr:rooms}}">Odalarımıza göz atın</a> ya da tarihlerinizi '.$wa.' yazın.'],
                ['p', 'Gündüz için önerilerimiz: <a href="{{trpost:sanliurfa-2-gunluk-gezi-rotasi}}">Şanlıurfa’da 2 günlük gezi rotası</a> ve <a href="{{trpost:sanliurfada-ne-yenir}}">Şanlıurfa’da ne yenir?</a>'],
            ])],
        ['slug' => 'urfada-kahvalti-nerede-yapilir', 'title' => 'Urfa’da Kahvaltı: Ne Yenir, Nerede Yenir?',
            'excerpt' => 'Ciğer kebabından isotlu yumurtaya, Urfa kahvaltısı ve Balıklıgöl çevresinde kahvaltı için önerilerimiz.',
            'seo_title' => 'Urfa’da Kahvaltı: Ne Yenir, Nerede Yenir? | Diib House',
            'seo_desc' => 'Urfa kahvaltısında ne yenir? Sabah ciğer kebabı, isotlu yumurta, mırra ve Balıklıgöl çevresinde kahvaltı için pratik öneriler.',
            'content' => diib_en_blocks([
                ['p', 'Diib House’ta kahvaltı servisi yok, bunu bilerek yapıyoruz. Urfa’nın kahvaltısı sokakta, çarşıda ve ciğercide; bu şehirde sabahı otelde geçirmek, en güzel deneyimlerden birini kaçırmak olur. Üstelik eski şehirdeki kahvaltı mekânları hem uygun fiyatlı hem de otelimize yürüme mesafesinde.'],
                ['h2', 'Urfa kahvaltısında ne yenir?'],
                ['ul', [
                    '<strong>Ciğer kebabı:</strong> Urfa’da ciğer sabah yenir. Közde pişen ciğer şişleri lavaş, isot, maydanoz ve soğanla gelir. Ciğerciler sabah erkenden açılır.',
                    '<strong>İsotlu yumurta ve menemen:</strong> Urfa’nın kendine has kurutulmuş biberi isot, sahanda yumurtadan menemene her şeye lezzet katar.',
                    '<strong>Klasik kahvaltı tabağı:</strong> Peynir, zeytin, domates, salatalık, bal ve tereyağı, yanında taze ekmek ya da lavaş.',
                    '<strong>Çay ve mırra:</strong> Kahvaltıdan sonra bir tarihi han avlusunda çay ya da küçük fincanlarda acı ve koyu mırra içmeden güne başlamayın.',
                ]],
                ['h2', 'Nerede kahvaltı yapılır?'],
                ['p', 'Otelimizden yürüyerek gidebileceğiniz bölgeler:'],
                ['ul', [
                    '<strong>Balıklıgöl çevresi:</strong> Kahvaltı salonları ve ciğerciler burada yoğun. Kahvaltının ardından gölü sabahın sakinliğinde gezebilirsiniz.',
                    '<strong>Tarihi çarşılar ve Gümrük Hanı:</strong> Çarşı esnafının kahvaltı ettiği küçük mekânlar ve han avlusunda çay ile mırra keyfi.',
                ]],
                ['p', 'Güncel favorilerimizi resepsiyonumuzdan sorabilirsiniz; giriş yaparken size yakındaki adresleri öneririz.'],
                ['h2', 'Birkaç ipucu'],
                ['ul', [
                    'İsot acıdır; acıya alışkın değilseniz “az acılı” isteyin.',
                    'Ciğerciler sabah çok kalabalık olur, biraz erken gitmek beklemeyi azaltır.',
                    'Fiyatlar mekâna göre değişir. Menüde fiyat yoksa sipariş vermeden önce sormak iyi bir alışkanlık.',
                ]],
                ['p', 'Urfa mutfağının geri kalanı için <a href="{{trpost:sanliurfada-ne-yenir}}">Şanlıurfa’da ne yenir?</a> yazımıza, gün planı için <a href="{{trpost:sanliurfa-2-gunluk-gezi-rotasi}}">2 günlük gezi rotamıza</a> göz atın. Odalarımızı <a href="{{tr:rooms}}">buradan</a> inceleyebilirsiniz.'],
            ])],
    ];
}

/** {{tr:rooms}}, {{tr:contact}}, {{trpost:ad}} bağlantılarını Türkçe adreslerle değiştirir. */
function diib_tr_resolve_links($content) {
    return preg_replace_callback('/\{\{(tr:rooms|tr:contact|trpost:[a-z0-9-]+)\}\}/', function ($m) {
        if ('tr:rooms' === $m[1]) {
            return home_url('/odalar/');
        }
        if ('tr:contact' === $m[1]) {
            $page = get_page_by_path('iletisim');
            return $page ? get_permalink($page) : home_url('/');
        }
        $post = get_page_by_path(substr($m[1], 7), OBJECT, 'post');
        return $post ? get_permalink($post) : home_url('/');
    }, $content);
}

/** Eksik Türkçe rehber yazılarını oluşturur (diib_en_import çağırır). */
function diib_tr_import($default) {
    $cat = (int) get_option('default_category');
    $created = [];
    foreach (diib_tr_guides() as $item) {
        if (get_page_by_path($item['slug'], OBJECT, 'post')) {
            continue;
        }
        $id = wp_insert_post(wp_slash([
            'post_type' => 'post',
            'post_status' => 'publish',
            'post_title' => $item['title'],
            'post_name' => $item['slug'],
            'post_content' => $item['content'],
            'post_excerpt' => $item['excerpt'],
            'post_category' => $cat ? [$cat] : [],
        ]), true);
        if (is_wp_error($id)) {
            continue;
        }
        pll_set_post_language($id, $default);
        update_post_meta($id, 'rank_math_title', $item['seo_title']);
        update_post_meta($id, 'rank_math_description', $item['seo_desc']);
        $created[] = $id;
    }
    foreach ($created as $id) {
        $content = get_post_field('post_content', $id);
        $resolved = diib_tr_resolve_links($content);
        if ($resolved !== $content) {
            wp_update_post(wp_slash(['ID' => $id, 'post_content' => $resolved]));
        }
    }
}
