/*
 Navicat Premium Data Transfer

 Source Server         : localhost-tmp
 Source Server Type    : MySQL
 Source Server Version : 50742
 Source Host           : localhost:3306
 Source Schema         : docker-test

 Target Server Type    : MySQL
 Target Server Version : 50742
 File Encoding         : 65001

 Date: 23/05/2023 17:34:38
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE `docker-test` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci; 
use docker-test

-- ----------------------------
-- Table structure for one_tbl
-- ----------------------------
DROP TABLE IF EXISTS `one_tbl`;
CREATE TABLE `one_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of one_tbl
-- ----------------------------
BEGIN;
INSERT INTO `one_tbl` VALUES (1, 'abc');
INSERT INTO `one_tbl` VALUES (2, 'def');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
