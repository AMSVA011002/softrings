-- ============================================================================
-- Softrings Group of Companies — seed data
-- Source: Softrings International corporate profile (verified records).
-- ============================================================================

-- ---------------------------------------------------------------------------
-- Settings
-- ---------------------------------------------------------------------------
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name', 'Softrings Group of Companies', 'general'),
('site_tagline', 'Sri Lanka''s Trusted Partner in Telecommunications, Mobile Retail & Island-Wide Distribution Since 2000', 'general'),
('site_description', 'Softrings Group of Companies — authorised SLT-Mobitel dealer network, multi-brand smartphone distribution, Softrings mPOS merchant terminals and technical care across Sri Lanka since 2000.', 'general'),
('site_url', 'https://www.softrings.lk', 'general'),
('admin_email', 'international@softrings.lk', 'general'),
('founded_year', '2000', 'general'),
('logo_light', 'assets/images/logo-light.svg', 'branding'),
('logo_dark', 'assets/images/logo-dark.svg', 'branding'),
('favicon', 'assets/images/favicon.svg', 'branding'),
('logo_text', 'Softrings', 'branding'),
('theme_primary', '#0055ab', 'theme'),
('theme_primary_dark', '#002e87', 'theme'),
('theme_primary_light', '#0b74cf', 'theme'),
('theme_accent', '#3ac22a', 'theme'),
('theme_accent_dark', '#216f15', 'theme'),
('theme_sky', '#8cd8ff', 'theme'),
('theme_bg', '#ffffff', 'theme'),
('theme_bg_alt', '#f4f7fb', 'theme'),
('theme_text', '#0f1f38', 'theme'),
('theme_text_muted', '#5b6b82', 'theme'),
('theme_border', '#e2e8f1', 'theme'),
('theme_heading_font', '''Plus Jakarta Sans'', system-ui, sans-serif', 'theme'),
('theme_body_font', '''Inter'', system-ui, sans-serif', 'theme'),
('theme_radius', '14', 'theme'),
('theme_animations', '1', 'theme'),
('theme_loader', '1', 'theme'),
('theme_cursor', '1', 'theme'),
('theme_scrollbar', '1', 'theme'),
('theme_marquee', '1', 'theme'),
('anim_level', 'standard', 'theme'),
('loader_label', 'Loading the Softrings experience', 'theme'),
('hero_overlay', 'medium', 'theme'),
('back_to_top', '1', 'theme'),
('nav_sticky', '1', 'theme'),
('sticky_cta', '1', 'theme'),
('contact_email', 'international@softrings.lk', 'contact'),
('contact_phone', '+94 71 700 0090', 'contact'),
('hotline', '+94 71 700 0090', 'contact'),
('kandy_hotline', '+94 81 222 7417', 'contact'),
('address', 'No. 65/10, Piliyandala Road, Maharagama, Sri Lanka', 'contact'),
('whatsapp', '+94717000090', 'contact'),
('social_facebook', 'https://www.facebook.com/softrings', 'social'),
('social_instagram', 'https://www.instagram.com/softrings.lk', 'social'),
('social_linkedin', 'https://www.linkedin.com/company/softrings', 'social'),
('social_youtube', 'https://www.youtube.com/@softrings', 'social'),
('social_twitter', 'https://twitter.com/softrings', 'social'),
('softdealz_url', 'https://softdealz.lk', 'softdealz'),
('softdealz_enabled', '1', 'softdealz'),
('softdealz_title', 'Shop Online at softdealz.lk', 'softdealz'),
('softdealz_text', 'The Softrings Group online marketplace — electronics, home appliances, fashion, footwear and more, delivered island-wide.', 'softdealz'),
('meta_title', 'Softrings Group of Companies | Authorised SLT-Mobitel Dealer & Mobile Distribution Sri Lanka', 'seo'),
('meta_description', 'Softrings Group of Companies — authorised SLT-Mobitel dealer network, multi-brand smartphone distribution, Softrings mPOS merchant terminals and technical care across Sri Lanka since 2000.', 'seo'),
('og_image', 'assets/images/hero-corporate.jpg', 'seo'),
('google_analytics', '', 'seo'),
('stat_years', '26+', 'home'),
('stat_centers', '08', 'home'),
('stat_entities', '05', 'home'),
('stat_brands', '06+', 'home'),
('about_heading', 'Two Decades of Trusted Telecom & Distribution', 'home'),
('about_text', 'Founded in 2000, the Softrings Group of Companies has grown into one of Sri Lanka''s most trusted telecommunications and mobile technology distribution enterprises — connecting urban centres and regional communities with genuine devices, authorised SLT-Mobitel connectivity and seamless digital services.', 'home'),
('charter_quote', 'It is our ultimate target to maintain our good name in the market and to serve our clients with utmost integrity, preserving their trust. You can always keep your trust in us for superior quality and authentic warranty standards across every product and connection we deliver.', 'home'),
('vision', 'To be Sri Lanka''s most trusted and accessible telecommunications and mobile technology distribution enterprise, connecting urban centers and regional communities alike with genuine devices and seamless digital services.', 'home'),
('mission', 'To empower consumers, retail merchants, and enterprise clients across Western, Sabaragamuwa, and Central Sri Lanka through authorized SLT-Mobitel connectivity, multi-brand original mobile devices, smart mPOS payment solutions, and responsive technical care.', 'home')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group);

-- ---------------------------------------------------------------------------
-- Admin user (email: admin@softrings.lk  password: admin123 — change it!)
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO admins (name, email, password_hash, role) VALUES
('Administrator', 'admin@softrings.lk', '$2y$10$PPBkanUOQPBUN8jx2KbLiukfnMmwGd7Ic77aHh7eDhDjIjmHBEkHy', 'super-admin');

-- ---------------------------------------------------------------------------
-- Hero slides
-- ---------------------------------------------------------------------------
INSERT INTO hero_slides (eyebrow, title, subtitle, image, primary_label, primary_url, secondary_label, secondary_url, sort_order, is_active) VALUES
('Authorised SLT-Mobitel Dealer · Softrings Group Since 2000', 'Connecting Sri Lanka Through Trusted Telecom', 'Authorised SLT-Mobitel showrooms, island-wide multi-brand handset distribution and Softrings mPOS merchant terminals — delivered with two decades of group integrity.', 'assets/images/hero-corporate.jpg', 'Explore Corporate Profile', '/about', 'Locate Our 8 Centers', '/branches', 1, 1),
('Island-Wide Device Distribution', 'Genuine Handsets. Authorised Warranty.', 'Samsung, Nokia, Huawei, Xiaomi and Alcatel supply for retail and sub-dealer networks — backed by TRCSL compliance and our in-house technical service lab.', 'assets/images/distribution-network.jpg', 'Our Divisions', '/divisions', 'Visit softdealz.lk', 'https://softdealz.lk', 2, 1),
('Softrings mPOS & Digital Merchant Terminals', 'One Terminal. Every Payment.', 'Instant mobile reloads, postpaid and utility bill settlement, e-vouchers and daily commission tracking for retailers across Western and Central Provinces.', 'assets/images/mpos-terminal.jpg', 'Become a Merchant', '/contact?type=Softrings%20mPOS%20%26%20Digital%20Merchant%20Terminals', 'Estimate Earnings', '/divisions/mpos-solutions', 3, 1);

-- ---------------------------------------------------------------------------
-- Divisions
-- ---------------------------------------------------------------------------
INSERT INTO divisions (code, slug, title, subtitle, metrics, icon, image, sort_order, is_active) VALUES
('DIV-01', 'mobitel-dealer', 'Authorized SLT-Mobitel Dealer Network', 'Official subscriber onboarding, enterprise & state-sector packages, and regional reload distribution', '6 Core Authorized Territories', 'signal', 'assets/images/distribution-network.jpg', 1, 1),
('DIV-02', 'mobile-distribution', 'Multi-Brand Smartphones & Accessories Distribution', 'TRCSL-approved mobile handsets and genuine accessories with official company warranty', 'Island-Wide Retail & Wholesale', 'smartphone', 'assets/images/accessories-wall.jpg', 2, 1),
('DIV-03', 'mpos-solutions', 'Softrings mPOS & Digital Merchant Terminals', 'Smart one-terminal bill settlement, utility payments, and instant reload infrastructure for retailers', '24/7 Real-Time Settlement', 'credit-card', 'assets/images/mpos-terminal.jpg', 3, 1),
('DIV-04', 'technical-care', 'Technical Service Lab & Customer Care', 'In-house mobile diagnostics, warranty claim management, and fleet logistics', 'Colombo & Kandy Support Hubs', 'wrench', 'assets/images/logistics-dispatch.jpg', 4, 1);

INSERT INTO division_items (division_id, item_text, sort_order) VALUES
(1, 'Prepaid & Postpaid SIM registration, VoLTE/5G-ready SIM upgrades, and instant number replacements', 1),
(1, 'Wholesale distribution of SLT-Mobitel reloads, top-up vouchers, and scratch cards to thousands of retail outlets', 2),
(1, '4G/LTE & Fiber-companion Home Broadband routers, pocket Wi-Fi devices, and high-speed USB modems', 3),
(1, 'Dedicated facilitation of Upahara state-sector & pensioner voice and broadband concessionary packages', 4),
(1, 'Authorized SLT-Mobitel bill payment counters and mCash mobile wallet agent services', 5),
(2, 'Authorized retail and sub-dealer supply of global brands including Samsung, Nokia, Huawei, Alcatel, Xiaomi, and entry-level feature phones', 1),
(2, 'Proven national brand distribution heritage as Sri Lanka''s appointed island-wide Alcatel OneTouch distributor', 2),
(2, 'Original chargers, power banks, audio gear, protective accessories, and data cables backed by seller warranty', 3),
(2, 'Corporate bulk handset & tablet procurement with customized invoicing for Sri Lankan SMEs and enterprises', 4),
(2, 'Direct doorstep and retail-partner delivery coordinated by our in-house Colombo & Kandy logistics fleet', 5),
(3, 'Deployment of compact wireless Softrings mPOS machines to groceries, pharmacies, communication shops, and supermarkets', 1),
(3, 'Instant processing of mobile reloads, postpaid telephone bills, electricity/water utility bills, and e-vouchers', 2),
(3, 'Automated thermal receipt printing, daily merchant commission tracking, and instant float top-up support', 3),
(3, 'On-site merchant staff training and rapid terminal maintenance across Western and Central Provinces', 4),
(4, 'Qualified Mobile Phone Technicians stationed at Nugegoda, Maharagama, Homagama, and Kandy service points', 1),
(4, 'Component-level hardware diagnostics, firmware recovery, and manufacturer warranty coordination', 2),
(4, 'Dedicated customer care hotlines handling package activations, broadband troubleshooting, and home delivery orders', 3);

-- ---------------------------------------------------------------------------
-- Group entities
-- ---------------------------------------------------------------------------
INSERT INTO entities (name, commenced, role, hq, summary, is_highlight, sort_order) VALUES
('Softrings International (Pvt) Ltd', '11 September 2009', 'Flagship Multi-Brand Handset Retail, Corporate Distribution & Authorized Dealer Operations', 'No. 65/10, Piliyandala Road, Maharagama & No. 102, Nuwara Eliya Road, Gampola', 'Spearheads multi-brand smartphone and mobile device retail, original accessories, corporate procurement, and authorized SLT-Mobitel customer service centers across Western and Central Provinces.', 1, 1),
('Softrings (Pvt) Ltd', 'Founded 2000', 'Founding Group Parent & Pioneer SLT-Mobitel Authorized Dealership', 'No. 74, Stanley Thilakaratne Mawatha, Nugegoda / Kandy', 'Established the Softrings name in Sri Lanka''s telecommunications sector in 2000, building foundational dealer relationships, mCash retail points, and regional distribution trust.', 0, 2),
('Softrings Technologies (Pvt) Ltd', '02 July 2003', 'Authorized Regional SLT-Mobitel Distribution & Broadband Connectivity', 'No. 120, High Level Road, Maharagama & No. 50/1, High Level Road, Homagama', 'Dedicated regional telecom distributor authorized across Maharagama, Homagama, Avissawella, Moratuwa, Kandy, and Gampola for Prepaid/Postpaid SIMs, broadband routers, Upahara packages, reloads, and scratch cards.', 0, 3),
('Softrings Phone Company (Pvt) Ltd', '01 July 2010', 'National Brand Distribution Heritage (Alcatel OneTouch) & Technical Hub', 'No. 74, Stanley Thilakaratne Mawatha, Nugegoda', 'Appointed National Distributor for Alcatel OneTouch mobile phones and USB broadband modems in Sri Lanka, supporting island-wide sub-dealer wholesale and technical service.', 0, 4),
('Softrings Ecommerce (Pvt) Ltd', 'Launched 2024', 'Online Marketplace — softdealz.lk', 'No. 65/10, Piliyandala Road, Godigamuwa, Maharagama', 'Operates softdealz.lk, the group''s online marketplace for electronics, home appliances, fashion, footwear and more — connecting businesses, creating opportunities, and shaping the future of digital commerce.', 0, 5);

-- ---------------------------------------------------------------------------
-- Branches (8 corporate centres)
-- ---------------------------------------------------------------------------
INSERT INTO branches (slug, name, type, category, province, district, city, postal, address, phones, email, hours_mf_open, hours_mf_close, hours_sat_open, hours_sat_close, hours_sun_open, hours_sun_close, hours_label, lat, lng, services, sort_order, is_active) VALUES
('maharagama-hq', 'Colombo Corporate Office — Maharagama', 'Corporate Head Office', 'office', 'Western', 'Colombo', 'Maharagama', '10280', 'No. 65/10, Piliyandala Road, Maharagama, Sri Lanka', '["+94 71 700 0090","+94 71 872 8635"]', 'international@softrings.lk', '08:00', '18:00', '08:30', '14:00', NULL, NULL, 'Mon–Fri 8:00 AM – 6:00 PM · Sat 8:30 AM – 2:00 PM', 6.844800, 79.928500, '["Corporate Administration","Wholesale Inquiries","Device Retail","Fleet Dispatch"]', 1, 1),
('gampola-corp', 'Central Province Corporate Office — Gampola', 'Regional Corporate Office', 'office', 'Central', 'Kandy', 'Gampola', '20500', 'No. 102, Nuwara Eliya Road, Gampola 20500, Sri Lanka', '["+94 71 404 1369","+94 81 235 1212"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 7.164400, 80.576600, '["Central Region Ops","SLT-Mobitel Dealer Point","Handset Distribution","mPOS Support"]', 2, 1),
('homagama-flagship', 'Homagama Authorized SLT-Mobitel Flagship', 'Authorized Dealer & HR Hub', 'showroom', 'Western', 'Colombo', 'Homagama', '10200', 'No. 50 & 50/1, Avissawella / High Level Road, Homagama 10200', '["+94 11 289 5061","+94 70 873 8611","+94 71 534 3131","+94 71 404 1367"]', 'hr@softrings.lk', '08:30', '19:00', '08:30', '19:00', '08:30', '19:00', 'Daily 8:30 AM – 7:00 PM (Extended Customer Care)', 6.841000, 79.999900, '["SLT-Mobitel Bill Pay","SIM & Broadband","Original Phones & Warranty","HR & Admin"]', 3, 1),
('maharagama-mobitel', 'Maharagama High Level Rd Showroom', 'Authorized SLT-Mobitel Showroom', 'showroom', 'Western', 'Colombo', 'Maharagama', '10280', 'No. 120 (120A), High Level Road, Maharagama 10280', '["+94 11 285 0998","+94 71 404 1368"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.848000, 79.926700, '["Mobitel Authorized Point","mCash & Bill Pay","Smartphones & Modems","Accounts"]', 4, 1),
('kandy-regional', 'Kandy Regional Office & Dealer Center', 'Regional Hub & Showroom', 'showroom', 'Central', 'Kandy', 'Kandy', '20000', 'No. 130/A, D. S. Senanayake Veediya & No. 141, Kotugodella St, Kandy', '["+94 81 222 7417","+94 81 223 8222","+94 71 700 0099"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 7.295500, 80.637800, '["Hill Country Distribution","SLT-Mobitel Services","mCash Hub","Retail Showroom"]', 5, 1),
('avissawella-branch', 'Avissawella Authorized Dealer Center', 'Authorized SLT-Mobitel Branch', 'showroom', 'Western', 'Colombo', 'Avissawella', '10700', 'No. 45, Yatiyanthota Road & No. 17/A, Ratnapura Road, Avissawella', '["+94 36 223 2732","+94 71 457 2626"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.954300, 80.204600, '["Seethawaka Distribution","Mobitel Connections","Mobile Phones & Accessories"]', 6, 1),
('moratuwa-branch', 'Moratuwa Retail & Telecom Showroom', 'Retail & Dealer Branch', 'showroom', 'Western', 'Colombo', 'Moratuwa', '10400', 'No. 107, Old Galle Road, Moratuwa 10400, Sri Lanka', '["+94 11 264 3444","+94 71 533 5884"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.773000, 79.881600, '["Coastal Corridor Retail","SLT-Mobitel Bill Pay","Device Warranty Support"]', 7, 1),
('nugegoda-tech', 'Nugegoda Distribution & Technical Center', 'Distribution & Service Lab', 'showroom', 'Western', 'Colombo', 'Nugegoda', '10250', 'No. 74, Stanley Thilakaratne Mawatha, Nugegoda 10250', '["+94 11 282 9888","+94 11 280 9405","+94 71 533 5880"]', 'international@softrings.lk', '08:30', '17:30', '09:00', '13:30', NULL, NULL, 'Mon–Fri 8:30 AM – 5:30 PM · Sat 9:00 AM – 1:30 PM', 6.872900, 79.888600, '["National Handset Wholesale","Hardware Repair Lab","Group Operations"]', 8, 1);

-- Satellite group stores
INSERT INTO branches (slug, name, type, category, province, district, city, postal, address, phones, email, hours_mf_open, hours_mf_close, hours_sat_open, hours_sat_close, hours_sun_open, hours_sun_close, hours_label, lat, lng, services, sort_order, is_active) VALUES
('peradeniya-store', 'Peradeniya — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Central', 'Kandy', 'Peradeniya', NULL, 'No. 68, 2nd Floor, Gampola Road, Peradeniya', '["+94 71 457 2606"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 7.258300, 80.593300, '["Retail Showroom","SLT-Mobitel Services"]', 9, 1),
('pettah-store', 'Colombo 11 (Pettah) — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Western', 'Colombo', 'Pettah', NULL, 'No. 130/6, Main Street, Golden Plaza, Colombo 11', '["+94 11 244 1113"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.935500, 79.848700, '["Retail Showroom","Wholesale"]', 10, 1),
('kaduwela-store', 'Kaduwela — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Western', 'Colombo', 'Kaduwela', NULL, 'No. 452/2, New Kandy Road, Kaduwela', '["+94 11 253 8988"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.933300, 79.983300, '["Retail Showroom","SLT-Mobitel Services"]', 11, 1),
('athurugiriya-store', 'Athurugiriya — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Western', 'Colombo', 'Athurugiriya', NULL, 'No. 31, Godagama Road, Athurugiriya', '["+94 11 274 2771"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.875600, 80.096700, '["Retail Showroom","SLT-Mobitel Services"]', 12, 1),
('kadawatha-store', 'Kadawatha — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Western', 'Gampaha', 'Kadawatha', NULL, 'No. 06, Kandy Road, Kadawatha', '["+94 11 292 1712"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.992800, 79.949100, '["Retail Showroom","SLT-Mobitel Services"]', 13, 1),
('kegalle-store', 'Kegalle — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Sabaragamuwa', 'Kegalle', 'Kegalle', NULL, 'No. 99/1, Main Street, Kegalle', '["+94 35 222 2755"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 7.251300, 80.346400, '["Retail Showroom","SLT-Mobitel Services"]', 14, 1),
('nuwara-eliya-store', 'Nuwara Eliya — Group Store & Distribution Point', 'Group Store / Distribution Point', 'store', 'Central', 'Nuwara Eliya', 'Nuwara Eliya', NULL, 'No. 4/1, Kandy Road, Nuwara Eliya', '["+94 52 222 3110"]', 'international@softrings.lk', '08:30', '18:00', '09:00', '14:00', NULL, NULL, 'Mon–Fri 8:30 AM – 6:00 PM · Sat 9:00 AM – 2:00 PM', 6.970800, 80.782900, '["Retail Showroom","SLT-Mobitel Services"]', 15, 1);

-- ---------------------------------------------------------------------------
-- Leadership
-- ---------------------------------------------------------------------------
INSERT INTO team_members (name, role, department, email, photo, bio, grp, sort_order) VALUES
('Mr. P. Amal Nishantha Silva', 'Chairman', 'Board of Directors', 'amal@softrings.lk', 'assets/images/team/amal-nishantha-silva.jpg', 'Provides overarching strategic governance and commercial vision across Softrings International (Pvt) Ltd and the Softrings Group of Companies, guiding over two decades of SLT-Mobitel dealership growth and island-wide device distribution.', 'board', 1),
('Mrs. C. Anne Olivia Bernadeth Silva', 'Director', 'Board of Directors', 'oliviasilva@softrings.lk', 'assets/images/team/anne-olivia-bernadeth-silva.jpg', 'Serves on the Board of Directors overseeing corporate administration, financial stewardship, and multi-branch operational compliance across Western and Central Provinces.', 'board', 2),
('Mr. Kshemendra Karunaratne', 'General Manager', 'Executive Operations', 'kshemendra@softrings.lk', 'assets/images/team/kshemendra-karunaratne.jpg', NULL, 'management', 1),
('Mr. S. P. Somasiri Perera', 'Human Resources Manager', 'People & Administration', 'perera@softrings.lk', 'assets/images/team/somasiri-perera.jpg', NULL, 'management', 2),
('Mr. Wasana Rajapaksha', 'Sales Manager', 'Island-Wide Distribution', 'wasana@softrings.lk', 'assets/images/team/wasana-rajapaksha.jpg', NULL, 'management', 3),
('Mr. Upul Deshapriya', 'Chief Accountant', 'Finance & Audit', 'upul@softrings.lk', 'assets/images/team/upul-deshapriya.jpg', NULL, 'management', 4),
('Ms. Pradeepa Dilrukshi', 'Company Secretary', 'Corporate Governance', 'pradeepa@softrings.lk', 'assets/images/team/pradeepa-dilrukshi.jpg', NULL, 'management', 5),
('Mr. Neranjan Santha Kumara', 'Technical Manager', 'Hardware & Warranty Lab', 'kumara@softrings.lk', 'assets/images/team/neranjan-santha-kumara.jpg', NULL, 'management', 6),
('Mr. Sampath Withanage', 'Maintenance Manager', 'Facilities & Maintenance', 'sampath@softrings.lk', NULL, NULL, 'management', 7);

-- ---------------------------------------------------------------------------
-- Timeline
-- ---------------------------------------------------------------------------
INSERT INTO timeline_events (year, title, detail, sort_order) VALUES
('2000', 'Foundation of Softrings in Sri Lanka', 'Softrings commences operations as an Authorized Dealer for Sri Lanka Telecom Mobitel, establishing early retail and subscriber service points in Colombo and Kandy districts.', 1),
('2003', 'Incorporation of Softrings Technologies (Pvt) Ltd', 'Commenced on 02 July 2003 to scale dedicated territory-wide SLT-Mobitel wholesale distribution across Maharagama, Homagama, Avissawella, Moratuwa, Kandy, and Gampola.', 2),
('2009', 'Launch of Softrings International (Pvt) Ltd', 'Commenced on 11 September 2009 as the Group''s flagship multi-brand mobile handset, original accessories, and corporate retail enterprise linking Colombo and Central Province.', 3),
('2010', 'National Alcatel Distribution Mandate', 'Softrings Phone Company (Pvt) Ltd commences on 01 July 2010 at Stanley Thilakaratne Mawatha, Nugegoda, serving as Sri Lanka''s island-wide Alcatel OneTouch handset and HSDPA modem distributor.', 4),
('2017', 'Softrings mPOS Rollout & Mobitel Awards Recognition', 'Expansion of Softrings mPOS utility and reload terminals for Sri Lankan retail merchants, celebrated alongside annual Staff Conventions and SLT-Mobitel Dealer Awards.', 5),
('Present', 'Integrated Multi-Channel Telecom & Device Partner', 'Operating consolidated corporate offices in Maharagama and Gampola alongside flagship SLT-Mobitel showrooms in Homagama, Maharagama, Kandy, Avissawella, and Moratuwa — and now the softdealz.lk online marketplace.', 6);

-- ---------------------------------------------------------------------------
-- FAQs
-- ---------------------------------------------------------------------------
INSERT INTO faqs (question, answer, sort_order, is_active) VALUES
('How does a retail shop become an authorised Softrings sub-dealer?', 'Submit the sub-dealer / mPOS onboarding form with your shop address, contact details and current product mix. Our field executives assess territory coverage and credit terms, then schedule a visit from the nearest regional office — Maharagama, Homagama, Nugegoda, Kandy or Gampola.', 1, 1),
('Are the handsets you distribute covered by an official warranty?', 'Yes. Softrings International distributes TRCSL-approved, network-compatible handsets and genuine accessories backed by manufacturer warranty. Claims are coordinated through our in-house technical service lab and regional service points.', 2, 1),
('What can a Softrings mPOS terminal do for my shop?', 'One terminal handles mobile reloads, postpaid and utility bill settlement, e-vouchers and daily commission tracking with thermal receipt printing. Terminals are installed by our merchant team, who also train staff and manage float top-ups.', 3, 1),
('Can you supply handsets for corporate or institutional bulk orders?', 'Yes. Our corporate desk handles bulk handset and tablet procurement with customised invoicing for Sri Lankan SMEs, enterprises and state-sector buyers, delivered through our own Colombo and Kandy logistics fleet.', 4, 1),
('Where are your offices and when are they open?', 'Corporate offices operate in Maharagama (No. 65/10, Piliyandala Road) and Gampola (No. 102, Nuwara Eliya Road), with showrooms in Homagama, Maharagama, Moratuwa, Avissawella, Nugegoda and Kandy. Standard hours are Monday to Friday 8:30 AM – 6:00 PM and Saturday 9:00 AM – 2:00 PM, with extended daily hours at the Homagama flagship.', 5, 1);

-- ---------------------------------------------------------------------------
-- Careers
-- ---------------------------------------------------------------------------
INSERT INTO careers (code, title, locations, type, department, summary, is_active, sort_order) VALUES
('SFT-HR-01', 'Branch Sales & Territory Manager', 'Colombo & Kandy Districts', 'Full-Time · On-Site', 'Retail & SLT-Mobitel Distribution', 'Lead branch retail performance, supervise field distribution executives, and grow SLT-Mobitel and smartphone wholesale volume across assigned DS divisions.', 1, 1),
('SFT-HR-02', 'IT & Systems Executive', 'Maharagama / Colombo Corporate Office', 'Full-Time · On-Site', 'Information Technology', 'Manage multi-branch ERP/POS connectivity, Softrings mPOS merchant terminal provisioning, network security, and internal IT infrastructure.', 1, 2),
('SFT-HR-03', 'Customer Care & Telecom Service Executive', 'Homagama, Maharagama, Gampola & Kandy', 'Full-Time · On-Site', 'Customer Experience', 'Assist walk-in subscribers with SLT-Mobitel SIM registrations, broadband packages, bill settlements, and genuine smartphone selections in Sinhala, Tamil, or English.', 1, 3),
('SFT-HR-04', 'Accounts & Administration Executive', 'Maharagama Corporate Office', 'Full-Time · On-Site', 'Finance & Audit', 'Handle daily branch reconciliations, dealer credit control, inventory audit schedules, and statutory financial reporting.', 1, 4),
('SFT-HR-05', 'Mobile Phone Hardware & Software Technician', 'Nugegoda & Kandy Service Labs', 'Full-Time · On-Site', 'Technical Service Lab', 'Perform board-level smartphone diagnostics, firmware flashing, and authorized warranty repairs across multi-brand mobile devices.', 1, 5),
('SFT-HR-06', 'Field Marketing Executive & Fleet Driver', 'Western & Central Provinces', 'Full-Time · Field', 'Island-Wide Distribution', 'Support retail sub-dealer visits, reload/mPOS merchant onboarding, and safe commercial fleet dispatch between Colombo and Hill Country hubs.', 1, 6);

-- ---------------------------------------------------------------------------
-- Gallery
-- ---------------------------------------------------------------------------
INSERT INTO gallery_items (image, caption, category, sort_order) VALUES
('assets/images/hero-corporate.jpg', 'Flagship SLT-Mobitel showroom & customer service centre', 'Showrooms', 1),
('assets/images/mpos-terminal.jpg', 'Softrings mPOS merchant terminal in a retail partner shop', 'mPOS', 2),
('assets/images/accessories-wall.jpg', 'Original accessories wall — chargers, audio and protection', 'Devices', 3),
('assets/images/distribution-network.jpg', 'Multi-brand devices prepared for island-wide distribution', 'Devices', 4),
('assets/images/central-hill-country-hub.jpg', 'Central Hill Country distribution hub', 'Network', 5),
('assets/images/logistics-dispatch.jpg', 'In-house fleet dispatch between Colombo and Hill Country hubs', 'Logistics', 6);

-- ---------------------------------------------------------------------------
-- Partners / brands
-- ---------------------------------------------------------------------------
INSERT INTO partners (name, note, icon, sort_order) VALUES
('SLT-Mobitel', 'Authorised Dealer Network', 'signal', 1),
('Samsung', 'Multi-Brand Distribution', 'smartphone', 2),
('Nokia', 'Multi-Brand Distribution', 'smartphone', 3),
('Huawei', 'Multi-Brand Distribution', 'smartphone', 4),
('Alcatel', 'National Distribution Heritage', 'smartphone', 5),
('Xiaomi', 'Multi-Brand Distribution', 'smartphone', 6),
('Sony', 'Accessories & Devices', 'smartphone', 7),
('TRCSL', 'Approved & Compliant', 'badge-check', 8);

-- ---------------------------------------------------------------------------
-- Testimonials
-- ---------------------------------------------------------------------------
INSERT INTO testimonials (name, role, quote, rating, sort_order, is_active) VALUES
('Retail Partner, Maharagama', 'Sub-Dealer & mPOS Merchant', 'The Softrings mPOS terminal transformed our shop. Reloads, bills and e-vouchers on one device — and the merchant team trained our staff and keeps our float topped up. Settlement is instant.', 5, 1, 1),
('Corporate Procurement Manager', 'Enterprise Client, Colombo', 'Softrings supplied 200 handsets for our field teams with customised invoicing and doorstep delivery. Genuine devices, official warranty, zero hassle.', 5, 2, 1),
('Long-time Subscriber', 'Homagama Flagship Customer', 'I have bought every phone from the Homagama flagship for ten years. Transparent pricing, genuine warranty and staff who actually explain the packages. That is why I keep coming back.', 5, 3, 1);

-- ---------------------------------------------------------------------------
-- News posts
-- ---------------------------------------------------------------------------
INSERT INTO posts (title, slug, excerpt, body, image, category, status, is_featured, published_at) VALUES
('Softrings Group Launches softdealz.lk — Our New Online Marketplace', 'softrings-group-launches-softdealz-lk', 'The Softrings Group of Companies is proud to introduce softdealz.lk, our new online marketplace for electronics, home appliances, fashion and more.', '<p>We are delighted to announce the launch of <strong>softdealz.lk</strong> — the Softrings Group online marketplace, operated by Softrings Ecommerce (Pvt) Ltd.</p><p>From the latest smartphones and home appliances to fashion, footwear and travel essentials, softdealz.lk brings the same Softrings promise of genuine products and trusted service to online shopping, with delivery across Sri Lanka.</p><p>Visit <a href="https://softdealz.lk" target="_blank" rel="noopener">softdealz.lk</a> today and experience the future of digital commerce with the Softrings Group.</p>', 'assets/images/hero-corporate.jpg', 'Group News', 'published', 1, NOW()),
('Softrings mPOS Merchant Network Expands Across Western & Central Provinces', 'softrings-mpos-merchant-network-expands', 'More retail partners across Maharagama, Homagama, Kandy and Gampola are now powered by Softrings mPOS terminals.', '<p>Our merchant team has continued the rollout of <strong>Softrings mPOS terminals</strong> to groceries, pharmacies, communication shops and supermarkets across Western and Central Provinces.</p><p>Each terminal handles mobile reloads, postpaid and utility bill settlement, e-vouchers and daily commission tracking with thermal receipt printing — backed by on-site staff training and rapid maintenance.</p><p>Retailers interested in onboarding can submit a <a href="/contact?type=Sub-Dealer%20%2F%20mPOS%20Onboarding">sub-dealer / mPOS onboarding inquiry</a>.</p>', 'assets/images/mpos-terminal.jpg', 'mPOS', 'published', 0, NOW()),
('Softrings International Recognised at SLT-Mobitel Dealer Awards', 'softrings-slt-mobitel-dealer-awards', 'The group''s long-standing authorised dealer partnership with Sri Lanka Telecom Mobitel was recognised at the annual dealer awards night.', '<p>The Softrings Group was recognised at the annual <strong>SLT-Mobitel Dealer Awards</strong>, celebrating our long-standing authorised dealer partnership and territory performance across Colombo and Kandy districts.</p><p>The recognition reflects two decades of market integrity, regional territory depth and authorised telecom excellence — the values that have defined the group since 2000.</p>', 'assets/images/distribution-network.jpg', 'Awards', 'published', 0, NOW()),
('Homagama Flagship Extends Daily Customer Care Hours', 'homagama-flagship-extended-hours', 'Our Homagama Authorized SLT-Mobitel Flagship now serves customers daily from 8:30 AM to 7:00 PM.', '<p>To better serve our customers, the <strong>Homagama Authorized SLT-Mobitel Flagship</strong> (No. 50 & 50/1, Avissawella / High Level Road) now operates daily from 8:30 AM to 7:00 PM, including Sundays.</p><p>The flagship offers SLT-Mobitel bill pay, SIM and broadband services, original phones with warranty, and HR & administration support.</p>', 'assets/images/central-hill-country-hub.jpg', 'Branches', 'published', 0, NOW());
