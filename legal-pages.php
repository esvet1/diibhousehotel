<?php
defined('ABSPATH') || exit;

/**
 * Yasal sayfalar (Aralık 2026): mesafeli satış sözleşmesi, iptal-iade koşulları, KVKK.
 * Kaynak: "Diib House – Yasal metinler (taslak)" dokümanı. Metni değiştirince 'rev' değerini artırın.
 */

function diib_legal_seller($en = false) {
    return [
        ($en ? 'Name' : 'Unvan') . ': Mustafa Arif OKKAS',
        ($en ? 'Business name' : 'İşletme adı') . ': Diib House',
        ($en ? 'Address' : 'Adres') . ': Yusufpaşa Mah. 926. Sk. No: 32, 63200 Eyyübiye / Şanlıurfa' . ($en ? ', Türkiye' : ''),
        ($en ? 'Tax office and number' : 'Vergi dairesi ve numarası') . ': Şehitlik V.D. 6380352546',
        ($en ? 'Tourism operation licence no' : 'Turizm işletme belgesi no') . ': 25520',
        ($en ? 'Phone' : 'Telefon') . ': +90 505 229 62 63',
        ($en ? 'Email' : 'E-posta') . ': info@diibhouse.com',
    ];
}

function diib_legal_table(array $head, array $rows) {
    $h = '<tr>' . implode('', array_map(fn($c) => "<th>$c</th>", $head)) . '</tr>';
    $b = implode('', array_map(fn($r) => '<tr>' . implode('', array_map(fn($c) => "<td>$c</td>", $r)) . '</tr>', $rows));
    return "<figure class=\"wp-block-table\"><table><thead>$h</thead><tbody>$b</tbody></table></figure>";
}

function diib_tr_legal() {
    return [
        ['type' => 'page', 'slug' => 'mesafeli-satis-sozlesmesi', 'title' => 'Mesafeli Satış Sözleşmesi',
            'excerpt' => 'Diib House’ta internet sitesi veya telefonla yapılan konaklama rezervasyonları için mesafeli satış sözleşmesi.',
            'seo_title' => 'Mesafeli Satış Sözleşmesi – Diib House',
            'seo_desc' => 'Diib House konaklama rezervasyonları için mesafeli satış sözleşmesi: taraflar, hizmetin kapsamı, kartla ödeme ve ön provizyon, cayma hakkı.',
            'content' => diib_en_blocks([
                ['p', 'Bu sözleşme, 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği’ne göre, aşağıda bilgileri bulunan Satıcı ile internet sitesi veya telefon üzerinden konaklama rezervasyonu yapan Alıcı arasında, rezervasyonun onaylanmasıyla kurulur.'],
                ['h2', '1. Taraflar'],
                ['p', '<strong>Satıcı</strong>'],
                ['ul', diib_legal_seller()],
                ['p', '<strong>Alıcı:</strong> Rezervasyon formunda ya da telefonda adı, soyadı, telefonu ve e-postası alınan kişi.'],
                ['h2', '2. Konu'],
                ['p', 'Sözleşmenin konusu, Alıcı’nın seçtiği tarihlerde, seçtiği oda tipinde, Diib House’ta konaklama hizmeti almasıdır. Rezervasyonun tarihleri, oda tipi, kişi sayısı ve toplam bedeli rezervasyon onayında (e-posta, SMS ya da WhatsApp mesajı) yazılıdır ve bu sözleşmenin parçasıdır.'],
                ['h2', '3. Hizmetin kapsamı'],
                ['ul', [
                    'Fiyata dahil olanlar: konaklama, Wi-Fi, temizlik, havlu ve nevresim, çeşitli ikramlar.',
                    'Fiyata dahil olmayanlar: kahvaltı ve yemek (otelde kahvaltı servisi yoktur).',
                    'Giriş saati: 14:00, çıkış saati: 11:00.',
                    'Çocuk ve ekstra yatak: 3 yaş altı çocuklar için anne yanı yatak, müsaitlik durumunda ücretsiz sağlanır. 3 yaş ve üzeri çocuklar aileyle aynı yatakta konaklarsa ücret alınmaz. Çocuk için ayrı yatak istenirse yatak ya da oda farkı alınır.',
                    'Fiyatlara KDV ve konaklama vergisi dahildir.',
                ]],
                ['h2', '4. Ödeme ve ön provizyon'],
                ['html', '<ol class="wp-block-list"><li>Kartla ödemede kart bilgileri, Satıcı’nın sitesinde değil, Türkiye İş Bankası A.Ş.’nin güvenli ödeme sayfasında 3D Secure ile girilir. Satıcı kart bilgilerini görmez ve saklamaz.</li><li>Ödeme anında toplam bedel Alıcı’nın kartında bloke edilir (ön provizyon). Rezervasyon bu aşamada kesinleşmemiştir.</li><li>Satıcı, odanın müsait olduğunu en geç 2 saat içinde teyit eder. Teyitle birlikte bedel tahsil edilir ve rezervasyon kesinleşir; Alıcı’ya rezervasyon numarasıyla bildirim gönderilir.</li><li>Oda müsait değilse Satıcı bunu aynı süre içinde Alıcı’ya bildirir ve bloke iptal edilir. Blokenin karta yansıma süresi Alıcı’nın bankasına bağlıdır.</li><li>Telefonla yapılan rezervasyonlarda Satıcı, müsaitliği teyit ettikten sonra Alıcı’ya İş Bankası linkle ödeme bağlantısı gönderir; ödeme tamamlanınca rezervasyon kesinleşir.</li><li>Doğrudan rezervasyonda kartla ödemeye %10 indirim uygulanır. İndirim, başka kampanyalarla birleştirilmez.</li></ol>'],
                ['h2', '5. Cayma hakkı'],
                ['p', 'Mesafeli Sözleşmeler Yönetmeliği’nin 15. maddesine göre, belirli bir tarihte ya da dönemde yapılması gereken konaklama hizmetlerinde tüketicinin 14 günlük cayma hakkı bulunmaz. İptal ve iade, <a href="' . esc_url(home_url('/iptal-ve-iade-kosullari')) . '">İptal ve İade Koşulları</a>’na göre yapılır.'],
                ['h2', '6. Tarafların yükümlülükleri'],
                ['ul', [
                    'Satıcı, onaylanan odayı onaylanan tarihlerde temiz ve kullanıma hazır teslim eder.',
                    'Satıcı’dan kaynaklanan bir nedenle oda verilemezse, Satıcı ödenen bedelin tamamını iade eder ya da Alıcı’nın kabulüyle eş değer bir oda sunar.',
                    'Alıcı, girişte kimlik belgesini ibraz eder; yasal olarak her konuğun kimlik bildirimi zorunludur.',
                    'Alıcı, odaya ve konağın tarihi yapısına verdiği zarardan sorumludur.',
                ]],
                ['h2', '7. Uyuşmazlıklar'],
                ['p', 'Uyuşmazlıklarda, Ticaret Bakanlığı’nın her yıl ilan ettiği parasal sınırlar içinde Alıcı’nın ya da Satıcı’nın yerleşim yerindeki Tüketici Hakem Heyetleri, sınırı aşan durumlarda Tüketici Mahkemeleri yetkilidir.'],
                ['h2', '8. Yürürlük'],
                ['p', 'Alıcı, ödeme öncesinde bu sözleşmeyi ve İptal ve İade Koşulları’nı okuduğunu, onay kutusunu işaretleyerek kabul eder. Sözleşme, rezervasyonun Satıcı tarafından teyit edilmesiyle yürürlüğe girer.'],
            ])],
        ['type' => 'page', 'slug' => 'iptal-ve-iade-kosullari', 'title' => 'İptal ve İade Koşulları',
            'excerpt' => 'Diib House rezervasyonlarında ücretsiz iptal süresi, kesintiler, tarih değişikliği ve iade süresi.',
            'seo_title' => 'İptal ve İade Koşulları – Diib House',
            'seo_desc' => 'Diib House’ta girişten 5 gün öncesine kadar ücretsiz iptal. Geç iptal, gelmeme ve erken çıkış kesintileri, tarih değişikliği ve iade süresi.',
            'content' => diib_en_blocks([
                ['p', 'Rezervasyonu girişten 5 gün öncesine kadar ücretsiz iptal edebilirsiniz; sonrasında aşağıdaki kesintiler uygulanır.'],
                ['html', diib_legal_table(['Durum', 'Kesinti', 'İade'], [
                    ['Oda müsait değil, otel onaylamadı', 'Yok', 'Karttaki bloke kaldırılır'],
                    ['Girişten 5 gün öncesine kadar iptal', 'Yok', 'Ödenen tutarın tamamı'],
                    ['Girişe 5 günden az kala iptal', '%50', 'Kalan tutar'],
                    ['Gelmeme (no-show)', 'Tamamı', 'İade edilmez'],
                    ['Erken çıkış', 'Kalınmayan gecelerin %75’i', 'Kalınmayan gecelerin %25’i'],
                    ['Otelden kaynaklanan iptal', 'Yok', 'Ödenen tutarın tamamı'],
                ])],
                ['ul', [
                    '<strong>İndirimli kartlı ödeme:</strong> %10 indirimli rezervasyonlar da yukarıdaki kurallara tabidir.',
                    '<strong>Nasıl iptal edilir:</strong> +90 505 229 62 63’ü arayarak, WhatsApp’tan ya da info@diibhouse.com’a rezervasyon numaranızla yazarak. İptal, otelin size yazılı onay verdiği an geçerli olur.',
                    '<strong>Tarih değişikliği:</strong> Müsaitlik olduğu sürece girişten 2 gün öncesine kadar ücretsiz yapılır; fiyat farkı varsa yeni tarihin fiyatı geçerlidir.',
                    '<strong>İade süresi:</strong> İade, ödemenin yapıldığı karta en geç 7 iş günü içinde başlatılır. Tutarın hesabınıza yansıma süresi bankanıza bağlıdır.',
                    '<strong>Mücbir sebepler:</strong> Doğal afet, salgın, resmi yasak gibi tarafların elinde olmayan durumlarda, misafirin tercihine göre ücretsiz tarih değişikliği yapılır ya da ödemenin tamamı iade edilir.',
                ]],
            ])],
        ['type' => 'page', 'slug' => 'kvkk-aydinlatma-metni', 'title' => 'KVKK Aydınlatma Metni',
            'excerpt' => 'Diib House’un rezervasyon ve konaklama için işlediği kişisel veriler, amaçları, aktarıldığı yerler ve haklarınız.',
            'seo_title' => 'KVKK Aydınlatma Metni – Diib House',
            'seo_desc' => 'Diib House kişisel verileri hangi amaçla işler, kime aktarır, ne kadar saklar? 6698 sayılı KVKK kapsamındaki haklarınız ve başvuru adresi.',
            'content' => diib_en_blocks([
                ['p', 'Diib House, rezervasyon ve konaklama için verdiğiniz kişisel verileri 6698 sayılı Kişisel Verilerin Korunması Kanunu’na (KVKK) uygun olarak, yalnızca aşağıdaki amaçlarla işler.'],
                ['h2', 'Veri sorumlusu'],
                ['p', 'Mustafa Arif OKKAS (Diib House), Yusufpaşa Mah. 926. Sk. No: 32, 63200 Eyyübiye / Şanlıurfa.'],
                ['p', 'Diib House, VERBİS kayıt yükümlülüğünden muaftır.'],
                ['h2', 'İşlenen veriler, amaçları ve hukuki sebepleri'],
                ['html', diib_legal_table(['Veri', 'Nereden', 'Amaç', 'Hukuki sebep (KVKK m. 5)'], [
                    ['Ad, soyad, telefon, e-posta', 'Rezervasyon formu, telefon, WhatsApp', 'Rezervasyonu almak, teyit etmek, sizinle iletişim', 'Sözleşmenin kurulması ve ifası'],
                    ['Konaklama tarihleri, oda, kişi sayısı', 'Rezervasyon formu, telefon', 'Rezervasyonu yönetmek', 'Sözleşmenin kurulması ve ifası'],
                    ['T.C. kimlik / pasaport bilgileri', 'Girişte kimlik ibrazı', 'Konaklayanların kolluğa bildirimi', 'Kanunlarda açıkça öngörülme, hukuki yükümlülük'],
                    ['Ödeme tutarı, işlem numarası', 'İş Bankası ödeme sistemi', 'Tahsilat, iade, muhasebe', 'Sözleşmenin ifası, hukuki yükümlülük'],
                    ['Site kullanım verileri (çerezler, IP)', 'diibhouse.com', 'Site güvenliği, ziyaret ve reklam ölçümü', 'Meşru menfaat; zorunlu olmayan çerezlerde açık rıza'],
                ])],
                ['p', 'Kart numaranız ve CVV’niz Diib House tarafından görülmez ve saklanmaz; bu bilgiler doğrudan Türkiye İş Bankası A.Ş.’nin güvenli ödeme sayfasında işlenir.'],
                ['h2', 'Verilerin aktarıldığı yerler'],
                ['ul', [
                    'Türkiye İş Bankası A.Ş.: ödeme ve iade işlemleri için.',
                    'Emniyet Genel Müdürlüğü ve ilgili kamu kurumları: kanunen zorunlu konaklama bildirimi için.',
                    'Mali müşavir ve vergi idaresi: fatura ve muhasebe yükümlülükleri için.',
                    'Yurt dışına aktarım: WhatsApp (Meta), Google (Analytics, Ads) ve barındırma hizmetlerinin sunucuları yurt dışında olabilir.',
                ]],
                ['h2', 'Saklama süresi'],
                ['p', 'Rezervasyon ve ödeme kayıtları ilgili mevzuatta öngörülen süre boyunca saklanır: vergi kayıtları için 10 yıl. Süre dolunca veriler silinir, yok edilir ya da anonim hale getirilir.'],
                ['h2', 'Haklarınız'],
                ['p', 'KVKK m. 11 uyarınca verilerinizin işlenip işlenmediğini öğrenme, bilgi isteme, düzeltilmesini ya da silinmesini isteme, aktarıldığı üçüncü kişileri öğrenme ve itiraz etme haklarına sahipsiniz. Başvurunuzu info@diibhouse.com adresine yazılı olarak iletebilirsiniz; en geç 30 gün içinde yanıtlanır.'],
                ['p', 'Son güncelleme: 12.12.2026'],
            ])],
    ];
}

function diib_en_legal() {
    return [
        ['type' => 'page', 'source' => 'mesafeli-satis-sozlesmesi', 'slug' => 'distance-sales-agreement', 'title' => 'Distance Sales Agreement',
            'excerpt' => 'Distance sales agreement for room bookings at Diib House made on our website or by phone.',
            'seo_title' => 'Distance Sales Agreement – Diib House',
            'seo_desc' => 'Distance sales agreement for Diib House bookings: parties, what the price includes, card payment and pre-authorisation, right of withdrawal.',
            'content' => diib_en_blocks([
                ['p', 'This is an English translation for information; the Turkish text is legally binding. This agreement is made under Turkish Consumer Protection Law No. 6502 and the Distance Contracts Regulation between the Seller below and the Buyer who books accommodation on our website or by phone, and takes effect when the booking is confirmed.'],
                ['h2', '1. Parties'],
                ['p', '<strong>Seller</strong>'],
                ['ul', diib_legal_seller(true)],
                ['p', '<strong>Buyer:</strong> The person whose name, phone number and email are taken on the booking form or by phone.'],
                ['h2', '2. Subject'],
                ['p', 'The subject of this agreement is the Buyer’s stay at Diib House on the chosen dates in the chosen room type. The dates, room type, number of guests and total price are written in the booking confirmation (email, SMS or WhatsApp message), which forms part of this agreement.'],
                ['h2', '3. What is included'],
                ['ul', [
                    'Included: accommodation, Wi-Fi, cleaning, towels and bed linen, complimentary treats.',
                    'Not included: breakfast and meals (we do not serve breakfast).',
                    'Check-in from 14:00, check-out by 11:00.',
                    'Children and extra beds: a cot for children under 3 is free, subject to availability. Children aged 3 and over sharing the parents’ bed stay free. A separate bed for a child is charged as a bed or room difference.',
                    'Prices include VAT and accommodation tax.',
                ]],
                ['h2', '4. Payment and pre-authorisation'],
                ['html', '<ol class="wp-block-list"><li>Card details are entered with 3D Secure on the secure payment page of Türkiye İş Bankası A.Ş., not on the Seller’s website. The Seller does not see or store card details.</li><li>At payment, the total is held on the Buyer’s card (pre-authorisation). The booking is not yet confirmed at this stage.</li><li>The Seller confirms availability within 2 hours at the latest. On confirmation the amount is charged and the booking is confirmed; the Buyer receives a booking number.</li><li>If the room is not available, the Seller tells the Buyer within the same time and the hold is released. How fast the release shows on the card depends on the Buyer’s bank.</li><li>For phone bookings, the Seller confirms availability and then sends an İş Bankası payment link; the booking is confirmed once payment is completed.</li><li>Direct bookings paid by card get a 10% discount. The discount cannot be combined with other offers.</li></ol>'],
                ['h2', '5. Right of withdrawal'],
                ['p', 'Under Article 15 of the Distance Contracts Regulation, the 14-day right of withdrawal does not apply to accommodation services provided on a specific date or period. Cancellations and refunds follow our <a href="' . esc_url(home_url('/en/cancellation-and-refund-policy')) . '">Cancellation and Refund Policy</a>.'],
                ['h2', '6. Obligations'],
                ['ul', [
                    'The Seller provides the confirmed room, clean and ready, on the confirmed dates.',
                    'If the Seller cannot provide the room for reasons on its side, it refunds the full amount paid or, if the Buyer agrees, offers an equivalent room.',
                    'The Buyer shows an identity document at check-in; by law every guest must be registered.',
                    'The Buyer is responsible for damage to the room and to the historic building.',
                ]],
                ['h2', '7. Disputes'],
                ['p', 'Disputes are heard by the Consumer Arbitration Committees at the Buyer’s or Seller’s place of residence within the monetary limits announced each year by the Ministry of Trade, and above those limits by the Consumer Courts.'],
                ['h2', '8. Acceptance'],
                ['p', 'Before paying, the Buyer accepts this agreement and the Cancellation and Refund Policy by ticking the consent box. The agreement takes effect when the Seller confirms the booking.'],
            ])],
        ['type' => 'page', 'source' => 'iptal-ve-iade-kosullari', 'slug' => 'cancellation-and-refund-policy', 'title' => 'Cancellation and Refund Policy',
            'excerpt' => 'Free cancellation period, charges, date changes and refund times for Diib House bookings.',
            'seo_title' => 'Cancellation and Refund Policy – Diib House',
            'seo_desc' => 'Free cancellation up to 5 days before arrival at Diib House. Charges for late cancellation, no-show and early departure, date changes and refunds.',
            'content' => diib_en_blocks([
                ['p', 'You can cancel free of charge up to 5 days before arrival; after that the charges below apply.'],
                ['html', diib_legal_table(['Situation', 'Charge', 'Refund'], [
                    ['Room not available, not confirmed by the hotel', 'None', 'Card hold released'],
                    ['Cancelled up to 5 days before arrival', 'None', 'Full amount paid'],
                    ['Cancelled less than 5 days before arrival', '50%', 'The remainder'],
                    ['No-show', 'Full amount', 'No refund'],
                    ['Early departure', '75% of the unused nights', '25% of the unused nights'],
                    ['Cancelled by the hotel', 'None', 'Full amount paid'],
                ])],
                ['ul', [
                    '<strong>Discounted card payments:</strong> bookings with the 10% discount follow the same rules.',
                    '<strong>How to cancel:</strong> call +90 505 229 62 63, or write on WhatsApp or to info@diibhouse.com with your booking number. A cancellation is valid once the hotel confirms it in writing.',
                    '<strong>Date changes:</strong> free up to 2 days before arrival, subject to availability; if prices differ, the new dates’ price applies.',
                    '<strong>Refund time:</strong> refunds to the card used are started within 7 business days at the latest. How long it takes to reach your account depends on your bank.',
                    '<strong>Force majeure:</strong> in events beyond either party’s control, such as natural disasters, epidemics or official bans, the guest may choose a free date change or a full refund.',
                ]],
            ])],
        ['type' => 'page', 'source' => 'kvkk-aydinlatma-metni', 'slug' => 'privacy-notice', 'title' => 'Privacy Notice (KVKK)',
            'excerpt' => 'Which personal data Diib House processes for bookings and stays, why, who it is shared with and your rights.',
            'seo_title' => 'Privacy Notice (KVKK) – Diib House',
            'seo_desc' => 'How Diib House processes personal data under Turkish Personal Data Protection Law No. 6698: purposes, transfers, retention and your rights.',
            'content' => diib_en_blocks([
                ['p', 'This is an English translation for information; the Turkish text is legally binding. Diib House processes the personal data you give for bookings and stays under Turkish Personal Data Protection Law No. 6698 (KVKK), only for the purposes below.'],
                ['h2', 'Data controller'],
                ['p', 'Mustafa Arif OKKAS (Diib House), Yusufpaşa Mah. 926. Sk. No: 32, 63200 Eyyübiye / Şanlıurfa, Türkiye.'],
                ['p', 'Diib House is exempt from registration with VERBİS, the data controllers’ registry.'],
                ['h2', 'Data processed, purposes and legal grounds'],
                ['html', diib_legal_table(['Data', 'Source', 'Purpose', 'Legal ground (KVKK Art. 5)'], [
                    ['Name, phone, email', 'Booking form, phone, WhatsApp', 'Taking and confirming bookings, contacting you', 'Making and performing the contract'],
                    ['Stay dates, room, number of guests', 'Booking form, phone', 'Managing the booking', 'Making and performing the contract'],
                    ['ID card / passport details', 'Shown at check-in', 'Reporting guests to the police', 'Required by law, legal obligation'],
                    ['Payment amount, transaction number', 'İş Bankası payment system', 'Payment, refunds, accounting', 'Performing the contract, legal obligation'],
                    ['Website usage data (cookies, IP)', 'diibhouse.com', 'Site security, visit and ad measurement', 'Legitimate interest; consent for non-essential cookies'],
                ])],
                ['p', 'Diib House does not see or store your card number or CVV; they are processed directly on the secure payment page of Türkiye İş Bankası A.Ş.'],
                ['h2', 'Who data is shared with'],
                ['ul', [
                    'Türkiye İş Bankası A.Ş.: for payments and refunds.',
                    'The General Directorate of Security and other public bodies: for the guest registration required by law.',
                    'Our accountant and the tax authority: for invoicing and accounting duties.',
                    'Transfers abroad: servers of WhatsApp (Meta), Google (Analytics, Ads) and our hosting services may be outside Türkiye.',
                ]],
                ['h2', 'Retention'],
                ['p', 'Booking and payment records are kept for the period required by law: 10 years for tax records. After that, data is deleted, destroyed or anonymised.'],
                ['h2', 'Your rights'],
                ['p', 'Under KVKK Article 11 you may ask whether your data is processed, request information, ask for correction or deletion, learn which third parties received it, and object. Send your request in writing to info@diibhouse.com; we reply within 30 days at the latest.'],
                ['p', 'Last updated: 12.12.2026'],
            ])],
    ];
}
