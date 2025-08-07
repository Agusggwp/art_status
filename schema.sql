CREATE TABLE `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
);

INSERT INTO `admin_users` (`username`, `password`)
VALUES ('admin', SHA2('123456', 256));  -- password: 123456

CREATE TABLE `websites` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `url` VARCHAR(255) NOT NULL,
  `status` VARCHAR(50),
  `response_time` INT,
  `last_checked` DATETIME
);