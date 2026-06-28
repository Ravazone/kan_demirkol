-- Kan Demirkol — Tablo kurulum + örnek içerik
-- phpMyAdmin: önce veritabanınızı seçin, sonra bu dosyayı içe aktarın
--
-- Varsayılan admin:
--   Kullanıcı adı: admin
--   Şifre: kandemirkol
--   (İlk girişten sonra Admin → Hesap bölümünden değiştirin)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `visit_stats`;
DROP TABLE IF EXISTS `site_settings`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `films`;
DROP TABLE IF EXISTS `notebook_entries`;
DROP TABLE IF EXISTS `works`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `hero_slides`;
DROP TABLE IF EXISTS `admin_users`;

CREATE TABLE `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `hero_slides` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL DEFAULT '',
  `subtitle` TEXT NULL,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `post_slug` VARCHAR(191) NOT NULL DEFAULT '',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `date` VARCHAR(32) NOT NULL DEFAULT '',
  `title` VARCHAR(255) NOT NULL,
  `excerpt` TEXT NULL,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `image_alt` VARCHAR(255) NOT NULL DEFAULT '',
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `works` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `genre` VARCHAR(128) NOT NULL DEFAULT '',
  `year` VARCHAR(16) NOT NULL DEFAULT '',
  `cover` VARCHAR(512) NOT NULL DEFAULT '',
  `desc` TEXT NULL,
  `publisher` VARCHAR(255) NOT NULL DEFAULT '',
  `pages` INT UNSIGNED NOT NULL DEFAULT 0,
  `isbn` VARCHAR(64) NOT NULL DEFAULT '',
  `quote` TEXT NULL,
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notebook_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL DEFAULT '',
  `date` VARCHAR(32) NOT NULL DEFAULT '',
  `text` TEXT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `films` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `director` VARCHAR(255) NOT NULL DEFAULT '',
  `year` VARCHAR(16) NOT NULL DEFAULT '',
  `country` VARCHAR(128) NOT NULL DEFAULT '',
  `duration` VARCHAR(64) NOT NULL DEFAULT '',
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `note` TEXT NULL,
  `quote` TEXT NULL,
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(191) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL DEFAULT '',
  `year` VARCHAR(16) NOT NULL DEFAULT '',
  `publisher` VARCHAR(255) NOT NULL DEFAULT '',
  `pages` INT UNSIGNED NOT NULL DEFAULT 0,
  `image` VARCHAR(512) NOT NULL DEFAULT '',
  `note` TEXT NULL,
  `quote` TEXT NULL,
  `content` JSON NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `site_settings` (
  `setting_key` VARCHAR(64) NOT NULL,
  `setting_value` JSON NOT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visit_stats` (
  `visit_date` DATE NOT NULL,
  `visit_count` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`visit_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `admin_users` (`username`, `password_hash`) VALUES ('admin', '$2y$10$xv.aqI6fEmNY/iZ6qIFc.uc2bcSz.hCpcelecvjCbLYfU8QDaq4Qi');

INSERT INTO `hero_slides` (`title`, `subtitle`, `image`, `post_slug`, `active`, `sort_order`) VALUES ('Kelimeler. İz bırakır. Sessizce.', 'Yazmak, içimdeki karanlığa bir şekil verme çabası. Okumak ise, başkalarının karanlığında kendine rastlamak.', 'assets/images/typewriter-hero.jpg', '', 1, 0);
INSERT INTO `hero_slides` (`title`, `subtitle`, `image`, `post_slug`, `active`, `sort_order`) VALUES ('Yağmurlu gecede bir adam', '', 'assets/images/man-rain.jpg', '', 1, 1);
INSERT INTO `hero_slides` (`title`, `subtitle`, `image`, `post_slug`, `active`, `sort_order`) VALUES ('Kitap kapağı', '', 'assets/images/book-cover.jpg', '', 1, 2);
INSERT INTO `posts` (`slug`, `date`, `title`, `excerpt`, `image`, `image_alt`, `content`, `active`, `sort_order`) VALUES ('gece-yazi-ve-kahve', '20.05.2024', 'Gece, Yazı ve Kahve', 'Gece yarısı masamdaki tek ışık, boş sayfaya düşen gölge. Kahve soğurken cümleler ısınır.', 'assets/images/typewriter-hero.jpg', 'Gece masasında daktilo ve kahve', '["Gece yarısı masamdaki tek ışık, boş sayfaya düşen gölge. Dışarıda şehir susmuş; sadece uzaktan bir siren ve camda hafif yağmurun sesi var. Bu saatlerde yazmak başka türlü olur — gündüzün gürültüsü çekilir, kelimeler daha yavaş ve daha dürüst gelir.","Kahve soğurken cümleler ısınır. Fincanın kenarında biriken buhar, bir anlığına geçmişteki bir sabaha benzettirir beni. Yazmak bazen hatırlamaktır; bazen de unutmak için en nazik yoldur.","Boş sayfa korkutucu değildir aslında. O, henüz söylenmemiş her şeyin mümkün olduğu yerdir. Gece, o mümkünlüğe en çok yakışan vakittir. Ben de bu yüzden masaya oturur, kahveyi yudumlar ve beklerim. Cümle gelir — sessizce, kendi zamanında."]', 1, 0);
INSERT INTO `posts` (`slug`, `date`, `title`, `excerpt`, `image`, `image_alt`, `content`, `active`, `sort_order`) VALUES ('yalnizligin-notlari', '12.05.2024', 'Yalnızlığın Notları', 'Yalnızlık bazen sessizlik değil; içinde konuşan bir odadır. Kapıyı açınca yankılanır.', 'assets/images/man-rain.jpg', 'Yağmurlu gecede yalnız bir figür', '["Yalnızlık bazen sessizlik değil; içinde konuşan bir odadır. Kapıyı açınca yankılanır — geçmiş sesler, söylenmemiş cümleler, ertelenmiş vedalar. İnsan onunla yaşamayı öğrenir; kaçmayı değil.","Kalabalıklar arasında bile yalnız olmak mümkündür. Hatta bazen kalabalık, yalnızlığı daha görünür kılar. Gerçek yalnızlık, kendinle baş başa kaldığında başlar: aynanın önünde, gece yarısı mutfakta, yağmurun altında yürürken.","Yazmak, bu odaya pencere açmaktır. Dışarıdan bakan biri belki içeride ne olduğunu tam anlamaz; ama yankının varlığını sezer. Ben de notlarımı bu yüzden tutarım — yalnızlığın dilini çözmek için değil, onunla aynı masada oturmak için."]', 1, 1);
INSERT INTO `posts` (`slug`, `date`, `title`, `excerpt`, `image`, `image_alt`, `content`, `active`, `sort_order`) VALUES ('bir-cumlenin-ardinda', '04.05.2024', 'Bir Cümlenin Ardında', 'Her cümlenin arkasında silinmiş bir başka cümle vardır. Yazmak, o silik izleri geri çağırmaktır.', 'assets/images/book-cover.jpg', 'Eski kitap ve notlar', '["Her cümlenin arkasında silinmiş bir başka cümle vardır. Silgi izi, üstü çizilmiş kelime, gönderilmemiş mektup. Yazmak, o silik izleri geri çağırmaktır — bazen de sonsuza dek gömmektir.","İlk taslaklar hep fazla konuşkandır. Sonra yazı sadeleşir, kesilir, nefes alır. Okur bunu bilmez; sadece son halini görür. Oysa her kısa paragrafın arkasında uzun bir gece yatar.","Bir cümleyi kurarken on kere söylersiniz içten. Dokuzunu atarsınız. Kalan tek cümle, o dokuzun yükünü taşır. İşte yazının ağırlığı buradan gelir."]', 1, 2);
INSERT INTO `posts` (`slug`, `date`, `title`, `excerpt`, `image`, `image_alt`, `content`, `active`, `sort_order`) VALUES ('sisli-sabahlar', '22.04.2024', 'Sisli Sabahlar', 'Sabahın erken saatlerinde şehir henüz uyanmamışken, kelimeler daha net duyulur.', 'assets/images/oneriler/third-man.jpg', 'Sisli sabah ışığı', '["Sabahın erken saatlerinde şehir henüz uyanmamışken, kelimeler daha net duyulur. Sokaklar boş, vitrinler kapalı, hava hafif nemli. Sis her şeyi yumuşatır — binaları, sesleri, hatıraları.","Bu saatlerde yürümek, düşünmek için ayrılmış gibidir. İnsan acele etmez; çünkü etmesi gereken yer henüz açılmamıştır. Kahveci dükkanının ışığı yanar, perde kalkmamıştır. Hayat yavaşlar.","Sisli sabahlar bana çocukluğumu hatırlatır. Annemin mutfaktan gelen sesi, okula geç kalma korkusu, pencereden görünen gri gökyüzü. Yıllar geçti; sis hâlâ aynı — sadece ben farklı bir pencereden bakıyorum."]', 1, 3);
INSERT INTO `posts` (`slug`, `date`, `title`, `excerpt`, `image`, `image_alt`, `content`, `active`, `sort_order`) VALUES ('okumak-uzerine', '15.04.2024', 'Okumak Üzerine', 'Başkasının satırında kendi sessizliğimi bulduğum anlar. Okumak, başka bir hayatın penceresinden bakmaktır.', 'assets/images/oneriler/yeraltindan-notlar.jpg', 'Okuma ve not alma', '["Başkasının satırında kendi sessizliğimi bulduğum anlar vardır. Okumak, başka bir hayatın penceresinden bakmaktır — kendi odanızdan kalkmadan, kendi geçmişinize dokunmadan.","İyi bir kitap sizi değiştirmez; sizi hatırlatır. Unuttuğunuz bir duyguyu, bastırdığunuz bir soruyu geri getirir. Sayfalar biter; o soru kalır. Bu yüzden bazı kitapları tekrar okuruz — aynı metin, farklı bir biz.","Okumak, yazmanın sessiz kardeşidir. Biri olmadan diğeri eksik kalır. Masamda her zaman okunmuş bir kitap ve yazılmakta olan bir defter bulunur. İkisi de aynı geceye aittir."]', 1, 4);
INSERT INTO `works` (`slug`, `title`, `genre`, `year`, `cover`, `desc`, `publisher`, `pages`, `isbn`, `quote`, `content`, `active`, `sort_order`) VALUES ('golgenin-dili', 'GÖLGENİN DİLİ', 'Roman', '2023', 'assets/images/book-cover.jpg', 'İnsan bazen kendini anlatacak bir dil arar. Bazen de susacak bir yer. Gölgenin Dili, içimizdeki konuşulmamış cümlelerin peşine düşen bir adamın hikâyesi.', 'Kara Kitaplar', 248, '978-975-000-001-1', 'İnsan bazen kendini anlatacak bir dil arar. Bazen de susacak bir yer.', '["Emre, kırkına yaklaşırken geçmişinin izlerini silmek için İstanbul\'dan küçük bir sahil kasabasına taşınır. Yeni evinde eski bir daktilo ve üzerinde isim yazmayan bir mektup bulur.","Gölgenin Dili, bir adamın içindeki sessizliği dinleme çabasını anlatır. Her bölüm, gece ve gündüz arasında gidip gelen bir şehirde geçer; yağmur, liman ışıkları ve unutulmuş cümleler eşlik eder.","Roman; hafıza, yalnızlık ve kelimelerin insanı hem özgürleştiren hem de mahkûm eden gücü üzerine yazılmış bir yolculuktur."]', 1, 0);
INSERT INTO `works` (`slug`, `title`, `genre`, `year`, `cover`, `desc`, `publisher`, `pages`, `isbn`, `quote`, `content`, `active`, `sort_order`) VALUES ('sessiz-sehir', 'SESSİZ ŞEHİR', 'Öykü', '2021', 'assets/images/book-cover.jpg', 'Yağmurlu bir kasabada geçen on iki öykü. Her biri, duyulmayan bir sesin izini sürer.', 'Kara Kitaplar', 176, '978-975-000-002-8', 'Bazı şehirler konuşmaz; sadece dinler.', '["Sessiz Şehir, yağmurlu bir kasabada geçen on iki öyküden oluşur. Her öykü, farklı bir karakterin gecesiyle başlar ve sabaha doğru sessizliğe teslim olur.","Terk edilmiş sinema salonları, gece nöbeti tutan bekçiler, son otobüsü kaçıran yabancılar ve pencereden şehre bakan çocuklar bu kitabın sessiz kahramanlarıdır.","Öyküler; kayıp, bekleiş ve duyulmayan cümlelerin ağırlığını taşır. Her biri kısa ama derin bir nefes gibidir."]', 1, 1);
INSERT INTO `works` (`slug`, `title`, `genre`, `year`, `cover`, `desc`, `publisher`, `pages`, `isbn`, `quote`, `content`, `active`, `sort_order`) VALUES ('karanliga-notlar', 'KARANLIĞA NOTLAR', 'Deneme', '2019', 'assets/images/book-cover.jpg', 'Yazmak, gözlemlemek ve susmak üzerine kısa denemeler. Gece yarısı yazılmış notlar gibi.', 'Kara Kitaplar', 128, '978-975-000-003-5', 'Karanlık, kelimelerin en dürüst olduğu yerdir.', '["Karanlığa Notlar, yazarın yıllar boyunca tuttuğu defterlerden derlenmiş kısa denemelerden oluşur. Yazmak, okumak, susmak ve gözlemlemek üzerine düşünceler.","Her deneme bir gece yarısı notu gibi yazılmıştır: kısa, yoğun ve kişisel. Şehir ışıkları, boş sokaklar, eski kitaplar ve daktilonun sesi bu sayfalarda sık sık belirir.","Bu kitap, söylenmemiş cümlelere yer açmak için yazıldı."]', 1, 2);
INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('', '18.06.2024', 'Bugün hiçbir şey yazmadım. Ama çok şey dinledim. Bazen dinlemek de yazmaktır.', 1, 0);
INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('', '10.06.2024', 'Pencereden bakan kedinin gözünde tüm şehir sığıyordu. Ona imreniyorum.', 1, 1);
INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('', '02.06.2024', 'Eski bir mektup buldum. Gönderilmemiş. Belki de en dürüst olanlar gönderilmeyenlerdir.', 1, 2);
INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('', '25.05.2024', 'Kahve soğudu. Cümle ısındı. Bu denge bazen tüm günü kurtarır.', 1, 3);
INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('', '14.05.2024', 'Yağmur yağınca sokaklar farklı kokar. Toprak ve nostalji. İkisi de ıslak.', 1, 4);
INSERT INTO `notebook_entries` (`name`, `date`, `text`, `active`, `sort_order`) VALUES ('', '03.05.2024', 'Bir okur yazmış: "Sizin cümlelerinizde kendimi kaybettim." Kaybolmak bazen en güzel rastlantıdır.', 1, 5);
INSERT INTO `films` (`slug`, `title`, `director`, `year`, `country`, `duration`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('casablanca', 'Casablanca', 'Michael Curtiz', '1942', 'ABD', '102 dk', 'assets/images/oneriler/casablanca.jpg', 'Ayrılık ve seçim üzerine sinemanın en sessiz vedalarından biri. Bazı şehirler, bazı geceler insanı değiştirir.', 'Bu güzel bir dostluğun başlangıcı olabilir.', '["Savaş yıllarında Marakeş\'te geçen Casablanca, aşk ile idealizm arasında kalan bir adamın hikâyesini anlatır. Rick\'in barı, kayıp ruhların buluştuğu bir limandır.","Film, büyük aşkın kişisel mutluluktan daha ağır basabileceğini gösterir. Siyah-beyaz görüntüler, gölgeler ve vedalar sinemanın en unutulmaz anlarından birini yaratır.","Her izleyişte farklı bir cümle yakalarsınız — tıpkı iyi bir kitapta olduğu gibi."]', 1, 0);
INSERT INTO `films` (`slug`, `title`, `director`, `year`, `country`, `duration`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('blade-runner', 'Blade Runner', 'Ridley Scott', '1982', 'ABD / İngiltere', '117 dk', 'assets/images/oneriler/blade-runner.jpg', 'Yağmurlu bir gelecekte insan olmak ne demek? Her izleyişte farklı bir cümle yakalarsınız.', 'Tüm o anlar zaman içinde yağmur gibi kaybolacak.', '["2019 yılında geçmesi planlanan distopik Los Angeles, yağmur altında parlayan reklam panoları ve kalabalık sokaklarla doludur.","Deckard, kaçak replikantları avlarken insan ile makine arasındaki çizginin bulanıklaştığını keşfeder. Film, hafıza, kimlik ve ölümlülük üzerine sorular sorar.","Görsel şiir gibi bir filmdir; her kare bir fotoğraf roman sayfası gibidir."]', 1, 1);
INSERT INTO `films` (`slug`, `title`, `director`, `year`, `country`, `duration`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('in-the-mood-for-love', 'In the Mood for Love', 'Wong Kar-wai', '2000', 'Hong Kong', '98 dk', 'assets/images/oneriler/in-the-mood.jpg', 'Söylenmeyen kelimelerin filmi. Dar koridorlar, yavaş adımlar ve suskun bir aşk.', 'Bir şeyi yaşayamadıysan, onu hayal etmek de bir başlangıçtır.', '["1962 Hong Kong\'unda iki komşu, eşlerinin sadakatsizliğini fark ettikçe birbirlerine yaklaşır. Ama yakınlık, söylenmeyen kelimelerle sınırlı kalır.","Dar koridorlar, dar elbiseler, yavaş adımlar ve Nat King Cole\'un sesi filmi bir rüyaya dönüştürür.","Suskun bir aşk hikâyesi — kelimelerin yetmediği yerde müzik ve renk konuşur."]', 1, 2);
INSERT INTO `films` (`slug`, `title`, `director`, `year`, `country`, `duration`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('the-third-man', 'The Third Man', 'Carol Reed', '1949', 'İngiltere', '104 dk', 'assets/images/oneriler/third-man.jpg', 'Viyana\'nın sisli sokaklarında kaybolan ahlak. Noir sinemanın en zarif örneklerinden.', 'İsviçre\'de 500 yıl barışın ne ürettiğini biliyor musunuz? Cuckoo saati.', '["İkinci Dünya Savaşı sonrası bölünmüş Viyana\'da bir Amerikalı yazar, eski dostunun ölümünü araştırır. Sisli sokaklar ve kanal tünelleri suçun izini sürer.","Zither müziği, çarpık kamera açıları ve Harry Lime\'ın gölgesi noir sinemanın en ikonik anlarından birini oluşturur.","Ahlak, seçim ve kayıp üzerine soğukkanlı bir masal."]', 1, 3);
INSERT INTO `books` (`slug`, `title`, `author`, `year`, `publisher`, `pages`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('yeraltindan-notlar', 'Yeraltından Notlar', 'Fyodor Dostoyevski', '1864', 'İş Bankası Kültür Yayınları', 136, 'assets/images/oneriler/yeraltindan-notlar.jpg', 'İç sesin en karanlık koridorları. Yalnızlığın felsefesini okumak isteyenlere.', 'Ben hastayım... Ben kötüyüm. Güzel bir şekilde tiksindirici biriyim.', '["St. Petersburg\'un yeraltında yaşayan isimsiz bir anlatıcı, topluma öfkesini ve kendi çelişkilerini itiraf eder. Modern aşırı bilinçli karakterin ilk büyük örneğidir.","Kitap, özgür irade, acı çekme ve insan doğasının karanlık köşeleri üzerine yazılmış bir manifestodur.","Kısa ama yoğun — bir gece okunur, yıllarca unutulmaz."]', 1, 0);
INSERT INTO `books` (`slug`, `title`, `author`, `year`, `publisher`, `pages`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('satranc', 'Satranç', 'Stefan Zweig', '1942', 'Türkiye İş Bankası Kültür Yayınları', 96, 'assets/images/oneriler/satranc.jpg', 'Tek bir novella, tek bir oda, tek bir zihin. Sıkışmışlığın en zarif anlatımı.', 'Düşüncenin tek bir noktaya hapsolması, zihnin hapishanesidir.', '["Bir gemide satranç oynayan gizemli bir yolcunun hikâyesi, Nazi baskısı altında yalnızlığa hapsolmuş bir zihnin portresidir.","Zweig, satranç tahtasını bir metafor olarak kullanır: özgürlük ile delilik arasındaki ince çizgi.","96 sayfa, tek nefes — ama okuduktan sonra uzun süre sessiz kalırsınız."]', 1, 1);
INSERT INTO `books` (`slug`, `title`, `author`, `year`, `publisher`, `pages`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('kara-kitap', 'Kara Kitap', 'Orhan Pamuk', '1990', 'İletişim Yayınları', 448, 'assets/images/oneriler/kara-kitap.jpg', 'İstanbul\'un sisli sokaklarında kaybolan bir kimlik arayışı. Şehir ve hafıza üzerine.', 'Hayat, yaşanmış gibi görünmekten ibarettir.', '["İstanbul\'da bir avukat, kayıp karısını ararken şehrin labirentine ve kendi kimliğine dalar. Her sokak, her yüz bir ipucu taşır.","Pamuk, Doğu ile Batı, gerçek ile kurgu, hafıza ile unutuş arasında gidip gelen bir roman yazar.","Şehir romanı denince akla gelen Türk edebiyatının en önemli yapıtlarından biri."]', 1, 2);
INSERT INTO `books` (`slug`, `title`, `author`, `year`, `publisher`, `pages`, `image`, `note`, `quote`, `content`, `active`, `sort_order`) VALUES ('gunduzler-geceler', 'Gündüzler ve Geceler', 'Witold Gombrowicz', '1961', 'Yapı Kredi Yayınları', 320, 'assets/images/oneriler/gunduzler-geceler.jpg', 'Absürt, keskin, rahatsız edici. Yazmak üzerine yazılmış bir günlük gibi.', 'Form, insanı ezer. Biçimden kurtulmak gerekir.', '["Gombrowicz\'in Arjantin\'de sürgünde tuttuğu günlük, yazarlık, kimlik ve toplumsal biçim üzerine keskin gözlemlerle doludur.","Absürt mizah ile derin ciddiyet iç içe geçer. Her sayfa bir itiraf, her paragraf bir meydan okuma gibidir.","Yazmak isteyen herkesin bir kez okuması gereken bir kitap."]', 1, 3);
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES ('home', '{"hero_title":["Kelimeler.","İz bırakır.","Sessizce."],"hero_subtitle":"Yazmak, içimdeki karanlığa bir şekil verme çabası. Okumak ise, başkalarının karanlığında kendine rastlamak.","home_about_text":"Kelimelerle yürümeyi seven, gözlemlemeyi yazmaktan çok yaşayan bir yazar. 1979\'da doğdum. Hâlâ öğreniyorum.","home_about_image":"assets/images/man-rain.jpg","home_about_image_alt":"Yağmurlu gecede bir adam"}');
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES ('about', '{"image":"assets/images/man-rain.jpg","image_alt":"Kan Demirkol","paragraphs":["Kelimelerle yürümeyi seven, gözlemlemeyi yazmaktan çok yaşayan bir yazar. 1979\'da doğdum. Hâlâ öğreniyorum.","Yazmaya, çocukluğumda dedemin eski daktilosuna basılan tuşların sesiyle başladım. O ses hâlâ kulağımda — her cümle yazdığımda bir yankı gibi geri geliyor.","Roman, öykü ve deneme türlerinde eserler veriyorum. Yazılarımda çoğunlukla yalnızlık, hafıza, gece ve sessizliğin dili üzerine duruyorum. Karanlığa şekil vermek, ışığa anlam vermekten bazen daha zordur.","İstanbul\'da yaşıyorum. Sabahları kahve, geceleri mürekkep. Arada yağmur, arada suskunluk."],"quote":" Yazmak, kendime kurduğum en uzun cümle. ","quote_sig":"- k."}');
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES ('contact', '{"email":"info@kandemirkol.com","instagram":"#","facebook":"#","youtube":"#","twitter":"#","intro":"Bir cümle, bir soru veya sadece sessiz bir merhaba. Buradayım."}');
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES ('footer', '{"quote":" Yazmak, kendime kurduğum en uzun cümle. ","quote_sig":"- k.","newsletter_title":"YENİ YAZILARDAN HABERDAR OL"}');
