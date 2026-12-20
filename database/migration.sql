-- Mevcut php_project veritabanını günceller. Bir kez çalıştırın, öncesinde yedek alın.
-- Kayıtlar silinmez. Eski MD5 şifreler, kullanıcı ilk kez giriş yaptığında bcrypt'e çevrilir.

USE php_project;
SET NAMES utf8mb4;

-- Türkçe karakterler (İ, ş, ğ) latin1 tablolarda '?' olarak kaydediliyordu
ALTER TABLE users CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE products CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE orders CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
ALTER TABLE order_items CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

ALTER TABLE users MODIFY user_password varchar(255) NOT NULL;

-- Telefon int'e sığmıyordu, 9999.99 TL üstü sipariş tutarı da kaydedilemiyordu
ALTER TABLE orders
  MODIFY user_phone varchar(20) NOT NULL,
  MODIFY order_cost decimal(10,2) NOT NULL,
  MODIFY order_status varchar(100) NOT NULL DEFAULT 'ödenmedi';

-- Yabancı anahtar için products.product_id ile aynı tipte olmalı
ALTER TABLE order_items MODIFY product_id int(11) NOT NULL;

ALTER TABLE orders
  ADD CONSTRAINT orders_user_fk FOREIGN KEY (user_id) REFERENCES users (user_id);

ALTER TABLE order_items
  ADD CONSTRAINT order_items_order_fk FOREIGN KEY (order_id) REFERENCES orders (order_id) ON DELETE CASCADE,
  ADD CONSTRAINT order_items_product_fk FOREIGN KEY (product_id) REFERENCES products (product_id),
  ADD CONSTRAINT order_items_user_fk FOREIGN KEY (user_id) REFERENCES users (user_id);
