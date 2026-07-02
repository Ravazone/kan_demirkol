-- Defterimden: metin yerine yalnızca görsel
-- phpMyAdmin'de veritabanınızı seçip bu dosyayı çalıştırın.

ALTER TABLE `notebook_entries`
  ADD COLUMN `image` VARCHAR(512) NOT NULL DEFAULT '' AFTER `date`;

ALTER TABLE `notebook_entries`
  DROP COLUMN `text`,
  DROP COLUMN `name`;
