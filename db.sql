
CREATE TABLE `tbl_qrcode` (`id` INT(10) NOT NULL AUTO_INCREMENT  , `url` varchar(100) NOT NULL , `mainurl` varchar(100) NOT NULL  , PRIMARY KEY (`id`)) ENGINE = MyISAM;
CREATE TABLE `tbl_qrcodecat` (`id` INT(10) NOT NULL AUTO_INCREMENT, type_name varchar(200) , PRIMARY KEY (`id`)) ENGINE = MyISAM;
INSERT INTO `tbl_qrcodecat` (`id`, type_name) VALUES (NULL, "gen")