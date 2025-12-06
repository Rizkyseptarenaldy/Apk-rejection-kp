/*
 Navicat Premium Dump SQL

 Source Server         : localhost_3306
 Source Server Type    : MySQL
 Source Server Version : 80403 (8.4.3)
 Source Host           : localhost:3306
 Source Schema         : kp_system_rejection

 Target Server Type    : MySQL
 Target Server Version : 80403 (8.4.3)
 File Encoding         : 65001

 Date: 30/11/2025 14:45:43
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for batches
-- ----------------------------
DROP TABLE IF EXISTS `batches`;
CREATE TABLE `batches`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_batch` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama_produk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `mesin_id` int NOT NULL,
  `target_produksi` int NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NULL DEFAULT NULL,
  `status` enum('planning','running','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT 'planning',
  `created_by` int NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `kode_batch`(`kode_batch` ASC) USING BTREE,
  INDEX `mesin_id`(`mesin_id` ASC) USING BTREE,
  INDEX `created_by`(`created_by` ASC) USING BTREE,
  CONSTRAINT `batches_ibfk_1` FOREIGN KEY (`mesin_id`) REFERENCES `mesin` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `batches_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of batches
-- ----------------------------
INSERT INTO `batches` VALUES (2, '123', '2000', 1, 2000, '2025-09-22', '2025-12-01', 'planning', 15, '2025-11-29 19:04:54', '2025-11-29 19:04:54');

-- ----------------------------
-- Table structure for mesin
-- ----------------------------
DROP TABLE IF EXISTS `mesin`;
CREATE TABLE `mesin`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_mesin` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama_mesin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `lokasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `status` enum('active','maintenance','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT 'active',
  `kapasitas_produksi` decimal(10, 2) NULL DEFAULT NULL,
  `created_by` int NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `kode_mesin`(`kode_mesin` ASC) USING BTREE,
  INDEX `created_by`(`created_by` ASC) USING BTREE,
  CONSTRAINT `mesin_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of mesin
-- ----------------------------
INSERT INTO `mesin` VALUES (1, 'fds', 'fds', 'fds', 'active', 300.00, 15, '2025-11-29 18:59:29', '2025-11-29 19:00:44');

-- ----------------------------
-- Table structure for rejection
-- ----------------------------
DROP TABLE IF EXISTS `rejection`;
CREATE TABLE `rejection`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `batch_id` int NOT NULL,
  `mesin_id` int NOT NULL,
  `shift` enum('shift_1','shift_2','shift_3') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tanggal_rejection` date NOT NULL,
  `jam_rejection` time NOT NULL,
  `jenis_rejection` enum('cacat_produksi','material_defect','operator_error','mesin_trouble','lainnya') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `quantity` int NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL,
  `status` enum('open','in_progress','resolved','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT 'open',
  `reported_by` int NOT NULL,
  `approved_by` int NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `batch_id`(`batch_id` ASC) USING BTREE,
  INDEX `mesin_id`(`mesin_id` ASC) USING BTREE,
  INDEX `reported_by`(`reported_by` ASC) USING BTREE,
  INDEX `approved_by`(`approved_by` ASC) USING BTREE,
  CONSTRAINT `rejection_ibfk_1` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `rejection_ibfk_2` FOREIGN KEY (`mesin_id`) REFERENCES `mesin` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `rejection_ibfk_3` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `rejection_ibfk_4` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of rejection
-- ----------------------------
INSERT INTO `rejection` VALUES (1, 2, 1, 'shift_1', '2025-11-29', '19:05:00', 'cacat_produksi', 12, 'sdad', 'resolved', 15, 22, '2025-11-29 19:05:36', '2025-11-29 19:17:17');

-- ----------------------------
-- Table structure for rejection_approval_log
-- ----------------------------
DROP TABLE IF EXISTS `rejection_approval_log`;
CREATE TABLE `rejection_approval_log`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `rejection_id` int NOT NULL,
  `action` enum('approve','reject','review') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL,
  `action_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `rejection_id`(`rejection_id` ASC) USING BTREE,
  INDEX `action_by`(`action_by` ASC) USING BTREE,
  CONSTRAINT `rejection_approval_log_ibfk_1` FOREIGN KEY (`rejection_id`) REFERENCES `rejection` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `rejection_approval_log_ibfk_2` FOREIGN KEY (`action_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of rejection_approval_log
-- ----------------------------
INSERT INTO `rejection_approval_log` VALUES (1, 1, 'approve', 'sa', 22, '2025-11-30 02:17:09');
INSERT INTO `rejection_approval_log` VALUES (2, 1, 'approve', 'sa', 22, '2025-11-30 02:17:17');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `role` enum('admin','staff_produksi','manager_produksi','qa') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama_lengkap` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `is_active` tinyint(1) NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 26 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (15, 'admin', '$2y$12$LGzo1/g8m4MbLVRm5VacdefpACt6cdYFh7pGjyUa/p4W6iAMzEPne', 'admin', 'Administrator System', 'admin@company.com', 1, '2025-11-30 01:05:55', '2025-11-30 01:33:22');
INSERT INTO `users` VALUES (22, 'rikisetiyopambudi', '$2y$10$cCsFbzS14W6wIr72nH1pz.B80aqEGIEPGwStXv3CB2pMu7IeumXvy', 'admin', 'rikisetiyopambudi', 'rikisetiyopambudi@gmail.com', 1, '2025-11-29 19:02:29', '2025-11-29 19:02:29');
INSERT INTO `users` VALUES (23, 'rikiproduksi', '$2y$10$ikVbCNB.K8c2Xu6aSiUBPeP0r.Ly/DeAE3mJyvm3PcgHm2mq2vch2', 'staff_produksi', 'rikiproduksi', 'rikiproduksi@gmail.com', 1, '2025-11-29 19:06:10', '2025-11-29 19:06:10');
INSERT INTO `users` VALUES (24, 'rikimanager', '$2y$10$Ok5umVw48e.udcE7RxRyguqnV/g8uLlOC2NLw9rSjAls2sCkBi/1e', 'manager_produksi', 'rikimanager', 'rikimanager@gmail.com', 1, '2025-11-29 19:06:32', '2025-11-29 19:06:32');
INSERT INTO `users` VALUES (25, 'rikiqa', '$2y$10$o3mykfGetOmADVM/LOGG1.TQTwu1wD240/ZC53QfjS2pIuFl4/mPG', 'qa', 'rikiqa', 'rikiqa@gmail.com', 1, '2025-11-29 19:06:48', '2025-11-29 19:06:48');

SET FOREIGN_KEY_CHECKS = 1;
