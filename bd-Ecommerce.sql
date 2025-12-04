-- ESTRUCTURA LIMPIA SIN DATOS

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `admins` (
  `id_admin` int NOT NULL,
  `rol_admin` text,
  `name_admin` text,
  `email_admin` text,
  `password_admin` text,
  `token_admin` text,
  `token_exp_admin` text,
  `date_created_admin` date DEFAULT NULL,
  `date_updated_admin` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `banners` (
  `id_banner` int NOT NULL,
  `location_banner` text,
  `id_category_banner` int NOT NULL DEFAULT '0',
  `id_subcategory_banner` int NOT NULL DEFAULT '0',
  `background_banner` text,
  `text_banner` text,
  `discount_banner` text,
  `end_banner` date DEFAULT NULL,
  `status_banner` int NOT NULL DEFAULT '1',
  `date_created_banner` date DEFAULT NULL,
  `date_updated_banner` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `carts` (
  `id_cart` int NOT NULL,
  `id_user_cart` int NOT NULL DEFAULT '0',
  `id_product_cart` int NOT NULL DEFAULT '0',
  `id_variant_cart` int NOT NULL DEFAULT '0',
  `quantity_cart` int NOT NULL DEFAULT '0',
  `price_cart` double NOT NULL DEFAULT '0',
  `ref_cart` text,
  `order_cart` text,
  `method_cart` text,
  `date_created_cart` date DEFAULT NULL,
  `date_updated_cart` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `categories` (
  `id_category` int NOT NULL,
  `name_category` text,
  `url_category` text,
  `icon_category` text,
  `description_category` text,
  `keywords_category` text,
  `image_category` text,
  `subcategories_category` int DEFAULT '0',
  `products_category` int DEFAULT '0',
  `views_category` int DEFAULT '0',
  `status_category` int DEFAULT '1',
  `date_created_category` date DEFAULT NULL,
  `date_updated_category` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `favorites` (
  `id_favorite` int NOT NULL,
  `id_user_favorite` int NOT NULL DEFAULT '0',
  `id_product_favorite` int NOT NULL DEFAULT '0',
  `date_created_favorite` date DEFAULT NULL,
  `date_updated_favorite` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `orders` (
  `id_order` int NOT NULL,
  `uniqid_order` text,
  `id_user_order` int NOT NULL DEFAULT '0',
  `id_product_order` int NOT NULL DEFAULT '0',
  `id_variant_order` int NOT NULL DEFAULT '0',
  `quantity_order` int NOT NULL DEFAULT '0',
  `price_order` double NOT NULL DEFAULT '0',
  `ref_order` text,
  `number_order` text,
  `method_order` text,
  `warranty_order` int NOT NULL DEFAULT '0',
  `process_order` int NOT NULL DEFAULT '0',
  `track_order` text,
  `start_date_order` date DEFAULT NULL,
  `medium_date_order` date DEFAULT NULL,
  `end_date_order` date DEFAULT NULL,
  `date_created_order` date DEFAULT NULL,
  `date_updated_order` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `products` (
  `id_product` int NOT NULL,
  `id_category_product` int NOT NULL DEFAULT '0',
  `id_subcategory_product` int NOT NULL DEFAULT '0',
  `name_product` text,
  `url_product` text,
  `image_product` text,
  `description_product` text,
  `keywords_product` text,
  `info_product` longtext,
  `views_product` int NOT NULL DEFAULT '0',
  `sales_product` int NOT NULL DEFAULT '0',
  `status_product` int NOT NULL DEFAULT '1',
  `date_created_product` date DEFAULT NULL,
  `date_updated_product` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `slides` (
  `id_slide` int NOT NULL,
  `background_slide` text NOT NULL,
  `direction_slide` text NOT NULL,
  `img_png_slide` text NOT NULL,
  `coord_img_slide` text NOT NULL,
  `text_slide` text NOT NULL,
  `coord_text_slide` text NOT NULL,
  `link_slide` text NOT NULL,
  `text_btn_slide` text NOT NULL,
  `status_slide` int NOT NULL DEFAULT '1',
  `date_created_slide` date DEFAULT NULL,
  `date_updated_slide` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `socials` (
  `id_social` int NOT NULL,
  `name_social` text,
  `url_social` text,
  `icon_social` text,
  `color_social` text,
  `date_created_social` date DEFAULT NULL,
  `date_updated_social` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `subcategories` (
  `id_subcategory` int NOT NULL,
  `id_category_subcategory` int NOT NULL DEFAULT '0',
  `name_subcategory` text,
  `url_subcategory` text,
  `image_subcategory` text,
  `description_subcategory` text,
  `keywords_subcategory` text,
  `products_subcategory` int NOT NULL DEFAULT '0',
  `views_subcategory` int NOT NULL DEFAULT '0',
  `status_subcategory` int NOT NULL DEFAULT '1',
  `date_created_subcategory` date DEFAULT NULL,
  `date_updated_subcategory` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `templates` (
  `id_template` int NOT NULL,
  `logo_template` text,
  `icon_template` text,
  `cover_template` text,
  `title_template` text,
  `description_template` text,
  `keywords_template` text,
  `fonts_template` text,
  `colors_template` text,
  `active_template` text,
  `date_created_template` date DEFAULT NULL,
  `date_updated_template` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `name_user` text,
  `email_user` text,
  `password_user` text,
  `token_user` text,
  `token_exp_user` text,
  `method_user` text,
  `verification_user` int NOT NULL DEFAULT '0',
  `confirm_user` text,
  `country_user` text,
  `department_user` text,
  `city_user` text,
  `address_user` text,
  `phone_user` text,
  `date_created_user` date DEFAULT NULL,
  `date_updated_user` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

CREATE TABLE `variants` (
  `id_variant` int NOT NULL,
  `id_product_variant` int NOT NULL DEFAULT '0',
  `type_variant` text,
  `media_variant` longtext,
  `description_variant` text,
  `cost_variant` double NOT NULL DEFAULT '0',
  `price_variant` double NOT NULL DEFAULT '0',
  `offer_variant` text,
  `end_offer_variant` date DEFAULT NULL,
  `stock_variant` int NOT NULL DEFAULT '0',
  `date_created_variant` date DEFAULT NULL,
  `date_update_variant` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- ÍNDICES Y LLAVES FORÁNEAS
ALTER TABLE `admins` ADD PRIMARY KEY (`id_admin`);
ALTER TABLE `banners` ADD PRIMARY KEY (`id_banner`);
ALTER TABLE `carts` ADD PRIMARY KEY (`id_cart`);
ALTER TABLE `categories` ADD PRIMARY KEY (`id_category`);
ALTER TABLE `favorites` ADD PRIMARY KEY (`id_favorite`), ADD KEY `id_product_favorite` (`id_product_favorite`), ADD KEY `id_user_favorite` (`id_user_favorite`);
ALTER TABLE `orders` ADD PRIMARY KEY (`id_order`), ADD KEY `id_variant_order` (`id_variant_order`);
ALTER TABLE `products` ADD PRIMARY KEY (`id_product`), ADD KEY `id_category_product` (`id_category_product`), ADD KEY `id_subcategory_product` (`id_subcategory_product`);
ALTER TABLE `slides` ADD PRIMARY KEY (`id_slide`);
ALTER TABLE `socials` ADD PRIMARY KEY (`id_social`);
ALTER TABLE `subcategories` ADD PRIMARY KEY (`id_subcategory`), ADD KEY `id_category_subcategory` (`id_category_subcategory`);
ALTER TABLE `templates` ADD PRIMARY KEY (`id_template`);
ALTER TABLE `users` ADD PRIMARY KEY (`id_user`);
ALTER TABLE `variants` ADD PRIMARY KEY (`id_variant`), ADD KEY `id_product_variant` (`id_product_variant`);

-- AUTO INCREMENTS
ALTER TABLE `admins` MODIFY `id_admin` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `banners` MODIFY `id_banner` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `carts` MODIFY `id_cart` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `categories` MODIFY `id_category` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `favorites` MODIFY `id_favorite` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `orders` MODIFY `id_order` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `products` MODIFY `id_product` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `slides` MODIFY `id_slide` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `socials` MODIFY `id_social` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `subcategories` MODIFY `id_subcategory` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `templates` MODIFY `id_template` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `users` MODIFY `id_user` int NOT NULL AUTO_INCREMENT;
ALTER TABLE `variants` MODIFY `id_variant` int NOT NULL AUTO_INCREMENT;

-- LLAVES FORÁNEAS
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`id_product_favorite`) REFERENCES `products` (`id_product`),
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`id_user_favorite`) REFERENCES `users` (`id_user`);

ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_variant_order`) REFERENCES `variants` (`id_variant`);

ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`id_category_product`) REFERENCES `categories` (`id_category`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`id_subcategory_product`) REFERENCES `subcategories` (`id_subcategory`);

ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`id_category_subcategory`) REFERENCES `categories` (`id_category`);

ALTER TABLE `variants`
  ADD CONSTRAINT `variants_ibfk_1` FOREIGN KEY (`id_product_variant`) REFERENCES `products` (`id_product`);

COMMIT;
