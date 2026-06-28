<?php

require_once SITE_ROOT . '/includes/storage.php';

function seed_site_data_if_empty(): void
{
    if (site_has_content()) {
        return;
    }

    save_json('posts', [
        [
            'slug' => 'gece-yazi-ve-kahve',
            'date' => '20.05.2024',
            'title' => 'Gece, Yazı ve Kahve',
            'excerpt' => 'Gece yarısı masamdaki tek ışık, boş sayfaya düşen gölge. Kahve soğurken cümleler ısınır.',
            'image' => 'assets/images/typewriter-hero.jpg',
            'image_alt' => 'Gece masasında daktilo ve kahve',
            'content' => [
                'Gece yarısı masamdaki tek ışık, boş sayfaya düşen gölge. Dışarıda şehir susmuş; sadece uzaktan bir siren ve camda hafif yağmurun sesi var. Bu saatlerde yazmak başka türlü olur — gündüzün gürültüsü çekilir, kelimeler daha yavaş ve daha dürüst gelir.',
                'Kahve soğurken cümleler ısınır. Fincanın kenarında biriken buhar, bir anlığına geçmişteki bir sabaha benzettirir beni. Yazmak bazen hatırlamaktır; bazen de unutmak için en nazik yoldur.',
                'Boş sayfa korkutucu değildir aslında. O, henüz söylenmemiş her şeyin mümkün olduğu yerdir. Gece, o mümkünlüğe en çok yakışan vakittir. Ben de bu yüzden masaya oturur, kahveyi yudumlar ve beklerim. Cümle gelir — sessizce, kendi zamanında.',
            ],
        ],
        [
            'slug' => 'yalnizligin-notlari',
            'date' => '12.05.2024',
            'title' => 'Yalnızlığın Notları',
            'excerpt' => 'Yalnızlık bazen sessizlik değil; içinde konuşan bir odadır. Kapıyı açınca yankılanır.',
            'image' => 'assets/images/man-rain.jpg',
            'image_alt' => 'Yağmurlu gecede yalnız bir figür',
            'content' => [
                'Yalnızlık bazen sessizlik değil; içinde konuşan bir odadır. Kapıyı açınca yankılanır — geçmiş sesler, söylenmemiş cümleler, ertelenmiş vedalar. İnsan onunla yaşamayı öğrenir; kaçmayı değil.',
                'Kalabalıklar arasında bile yalnız olmak mümkündür. Hatta bazen kalabalık, yalnızlığı daha görünür kılar. Gerçek yalnızlık, kendinle baş başa kaldığında başlar: aynanın önünde, gece yarısı mutfakta, yağmurun altında yürürken.',
                'Yazmak, bu odaya pencere açmaktır. Dışarıdan bakan biri belki içeride ne olduğunu tam anlamaz; ama yankının varlığını sezer. Ben de notlarımı bu yüzden tutarım — yalnızlığın dilini çözmek için değil, onunla aynı masada oturmak için.',
            ],
        ],
        [
            'slug' => 'bir-cumlenin-ardinda',
            'date' => '04.05.2024',
            'title' => 'Bir Cümlenin Ardında',
            'excerpt' => 'Her cümlenin arkasında silinmiş bir başka cümle vardır. Yazmak, o silik izleri geri çağırmaktır.',
            'image' => 'assets/images/book-cover.jpg',
            'image_alt' => 'Eski kitap ve notlar',
            'content' => [
                'Her cümlenin arkasında silinmiş bir başka cümle vardır. Silgi izi, üstü çizilmiş kelime, gönderilmemiş mektup. Yazmak, o silik izleri geri çağırmaktır — bazen de sonsuza dek gömmektir.',
                'İlk taslaklar hep fazla konuşkandır. Sonra yazı sadeleşir, kesilir, nefes alır. Okur bunu bilmez; sadece son halini görür. Oysa her kısa paragrafın arkasında uzun bir gece yatar.',
                'Bir cümleyi kurarken on kere söylersiniz içten. Dokuzunu atarsınız. Kalan tek cümle, o dokuzun yükünü taşır. İşte yazının ağırlığı buradan gelir.',
            ],
        ],
        [
            'slug' => 'sisli-sabahlar',
            'date' => '22.04.2024',
            'title' => 'Sisli Sabahlar',
            'excerpt' => 'Sabahın erken saatlerinde şehir henüz uyanmamışken, kelimeler daha net duyulur.',
            'image' => 'assets/images/oneriler/third-man.jpg',
            'image_alt' => 'Sisli sabah ışığı',
            'content' => [
                'Sabahın erken saatlerinde şehir henüz uyanmamışken, kelimeler daha net duyulur. Sokaklar boş, vitrinler kapalı, hava hafif nemli. Sis her şeyi yumuşatır — binaları, sesleri, hatıraları.',
                'Bu saatlerde yürümek, düşünmek için ayrılmış gibidir. İnsan acele etmez; çünkü etmesi gereken yer henüz açılmamıştır. Kahveci dükkanının ışığı yanar, perde kalkmamıştır. Hayat yavaşlar.',
                'Sisli sabahlar bana çocukluğumu hatırlatır. Annemin mutfaktan gelen sesi, okula geç kalma korkusu, pencereden görünen gri gökyüzü. Yıllar geçti; sis hâlâ aynı — sadece ben farklı bir pencereden bakıyorum.',
            ],
        ],
        [
            'slug' => 'okumak-uzerine',
            'date' => '15.04.2024',
            'title' => 'Okumak Üzerine',
            'excerpt' => 'Başkasının satırında kendi sessizliğimi bulduğum anlar. Okumak, başka bir hayatın penceresinden bakmaktır.',
            'image' => 'assets/images/oneriler/yeraltindan-notlar.jpg',
            'image_alt' => 'Okuma ve not alma',
            'content' => [
                'Başkasının satırında kendi sessizliğimi bulduğum anlar vardır. Okumak, başka bir hayatın penceresinden bakmaktır — kendi odanızdan kalkmadan, kendi geçmişinize dokunmadan.',
                'İyi bir kitap sizi değiştirmez; sizi hatırlatır. Unuttuğunuz bir duyguyu, bastırdığunuz bir soruyu geri getirir. Sayfalar biter; o soru kalır. Bu yüzden bazı kitapları tekrar okuruz — aynı metin, farklı bir biz.',
                'Okumak, yazmanın sessiz kardeşidir. Biri olmadan diğeri eksik kalır. Masamda her zaman okunmuş bir kitap ve yazılmakta olan bir defter bulunur. İkisi de aynı geceye aittir.',
            ],
        ],
    ]);

    save_json('works', [
        [
            'slug' => 'golgenin-dili',
            'title' => 'GÖLGENİN DİLİ',
            'genre' => 'Roman',
            'year' => '2023',
            'cover' => 'assets/images/book-cover.jpg',
            'desc' => 'İnsan bazen kendini anlatacak bir dil arar. Bazen de susacak bir yer. Gölgenin Dili, içimizdeki konuşulmamış cümlelerin peşine düşen bir adamın hikâyesi.',
            'publisher' => 'Kara Kitaplar',
            'pages' => 248,
            'isbn' => '978-975-000-001-1',
            'quote' => 'İnsan bazen kendini anlatacak bir dil arar. Bazen de susacak bir yer.',
            'content' => [
                'Emre, kırkına yaklaşırken geçmişinin izlerini silmek için İstanbul\'dan küçük bir sahil kasabasına taşınır. Yeni evinde eski bir daktilo ve üzerinde isim yazmayan bir mektup bulur.',
                'Gölgenin Dili, bir adamın içindeki sessizliği dinleme çabasını anlatır. Her bölüm, gece ve gündüz arasında gidip gelen bir şehirde geçer; yağmur, liman ışıkları ve unutulmuş cümleler eşlik eder.',
                'Roman; hafıza, yalnızlık ve kelimelerin insanı hem özgürleştiren hem de mahkûm eden gücü üzerine yazılmış bir yolculuktur.',
            ],
        ],
        [
            'slug' => 'sessiz-sehir',
            'title' => 'SESSİZ ŞEHİR',
            'genre' => 'Öykü',
            'year' => '2021',
            'cover' => 'assets/images/book-cover.jpg',
            'desc' => 'Yağmurlu bir kasabada geçen on iki öykü. Her biri, duyulmayan bir sesin izini sürer.',
            'publisher' => 'Kara Kitaplar',
            'pages' => 176,
            'isbn' => '978-975-000-002-8',
            'quote' => 'Bazı şehirler konuşmaz; sadece dinler.',
            'content' => [
                'Sessiz Şehir, yağmurlu bir kasabada geçen on iki öyküden oluşur. Her öykü, farklı bir karakterin gecesiyle başlar ve sabaha doğru sessizliğe teslim olur.',
                'Terk edilmiş sinema salonları, gece nöbeti tutan bekçiler, son otobüsü kaçıran yabancılar ve pencereden şehre bakan çocuklar bu kitabın sessiz kahramanlarıdır.',
                'Öyküler; kayıp, bekleiş ve duyulmayan cümlelerin ağırlığını taşır. Her biri kısa ama derin bir nefes gibidir.',
            ],
        ],
        [
            'slug' => 'karanliga-notlar',
            'title' => 'KARANLIĞA NOTLAR',
            'genre' => 'Deneme',
            'year' => '2019',
            'cover' => 'assets/images/book-cover.jpg',
            'desc' => 'Yazmak, gözlemlemek ve susmak üzerine kısa denemeler. Gece yarısı yazılmış notlar gibi.',
            'publisher' => 'Kara Kitaplar',
            'pages' => 128,
            'isbn' => '978-975-000-003-5',
            'quote' => 'Karanlık, kelimelerin en dürüst olduğu yerdir.',
            'content' => [
                'Karanlığa Notlar, yazarın yıllar boyunca tuttuğu defterlerden derlenmiş kısa denemelerden oluşur. Yazmak, okumak, susmak ve gözlemlemek üzerine düşünceler.',
                'Her deneme bir gece yarısı notu gibi yazılmıştır: kısa, yoğun ve kişisel. Şehir ışıkları, boş sokaklar, eski kitaplar ve daktilonun sesi bu sayfalarda sık sık belirir.',
                'Bu kitap, söylenmemiş cümlelere yer açmak için yazıldı.',
            ],
        ],
    ]);

    save_json('notebook', [
        [
            'date' => '18.06.2024',
            'text' => 'Bugün hiçbir şey yazmadım. Ama çok şey dinledim. Bazen dinlemek de yazmaktır.',
        ],
        [
            'date' => '10.06.2024',
            'text' => 'Pencereden bakan kedinin gözünde tüm şehir sığıyordu. Ona imreniyorum.',
        ],
        [
            'date' => '02.06.2024',
            'text' => 'Eski bir mektup buldum. Gönderilmemiş. Belki de en dürüst olanlar gönderilmeyenlerdir.',
        ],
        [
            'date' => '25.05.2024',
            'text' => 'Kahve soğudu. Cümle ısındı. Bu denge bazen tüm günü kurtarır.',
        ],
        [
            'date' => '14.05.2024',
            'text' => 'Yağmur yağınca sokaklar farklı kokar. Toprak ve nostalji. İkisi de ıslak.',
        ],
        [
            'date' => '03.05.2024',
            'text' => 'Bir okur yazmış: "Sizin cümlelerinizde kendimi kaybettim." Kaybolmak bazen en güzel rastlantıdır.',
        ],
    ]);

    save_json('films', [
        [
            'slug' => 'casablanca',
            'title' => 'Casablanca',
            'director' => 'Michael Curtiz',
            'year' => '1942',
            'country' => 'ABD',
            'duration' => '102 dk',
            'image' => 'assets/images/oneriler/casablanca.jpg',
            'note' => 'Ayrılık ve seçim üzerine sinemanın en sessiz vedalarından biri. Bazı şehirler, bazı geceler insanı değiştirir.',
            'quote' => 'Bu güzel bir dostluğun başlangıcı olabilir.',
            'content' => [
                'Savaş yıllarında Marakeş\'te geçen Casablanca, aşk ile idealizm arasında kalan bir adamın hikâyesini anlatır. Rick\'in barı, kayıp ruhların buluştuğu bir limandır.',
                'Film, büyük aşkın kişisel mutluluktan daha ağır basabileceğini gösterir. Siyah-beyaz görüntüler, gölgeler ve vedalar sinemanın en unutulmaz anlarından birini yaratır.',
                'Her izleyişte farklı bir cümle yakalarsınız — tıpkı iyi bir kitapta olduğu gibi.',
            ],
        ],
        [
            'slug' => 'blade-runner',
            'title' => 'Blade Runner',
            'director' => 'Ridley Scott',
            'year' => '1982',
            'country' => 'ABD / İngiltere',
            'duration' => '117 dk',
            'image' => 'assets/images/oneriler/blade-runner.jpg',
            'note' => 'Yağmurlu bir gelecekte insan olmak ne demek? Her izleyişte farklı bir cümle yakalarsınız.',
            'quote' => 'Tüm o anlar zaman içinde yağmur gibi kaybolacak.',
            'content' => [
                '2019 yılında geçmesi planlanan distopik Los Angeles, yağmur altında parlayan reklam panoları ve kalabalık sokaklarla doludur.',
                'Deckard, kaçak replikantları avlarken insan ile makine arasındaki çizginin bulanıklaştığını keşfeder. Film, hafıza, kimlik ve ölümlülük üzerine sorular sorar.',
                'Görsel şiir gibi bir filmdir; her kare bir fotoğraf roman sayfası gibidir.',
            ],
        ],
        [
            'slug' => 'in-the-mood-for-love',
            'title' => 'In the Mood for Love',
            'director' => 'Wong Kar-wai',
            'year' => '2000',
            'country' => 'Hong Kong',
            'duration' => '98 dk',
            'image' => 'assets/images/oneriler/in-the-mood.jpg',
            'note' => 'Söylenmeyen kelimelerin filmi. Dar koridorlar, yavaş adımlar ve suskun bir aşk.',
            'quote' => 'Bir şeyi yaşayamadıysan, onu hayal etmek de bir başlangıçtır.',
            'content' => [
                '1962 Hong Kong\'unda iki komşu, eşlerinin sadakatsizliğini fark ettikçe birbirlerine yaklaşır. Ama yakınlık, söylenmeyen kelimelerle sınırlı kalır.',
                'Dar koridorlar, dar elbiseler, yavaş adımlar ve Nat King Cole\'un sesi filmi bir rüyaya dönüştürür.',
                'Suskun bir aşk hikâyesi — kelimelerin yetmediği yerde müzik ve renk konuşur.',
            ],
        ],
        [
            'slug' => 'the-third-man',
            'title' => 'The Third Man',
            'director' => 'Carol Reed',
            'year' => '1949',
            'country' => 'İngiltere',
            'duration' => '104 dk',
            'image' => 'assets/images/oneriler/third-man.jpg',
            'note' => 'Viyana\'nın sisli sokaklarında kaybolan ahlak. Noir sinemanın en zarif örneklerinden.',
            'quote' => 'İsviçre\'de 500 yıl barışın ne ürettiğini biliyor musunuz? Cuckoo saati.',
            'content' => [
                'İkinci Dünya Savaşı sonrası bölünmüş Viyana\'da bir Amerikalı yazar, eski dostunun ölümünü araştırır. Sisli sokaklar ve kanal tünelleri suçun izini sürer.',
                'Zither müziği, çarpık kamera açıları ve Harry Lime\'ın gölgesi noir sinemanın en ikonik anlarından birini oluşturur.',
                'Ahlak, seçim ve kayıp üzerine soğukkanlı bir masal.',
            ],
        ],
    ]);

    save_json('books', [
        [
            'slug' => 'yeraltindan-notlar',
            'title' => 'Yeraltından Notlar',
            'author' => 'Fyodor Dostoyevski',
            'year' => '1864',
            'publisher' => 'İş Bankası Kültür Yayınları',
            'pages' => 136,
            'image' => 'assets/images/oneriler/yeraltindan-notlar.jpg',
            'note' => 'İç sesin en karanlık koridorları. Yalnızlığın felsefesini okumak isteyenlere.',
            'quote' => 'Ben hastayım... Ben kötüyüm. Güzel bir şekilde tiksindirici biriyim.',
            'content' => [
                'St. Petersburg\'un yeraltında yaşayan isimsiz bir anlatıcı, topluma öfkesini ve kendi çelişkilerini itiraf eder. Modern aşırı bilinçli karakterin ilk büyük örneğidir.',
                'Kitap, özgür irade, acı çekme ve insan doğasının karanlık köşeleri üzerine yazılmış bir manifestodur.',
                'Kısa ama yoğun — bir gece okunur, yıllarca unutulmaz.',
            ],
        ],
        [
            'slug' => 'satranc',
            'title' => 'Satranç',
            'author' => 'Stefan Zweig',
            'year' => '1942',
            'publisher' => 'Türkiye İş Bankası Kültür Yayınları',
            'pages' => 96,
            'image' => 'assets/images/oneriler/satranc.jpg',
            'note' => 'Tek bir novella, tek bir oda, tek bir zihin. Sıkışmışlığın en zarif anlatımı.',
            'quote' => 'Düşüncenin tek bir noktaya hapsolması, zihnin hapishanesidir.',
            'content' => [
                'Bir gemide satranç oynayan gizemli bir yolcunun hikâyesi, Nazi baskısı altında yalnızlığa hapsolmuş bir zihnin portresidir.',
                'Zweig, satranç tahtasını bir metafor olarak kullanır: özgürlük ile delilik arasındaki ince çizgi.',
                '96 sayfa, tek nefes — ama okuduktan sonra uzun süre sessiz kalırsınız.',
            ],
        ],
        [
            'slug' => 'kara-kitap',
            'title' => 'Kara Kitap',
            'author' => 'Orhan Pamuk',
            'year' => '1990',
            'publisher' => 'İletişim Yayınları',
            'pages' => 448,
            'image' => 'assets/images/oneriler/kara-kitap.jpg',
            'note' => 'İstanbul\'un sisli sokaklarında kaybolan bir kimlik arayışı. Şehir ve hafıza üzerine.',
            'quote' => 'Hayat, yaşanmış gibi görünmekten ibarettir.',
            'content' => [
                'İstanbul\'da bir avukat, kayıp karısını ararken şehrin labirentine ve kendi kimliğine dalar. Her sokak, her yüz bir ipucu taşır.',
                'Pamuk, Doğu ile Batı, gerçek ile kurgu, hafıza ile unutuş arasında gidip gelen bir roman yazar.',
                'Şehir romanı denince akla gelen Türk edebiyatının en önemli yapıtlarından biri.',
            ],
        ],
        [
            'slug' => 'gunduzler-geceler',
            'title' => 'Gündüzler ve Geceler',
            'author' => 'Witold Gombrowicz',
            'year' => '1961',
            'publisher' => 'Yapı Kredi Yayınları',
            'pages' => 320,
            'image' => 'assets/images/oneriler/gunduzler-geceler.jpg',
            'note' => 'Absürt, keskin, rahatsız edici. Yazmak üzerine yazılmış bir günlük gibi.',
            'quote' => 'Form, insanı ezer. Biçimden kurtulmak gerekir.',
            'content' => [
                'Gombrowicz\'in Arjantin\'de sürgünde tuttuğu günlük, yazarlık, kimlik ve toplumsal biçim üzerine keskin gözlemlerle doludur.',
                'Absürt mizah ile derin ciddiyet iç içe geçer. Her sayfa bir itiraf, her paragraf bir meydan okuma gibidir.',
                'Yazmak isteyen herkesin bir kez okuması gereken bir kitap.',
            ],
        ],
    ]);

    save_json('hero', [
        [
            'title' => 'Kelimeler. İz bırakır. Sessizce.',
            'subtitle' => 'Yazmak, içimdeki karanlığa bir şekil verme çabası. Okumak ise, başkalarının karanlığında kendine rastlamak.',
            'image' => 'assets/images/typewriter-hero.jpg',
        ],
        [
            'title' => 'Gece notları.',
            'subtitle' => 'Sessizlikte yazılan cümleler en uzun kalır.',
            'image' => 'assets/images/man-rain.jpg',
        ],
        [
            'title' => 'Raflardaki izler.',
            'subtitle' => 'Okumak, başkasının karanlığında kendine rastlamaktır.',
            'image' => 'assets/images/book-cover.jpg',
        ],
    ]);

    save_json('home', [
        'home_about_text' => 'Kelimelerle yürümeyi seven, gözlemlemeyi yazmaktan çok yaşayan bir yazar. 1979\'da doğdum. Hâlâ öğreniyorum.',
        'home_about_image' => 'assets/images/man-rain.jpg',
        'home_about_image_alt' => 'Yağmurlu gecede bir adam',
    ]);

    save_json('about', [
        'image' => 'assets/images/man-rain.jpg',
        'image_alt' => 'Kan Demirkol',
        'paragraphs' => [
            'Kelimelerle yürümeyi seven, gözlemlemeyi yazmaktan çok yaşayan bir yazar. 1979\'da doğdum. Hâlâ öğreniyorum.',
            'Yazmaya, çocukluğumda dedemin eski daktilosuna basılan tuşların sesiyle başladım. O ses hâlâ kulağımda — her cümle yazdığımda bir yankı gibi geri geliyor.',
            'Roman, öykü ve deneme türlerinde eserler veriyorum. Yazılarımda çoğunlukla yalnızlık, hafıza, gece ve sessizliğin dili üzerine duruyorum. Karanlığa şekil vermek, ışığa anlam vermekten bazen daha zordur.',
            'İstanbul\'da yaşıyorum. Sabahları kahve, geceleri mürekkep. Arada yağmur, arada suskunluk.',
        ],
        'quote' => ' Yazmak, kendime kurduğum en uzun cümle. ',
        'quote_sig' => '- k.',
    ]);

    save_json('contact', [
        'email' => 'info@kandemirkol.com',
        'instagram' => '#',
        'facebook' => '#',
        'youtube' => '#',
        'twitter' => '#',
        'intro' => 'Bir cümle, bir soru veya sadece sessiz bir merhaba. Buradayım.',
    ]);

    save_json('footer', [
        'quote' => ' Yazmak, kendime kurduğum en uzun cümle. ',
        'quote_sig' => '- k.',
        'newsletter_title' => 'YENİ YAZILARDAN HABERDAR OL',
    ]);
}
