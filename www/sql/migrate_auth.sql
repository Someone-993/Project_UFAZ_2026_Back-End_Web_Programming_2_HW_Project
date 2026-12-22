-- Upgrade an existing single-user database to per-account task lists.
-- Safe to run once on the current Alwaysdata / local database.

ALTER TABLE `users`
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `categories`
  ADD COLUMN `idUser` INT UNSIGNED NULL AFTER `nameCategory`;

UPDATE `categories` SET `idUser` = 1 WHERE `idUser` IS NULL;

ALTER TABLE `categories`
  DROP INDEX `nameCategory`,
  MODIFY `idUser` INT UNSIGNED NOT NULL,
  ADD UNIQUE KEY `user_category` (`idUser`, `nameCategory`),
  ADD CONSTRAINT `categories_ibfk_user` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE;

ALTER TABLE `tags`
  ADD COLUMN `idUser` INT UNSIGNED NULL AFTER `nameTag`;

UPDATE `tags` SET `idUser` = 1 WHERE `idUser` IS NULL;

ALTER TABLE `tags`
  DROP INDEX `nameTag`,
  MODIFY `idUser` INT UNSIGNED NOT NULL,
  ADD UNIQUE KEY `user_tag` (`idUser`, `nameTag`),
  ADD CONSTRAINT `tags_ibfk_user` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE CASCADE;

UPDATE `users`
SET `password` = '$2y$10$vW6/v9FBSEij.Ps78AC3EulW/T4PQIyeSMMutY/txIkliyfBzHeji'
WHERE `idUser` = 1;
