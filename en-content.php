<?php
defined('ABSPATH') || exit;

/**
 * İngilizce içerik: Polylang'da "en" dili varsa panelde bir kez çalışır, her İngilizce sayfayı
 * Türkçe aslına bağlar. Var olan çeviriler atlanır; içerik sonradan panelden düzenlenebilir.
 * Bağlantılar {{tür:ad}} biçiminde yazılır ve aktarımdan sonra gerçek adreslerle değiştirilir.
 */

/** Katalog değişince artırılır; aktarım yeniden çalışır ve yalnızca eksik çevirileri ekler. */
const DIIB_EN_CATALOG_VERSION = 7;

function diib_en_blocks(array $parts) {
    $out = [];
    foreach ($parts as $part) {
        [$type, $value] = $part;
        if ('h2' === $type) {
            $out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$value</h2>\n<!-- /wp:heading -->";
        } elseif ('ul' === $type) {
            $items = implode("\n", array_map(fn($li) => "<!-- wp:list-item -->\n<li>$li</li>\n<!-- /wp:list-item -->", $value));
            $out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">$items</ul>\n<!-- /wp:list -->";
        } elseif ('html' === $type) {
            $out[] = "<!-- wp:html -->\n$value\n<!-- /wp:html -->";
        } else {
            $out[] = "<!-- wp:paragraph -->\n<p>$value</p>\n<!-- /wp:paragraph -->";
        }
    }
    return implode("\n\n", $out);
}

/** Odaların ortak "In the room" ve "Good to know" bölümleri. */
function diib_en_room_common($guests) {
    return [
        ['h2', 'In the room'],
        ['ul', ['Private bathroom', 'Air conditioning', 'Rooms in the mansion range from 25 to 35 m²', "Up to $guests guests", 'No TV, on purpose, for a quiet rest']],
        ['h2', 'Good to know'],
        ['ul', ['Check-in 14:00, check-out 11:00', 'We do not serve breakfast; Urfa’s affordable breakfast places are a few steps away', 'Street parking nearby; on busy days you can use the car park close by', 'For prices and availability, message us on WhatsApp and reception will reply']],
    ];
}

function diib_en_catalog() {
    return array_merge(diib_en_catalog_base(), diib_en_legal());
}

function diib_en_catalog_base() {
    $guide = '<a href="{{guide}}">Şanlıurfa guide</a>';
    $gob = '<a href="{{post:how-to-get-to-gobeklitepe}}">how to get to Göbeklitepe</a>';
    return [
        // Sayfalar: kaynak, Türkçe sayfanın bulunma yolu
        ['type' => 'page', 'source' => 'front', 'slug' => 'home', 'title' => 'Home', 'content' => '',
            'seo_title' => 'Boutique Hotel in Şanlıurfa | Diib House – Walk to Balıklıgöl',
            'seo_desc' => '11 rooms in a 175-year-old stone mansion, a 5-minute walk from Balıklıgöl in Şanlıurfa. See room prices and send a booking request on WhatsApp.'],
        ['type' => 'page', 'source' => 'posts', 'slug' => 'guide', 'title' => 'Şanlıurfa Guide', 'content' => '',
            'seo_desc' => 'A guide to Şanlıurfa: Göbeklitepe, Balıklıgöl, where to stay, what to eat and a two-day itinerary, from Diib House Hotel.'],
        ['type' => 'page', 'source' => 'hakkimizda', 'slug' => 'about', 'title' => 'About the Mansion',
            'seo_desc' => 'Diib House is a family-run boutique hotel in a 175-year-old stone mansion in Şanlıurfa’s protected old town, a 5-minute walk from Balıklıgöl.',
            'content' => diib_en_blocks([
                ['p', '<strong>Diib House Hotel</strong> is a family-run boutique hotel in a 175-year-old stone mansion inside the protected historic quarter of Şanlıurfa. Its walls are cut stone and its ceilings are traditional stone vaults; the house carries Urfa’s old stone architecture into the present day.'],
                ['p', 'What our guests notice most is the quiet. There are no TVs in our rooms, on purpose: after a day of exploring the city we want you to rest within thick stone walls and simply listen to the silence. Every room has air conditioning and a private bathroom; rooms range from 25 to 35 m².'],
                ['p', 'We are about a five-minute walk from Balıklıgöl. A 300-year-old mosque and the historic bazaar are also within walking distance, so you can explore most of the old city without a car.'],
                ['p', "We do not serve breakfast, because Urfa has many affordable breakfast places and plenty of local dishes you should try beyond breakfast. We share our tips in our $guide."],
                ['h2', 'Hotel information'],
                ['ul', ['11 rooms: double, triple, family, large family (up to 6 guests) and a stone room with a hammam', 'Air conditioning and a private bathroom in every room; no TV', 'Check-in 14:00, check-out 11:00', 'No breakfast service', 'No airport shuttle; call us for transport information', 'Street parking; on busy days, a car park nearby', 'Address: Yusufpaşa, 926. Sk. No: 32, 63200 Eyyübiye / Şanlıurfa, Türkiye', 'Bookings and questions: <a href="https://wa.me/905052296263">WhatsApp</a> or <a href="tel:+905052296263">+90 505 229 62 63</a>']],
            ])],
        ['type' => 'page', 'source' => 'iletisim', 'slug' => 'contact', 'title' => 'Contact',
            'seo_desc' => 'Contact Diib House Hotel in Şanlıurfa: WhatsApp and phone +90 505 229 62 63, address and map. A 5-minute walk from Balıklıgöl.',
            'content' => diib_en_blocks([
                ['p', 'WhatsApp is the fastest way to ask about prices and availability. Send us your check-in and check-out dates and the number of guests, and reception will reply.'],
                ['html', '<p><a class="button" href="https://wa.me/905052296263">Message us on WhatsApp</a></p>'],
                ['h2', 'Contact details'],
                ['ul', ['Phone and WhatsApp: <a href="tel:+905052296263">+90 505 229 62 63</a>', 'Email: <a href="mailto:arifokkas@gmail.com">info@diibhouse.com</a>', 'Address: Yusufpaşa, 926. Sk. No: 32, 63200 Eyyübiye / Şanlıurfa, Türkiye']],
                ['h2', 'Getting here'],
                ['p', 'The mansion is a short walk from Balıklıgöl. <a href="https://www.google.com/maps/search/?api=1&amp;query=Diib+House+Yusufpa%C5%9Fa+926.+Sk.+No+32+Eyy%C3%BCbiye+%C5%9Eanl%C4%B1urfa">Open in Google Maps</a>'],
                ['html', '<iframe title="Diib House map" src="https://maps.google.com/maps?q=Yusufpa%C5%9Fa%2C%20926.%20Sk.%20No%3A32%2C%2063200%20Eyy%C3%BCbiye%2F%C5%9Eanl%C4%B1urfa&amp;z=16&amp;output=embed" width="100%" height="360" style="border:0;border-radius:4px" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'],
            ])],

        // Odalar
        ['type' => 'diib_room', 'source' => 'standart-oda', 'slug' => 'standard-double-room', 'title' => 'Standard Double Room',
            'excerpt' => 'A quiet double room with warm stone walls in a 175-year-old mansion, a short walk from Balıklıgöl.',
            'content' => diib_en_blocks(array_merge([
                ['h2', 'Quiet for two, between stone walls'],
                ['p', 'Our standard double room is a simple, calm room for two in the 175-year-old stone mansion of Diib House. The walls are cut stone and the ceiling is a traditional vault. Thick stone walls keep the room cool in summer and warm in winter, but what you will notice most is the quiet.'],
                ['p', 'There is no TV in the room. We see that as a choice, not something missing: after a day at Balıklıgöl, in the bazaar and in the streets of Urfa, you rest in the silence of the stones. Air conditioning and a private bathroom complete the comfort.'],
                ['p', 'The mansion is inside the protected old town, about a five-minute walk from Balıklıgöl, with a 300-year-old mosque and the historic bazaar close by. There are four rooms of this type, so it is usually the easiest choice for two travellers.'],
                ['p', "We do not serve breakfast, because in Urfa the best breakfast is out on the street, with affordable breakfast places nearby and many dishes worth trying. Our tips are in our $guide."],
            ], diib_en_room_common(2)))],
        ['type' => 'diib_room', 'source' => 'uc-kisilik-oda', 'slug' => 'triple-room', 'title' => 'Triple Room',
            'excerpt' => 'A stone room for three: friends, families with one child or three colleagues travelling together.',
            'content' => diib_en_blocks(array_merge([
                ['h2', 'A stone room for three'],
                ['p', 'Our triple room is for groups of friends, families with one child or three people travelling for work. The cut-stone walls and vaulted ceiling of the 175-year-old Diib House mansion are kept in this room too. There are four rooms of this type.'],
                ['p', 'The room has air conditioning and its own private bathroom. We did not add a TV: Diib House is a family hotel and the thing our guests mention most is the quiet. In the evening you will not hear the city through the thick stone walls.'],
                ['p', 'The mansion is inside the protected old town. Balıklıgöl is about a five-minute walk away, with a 300-year-old mosque and the historic bazaar nearby, so three of you can see most of the old city on foot.'],
                ['p', "We do not serve breakfast; Urfa’s breakfast places are affordable and varied, and there is a lot more to try. See our $guide for ideas."],
            ], diib_en_room_common(3)))],
        ['type' => 'diib_room', 'source' => 'aile-odasi', 'slug' => 'family-room', 'title' => 'Family Room for 4',
            'excerpt' => 'A quiet room for families of four in a historic stone mansion near Balıklıgöl.',
            'content' => diib_en_blocks(array_merge([
                ['h2', 'For families of four'],
                ['p', 'Our family room sleeps up to four. Diib House is a family hotel, and we know that for families with children peace and quiet matter most. The cut-stone walls and vaulted ceiling of the 175-year-old mansion keep outside noise out.'],
                ['p', 'The room has air conditioning and a private bathroom. There is no TV; after a day of sightseeing, a calm room makes it easier for everyone to fall asleep. There is one room of this type, so we recommend asking about your dates early.'],
                ['p', 'The location is easy with children: the mansion is inside the protected old town, about a five-minute walk from Balıklıgöl. Feeding the fish, wandering the bazaar or going out for dinner are all a few minutes on foot.'],
                ['p', "We do not serve breakfast: Urfa’s breakfast places are affordable and practical for families. Our favourite local dishes are in our $guide."],
            ], diib_en_room_common(4)))],
        ['type' => 'diib_room', 'source' => 'genis-aile-odasi', 'slug' => 'large-family-room', 'title' => 'Large Family Room for 6',
            'excerpt' => 'Our largest room, for up to six guests: large families or small groups who want to stay together.',
            'content' => diib_en_blocks(array_merge([
                ['h2', 'For large families and small groups, up to six guests'],
                ['p', 'Our large family room sleeps up to six, so big families or small groups travelling together can stay in one room instead of splitting up. There is one room of this type in the mansion.'],
                ['p', 'The room has the cut-stone walls and vaulted ceiling of the 175-year-old Diib House mansion, with air conditioning and a private bathroom. There is no TV; Diib House is a family hotel and its best feature is the quiet.'],
                ['p', 'The mansion is inside the protected old town, about a five-minute walk from Balıklıgöl, with a 300-year-old mosque and the historic bazaar close by. Even as a large group you can explore the old city without a car.'],
                ['p', "We do not serve breakfast; Urfa’s breakfast places are affordable and easy for groups. For the rest of Urfa’s food, see our $guide."],
            ], diib_en_room_common(6)))],
        ['type' => 'diib_room', 'source' => 'hamamli-tas-oda', 'slug' => 'stone-room-with-hammam', 'title' => 'Stone Room with Hammam',
            'excerpt' => 'A double room with stone walls and its own traditional hammam section.',
            'content' => diib_en_blocks(array_merge([
                ['h2', 'A double room with a traditional hammam'],
                ['p', 'The Stone Room with Hammam is the most special room in the mansion: a double room with a stone-walled sleeping area next to its own traditional hammam section. There is one room of this type.'],
                ['p', 'The cut-stone walls and vaulted ceiling of the 175-year-old Diib House mansion are at their most striking here. The room has air conditioning. There is no TV; this room is for listening to the silence of the stones and resting after the journey.'],
                ['p', 'The mansion is inside the protected old town, about a five-minute walk from Balıklıgöl, with a 300-year-old mosque and the historic bazaar within walking distance.'],
                ['p', "We do not serve breakfast; Urfa’s breakfast places are affordable and there is plenty to try in the city. Our tips are in our $guide."],
            ], diib_en_room_common(2)))],

        // Rehber yazıları
        ['type' => 'post', 'source' => 'gobeklitepeye-nasil-gidilir', 'slug' => 'how-to-get-to-gobeklitepe', 'title' => 'How to Get to Göbeklitepe from Şanlıurfa',
            'excerpt' => 'Getting from central Şanlıurfa to Göbeklitepe by car, taxi, tour or municipal bus, with practical tips for your visit.',
            'content' => diib_en_blocks([
                ['p', 'Göbeklitepe is about 17 km east of central Şanlıurfa, near the Örencik neighbourhood. Most visitors stay in the city and go on a day trip.'],
                ['h2', 'Ways to get there'],
                ['ul', ['<strong>Your own or a rental car:</strong> the most flexible option. There is parking at the site. The drive usually takes around half an hour, depending on traffic.', '<strong>Taxi:</strong> easy to find in the old town. Agree on a pick-up time with the driver or keep their number for the way back.', '<strong>Tour:</strong> day tours combine Göbeklitepe with Karahantepe or Harran.', '<strong>Municipal bus:</strong> Şanlıurfa Metropolitan Municipality runs buses to Göbeklitepe. Routes and times can change, so check the latest information with the municipality before you go.']],
                ['h2', 'Tips for your visit'],
                ['ul', ['Go early in the morning: it is cooler and less crowded.', 'Take time for the visitor centre and exhibition at the entrance; they give you the context before you walk around the excavation.', 'There is an entrance fee. For current prices, Museum Pass (Müzekart) validity and opening hours, see muze.gov.tr.', 'The summer sun is strong: bring a hat and water.']],
                ['h2', 'Where to stay for Göbeklitepe'],
                ['p', 'Most visitors stay in the city, go to Göbeklitepe in the morning and explore the old town in the afternoon. Diib House is in a 175-year-old stone mansion about a five-minute walk from Balıklıgöl. <a href="{{rooms}}">See our rooms</a> or message us on WhatsApp with your dates.'],
            ])],
        ['type' => 'post', 'source' => 'sanliurfa-2-gunluk-gezi-rotasi', 'slug' => 'sanliurfa-2-day-itinerary', 'title' => 'Şanlıurfa in Two Days: An Itinerary',
            'excerpt' => 'Two days in Şanlıurfa: day one on foot around the old town and Balıklıgöl, day two at Göbeklitepe and around.',
            'content' => diib_en_blocks([
                ['p', 'You can see Şanlıurfa in two days. Give the first day to the old town and the second to the Taş Tepeler (Stone Hills) sites, and you will see the highlights without rushing.'],
                ['h2', 'Day 1: The old town on foot'],
                ['ul', ['<strong>Morning:</strong> Balıklıgöl, the Halil-ür Rahman Mosque and Ayn Zeliha Lake. Mornings are cool and calm.', '<strong>Midday:</strong> the covered bazaars and Gümrük Hanı. Stop in the courtyard for a mırra or a tea.', '<strong>Afternoon:</strong> Şanlıurfa Archaeology Museum and Haleplibahçe Mosaic Museum. Seeing the museum before Göbeklitepe makes the next day easier to understand.', '<strong>Evening:</strong> sunset below Urfa Castle, then dinner in the old town.']],
                ['h2', 'Day 2: Göbeklitepe and around'],
                ['ul', ["<strong>Morning:</strong> Göbeklitepe, about 17 km east of the city centre; it is less crowded early. Here is $gob.", '<strong>Afternoon:</strong> depending on your time, Karahantepe or Harran. They are in different directions, so you may need to choose one.', '<strong>Evening:</strong> back to the city to rest.']],
                ['h2', 'Getting around'],
                ['ul', ['Most sights in the old town are within walking distance of each other.', 'For Göbeklitepe, Karahantepe and Harran, a rental car, a taxi or a tour is easiest. Check the municipality for current Göbeklitepe bus times.', 'For opening hours and entrance fees of museums and sites, see muze.gov.tr.']],
                ['h2', 'Where to stay'],
                ['p', 'Day one is done entirely on foot, so staying in the old town saves time. Diib House is a 175-year-old stone mansion about a five-minute walk from Balıklıgöl; <a href="{{rooms}}">see our rooms</a>.'],
            ])],
        ['type' => 'post', 'source' => 'sanliurfada-nerede-kalinir', 'slug' => 'where-to-stay-in-sanliurfa', 'title' => 'Where to Stay in Şanlıurfa: Old Town or New Town?',
            'excerpt' => 'Old town or new town? The pros of staying near Balıklıgöl in Şanlıurfa and what to keep in mind.',
            'content' => diib_en_blocks([
                ['p', 'The first question most visitors to Şanlıurfa ask is whether to stay in the old town or in a hotel in the newer districts. The answer depends on what you want to do.'],
                ['h2', 'The old town: around Balıklıgöl and the bazaar'],
                ['p', 'The historic city is gathered around Balıklıgöl, Urfa Castle and the covered bazaars. Stay here and you can spend most of the day on foot: Balıklıgöl in the morning, the bazaar at midday, tea below the castle in the evening. Many places to stay here are restored stone mansions with characterful rooms, and there are only a few rooms in each.'],
                ['ul', ['Plus: walking distance to the historic sights and places to eat', 'Plus: cool, quiet rooms in stone mansions', 'Keep in mind: narrow streets mean you cannot always drive to the door; street parking and nearby car parks are used']],
                ['h2', 'The newer districts'],
                ['p', 'The newer areas spreading out from the centre have larger, chain-style hotels. They can suit travellers with a car, business visitors or anyone looking for facilities such as a pool or gym. To reach the historic centre you will usually need a car or taxi.'],
                ['h2', 'Where to stay for Göbeklitepe'],
                ['p', "Göbeklitepe is about 17 km east of the city centre, and most visitors stay in the city and go on a day trip. Going to Göbeklitepe early and exploring the old town in the afternoon is a practical way to see Urfa’s highlights in two days. Here is $gob."],
                ['h2', 'Diib House Hotel'],
                ['p', 'Diib House is a 175-year-old stone mansion inside the protected old town, about a five-minute walk from Balıklıgöl. It has 11 rooms with cut-stone walls and vaulted ceilings; every room has air conditioning and a private bathroom, and there are no TVs. We do not serve breakfast because there are plenty of affordable breakfast places nearby. <a href="{{rooms}}">See our rooms and capacities</a>.'],
            ])],
        ['type' => 'post', 'source' => 'sanliurfada-ne-yenir', 'slug' => 'what-to-eat-in-sanliurfa', 'title' => 'What to Eat in Şanlıurfa: Dishes You Should Try',
            'excerpt' => 'Isot, çiğ köfte, Urfa kebab, liver, şıllık and mırra: what to try in Şanlıurfa’s kitchen.',
            'content' => diib_en_blocks([
                ['p', 'Şanlıurfa has one of the richest regional cuisines in Türkiye. That is why we do not serve breakfast at Diib House: we suggest our guests start the day at the city’s own tables.'],
                ['h2', 'Isot'],
                ['p', 'Urfa’s own dried pepper. It is dark, slightly smoky and has a gentle, sweetish heat. It goes into many dishes, from çiğ köfte and kebabs to breakfast eggs and salads. Pick some up at the bazaar before you leave.'],
                ['h2', 'Çiğ köfte'],
                ['p', 'Seen as a symbol of Urfa, çiğ köfte is made by kneading fine bulgur with isot for a long time. You will find meat and meat-free versions in the bazaar.'],
                ['h2', 'Kebabs and liver'],
                ['ul', ['<strong>Urfa kebab:</strong> a mild minced-meat kebab served with grilled peppers, tomatoes and onions.', '<strong>Liver kebab:</strong> eaten at breakfast in Urfa too; liver on skewers with isot and greens.', '<strong>Lahmacun:</strong> thin dough topped with a mince mixture rich in isot.']],
                ['h2', 'Sweets and drinks'],
                ['ul', ['<strong>Şıllık:</strong> a traditional dessert of thin crepe-like pastry, walnuts or pistachios and syrup.', '<strong>Mırra:</strong> a very strong, bitter coffee served in tiny cups. Try it in the courtyard of an old caravanserai.', '<strong>Menengiç coffee:</strong> made from wild pistachio, milky and smooth.']],
                ['h2', 'Where to have breakfast'],
                ['p', 'The old town, especially around Balıklıgöl and the bazaar, has affordable breakfast places and liver grills. Having breakfast somewhere different each morning is one of the nicest ways to get to know Urfa. For planning your days, see our <a href="{{post:sanliurfa-2-day-itinerary}}">two-day itinerary</a>.'],
            ])],
        ['type' => 'post', 'source' => 'gobeklitepe-zamanin-unuttugu-tapinak', 'slug' => 'gobeklitepe-the-temple-time-forgot', 'title' => 'Göbeklitepe: The Temple Time Forgot',
            'excerpt' => 'Göbeklitepe, just outside Şanlıurfa, is around 12,000 years old. What you see there and how to plan your visit.',
            'seo_title' => 'Göbeklitepe: Visiting the World’s Oldest Temple | Diib House Hotel',
            'seo_desc' => 'Göbeklitepe near Şanlıurfa is around 12,000 years old. What to see, when to go and how to plan a visit from the old town.',
            'content' => diib_en_blocks([
                ['p', 'Just outside Şanlıurfa stand the stones of what is often called the world’s oldest temple. Much of what we thought we knew about early human history is being rewritten here.'],
                ['p', 'The first time you walk in, you realise Göbeklitepe is more than a pile of stones. Around 12,000 years of silence speak here. Looking at the stone pillars, you feel as if you have stepped out of today and into another age.'],
                ['h2', 'What you will see'],
                ['p', 'The modern visitor centre at the entrance, with its films and archaeological finds, gives you the background. The real impact comes at the end of the walkway, when you stand in the shadow of the huge T-shaped pillars: human figures, arms carved along the sides, hands resting on the belly, and animal reliefs. We still do not fully know how the people who built them managed it.'],
                ['h2', 'Tips for your visit'],
                ['ul', ['Go early in the morning: it is cooler and quieter.', 'Spend some time in the visitor centre before walking around the excavation.', 'For opening hours, entrance fees and Museum Pass (Müzekart) validity, see muze.gov.tr.', 'The summer sun is strong: bring a hat and water.']],
                ['h2', 'Getting there from Diib House'],
                ['p', "The drive from Diib House takes about 25–30 minutes. Here is $gob by car, taxi, tour or bus. Diib House is a 175-year-old stone mansion about a five-minute walk from Balıklıgöl; <a href=\"{{rooms}}\">see our rooms</a>."],
            ])],
        ['type' => 'post', 'source' => 'balikligol-suyun-icindeki-sir', 'slug' => 'balikligol-the-sacred-fish-lake', 'title' => 'Balıklıgöl: The Secret in the Water',
            'excerpt' => 'The sacred fish lake at the heart of Şanlıurfa, its legend and the best time to visit.',
            'seo_title' => 'Balıklıgöl: Şanlıurfa’s Sacred Fish Lake | Diib House Hotel',
            'seo_desc' => 'Balıklıgöl, the sacred fish lake at the heart of Şanlıurfa: the legend of Abraham, the best time to visit, and a hotel a short walk away.',
            'content' => diib_en_blocks([
                ['p', 'Picture a lake whose fish are sacred, whose legends are full of wonder and whose air is calm. This is where the heart of Şanlıurfa beats.'],
                ['p', 'Balıklıgöl sits right in the middle of the city, tucked between stone walls like a hidden garden. Sitting by the water and watching the fish drift slowly past, you feel time slowing down.'],
                ['h2', 'The legend'],
                ['p', 'Tradition holds that this is where the Prophet Abraham was thrown into the fire. According to the story, the fire turned into water and the burning logs into fish. That is why the fish here are considered sacred and are never eaten. People simply watch them, in peace.'],
                ['h2', 'When to go'],
                ['p', 'Come at sunrise or in the evening around the call to prayer. When the lights come on, the stones take on a different kind of beauty. While you are here, see the Halil-ür Rahman Mosque and Ayn Zeliha Lake next door.'],
                ['h2', 'Staying nearby'],
                ['p', "Balıklıgöl is a 5–7 minute walk from Diib House, a 175-year-old stone mansion in the protected old town. <a href=\"{{rooms}}\">See our rooms</a>, or plan your days with our $guide."],
            ])],
        ['type' => 'post', 'source' => 'karahantepe-gobeklitepenin-sessiz-kardesi', 'slug' => 'karahantepe-gobeklitepes-quiet-sibling', 'title' => 'Karahantepe: Göbeklitepe’s Quiet Sibling',
            'excerpt' => 'As old as Göbeklitepe but far less visited: what Karahantepe is like and how to plan the trip from Şanlıurfa.',
            'seo_title' => 'Karahantepe: Göbeklitepe’s Quiet Sibling | Diib House Hotel',
            'seo_desc' => 'Karahantepe is as old as Göbeklitepe but far quieter. What you will see, how long the drive from Şanlıurfa takes and tips for your visit.',
            'content' => diib_en_blocks([
                ['p', 'Everyone talks about Göbeklitepe; Karahantepe is something you feel. Few people know it yet, but what you see here stays with you.'],
                ['p', 'On the road, among stone and earth, you feel as if you are lost in the desert. Then, suddenly, Karahantepe appears in front of you.'],
                ['h2', 'What makes it different'],
                ['p', 'It is as old as Göbeklitepe, but far rawer. Carved figures, reliefs and a large human head: everything has been left as it is, plain and bare. Walking around, it feels less like an excavation site and more like a dream in which you touch history directly. The only thing breaking the silence is the sound of your own footsteps.'],
                ['h2', 'Planning your visit'],
                ['ul', ['The drive from the city centre takes about 50–55 minutes.', 'There are still few signs on site, so going with a local guide or an organised tour makes the visit easier.', 'Karahantepe and Harran are in different directions; on a short trip you may need to choose one.', 'For opening hours and entrance details, see muze.gov.tr.']],
                ['h2', 'Where to stay'],
                ['p', "Most visitors base themselves in the city. Diib House is a 175-year-old stone mansion about a five-minute walk from Balıklıgöl; <a href=\"{{rooms}}\">see our rooms</a>. For more ideas, see our <a href=\"{{post:sanliurfa-2-day-itinerary}}\">two-day itinerary</a>."],
            ])],
        ['type' => 'post', 'source' => 'harran-kumun-altindaki-bilgelik', 'slug' => 'harran-wisdom-beneath-the-sand', 'title' => 'Harran: Wisdom Beneath the Sand',
            'excerpt' => 'Harran’s beehive houses, its long tradition of learning and how to plan a half-day trip from Şanlıurfa.',
            'seo_title' => 'Harran Beehive Houses: A Day Trip from Şanlıurfa | Diib House Hotel',
            'seo_desc' => 'Harran’s cone-roofed beehive houses and ancient centre of learning, about 45 minutes from Şanlıurfa. What to see and when to go.',
            'content' => diib_en_blocks([
                ['p', 'With its cone-roofed houses, Harran looks like a film set. In fact it is a cradle of civilisation that was home to one of the earliest centres of learning in history.'],
                ['h2', 'The beehive houses'],
                ['p', 'The first thing you notice in Harran is the cone-roofed houses. From outside they look like giant beehives. Step inside and it is cool, like an oasis in the Şanlıurfa heat.'],
                ['h2', 'A place of learning'],
                ['p', 'Every stone here has something to tell. Some of the earliest recorded astronomical observations were made on this land, so even looking up at the stars feels meaningful. Walking with a guide and touching the stones of the old university ruins is a moving experience.'],
                ['h2', 'Planning your trip'],
                ['ul', ['The drive from Diib House takes about 45 minutes.', 'Leave in the morning: you can see the beehive houses and be back in the city before sunset.', 'In summer, the midday heat is intense; bring a hat and water.']],
                ['h2', 'Where to stay'],
                ['p', "Diib House is a 175-year-old stone mansion about a five-minute walk from Balıklıgöl, a good base for day trips to Harran and Göbeklitepe. <a href=\"{{rooms}}\">See our rooms</a>, or browse our $guide."],
            ])],
        ['type' => 'post', 'source' => 'sanliurfa-havalimani-ve-otogardan-otele-ulasim', 'slug' => 'getting-to-diib-house-from-sanliurfa-airport-and-bus-station', 'title' => 'Getting to Our Hotel from Şanlıurfa Airport and Bus Station',
            'excerpt' => 'How to get from Şanlıurfa GAP Airport and the intercity bus station to Diib House near Balıklıgöl: Havaş shuttle, taxi and car.',
            'seo_title' => 'Şanlıurfa Airport and Bus Station to Balıklıgöl | Diib House Hotel',
            'seo_desc' => 'How to get from Şanlıurfa GAP Airport and the bus station to our hotel near Balıklıgöl by Havaş shuttle, taxi or car, with distances and practical tips.',
            'content' => diib_en_blocks([
                ['p', 'Diib House is in the historic centre of Şanlıurfa, within walking distance of Balıklıgöl. Here are the easiest ways to reach us if you arrive by plane or bus.'],
                ['h2', 'From GAP Airport'],
                ['p', 'Şanlıurfa GAP Airport is towards Karaköprü, about 35 km from the city centre. By car the drive usually takes 30–40 minutes.'],
                ['ul', [
                    '<strong>Havaş shuttle:</strong> shuttles run to the city centre in line with domestic arrivals and stop at points such as the Abide area and the bus station junction. The ride takes around 45 minutes. From Abide it is a short taxi ride to our hotel. Check current times and fares with Havaş.',
                    '<strong>Taxi:</strong> taxis wait outside arrivals and are the easiest way to come straight to us. Ask the fare before you get in or ask for the meter.',
                    '<strong>Rental car:</strong> rental companies are at the airport; handy if you plan day trips to Göbeklitepe and Harran.',
                ]],
                ['p', 'We do not run an airport shuttle, but message us on <a href="https://wa.me/905052296263">WhatsApp</a> or call and we can give you a price for a transfer.'],
                ['h2', 'From the intercity bus station'],
                ['p', 'Şanlıurfa intercity bus terminal is in the north of the city, in Karaköprü, about 6 km from the historic centre.'],
                ['ul', [
                    '<strong>Taxi:</strong> show the driver our address; the fare is around 300 TL. Or call us and we will arrange a taxi for your arrival or departure.',
                    '<strong>Bus:</strong> take a city bus from the bus station to the Toplama Merkezi (transfer centre), change to bus 63, get off at the Yıldız Meydanı stop and walk about 100 metres to our hotel.',
                ]],
                ['h2', 'By car'],
                ['ul', [
                    'Type “Diib House Otel” into your navigation app; Google Maps brings you straight to us.',
                    'We are in the narrow streets of the old town. There is street parking, and on busy days you can use the car park nearby.',
                    'Drop your bags near the door first, then park; it makes arrival easier.',
                ]],
                ['h2', 'Taxi tips'],
                ['ul', [
                    'Tell the driver “Balıklıgöl, Yusufpaşa Mahallesi, Diib House Otel”.',
                    'Cars cannot always reach the door in the narrow streets. Call us and we will meet you at a known point nearby.',
                    'Call us and we will arrange a taxi for your arrival or departure.',
                ]],
                ['p', 'Check-in is from 14:00 and check-out by 11:00. If you arrive early, leave your bags with us and start exploring Balıklıgöl. <a href="{{rooms}}">See our rooms and starting prices</a>.'],
            ])],
        ['type' => 'post', 'source' => 'urfa-sira-gecesi-rehberi', 'slug' => 'urfa-sira-night-guide', 'title' => 'A Guide to Urfa’s Sıra Night (Sıra Gecesi)',
            'excerpt' => 'What Şanlıurfa’s sıra night of music, conversation and hospitality is, how to join one and what to keep in mind.',
            'seo_title' => 'Urfa Sıra Night (Sıra Gecesi): What It Is and How to Go | Diib House Hotel',
            'seo_desc' => 'What is a sıra night in Şanlıurfa? Booking tips, dinner or no-dinner options, our recommended partner and where to stay afterwards.',
            'content' => diib_en_blocks([
                ['p', 'Leaving Şanlıurfa without going to a sıra night is like seeing only half the city. Many of our guests spend the day at Balıklıgöl and Göbeklitepe and end the evening at a sıra gecesi.'],
                ['h2', 'What is a sıra night?'],
                ['p', 'Sıra gecesi is Urfa’s centuries-old tradition of music, conversation and poetry. Groups of friends used to meet each week at a different member’s home, taking turns (sıra), which gave the gathering its name. Folk songs are sung, stories are told, food and drink are served generously, and traditional games are part of the night.'],
                ['p', 'Today’s sıra nights for visitors bring together live music, regional food and Urfa hospitality. You will often see çiğ köfte being kneaded at the table, şıllık dessert and bitter mırra coffee.'],
                ['h2', 'How to join one'],
                ['ul', [
                    '<strong>Book ahead.</strong> Weekends, holidays and the busy season fill up quickly.',
                    '<strong>With or without dinner?</strong> Many venues offer both; choose the dinner option if you want to eat there.',
                    '<strong>Confirm the time.</strong> Programmes usually start around dinner time and run late.',
                    '<strong>Families:</strong> mention children when you book.',
                ]],
                ['h2', 'Our sıra night partner'],
                ['p', 'We recommend our partner <a href="https://siragecesievi.com">Sıra Gecesi Evi</a>. Contact them directly for programme, menu and prices, or ask our reception during your stay and we will gladly help you book.'],
                ['h2', 'After the night'],
                ['p', 'Sıra nights finish late, so staying in the historic centre within walking distance of Balıklıgöl makes the way back easy. Diib House is a 175-year-old stone mansion; our rooms have air conditioning and a private bathroom and no TV, so a quiet sleep awaits. <a href="{{rooms}}">See our rooms</a> or message us your dates on <a href="https://wa.me/905052296263">WhatsApp</a>.'],
                ['p', 'For your days: <a href="{{post:sanliurfa-2-day-itinerary}}">Şanlıurfa in two days</a> and <a href="{{post:what-to-eat-in-sanliurfa}}">what to eat in Şanlıurfa</a>.'],
            ])],
        ['type' => 'post', 'source' => 'urfada-kahvalti-nerede-yapilir', 'slug' => 'breakfast-in-urfa', 'rev' => 2, 'title' => 'Breakfast in Urfa: What to Eat and Where',
            'excerpt' => 'From liver kebab to eggs with isot: what an Urfa breakfast looks like and where to have one near Balıklıgöl.',
            'seo_title' => 'Breakfast in Urfa: What to Eat and Where | Diib House Hotel',
            'seo_desc' => 'Where to have breakfast in Şanlıurfa: Zahter, Köprübaşı, Gümrük Hanı and Cevahir Han, plus morning liver kebab, tirit and street food.',
            'content' => diib_en_blocks([
                ['p', 'We do not serve breakfast at Diib House, and that is on purpose. In Urfa, breakfast happens in the bazaar and at the liver grills; spending the morning in a hotel dining room would mean missing one of the city’s best experiences. The breakfast places in the old town are affordable and within walking distance of our hotel.'],
                ['h2', 'What to eat'],
                ['ul', [
                    '<strong>Liver kebab:</strong> in Urfa, liver is a morning dish. Skewers grilled over charcoal come with flatbread, isot, parsley and onion. Liver grills open early.',
                    '<strong>Eggs with isot and menemen:</strong> isot, Urfa’s own dried pepper, gives fried eggs and menemen a smoky, gentle heat.',
                    '<strong>A classic breakfast plate:</strong> cheese, olives, tomatoes, cucumber, honey and butter with fresh bread or lavash.',
                    '<strong>Tea and mırra:</strong> after breakfast, have tea in a historic caravanserai courtyard, or a tiny cup of strong, bitter mırra.',
                ]],
                ['h2', 'Where to have breakfast: our picks'],
                ['p', '<strong>Local tradesmen’s breakfast:</strong> simple, no-frills but spotless places where locals eat before work. There is hardly a menu; just say how many of you there are and breakfast arrives.'],
                ['ul', [
                    '<a href="https://www.google.com/maps/search/?api=1&query=Zahter%20Kahvalt%C4%B1%20Salonu%20%C5%9Eanl%C4%B1urfa&query_place_id=ChIJv6GSmbtxNBURLi7a9Z0dAXc">Zahter Kahvaltı Salonu</a> (Kamberiye, Atatürk Bulvarı)',
                    '<a href="https://www.google.com/maps/search/?api=1&query=K%C3%B6pr%C3%BCba%C5%9F%C4%B1%20Kahvalt%C4%B1%20Salonu%20%C5%9Eanl%C4%B1urfa&query_place_id=ChIJn4dpnLtxNBURIYC1OVAxRSA">Köprübaşı Kahvaltı Salonu</a> (Kamberiye, Melik Cabbar Caddesi)',
                ]],
                ['p', '<strong>Breakfast in a historic building:</strong> <a href="https://www.google.com/maps/search/?api=1&query=G%C3%BCmr%C3%BCk%20Han%C4%B1%20%C5%9Eanl%C4%B1urfa&query_place_id=ChIJe7sqUZdxNBURKDfNkt0rQJA">Gümrük Hanı</a>, an Ottoman-era caravanserai. Have breakfast in the courtyard, then tea, mırra or menengiç coffee, and start exploring the bazaars from here.'],
                ['p', '<strong>A more upscale breakfast:</strong> <a href="https://www.google.com/maps/search/?api=1&query=Cevahir%20Han%20%C5%9Eanl%C4%B1urfa&query_place_id=ChIJUdY6IaNxNBURWqVqrMHVDMo">Cevahir Han</a>, a historic inn near the Archaeology Museum with a larger, more refined spread.'],
                ['h2', 'Instead of breakfast'],
                ['ul', [
                    '<strong>Liver:</strong> start the day with liver kebab at Haşimiye Square by Balıklıgöl.',
                    '<strong>Street food:</strong> try Urfa street flavours such as lolaz dürüm.',
                    '<strong>Tirit:</strong> a winter staple in Urfa: bread soaked in meat broth with meat. Start the day with a bowl of tirit soup or try gül tiriti.',
                ]],
                ['p', 'You can also ask our reception for our latest recommendations.'],
                ['h2', 'Tips'],
                ['ul', [
                    'Isot is spicy; if you are not used to heat, ask for it mild (“az acılı”).',
                    'Liver grills get busy in the morning, so going a little early saves waiting.',
                    'Prices vary; if there is no menu with prices, it is a good habit to ask before ordering.',
                ]],
                ['p', 'For the rest of Urfa’s cuisine see <a href="{{post:what-to-eat-in-sanliurfa}}">what to eat in Şanlıurfa</a>, and plan your days with our <a href="{{post:sanliurfa-2-day-itinerary}}">two-day itinerary</a>. <a href="{{rooms}}">See our rooms</a>.'],
            ])],
        ['type' => 'page', 'source' => 'balikligol-yakini-otel', 'slug' => 'hotel-near-balikligol', 'title' => 'Historic Stone Mansion Hotel near Balıklıgöl',
            'excerpt' => 'An 11-room boutique hotel in a 175-year-old stone mansion within walking distance of Balıklıgöl. Room types, starting prices and booking.',
            'seo_title' => 'Hotel near Balıklıgöl | 175-Year-Old Stone Mansion – Diib House Hotel',
            'seo_desc' => 'Boutique hotel in a 175-year-old stone mansion within walking distance of Balıklıgöl. 11 rooms with air conditioning and private bathroom, daily starting prices.',
            'content' => diib_en_blocks([
                ['p', 'Balıklıgöl is everyone’s first stop in Şanlıurfa. Diib House is a few minutes’ walk from the lake, in a 175-year-old stone mansion inside the protected old town. See the lake in the morning before the crowds, and walk back from the bazaar in the evening.'],
                ['h2', 'Why stay near Balıklıgöl?'],
                ['ul', [
                    '<strong>Everything within walking distance:</strong> Balıklıgöl, the Halil-ür Rahman Mosque, a 300-year-old mosque, the historic bazaars, Gümrük Hanı and the Archaeology Museum.',
                    '<strong>Fewer taxis:</strong> you do not need a car for the old town. Göbeklitepe is about 25–30 minutes away by car.',
                    '<strong>An easy walk home:</strong> after a sıra night or dinner, you can walk back.',
                ]],
                ['h2', 'Our rooms and starting prices'],
                ['p', 'Prices are updated daily from our online booking system and are starting prices per night; they vary by date.'],
                ['html', '[diib_rooms_prices]'],
                ['ul', [
                    'Rooms are 25–35 m², all with a private bathroom and air conditioning.',
                    'Cut-stone walls and vaulted ceilings.',
                    'No TV; a quiet, family-run hotel.',
                    'We do not serve breakfast, because Urfa’s breakfast is in its streets. <a href="{{post:breakfast-in-urfa}}">Our breakfast tips</a>.',
                    'Check-in 14:00, check-out 11:00.',
                ]],
                ['h2', 'Getting here and parking'],
                ['p', 'We are in the narrow streets of the old town. There is street parking, and on busy days you can use the car park nearby. See <a href="{{post:getting-to-diib-house-from-sanliurfa-airport-and-bus-station}}">how to get here from the airport and bus station</a>.'],
                ['h2', 'Booking'],
                ['p', 'Send your dates and number of guests on <a href="https://wa.me/905052296263">WhatsApp</a> or call +90 505 229 62 63; reception will confirm availability and price. See all room photos on <a href="{{rooms}}">our rooms page</a>.'],
            ])],
        ['type' => 'page', 'source' => 'sikca-sorulan-sorular', 'slug' => 'faq', 'title' => 'Frequently Asked Questions',
            'excerpt' => 'Check-in and check-out times, breakfast, parking, airport transfers, rooms and booking.',
            'seo_title' => 'FAQ | Diib House Hotel Şanlıurfa',
            'seo_desc' => 'Diib House FAQ: check-in 14:00, check-out 11:00, breakfast, parking, airport transfers, room types and booking on WhatsApp.',
            'content' => diib_en_blocks([
                ['h2', 'What are check-in and check-out times?'],
                ['p', 'Check-in is from 14:00 and check-out by 11:00. If you arrive early, leave your bags with us and start exploring.'],
                ['h2', 'Is breakfast included?'],
                ['p', 'We do not serve breakfast. Urfa has a rich breakfast culture and affordable places within walking distance. <a href="{{post:breakfast-in-urfa}}">Our breakfast tips</a>.'],
                ['h2', 'Is there parking?'],
                ['p', 'There is no private car park at the hotel. There is street parking nearby, and on busy days you can use the car park close by.'],
                ['h2', 'Do you offer an airport shuttle?'],
                ['p', 'We do not run an airport shuttle, but call us and we can give you a price for a transfer. We can also arrange a taxi for your arrival or departure. Details in our <a href="{{post:getting-to-diib-house-from-sanliurfa-airport-and-bus-station}}">getting here guide</a>.'],
                ['h2', 'How far is Balıklıgöl?'],
                ['p', 'A few minutes’ walk. The historic bazaars and a 300-year-old mosque are within walking distance too.'],
                ['h2', 'What is in the rooms?'],
                ['p', 'Rooms are 25–35 m², each with a private bathroom and air conditioning. There is no TV; we offer a quiet stay in a historic stone mansion.'],
                ['h2', 'Which room types do you have?'],
                ['p', 'Standard double, triple, family room for 4, large family room for 6, and a double stone room with hammam. 11 rooms in total. <a href="{{rooms}}">See rooms and prices</a>.'],
                ['h2', 'How do I book?'],
                ['p', 'Prices on the site are starting prices updated daily from our online booking system. Send your dates on <a href="https://wa.me/905052296263">WhatsApp</a> or call +90 505 229 62 63; reception will confirm availability and price.'],
                ['h2', 'Can you arrange a sıra night?'],
                ['p', 'Yes. We recommend our partner Sıra Gecesi Evi and can help you book. <a href="{{post:urfa-sira-night-guide}}">Our sıra night guide</a>.'],
                ['h2', 'How do I get to Göbeklitepe?'],
                ['p', 'About 25–30 minutes by car from the hotel. For taxi, rental car, tour and bus options see <a href="{{post:how-to-get-to-gobeklitepe}}">how to get to Göbeklitepe</a>.'],
            ])],
        ['type' => 'post', 'source' => 'halfeti-gezi-rehberi', 'slug' => 'halfeti-travel-guide', 'title' => 'Halfeti Travel Guide: The Sunken Town, Rumkale and the Boat Tour',
            'excerpt' => 'Getting from Şanlıurfa to Halfeti, the boat tour, Rumkale, Savaşan village and the black rose.',
            'seo_title' => 'Halfeti Travel Guide: Sunken Town and Boat Tour | Diib House Hotel',
            'seo_desc' => 'How to get from Şanlıurfa to Halfeti, the boat tour to Rumkale and sunken Savaşan village, the black rose, and day-trip tips.',
            'content' => diib_en_blocks([
                ['p', 'Halfeti, on the banks of the Euphrates, is the calmest and most photogenic day of a Şanlıurfa trip. When the Birecik Dam flooded much of the town, it created the “sunken town” you explore by boat today.'],
                ['h2', 'Getting there'],
                ['p', 'Halfeti is about 112 km from central Şanlıurfa; the drive usually takes 1.5–2 hours. A rental car or day tour is easiest; leave early and you can be back in Urfa by evening.'],
                ['h2', 'The boat tour'],
                ['p', 'The boat tour is a must. Depending on the route it takes about 1.5–2 hours and usually stops at:'],
                ['ul', [
                    '<strong>Rumkale:</strong> a hilltop fortress above the Euphrates that has hosted many civilisations.',
                    '<strong>Savaşan village:</strong> largely under water; the mosque minaret rising from the river is Halfeti’s symbol.',
                    '<strong>The stone houses of old Halfeti</strong> along the shore.',
                ]],
                ['h2', 'The black rose'],
                ['p', 'Halfeti is famous for its black rose (karagül). Spring and late autumn are good times to see it.'],
                ['h2', 'Tips'],
                ['ul', [
                    'Check boat times and the weather before you go.',
                    'Summer middays are tiring; take the boat in the morning or late afternoon.',
                    'Try Euphrates fish at the riverside restaurants.',
                ]],
                ['h2', 'Where to stay'],
                ['p', 'Visiting Halfeti as a day trip and staying in Şanlıurfa leaves your other days free for Balıklıgöl and Göbeklitepe. Diib House is a 175-year-old stone mansion within walking distance of Balıklıgöl; <a href="{{rooms}}">see our rooms</a>. For a route including Halfeti, see our <a href="{{post:sanliurfa-3-day-itinerary}}">three-day itinerary</a>.'],
            ])],
        ['type' => 'post', 'source' => 'sanliurfa-muzeleri', 'slug' => 'sanliurfa-archaeology-and-mosaic-museum', 'title' => 'Şanlıurfa Archaeology and Mosaic Museum: What to See',
            'excerpt' => 'The Balıklıgöl statue, Göbeklitepe finds and the Amazon queens mosaic: a guide to the Şanlıurfa Archaeology and Haleplibahçe Mosaic Museum.',
            'seo_title' => 'Şanlıurfa Archaeology and Mosaic Museum Guide | Diib House Hotel',
            'seo_desc' => 'What to see at the Şanlıurfa Archaeology Museum and Haleplibahçe Mosaic Museum: the Balıklıgöl statue, Göbeklitepe finds, Amazon mosaics and visiting tips.',
            'content' => diib_en_blocks([
                ['p', 'The best way to understand Göbeklitepe is to start at the Şanlıurfa Archaeology and Mosaic Museum, close to Balıklıgöl. Opened in 2015, the complex brings together the Archaeology Museum and the Haleplibahçe Mosaic Museum.'],
                ['h2', 'Archaeology Museum'],
                ['p', 'Finds are displayed in chronological order with reconstructions, taking you through the region’s history from the Neolithic to the Ottoman period.'],
                ['ul', [
                    '<strong>The Balıklıgöl statue:</strong> dated to around 9500 BC and known as the oldest life-size human statue.',
                    '<strong>Finds from Göbeklitepe and Karahantepe:</strong> original pieces from the excavations and a reconstruction of the T-shaped pillars.',
                ]],
                ['h2', 'Haleplibahçe Mosaic Museum'],
                ['p', 'Floor mosaics from Roman villas are preserved where they were found, under a large dome. The most famous shows warrior Amazon queens hunting; the Orpheus mosaic is another highlight.'],
                ['h2', 'Visiting tips'],
                ['ul', [
                    'Seeing the museum before Göbeklitepe makes the site much easier to understand.',
                    'Allow at least 2–3 hours for both museums; the route is long.',
                    'For current opening hours, entrance fees and Museum Pass validity, see muze.gov.tr.',
                ]],
                ['h2', 'From our hotel'],
                ['p', 'The museum is in Haleplibahçe, near Balıklıgöl: a walk or a short taxi ride from Diib House. Plan your days with our <a href="{{post:sanliurfa-2-day-itinerary}}">two-day</a> and <a href="{{post:sanliurfa-3-day-itinerary}}">three-day</a> itineraries; <a href="{{rooms}}">our rooms</a>.'],
            ])],
        ['type' => 'post', 'source' => 'sanliurfa-tarihi-carsilar', 'slug' => 'sanliurfa-historic-bazaars', 'title' => 'Şanlıurfa’s Historic Bazaars: Gümrük Hanı, the Bedesten and the Coppersmiths',
            'excerpt' => 'Gümrük Hanı, the Bedesten (Kazaz Pazarı), Sipahi Pazarı and the Coppersmiths’ Bazaar: what to do and buy in the old bazaars next to Balıklıgöl.',
            'seo_title' => 'Şanlıurfa Historic Bazaars and Gümrük Hanı Guide | Diib House Hotel',
            'seo_desc' => 'Şanlıurfa’s historic bazaars: Gümrük Hanı, the Bedesten (Kazaz Pazarı), Sipahi Pazarı and the coppersmiths. What to buy and where to take a break.',
            'content' => diib_en_blocks([
                ['p', 'Right next to Balıklıgöl is a bazaar quarter full of shops where tradespeople have done the same work for centuries. It is not a museum; it is a living bazaar where people still shop, drink tea and talk.'],
                ['h2', 'Gümrük Hanı'],
                ['p', 'Built in the 16th century under Suleiman the Magnificent, Gümrük Hanı is the heart of the bazaar. Drinking tea, mırra or menengiç coffee in the courtyard on Haşimiye Square is a must; the courtyard is lovely for breakfast too.'],
                ['h2', 'The Bedesten (Kazaz Pazarı)'],
                ['p', 'Right next to Gümrük Hanı, the Bedesten is one of the liveliest corners of the bazaar, with colourful fabrics, shawls and regional clothing.'],
                ['h2', 'Sipahi Pazarı and the Coppersmiths’ Bazaar'],
                ['ul', [
                    '<strong>Sipahi Pazarı:</strong> kilims, rugs and old objects.',
                    '<strong>Coppersmiths’ Bazaar:</strong> craftsmen still hammer copper here.',
                    'The jewellers’, henna and shoemakers’ markets are in the same area.',
                ]],
                ['h2', 'What to buy'],
                ['ul', [
                    'Isot and spices',
                    'Copperware and handicrafts',
                    'Shawls, puşi scarves and local fabrics',
                    'Nuts and local sweets',
                ]],
                ['h2', 'Tips'],
                ['ul', [
                    'The bazaar is liveliest in the morning and quieter in the midday heat; in summer go early.',
                    'Asking prices and bargaining are part of bazaar culture.',
                ]],
                ['p', 'The bazaars are within walking distance of Diib House. For breakfast see <a href="{{post:breakfast-in-urfa}}">our tips</a>, and for food <a href="{{post:what-to-eat-in-sanliurfa}}">what to eat in Şanlıurfa</a>; <a href="{{rooms}}">our rooms</a>.'],
            ])],
        ['type' => 'post', 'source' => 'urfaya-ne-zaman-gidilir', 'slug' => 'best-time-to-visit-sanliurfa', 'title' => 'When to Visit Şanlıurfa: Urfa Season by Season',
            'excerpt' => 'The best months to visit Şanlıurfa, with temperatures, pros and tips for each season.',
            'seo_title' => 'Best Time to Visit Şanlıurfa | Diib House Hotel',
            'seo_desc' => 'When to visit Şanlıurfa: spring and autumn are most comfortable; summer highs top 38 °C; winter brings tirit and a quiet city. Based on official weather data.',
            'content' => diib_en_blocks([
                ['p', 'You can visit Şanlıurfa in any season, but the weather shapes your trip. The temperatures below are long-term averages from the Turkish State Meteorological Service.'],
                ['h2', 'Spring (March–May): the most comfortable'],
                ['p', 'Average highs are around 22 °C in April and 29 °C in May. These are the best months for open-air sites such as Göbeklitepe, Harran and Halfeti, and the black rose season in Halfeti.'],
                ['h2', 'Summer (June–August): very hot'],
                ['p', 'In July and August average highs exceed 38 °C and it hardly ever rains. If you come in summer, see open-air sites early in the morning, spend midday in the museum or your cool stone room, and enjoy Balıklıgöl and the bazaars in the evening. All our rooms have air conditioning.'],
                ['h2', 'Autumn (September–November): the second-best time'],
                ['p', 'Average highs are around 27 °C in October and 19 °C in November. The heat has passed and the city is still lively.'],
                ['h2', 'Winter (December–February): quiet'],
                ['p', 'In January days average about 10 °C and nights about 2 °C; snow is rare. The city is quieter. Winter is the season for tirit soup; see <a href="{{post:breakfast-in-urfa}}">our breakfast tips</a>.'],
                ['h2', 'In short'],
                ['ul', [
                    '<strong>Best:</strong> April–May and October–November.',
                    '<strong>In summer:</strong> go out early and avoid the midday heat.',
                    '<strong>Holidays and weekends:</strong> the city gets busy; book early.',
                ]],
                ['p', 'Once you have your dates, see <a href="{{rooms}}">our rooms and starting prices</a> or message us on <a href="https://wa.me/905052296263">WhatsApp</a>.'],
            ])],
        ['type' => 'post', 'source' => 'sanliurfa-3-gunluk-gezi-rotasi', 'slug' => 'sanliurfa-3-day-itinerary', 'title' => 'Şanlıurfa in Three Days: An Itinerary',
            'excerpt' => 'Three days in Şanlıurfa: the old town and a sıra night, the museum and Göbeklitepe, and a boat trip in Halfeti.',
            'seo_title' => 'Şanlıurfa 3-Day Itinerary: Göbeklitepe and Halfeti | Diib House Hotel',
            'seo_desc' => 'Three days in Şanlıurfa: day 1 Balıklıgöl, bazaars and a sıra night; day 2 the museum and Göbeklitepe; day 3 a Halfeti boat trip. Practical route and tips.',
            'content' => diib_en_blocks([
                ['p', 'With three days you can see both Şanlıurfa’s old town and the big sights around it without rushing. Only two days? See our <a href="{{post:sanliurfa-2-day-itinerary}}">two-day itinerary</a>.'],
                ['h2', 'Day 1: The old town and a sıra night'],
                ['ul', [
                    '<strong>Morning:</strong> breakfast at a local salon, then Balıklıgöl, the Halil-ür Rahman Mosque and Ayn Zeliha.',
                    '<strong>Midday:</strong> the historic bazaars and a tea or mırra break at Gümrük Hanı.',
                    '<strong>Late afternoon:</strong> sunset from Urfa Castle.',
                    '<strong>Evening:</strong> a sıra night.',
                ]],
                ['h2', 'Day 2: The museum and Göbeklitepe'],
                ['ul', [
                    '<strong>Morning:</strong> the Archaeology and Haleplibahçe Mosaic Museum, the best preparation for Göbeklitepe.',
                    '<strong>Afternoon:</strong> Göbeklitepe, about 25–30 minutes by car from the hotel. With time to spare, Karahantepe or Harran.',
                    '<strong>Evening:</strong> dinner in town.',
                ]],
                ['h2', 'Day 3: Halfeti'],
                ['ul', [
                    '<strong>Morning:</strong> set off for Halfeti (about 112 km, 1.5–2 hours).',
                    '<strong>Midday:</strong> boat tour to Rumkale and sunken Savaşan village; Euphrates fish by the river.',
                    '<strong>Evening:</strong> back to Şanlıurfa.',
                ]],
                ['h2', 'Tips'],
                ['ul', [
                    'For Göbeklitepe, Harran and Halfeti, a rental car or tour is easiest.',
                    'In summer, see open-air sites early in the morning.',
                    'For current opening hours of museums and sites, see muze.gov.tr.',
                ]],
                ['p', 'Day one is done entirely on foot, so staying in the old town saves a lot of time. Diib House is within walking distance of Balıklıgöl; <a href="{{rooms}}">see our rooms</a>. More detail: <a href="{{post:sanliurfa-archaeology-and-mosaic-museum}}">museum guide</a>, <a href="{{post:halfeti-travel-guide}}">Halfeti guide</a>, <a href="{{post:urfa-sira-night-guide}}">sıra night guide</a>.'],
            ])],
        ['type' => 'page', 'source' => 'sanliurfa-hamamli-otel', 'slug' => 'sanliurfa-hotel-with-hammam-room', 'title' => 'A Hotel Room with Its Own Hammam in Şanlıurfa',
            'excerpt' => 'Diib House’s Stone Room with Hammam: a double room with a stone-walled sleeping area and a traditional hammam section, a short walk from Balıklıgöl.',
            'seo_title' => 'Şanlıurfa Hotel with Private Hammam Room | Diib House Hotel',
            'seo_desc' => 'Looking for a hotel room with a hammam in Şanlıurfa? A double room with a traditional hammam section in a 175-year-old stone mansion near Balıklıgöl.',
            'content' => diib_en_blocks([
                ['p', 'Few hotels in Şanlıurfa have a hammam inside the room. Diib House’s <strong>Stone Room with Hammam</strong> is a double room with a stone-walled sleeping area and a traditional hammam section next to it. There is only one room of this type in the mansion.'],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/hamamli-1.jpg')) . '" alt="The sleeping area of the stone room with hammam" loading="lazy"></figure>'],
                ['h2', 'About the room'],
                ['ul', [
                    'Double room for up to 2 guests.',
                    'Traditional hammam section and a private bathroom.',
                    'Cut-stone walls and the vaulted ceiling of the 175-year-old mansion.',
                    'Air conditioning, no TV, for a quiet stay.',
                ]],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/hamamli-2-682x1024.jpg')) . '" alt="The stone-walled hammam section" loading="lazy"></figure>'],
                ['h2', 'Current starting price'],
                ['html', '[diib_rooms_prices rooms="hamamli-tas-oda"]'],
                ['p', 'The price is updated daily from our online booking system and is a starting price per night.'],
                ['h2', 'Location'],
                ['p', 'The mansion is in the protected old town, a few minutes’ walk from Balıklıgöl. The historic bazaars and a 300-year-old mosque are within walking distance too.'],
                ['h2', 'Good to know'],
                ['ul', [
                    'Check-in 14:00, check-out 11:00.',
                    'We do not serve breakfast; see <a href="{{post:breakfast-in-urfa}}">our breakfast tips</a>.',
                    'Ask reception about using the hammam section when you book.',
                ]],
                ['p', 'With only one such room, ask about your dates early: message us on <a href="https://wa.me/905052296263">WhatsApp</a> or call +90 505 229 62 63. <a href="{{rooms}}stone-room-with-hammam">All photos of the room</a>.'],
            ])],
        ['type' => 'page', 'source' => 'sanliurfa-aile-oteli', 'slug' => 'family-hotel-sanliurfa', 'title' => 'Family Hotel in Şanlıurfa: Rooms for 3, 4 and 6',
            'excerpt' => 'A quiet, family-run hotel within walking distance of Balıklıgöl: rooms for 3, 4 and 6, current prices and practical tips for families.',
            'seo_title' => 'Family Hotel in Şanlıurfa | Rooms for 4 and 6 – Diib House Hotel',
            'seo_desc' => 'A family hotel in Şanlıurfa: rooms for 3, 4 and 6 in a stone mansion near Balıklıgöl. Air conditioning, private bathroom, a quiet setting and daily prices.',
            'content' => diib_en_blocks([
                ['p', 'Diib House is family-run, and what our guests mention most is how quiet the mansion is. Large families and groups travelling together can stay in one room instead of splitting up.'],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/genis-aile-4-768x1024.jpg')) . '" alt="Several beds in the large family room" loading="lazy"></figure>'],
                ['h2', 'Our family rooms'],
                ['ul', [
                    '<strong>Triple room</strong> (4 rooms): for families with one child and groups of three.',
                    '<strong>Family room for 4</strong> (1 room): for families of four.',
                    '<strong>Large family room for 6</strong> (1 room): for families and groups of up to six.',
                ]],
                ['html', '[diib_rooms_prices rooms="uc-kisilik-oda,aile-odasi,genis-aile-odasi"]'],
                ['p', 'Prices are updated daily from our online booking system and are starting prices per night. Bed layouts vary by room; ask about cots or bed arrangements when you book.'],
                ['html', '<figure class="wp-block-image"><img src="' . esc_url(home_url('/wp-content/uploads/2026/11/aile-1-683x1024.jpg')) . '" alt="Beds and a wall rug in the family room for four" loading="lazy"></figure>'],
                ['h2', 'Why families like it'],
                ['ul', [
                    '<strong>Quiet:</strong> thick stone walls keep out street noise, and there is no TV in the rooms.',
                    '<strong>Walkable:</strong> feeding the fish at Balıklıgöl, the bazaar and dinner are all a few minutes’ walk away.',
                    '<strong>In every room:</strong> air conditioning and a private bathroom; rooms are 25–35 m².',
                ]],
                ['h2', 'Good to know'],
                ['ul', [
                    'Check-in 14:00, check-out 11:00.',
                    'We do not serve breakfast; nearby breakfast places are easy with children too. <a href="{{post:breakfast-in-urfa}}">Our tips</a>.',
                    'There is street parking, and on busy days you can use the car park nearby.',
                    'There is one room each for 4 and 6, so ask about your dates early.',
                ]],
                ['p', 'Send your dates and number of guests on <a href="https://wa.me/905052296263">WhatsApp</a> or call +90 505 229 62 63. Plan your days with our <a href="{{post:sanliurfa-3-day-itinerary}}">three-day itinerary</a>.'],
            ])],
    ];
}

/** Türkçe aslı bulur. */
function diib_en_source_id(array $item) {
    if ('front' === $item['source']) {
        return (int) get_option('page_on_front');
    }
    if ('posts' === $item['source']) {
        return (int) get_option('page_for_posts');
    }
    $found = get_page_by_path($item['source'], OBJECT, $item['type']);
    return $found ? (int) $found->ID : 0;
}

/** {{guide}}, {{rooms}}, {{post:ad}} bağlantılarını İngilizce adreslerle değiştirir. */
function diib_en_resolve_links($content) {
    return preg_replace_callback('/\{\{(guide|rooms|post:[a-z0-9-]+)\}\}/', function ($m) {
        if ('guide' === $m[1]) {
            $guide = function_exists('pll_get_post') ? pll_get_post((int) get_option('page_for_posts'), 'en') : 0;
            return $guide ? get_permalink($guide) : home_url('/en/');
        }
        if ('rooms' === $m[1]) {
            return function_exists('pll_home_url') ? trailingslashit(pll_home_url('en')) . 'odalar/' : home_url('/en/odalar/');
        }
        $post = get_page_by_path(substr($m[1], 5), OBJECT, 'post');
        return $post ? get_permalink($post) : home_url('/en/');
    }, $content);
}

function diib_en_import() {
    if (!function_exists('pll_languages_list') || !in_array('en', (array) pll_languages_list(), true)
        || (int) get_option('diib_en_catalog_version') >= DIIB_EN_CATALOG_VERSION || get_transient('diib_en_import_lock')) {
        return;
    }
    set_transient('diib_en_import_lock', 1, 120);
    $default = pll_default_language();

    // Dili atanmamış Türkçe içerikleri varsayılan dile ata.
    foreach (get_posts(['post_type' => ['post', 'page', 'diib_room'], 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'lang' => '']) as $id) {
        if (!pll_get_post_language($id)) {
            pll_set_post_language($id, $default);
        }
    }
    foreach (get_terms(['taxonomy' => 'category', 'hide_empty' => false, 'lang' => '']) as $term) {
        if (!pll_get_term_language($term->term_id)) {
            pll_set_term_language($term->term_id, $default);
        }
    }
    diib_tr_import($default);

    // İngilizce kategori: "Guide" (Türkçe varsayılan kategoriye bağlı).
    $tr_cat = (int) get_option('default_category');
    $en_cat = pll_get_term($tr_cat, 'en');
    if (!$en_cat) {
        $made = wp_insert_term('Guide', 'category', ['slug' => 'guide']);
        if (!is_wp_error($made)) {
            $en_cat = (int) $made['term_id'];
            pll_set_term_language($en_cat, 'en');
            pll_save_term_translations([$default => $tr_cat, 'en' => $en_cat]);
        }
    }

    $created = [];
    foreach (diib_en_catalog() as $item) {
        $source = diib_en_source_id($item);
        if (!$source) {
            continue;
        }
        if ($en_id = pll_get_post($source, 'en')) {
            $rev = (int) ($item['rev'] ?? 1);
            if ($rev > 1 && $rev > (int) get_post_meta($en_id, '_diib_guide_rev', true)) {
                wp_update_post(wp_slash(['ID' => $en_id, 'post_content' => diib_en_resolve_links($item['content']), 'post_excerpt' => $item['excerpt'] ?? '']));
                if (!empty($item['seo_desc'])) {
                    update_post_meta($en_id, 'rank_math_description', $item['seo_desc']);
                }
                update_post_meta($en_id, '_diib_guide_rev', $rev);
            }
            continue;
        }
        $src = get_post($source);
        $id = wp_insert_post(wp_slash([
            'post_type' => $item['type'],
            'post_status' => $src->post_status,
            'post_title' => $item['title'],
            'post_name' => $item['slug'],
            'post_content' => $item['content'],
            'post_excerpt' => $item['excerpt'] ?? '',
            'menu_order' => $src->menu_order,
            'post_author' => $src->post_author,
            'post_category' => 'post' === $item['type'] && $en_cat ? [$en_cat] : [],
        ]), true);
        if (is_wp_error($id)) {
            continue;
        }
        pll_set_post_language($id, 'en');
        $translations = pll_get_post_translations($source);
        $translations['en'] = $id;
        $translations[$default] = $source;
        pll_save_post_translations($translations);
        // Fotoğraf, galeri, oda bilgileri, sayfa şablonu
        foreach (['_thumbnail_id', '_wp_page_template', '_diib_inventory', '_diib_capacity', '_diib_price', '_diib_bed', '_diib_size', '_diib_amenities', '_diib_gallery'] as $key) {
            $value = get_post_meta($source, $key, true);
            if ('' !== $value && null !== $value) {
                update_post_meta($id, $key, $value);
            }
        }
        if (!empty($item['seo_title'])) {
            update_post_meta($id, 'rank_math_title', $item['seo_title']);
        }
        if (!empty($item['seo_desc'])) {
            update_post_meta($id, 'rank_math_description', $item['seo_desc']);
        }
        update_post_meta($id, '_diib_guide_rev', (int) ($item['rev'] ?? 1));
        $created[] = $id;
    }

    // Bağlantıları gerçek İngilizce adreslerle değiştir (tüm sayfalar oluşturulduktan sonra).
    foreach ($created as $id) {
        $content = get_post_field('post_content', $id);
        $resolved = diib_en_resolve_links($content);
        if ($resolved !== $content) {
            wp_update_post(wp_slash(['ID' => $id, 'post_content' => $resolved]));
        }
    }

    // İngilizce ana sayfa /en/home değil /en/ olsun (Polylang: "ana sayfa adresinde dil kodu").
    $pll = get_option('polylang');
    if (is_array($pll) && empty($pll['redirect_lang'])) {
        $pll['redirect_lang'] = 1;
        update_option('polylang', $pll);
    }
    // Polylang dil önbelleği (ana sayfa çevirisi vb.) yenilensin: /en/ doğru sayfayı göstersin.
    if (function_exists('PLL') && isset(PLL()->model) && method_exists(PLL()->model, 'clean_languages_cache')) {
        PLL()->model->clean_languages_cache();
    }
    delete_transient('pll_languages_list');
    flush_rewrite_rules(false);
    update_option('diib_en_import_done', time(), false);
    update_option('diib_en_catalog_version', DIIB_EN_CATALOG_VERSION, false);
    delete_transient('diib_en_import_lock');
}
add_action('admin_init', 'diib_en_import', 30);
