USE `ggame`;

ALTER TABLE `users`
  MODIFY `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL;

UPDATE `games` SET
  `description` = 'Doom — культовая серия шутеров от первого лица, где игрок в роли Палача Рока сражается с ордами демонов. Игра славится быстрым темпом, агрессивным стилем боя, мощным арсеналом и тяжёлым саундтреком.',
  `mos` = 'Windows 10/11 64-bit',
  `mcpu` = 'AMD Zen 2 (Ryzen 7 3700X) или Intel Core i7-10700K',
  `mram` = '16 ГБ ОЗУ',
  `mgpu` = 'NVIDIA GeForce RTX 2060 Super или AMD Radeon RX 6600 с 8 ГБ VRAM',
  `mstorage` = '100 ГБ',
  `ros` = 'Windows 10 или 11 64-bit',
  `rcpu` = 'Intel Core i7-12700K или AMD Ryzen 7 5700X',
  `rram` = '32 ГБ ОЗУ',
  `rgpu` = 'NVIDIA GeForce RTX 3080 или AMD Radeon RX 6800',
  `rstorage` = '100 ГБ'
WHERE `slug` = 'doom-the-dark-ages';

UPDATE `games` SET
  `description` = 'Batman: Arkham Knight — масштабный приключенческий экшен 2015 года и финал трилогии Rocksteady. Геймплей сочетает технологичные сражения, скрытность, режим хищника и управление Бэтмобилем в открытом Готэме.',
  `mos` = 'Windows 7 SP1 / 8.1 64-bit',
  `mcpu` = 'Intel Core i5-750 2.67 ГГц или AMD Phenom II X4 965 3.4 ГГц',
  `mram` = '6 ГБ ОЗУ',
  `mgpu` = 'NVIDIA GeForce GTX 660 2 ГБ',
  `mstorage` = '55 ГБ',
  `ros` = 'Windows 10',
  `rcpu` = 'Intel Core i7-3770 3.4 ГГц или AMD FX-8350 4.0 ГГц',
  `rram` = '8 ГБ ОЗУ',
  `rgpu` = 'NVIDIA GeForce GTX 760 или AMD Radeon HD 7950 3 ГБ',
  `rstorage` = '55 ГБ'
WHERE `slug` = 'batman-arkham-knight';

UPDATE `games` SET
  `title` = 'Assassin''s Creed: Unity',
  `description` = 'Assassin''s Creed Unity — приключенческий экшен, действие которого разворачивается в Париже времён Французской революции. Игрок управляет ассасином Арно Дорианом, расследующим заговор тамплиеров на фоне городского хаоса.',
  `mos` = 'Windows 10 64-bit',
  `mcpu` = 'Intel Core i5-2500K 3.3 ГГц или AMD FX-8350 4.0 ГГц',
  `mram` = '6 ГБ ОЗУ',
  `mgpu` = 'NVIDIA GeForce GTX 680 или AMD Radeon HD 7970 2 ГБ',
  `mstorage` = '50 ГБ',
  `ros` = 'Windows 10 64-bit',
  `rcpu` = 'Intel Core i7-3770 3.4 ГГц или AMD FX-8350 4.0 ГГц',
  `rram` = '8 ГБ ОЗУ',
  `rgpu` = 'NVIDIA GeForce GTX 780 или AMD Radeon R9 290X 3 ГБ',
  `rstorage` = '50 ГБ'
WHERE `slug` = 'assassins-creed-unity';

UPDATE `tags` SET `name` = 'Action (Экшен)' WHERE `id` = 1;
UPDATE `tags` SET `name` = 'Adventure (Приключения)' WHERE `id` = 2;
UPDATE `tags` SET `name` = 'RPG (РПГ)' WHERE `id` = 3;
UPDATE `tags` SET `name` = 'Simulation (Симулятор)' WHERE `id` = 4;
UPDATE `tags` SET `name` = 'Strategy (Стратегия)' WHERE `id` = 5;
UPDATE `tags` SET `name` = 'Sports (Спорт)' WHERE `id` = 6;
UPDATE `tags` SET `name` = 'Puzzle (Пазлы)' WHERE `id` = 7;
UPDATE `tags` SET `name` = 'Horror (Хоррор)' WHERE `id` = 8;
UPDATE `tags` SET `name` = 'Sandbox (Песочница)' WHERE `id` = 9;
UPDATE `tags` SET `name` = 'Survival (Выживание)' WHERE `id` = 10;
UPDATE `tags` SET `name` = 'Главный герой мужчина' WHERE `id` = 11;
UPDATE `tags` SET `name` = 'Главный герой женщина' WHERE `id` = 12;
UPDATE `tags` SET `name` = 'Выбор пола героя' WHERE `id` = 13;
UPDATE `tags` SET `name` = 'Главный герой животное' WHERE `id` = 14;
UPDATE `tags` SET `name` = 'Робот / киборг' WHERE `id` = 15;
UPDATE `tags` SET `name` = 'Несколько героев' WHERE `id` = 16;
UPDATE `tags` SET `name` = 'Создание персонажа' WHERE `id` = 17;
UPDATE `tags` SET `name` = 'Открытый мир' WHERE `id` = 18;
UPDATE `tags` SET `name` = 'Линейное прохождение' WHERE `id` = 19;
UPDATE `tags` SET `name` = 'Стелс' WHERE `id` = 20;

