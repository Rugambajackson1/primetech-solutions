SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET character_set_connection=utf8mb4;

CREATE DATABASE IF NOT EXISTS primetech_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE primetech_db;

CREATE TABLE IF NOT EXISTS admins (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name  VARCHAR(120) NOT NULL,
  email      VARCHAR(180) NOT NULL,
  phone      VARCHAR(30)  NOT NULL,
  password   VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_content (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  section    VARCHAR(60)  NOT NULL,
  title      VARCHAR(220) NOT NULL,
  subtitle   VARCHAR(320) DEFAULT NULL,
  body       TEXT,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_site_content_section (section)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  icon        VARCHAR(80)  NOT NULL DEFAULT 'fa-code',
  title       VARCHAR(160) NOT NULL,
  description TEXT,
  sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS staff (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name  VARCHAR(120) NOT NULL,
  role       VARCHAR(120) NOT NULL,
  image      VARCHAR(260) DEFAULT NULL,
  sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title       VARCHAR(200) NOT NULL,
  category    VARCHAR(100) DEFAULT NULL,
  description TEXT,
  image       VARCHAR(260) DEFAULT NULL,
  url         VARCHAR(400) DEFAULT NULL,
  sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_info (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  phone      VARCHAR(40)  DEFAULT NULL,
  email      VARCHAR(180) DEFAULT NULL,
  address    VARCHAR(300) DEFAULT NULL,
  map_embed  TEXT,
  whatsapp   VARCHAR(40)  DEFAULT NULL,
  x_username VARCHAR(80)  DEFAULT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name  VARCHAR(120) NOT NULL,
  email      VARCHAR(180) NOT NULL,
  phone      VARCHAR(40)  DEFAULT NULL,
  province   VARCHAR(80)  DEFAULT NULL,
  district   VARCHAR(80)  DEFAULT NULL,
  sector     VARCHAR(80)  DEFAULT NULL,
  message    TEXT NOT NULL,
  is_read    TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hero_slides (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  heading     VARCHAR(220) NOT NULL,
  subheading  VARCHAR(320) DEFAULT NULL,
  body        TEXT,
  btn_label   VARCHAR(80)  DEFAULT 'Our Services',
  btn_url     VARCHAR(400) DEFAULT '#services',
  btn2_label  VARCHAR(80)  DEFAULT NULL,
  btn2_url    VARCHAR(400) DEFAULT NULL,
  image       VARCHAR(260) DEFAULT NULL,
  sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO hero_slides (heading, subheading, body, btn_label, btn_url, btn2_label, btn2_url, sort_order) VALUES
  ('Empowering Your Business Through Technology',
   'PrimeTech Solutions — Rwanda',
   'We build fast, scalable, and elegant digital products that move your business forward.',
   'Our Services', '#services', 'Get in Touch', '#contact', 1),
  ('Innovative Software. Real Results.',
   'From websites to enterprise applications',
   'We combine technical excellence with a deep understanding of local and global business needs.',
   'View Projects', '#projects', 'About Us', '#about', 2),
  ('Your Digital Transformation Starts Here',
   'Web · Mobile · Cloud · Custom Software',
   'PrimeTech Solutions partners with you at every step of your digital journey.',
   'Contact Us', '#contact', 'Our Services', '#services', 3);
 (section, title, subtitle, body) VALUES ('hero', 'Empowering Your Business Through Technology', 'PrimeTech Solutions - Innovative Software and Digital Transformation', 'We build fast, scalable, and elegant digital products that move your business forward. From websites to enterprise applications, we deliver technology that works.');

INSERT IGNORE INTO site_content (section, title, subtitle, body) VALUES ('about_who', 'Who We Are', 'A passionate team of engineers and creatives', 'PrimeTech Solutions is a Rwandan technology company founded by Rugamba Jackson, dedicated to delivering world-class software solutions. We combine technical excellence with a deep understanding of local and global business needs.');

INSERT IGNORE INTO site_content (section, title, subtitle, body) VALUES ('about_what', 'What We Do', 'End-to-end digital solutions for every business', 'We design, develop, and deploy websites, mobile apps, and custom enterprise software. From concept to launch and beyond, we partner with our clients at every step of their digital journey.');

INSERT IGNORE INTO services (icon, title, description, sort_order) VALUES ('fa-globe', 'Website Development', 'We craft responsive, SEO-ready websites that represent your brand and convert visitors into customers.', 1);

INSERT IGNORE INTO services (icon, title, description, sort_order) VALUES ('fa-mobile-alt', 'Mobile Application Development', 'Native and cross-platform mobile apps built for performance, usability, and seamless user experience.', 2);

INSERT IGNORE INTO services (icon, title, description, sort_order) VALUES ('fa-laptop-code', 'Web Application Development', 'Scalable, secure web applications engineered for complex workflows and real-world business challenges.', 3);

INSERT IGNORE INTO services (icon, title, description, sort_order) VALUES ('fa-cogs', 'Custom Software Solutions', 'Bespoke client software tailored exactly to your operational needs - no bloated compromises.', 4);

INSERT IGNORE INTO services (icon, title, description, sort_order) VALUES ('fa-cloud', 'Cloud and Hosting Setup', 'We configure, deploy, and maintain cloud infrastructure so your products stay fast, available, and secure.', 5);

INSERT IGNORE INTO services (icon, title, description, sort_order) VALUES ('fa-headset', 'Technical Support and Maintenance', 'Ongoing monitoring, updates, and responsive support to keep your digital assets running at their best.', 6);

INSERT IGNORE INTO staff (full_name, role, sort_order) VALUES ('Rugamba Jackson', 'CEO and Founder', 1);

INSERT IGNORE INTO staff (full_name, role, sort_order) VALUES ('Ndahiro Ronald', 'System Manager', 2);

INSERT IGNORE INTO contact_info (phone, email, address, map_embed, whatsapp, x_username) VALUES ('+250 788 000 000', 'info@primetechsolutions.rw', 'Kigali, Rwanda', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63800.26869025671!2d30.03300965!3d-1.9440727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19dca4258ed8e797%3A0xf32b36a5411d0bc8!2sKigali%2C%20Rwanda!5e0!3m2!1sen!2srw!4v1710000000000', '+250 788 000 000', '@PrimeTechRW');

INSERT IGNORE INTO projects (title, category, description, sort_order) VALUES ('Corporate Website Redesign', 'Website Development', 'Complete redesign and rebuild of a corporate website with a modern UI, CMS, and SEO optimisation.', 1);

INSERT IGNORE INTO projects (title, category, description, sort_order) VALUES ('School Management System', 'Web Application', 'Full-featured school management platform covering student records, grades, timetables, and reports.', 2);

INSERT IGNORE INTO projects (title, category, description, sort_order) VALUES ('E-Commerce Platform', 'Web Application', 'Multi-vendor e-commerce solution with payment integration, inventory management, and analytics.', 3);

INSERT IGNORE INTO projects (title, category, description, sort_order) VALUES ('Inventory and POS System', 'Custom Software', 'Desktop and web-based point-of-sale and inventory management system for retail businesses.', 4);