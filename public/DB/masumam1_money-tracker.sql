/*
SQLyog Ultimate v12.4.3 (64 bit)
MySQL - 10.4.24-MariaDB : Database - masumam1_money-tracker
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`masumam1_money-tracker` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;

USE `masumam1_money-tracker`;

/*Table structure for table `category_expenses` */

DROP TABLE IF EXISTS `category_expenses`;

CREATE TABLE `category_expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `category_expenses` */

insert  into `category_expenses`(`id`,`name`,`description`,`created_at`,`updated_at`) values 
(1,'dolorem','Vel quibusdam molestiae excepturi qui ratione voluptatibus error et. In tenetur quae sed eos quod ea. Incidunt quaerat aperiam error perspiciatis. Modi veniam nam consectetur alias atque iure alias.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,'et','Iste hic dolor molestiae distinctio. Et vero molestiae aspernatur sed.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,'error','Unde eius eos sed aut voluptas. Quas assumenda ipsum totam aut eum enim voluptas quis. Velit nulla repellendus vel aut quia impedit.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,'est','Numquam dolorem consequatur id sequi fugit. Provident culpa quisquam minima iusto aliquam est. Cumque ullam et aspernatur temporibus rerum qui aut. Deserunt est consequatur dolore qui.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,'maxime','Adipisci ipsam tempore quibusdam est voluptate qui impedit. Consequuntur facere laudantium occaecati rerum sit soluta accusantium.','2023-09-22 09:32:44','2023-09-22 09:32:44');

/*Table structure for table `category_incomes` */

DROP TABLE IF EXISTS `category_incomes`;

CREATE TABLE `category_incomes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `category_incomes` */

insert  into `category_incomes`(`id`,`name`,`description`,`created_at`,`updated_at`) values 
(1,'architecto','Voluptas quia consequuntur in. Unde fugiat quam error id vitae perferendis. Dignissimos fugit ducimus omnis recusandae eum quia.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,'totam','Iste consequuntur corporis adipisci aut. Consequuntur nemo quia molestias autem alias voluptas. Quasi deserunt sit eos aut quia earum tempora. Nam ab neque optio molestiae nihil in.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,'ducimus','Earum aperiam atque quaerat est. Voluptatem eum eum commodi numquam. Ab eius commodi omnis voluptatem numquam consequatur placeat.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,'aut','Nobis dolores illum qui architecto. Corrupti molestiae nulla nihil et occaecati dolor. Cumque dolor suscipit sit ad esse.','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,'laudantium','Sed et incidunt repellendus ratione veniam esse. Consectetur aut veniam eum dicta. Quia ea recusandae cupiditate voluptas nam non sed.','2023-09-22 09:32:44','2023-09-22 09:32:44');

/*Table structure for table `detail_expenses` */

DROP TABLE IF EXISTS `detail_expenses`;

CREATE TABLE `detail_expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_total` decimal(20,0) NOT NULL DEFAULT 0,
  `category_id` tinyint(4) NOT NULL,
  `expense_id` tinyint(4) NOT NULL,
  `date_expense` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `detail_expenses` */

insert  into `detail_expenses`(`id`,`name`,`description`,`sub_total`,`category_id`,`expense_id`,`date_expense`,`created_at`,`updated_at`) values 
(1,'quisquam','Qui nisi voluptas qui impedit quibusdam consequatur recusandae. Qui repudiandae voluptate rerum rerum et consequuntur autem. Enim velit ipsa earum harum consequatur cumque atque.',663937,5,1,'2005-05-10 23:28:30','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,'dolores','Dolorem qui dolore reiciendis iusto ipsa enim qui. Fugit aut ex aut. Expedita voluptas vel numquam culpa ut molestiae. Sapiente consequatur qui aut nisi. Fuga velit at occaecati dicta harum.',517849,5,1,'1988-06-18 16:23:10','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,'magni','Voluptas et cupiditate commodi perspiciatis. Aliquam aliquam aliquid vel ullam magnam minima. Aut harum in ducimus totam ratione rem expedita sint.',955113,5,1,'2018-03-07 09:22:07','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,'rerum','Vitae aut architecto deleniti sit. Ipsa dolorum aut in rerum. Sunt in dignissimos doloribus repellendus quas et recusandae. Sit et omnis voluptates quia totam cumque.',547653,5,1,'2020-12-27 22:49:57','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,'voluptatum','Et accusantium soluta cupiditate magni voluptatem in voluptatum sit. Laborum qui et deleniti assumenda recusandae esse nulla impedit. Cumque similique accusantium voluptatem voluptatibus.',13443,5,1,'1976-09-22 10:46:50','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(6,'ut','Suscipit ex ullam unde vero. Sunt expedita sit veritatis molestiae commodi eos sed. Aspernatur quasi ullam nihil accusantium sunt assumenda sint. In quam sed voluptas qui.',378054,5,1,'2021-11-14 07:03:00','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(7,'sit','Illo aliquam cum hic enim illum dolores numquam. Laborum repellendus rem dignissimos provident eius sit. Ut natus id sunt repudiandae.',529428,5,1,'1975-08-14 10:02:26','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(8,'tempora','Voluptatibus et quia sed eum provident. Qui voluptatem dicta cupiditate pariatur. Aut esse voluptatibus et vitae. Veritatis non ullam temporibus nisi reprehenderit.',763088,5,1,'1982-06-11 17:15:26','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(9,'tenetur','Soluta cumque eum aliquam molestiae quo. Quo impedit tenetur tempore ipsum non similique error est. Eveniet quas ipsum voluptatibus id et. Voluptatem placeat qui totam aut.',487259,4,5,'2019-03-17 09:58:08','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(10,'dicta','Commodi autem architecto suscipit eum exercitationem. Quo exercitationem quia pariatur molestiae doloribus quasi.',195502,5,5,'2019-03-28 09:58:08','2023-09-22 09:32:44','2023-09-22 09:32:44');

/*Table structure for table `detail_incomes` */

DROP TABLE IF EXISTS `detail_incomes`;

CREATE TABLE `detail_incomes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_total` decimal(20,0) NOT NULL DEFAULT 0,
  `category_id` tinyint(4) NOT NULL,
  `income_id` tinyint(4) NOT NULL,
  `date_income` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `detail_incomes` */

insert  into `detail_incomes`(`id`,`name`,`description`,`sub_total`,`category_id`,`income_id`,`date_income`,`created_at`,`updated_at`) values 
(1,'explicabo','Repellendus enim officia veniam. Dignissimos nihil aut soluta aut ut quos ad. Ex explicabo molestiae veniam fugit placeat non accusantium. Dolor dicta vel velit. Repudiandae vero praesentium quis.',126064,5,1,'2008-12-14 09:44:52','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,'facilis','Exercitationem hic nam sit quia. Ut nisi delectus et qui est quo aut. Dolor sint et amet rerum quisquam voluptatem. Hic vitae nam velit. Dicta quaerat ea rerum doloribus commodi qui.',393507,5,1,'1991-03-07 02:07:41','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,'quia','Eos dolore autem fugit qui et eos delectus. Consectetur aut assumenda quidem doloribus. Sed consectetur magnam sint facilis.',868503,5,2,'1981-12-21 14:55:22','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,'voluptatem','Maiores sed quibusdam voluptas laborum consequatur. Deleniti consequatur repellat et quia eius voluptas. Corporis eum aliquid dolorem aspernatur deleniti placeat itaque consequatur.',306294,5,3,'2013-06-01 22:11:11','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,'suscipit','Et dolorem facere saepe qui. Quo hic consequatur molestiae dolor officiis. Quas vitae exercitationem quia. Quasi porro voluptatum id nesciunt.',912563,5,3,'1985-01-15 10:58:45','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(6,'dolorem','Consequuntur ipsam qui eum non. Quo quo animi perspiciatis ratione. Placeat velit aut dicta qui. Minima quis ipsum aut vel autem id enim.',826560,5,3,'1996-09-29 03:20:43','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(7,'explicabo','Excepturi molestiae aliquid et iste quia voluptatem vero eaque. Harum et exercitationem nemo voluptate suscipit. Voluptatem magni doloribus consequuntur alias ut. Et modi est aliquid consequatur.',366342,5,4,'2019-11-06 03:34:58','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(8,'a','Officiis id voluptatem omnis quas. Velit perspiciatis veritatis ratione. Iure doloremque libero voluptas.',996229,5,4,'1995-01-13 02:57:50','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(9,'ea','Quibusdam officiis qui dignissimos mollitia eius. Reiciendis esse velit voluptas natus magnam eveniet perspiciatis. Odio et eligendi nesciunt ipsum ad.',789827,5,5,'2007-05-06 16:01:49','2023-09-22 09:32:44','2023-09-22 09:32:44');

/*Table structure for table `expenses` */

DROP TABLE IF EXISTS `expenses`;

CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `total` decimal(20,0) NOT NULL DEFAULT 0,
  `user_id` tinyint(4) NOT NULL,
  `date_expense` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `expenses` */

insert  into `expenses`(`id`,`total`,`user_id`,`date_expense`,`created_at`,`updated_at`) values 
(1,141177,1,'2023-04-17 00:30:10','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,310210,1,'2023-10-17 00:30:10','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,814641,1,'2023-11-17 00:30:10','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,245813,1,'2014-05-07 03:58:24','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,808237,6,'2019-03-17 09:58:08','2023-09-22 09:32:44','2023-09-22 09:32:44');

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `incomes` */

DROP TABLE IF EXISTS `incomes`;

CREATE TABLE `incomes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `total` decimal(20,0) NOT NULL DEFAULT 0,
  `user_id` tinyint(4) NOT NULL,
  `date_income` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `incomes` */

insert  into `incomes`(`id`,`total`,`user_id`,`date_income`,`created_at`,`updated_at`) values 
(1,155644,1,'2018-04-18 20:12:53','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,771749,1,'2013-07-01 00:04:40','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,851721,3,'2019-01-30 04:10:05','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,929242,4,'2023-07-22 00:32:36','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,789827,6,'2023-05-22 00:32:36','2023-09-22 09:32:44','2023-09-22 14:42:02');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'2014_10_12_000000_create_users_table',1),
(2,'2014_10_12_100000_create_password_resets_table',1),
(3,'2019_08_19_000000_create_failed_jobs_table',1),
(4,'2019_12_14_000001_create_personal_access_tokens_table',1),
(5,'2023_09_02_010728_create_roles_table',1),
(6,'2023_09_11_025732_create_incomes_table',1),
(7,'2023_09_11_034354_create_detail_incomes_table',1),
(8,'2023_09_11_034414_create_expenses_table',1),
(9,'2023_09_11_034424_create_detail_expenses_table',1),
(10,'2023_09_11_034447_create_category_incomes_table',1),
(11,'2023_09_11_034457_create_category_expenses_table',1);

/*Table structure for table `password_resets` */

DROP TABLE IF EXISTS `password_resets`;

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_resets` */

/*Table structure for table `personal_access_tokens` */

DROP TABLE IF EXISTS `personal_access_tokens`;

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `personal_access_tokens` */

/*Table structure for table `roles` */

DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_number` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_role_number_unique` (`role_number`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `roles` */

insert  into `roles`(`id`,`name`,`role_number`,`created_at`,`updated_at`) values 
(1,'Admin',0,'2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,'User',1,'2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,'Customer',2,'2023-09-22 09:32:44','2023-09-22 09:32:44');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` tinyint(4) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`role`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`) values 
(1,'Jodie Wisozk','user0@gmail.com',1,'2023-09-22 09:32:44','$2y$10$y8rBjfoNTIRgyA7Lj08Ue.er0L5sWcfD8CqXBun1eGYG7UWcOqVwK','lxvNrJfmBF','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(2,'Prof. Justine Braun MD','user1@gmail.com',1,'2023-09-22 09:32:44','$2y$10$PvDPZgfJd70Q13tF6CNvIu5XPDc9LMqLhjYWZ2fazhXtBthIP98ua','ZRCGZTQSCG','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(3,'Harvey Swaniawski','user2@gmail.com',1,'2023-09-22 09:32:44','$2y$10$Gp2IEmirYQjT0x.9R0GxzOAqlwYpTdKbfSoI04MreM6cRAS3Bz/fu','qaTvUNPbVT','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(4,'Gregorio Grant','user3@gmail.com',1,'2023-09-22 09:32:44','$2y$10$l5Y0tOWxYjeOyZfUrToWRuQ1n.GkUXm5xu68yZiLt9B4C4rIUT.YO','fSsporYhf4','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(5,'Miss Harmony Dicki','user4@gmail.com',1,'2023-09-22 09:32:44','$2y$10$W.mivTfros.nsgSZniFqMuY17PjvHARQZzTBjejiosIPOo4Xqux8W','VD9LOvor1G','2023-09-22 09:32:44','2023-09-22 09:32:44'),
(6,'admin','admin@gmail.com',0,'2023-09-22 09:32:44','$2y$10$ilHYmaizGwU9I3dHPkYCY..nWAyvC14H2Fmn4DKwXPdc350KUc2u2','d80Ekv8cJj','2023-09-22 09:32:44','2023-09-22 09:32:44');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
