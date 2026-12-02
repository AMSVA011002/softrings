-- ============================================================================
-- Softrings Group of Companies — database schema (MySQL 5.7+ / MariaDB 10.2+)
-- ============================================================================
-- Everything on the website is stored here and managed from the admin
-- dashboard: settings, theme, logos, posts, slides, divisions, branches,
-- team, timeline, FAQs, careers, gallery, inquiries and applications.
-- ============================================================================

CREATE TABLE IF NOT EXISTS settings (
    setting_key   VARCHAR(100) NOT NULL,
    setting_value TEXT NULL,
    setting_group VARCHAR(50) NOT NULL DEFAULT 'general',
    updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(120) NOT NULL,
    email         VARCHAR(160) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(30) NOT NULL DEFAULT 'admin',
    avatar        VARCHAR(255) NULL,
    last_login_at DATETIME NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title        VARCHAR(220) NOT NULL,
    slug         VARCHAR(240) NOT NULL,
    excerpt      TEXT NULL,
    body         LONGTEXT NULL,
    image        VARCHAR(255) NULL,
    category     VARCHAR(80) NOT NULL DEFAULT 'News',
    status       ENUM('draft','published') NOT NULL DEFAULT 'draft',
    is_featured  TINYINT(1) NOT NULL DEFAULT 0,
    published_at DATETIME NULL,
    views        INT UNSIGNED NOT NULL DEFAULT 0,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_posts_slug (slug),
    KEY idx_posts_status (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hero_slides (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    eyebrow         VARCHAR(160) NULL,
    title           VARCHAR(255) NOT NULL,
    subtitle        TEXT NULL,
    image           VARCHAR(255) NULL,
    primary_label   VARCHAR(80) NULL,
    primary_url     VARCHAR(255) NULL,
    secondary_label VARCHAR(80) NULL,
    secondary_url   VARCHAR(255) NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS divisions (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code       VARCHAR(20) NOT NULL,
    slug       VARCHAR(120) NOT NULL,
    title      VARCHAR(220) NOT NULL,
    subtitle   TEXT NULL,
    metrics    VARCHAR(120) NULL,
    icon       VARCHAR(60) NOT NULL DEFAULT 'layers',
    image      VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_divisions_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS division_items (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    division_id INT UNSIGNED NOT NULL,
    item_text   TEXT NOT NULL,
    sort_order  INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_items_division (division_id),
    CONSTRAINT fk_items_division FOREIGN KEY (division_id) REFERENCES divisions (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS entities (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name         VARCHAR(200) NOT NULL,
    commenced    VARCHAR(60) NULL,
    role         VARCHAR(255) NULL,
    hq           VARCHAR(255) NULL,
    summary      TEXT NULL,
    is_highlight TINYINT(1) NOT NULL DEFAULT 0,
    sort_order   INT NOT NULL DEFAULT 0,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS branches (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug             VARCHAR(120) NOT NULL,
    name             VARCHAR(220) NOT NULL,
    type             VARCHAR(120) NULL,
    category         ENUM('office','showroom','store') NOT NULL DEFAULT 'showroom',
    province         VARCHAR(60) NULL,
    district         VARCHAR(60) NULL,
    city             VARCHAR(80) NULL,
    postal           VARCHAR(20) NULL,
    address          VARCHAR(255) NULL,
    phones           TEXT NULL,
    email            VARCHAR(160) NULL,
    hours_mf_open    VARCHAR(5) NULL,
    hours_mf_close   VARCHAR(5) NULL,
    hours_sat_open   VARCHAR(5) NULL,
    hours_sat_close  VARCHAR(5) NULL,
    hours_sun_open   VARCHAR(5) NULL,
    hours_sun_close  VARCHAR(5) NULL,
    hours_label      VARCHAR(255) NULL,
    lat              DECIMAL(9,6) NULL,
    lng              DECIMAL(9,6) NULL,
    services         TEXT NULL,
    sort_order       INT NOT NULL DEFAULT 0,
    is_active        TINYINT(1) NOT NULL DEFAULT 1,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_branches_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS team_members (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(160) NOT NULL,
    role       VARCHAR(160) NOT NULL,
    department VARCHAR(160) NULL,
    email      VARCHAR(160) NULL,
    photo      VARCHAR(255) NULL,
    bio        TEXT NULL,
    grp        ENUM('board','management') NOT NULL DEFAULT 'management',
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS timeline_events (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    year       VARCHAR(20) NOT NULL,
    title      VARCHAR(220) NOT NULL,
    detail     TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS faqs (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    question   VARCHAR(300) NOT NULL,
    answer     TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS careers (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code       VARCHAR(30) NOT NULL,
    title      VARCHAR(220) NOT NULL,
    locations  VARCHAR(255) NULL,
    type       VARCHAR(80) NULL,
    department VARCHAR(160) NULL,
    summary    TEXT NULL,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS gallery_items (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    image      VARCHAR(255) NOT NULL,
    caption    VARCHAR(255) NULL,
    category   VARCHAR(80) NOT NULL DEFAULT 'Showrooms',
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS partners (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(160) NOT NULL,
    note       VARCHAR(255) NULL,
    icon       VARCHAR(60) NOT NULL DEFAULT 'badge-check',
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS testimonials (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(160) NOT NULL,
    role       VARCHAR(160) NULL,
    quote      TEXT NOT NULL,
    rating     TINYINT NOT NULL DEFAULT 5,
    sort_order INT NOT NULL DEFAULT 0,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS inquiries (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reference    VARCHAR(30) NOT NULL,
    name         VARCHAR(160) NOT NULL,
    email        VARCHAR(160) NOT NULL,
    phone        VARCHAR(60) NULL,
    type         VARCHAR(160) NULL,
    branch       VARCHAR(220) NULL,
    subject      VARCHAR(255) NULL,
    message      TEXT NULL,
    status       ENUM('new','in-progress','replied','closed') NOT NULL DEFAULT 'new',
    admin_notes  TEXT NULL,
    ip_address   VARCHAR(45) NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_inquiries_reference (reference),
    KEY idx_inquiries_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS applications (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    reference  VARCHAR(30) NOT NULL,
    career_id  INT UNSIGNED NULL,
    name       VARCHAR(160) NOT NULL,
    email      VARCHAR(160) NOT NULL,
    phone      VARCHAR(60) NULL,
    message    TEXT NULL,
    cv_path    VARCHAR(255) NULL,
    status     ENUM('new','reviewed','shortlisted','rejected') NOT NULL DEFAULT 'new',
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_applications_reference (reference),
    KEY idx_applications_status (status, created_at),
    CONSTRAINT fk_applications_career FOREIGN KEY (career_id) REFERENCES careers (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email      VARCHAR(160) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_newsletter_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
