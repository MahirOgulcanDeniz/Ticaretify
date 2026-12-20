-- Ticaretify: sıfırdan kurulum (tablolar + örnek ürünler)

CREATE DATABASE IF NOT EXISTS php_project DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE php_project;
SET NAMES utf8mb4;

CREATE TABLE users (
  user_id int(11) NOT NULL AUTO_INCREMENT,
  user_name varchar(108) NOT NULL,
  user_email varchar(100) NOT NULL,
  user_password varchar(255) NOT NULL, -- bcrypt özeti
  PRIMARY KEY (user_id),
  UNIQUE KEY UX_Constraint (user_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE products (
  product_id int(11) NOT NULL AUTO_INCREMENT,
  product_name varchar(100) NOT NULL,
  product_category varchar(108) NOT NULL,
  product_description varchar(255) NOT NULL,
  product_image varchar(255) NOT NULL,
  product_image2 varchar(255) DEFAULT NULL,
  product_image3 varchar(255) DEFAULT NULL,
  product_image4 varchar(255) DEFAULT NULL,
  product_price decimal(6,2) NOT NULL,
  product_special_offer int(2) DEFAULT NULL,
  product_color varchar(108) DEFAULT NULL,
  PRIMARY KEY (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE orders (
  order_id int(11) NOT NULL AUTO_INCREMENT,
  order_cost decimal(10,2) NOT NULL,
  order_status varchar(100) NOT NULL DEFAULT 'ödenmedi',
  user_id int(11) NOT NULL,
  user_phone varchar(20) NOT NULL,
  user_city varchar(255) NOT NULL,
  user_address varchar(255) NOT NULL,
  order_date datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (order_id),
  CONSTRAINT orders_user_fk FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE order_items (
  item_id int(11) NOT NULL AUTO_INCREMENT,
  order_id int(11) NOT NULL,
  product_id int(11) NOT NULL,
  product_name varchar(255) NOT NULL,
  product_image varchar(255) NOT NULL,
  product_price decimal(6,2) NOT NULL,
  product_quantity int(11) NOT NULL,
  user_id int(11) NOT NULL,
  order_date datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (item_id),
  CONSTRAINT order_items_order_fk FOREIGN KEY (order_id) REFERENCES orders (order_id) ON DELETE CASCADE,
  CONSTRAINT order_items_product_fk FOREIGN KEY (product_id) REFERENCES products (product_id),
  CONSTRAINT order_items_user_fk FOREIGN KEY (user_id) REFERENCES users (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE favorites (
  favorite_id int(11) NOT NULL AUTO_INCREMENT,
  user_id int(11) DEFAULT NULL,
  product_id int(11) DEFAULT NULL,
  PRIMARY KEY (favorite_id),
  CONSTRAINT favorites_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (user_id),
  CONSTRAINT favorites_ibfk_2 FOREIGN KEY (product_id) REFERENCES products (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE feedback (
  id int(11) NOT NULL AUTO_INCREMENT,
  name varchar(100) NOT NULL,
  email varchar(100) NOT NULL,
  feedback text NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_image4`, `product_price`, `product_special_offer`, `product_color`) VALUES
(1, 'Converse Chuck 70 Unisex', 'shoes', '1970\'lerden kalma converse ikonu', 'converse-white-shoes1.webp', 'converse-white-shoes2.webp', 'converse-white-shoes3.webp', 'converse-white-shoes4.webp', 750.00, 0, 'white'),
(2, 'Puma Pembe Çanta', 'bags', 'Puma AT ESS Grip Bag Q2', 'puma-pink-bag1.webp', 'puma-pink-bag2.webp', 'puma-pink-bag3.webp', 'puma-pink-bag4.webp', 700.00, 0, 'pink'),
(3, 'Samsung Fit3 Smart Watch', 'watches', 'Tek bir sarjla 13 güne kadar dayanabilir. Bileginizde agirlik yapmaz ve 100’den fazla antrenmanin yani sira uyku gibi günlük aktivitelerinizi takip eder.Galaxy Fit3’ten güç alin, baglantida kalin ve hedeflerinize zahmetsizce odaklanin.', 'samsung-smart-watch1.webp', 'samsung-smart-watch2.webp', 'samsung-smart-watch3.webp', 'samsung-smart-watch4.webp', 600.00, 0, 'blue'),
(4, 'Polo Siyah Sneaker', 'shoes', 'SORLEY 4FX Siyah Sneaker', 'poloblack1.webp', 'poloblack2.webp', 'poloblack3.webp', 'poloblack4.webp', 450.00, 0, 'black'),
(5, 'Kigili Siyah Ceket', 'coats', 'Siyah Super Slim Fit Ekstra Dar Kesim Gofre Ceket', 'blackgofre1.webp', 'blackgofre2.webp', 'blackgofre3.webp', 'blackgofre4.webp', 530.00, 0, 'black'),
(6, 'Gri Klasik Ceket', 'coats', 'Klasik Desenli Keten Ceket', 'desenli1.webp', 'desenli2.webp', 'desenli3.webp', 'desenli4.webp', 600.00, 0, 'gray'),
(7, 'Siyah Kadin Ceket', 'coats', 'Heyya Kadin Giy Çik Siyah Ceket', 'siyahkadin1.webp', 'siyahkadin2.webp', 'siyahkadin3.webp', 'siyahkadin4.webp', 250.00, 0, 'black'),
(8, 'Matteo Kareli Ceket', 'coats', 'MATTEO KARELI SIYAH CEKET', 'matteo1.jpg', 'matteo2.jpg', 'matteo3.jpg', 'matteo4.jpg', 200.00, 0, 'black'),
(9, 'Huawei Watch Gt3 Pro 46mm', 'watches', 'Huawei Huawei Watch Gt3 Pro 46mm (TITANYUM KASA - TITANYUM KAYIS)', 'huw1.webp', 'huw2.webp', 'huw3.webp', 'huw4.webp', 500.00, 0, 'gray'),
(10, 'DURKHEIM Watch 5 Pro 2in1 Bt', 'watches', 'Kulaklikli Yuvarlak Model Spor Akilli Saat', 'durk1.webp', 'durk2.webp', 'durk3.webp', 'durk4.webp', 430.00, 0, 'black'),
(11, 'Huawei Watch GT4 41mm - Gumus', 'watches', 'Gumus renk akilli saat.', 'hgt1.webp', 'hgt2.webp', 'hgt3.webp', 'hgt4.webp', 350.00, 0, 'gray'),
(12, 'NIKE AIR', 'shoes', 'Nike AIR MONARCH IV Beyaz Erkek Sneaker', 'nikemo1.webp', 'nikemo2.webp', 'nikemo3.webp', 'nikemo4.webp', 380.00, 0, 'white'),
(13, 'Dockers by Gerli', 'shoes', '234016 3FX Haki Erkek Ayakkabi', 'dockers1.webp', 'dockers2.webp', 'dockers3.webp', 'dockers4.webp', 435.00, 0, 'brown'),
(14, 'Louise Motto El Çantasi', 'bags', 'Louise Motto %100 Deri Unisex El Çantasi Hakiki Dana Derisi Çanta - Kahverengi/taba', 'louse1.webp', 'louse2.webp', 'louse3.webp', 'louse4.webp', 175.00, NULL, 'brown'),
(15, 'Sanmorris Kadin Çantasi', 'bags', 'Cok Gozlu Kullanisli Suya Dayanikli Saten Kumas El ve Omuz Çantasi', 'sanmor1.webp', 'sanmor2.webp', 'sanmor3.webp', 'sanmor4.webp', 220.00, NULL, 'pink'),
(16, 'Stradivarius Çanta', 'bags', 'Stradivarius Mini boncuklu canta', 'star1.webp', 'star2.webp', 'star3.webp', 'star4.webp', 200.00, NULL, 'yellow'),
(17, 'FACETTE Ceket', 'coats', 'FACETTE Kadin Kahverengi Dugmeli Blazer Ceket', 'facet1.webp', 'facet2.webp', 'facet3.webp', 'facet4.webp', 340.00, NULL, 'brown'),
(18, 'XStreet Ayakkabi', 'shoes', '4921 Unisex Spor Ayakkabi Kaymaz Taban Sneakers', 'xstreet1.webp', 'xstreet2.webp', 'xstreet3.webp', 'xstreet4.webp', 400.00, NULL, 'white'),
(19, 'Charmlux Canta', 'bags', 'Charmlux Kadin Rugan Bordo Canta', 'charm1.webp', 'charm2.webp', 'charm3.webp', 'charm4.webp', 275.00, NULL, 'red'),
(20, 'Daniel Klein Saat', 'watches', 'Daniel Klein Gold/metalik Yesil Kadran Çelik Bilezik Takvimli Kadin Kol Saati+bileklik', 'dan1.webp', 'dan2.webp', 'dan3.webp', 'dan4.webp', 350.00, NULL, 'white');
