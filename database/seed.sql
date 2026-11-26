-- Datos iniciales de prueba para Tienda Virtual
USE `tienda_virtual`;

-- Usuarios de prueba (Contraseña para ambos: password)
-- Hash generado con password_hash(..., PASSWORD_BCRYPT)
INSERT INTO `users` (`name`, `email`, `password_hash`, `role`, `phone`, `address`) VALUES
('Administrador Principal', 'admin@novastore.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '999000111', 'Av. Principal 100, Lima'),
('Cliente Demo', 'cliente@novastore.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '988777666', 'Jr. Los Pinos 245, Lima')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Categorías
INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Tecnología', 'tecnologia', 'Laptops, monitores, periféricos y accesorios'),
('Audio', 'audio', 'Audífonos, parlantes y micrófonos profesionales'),
('Hogar Inteligente', 'hogar-inteligente', 'Iluminación, sensores y automatización'),
('Accesorios', 'accesorios', 'Mochilas, cables, soportes y cargadores')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Productos
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `price`, `stock`, `image_url`, `is_active`) VALUES
(1, 'Laptop ProBook 14" Ryzen 7', 'laptop-probook-14-ryzen-7', 'Portátil ultradelgada con procesador Ryzen 7, 16GB RAM DDR5, SSD NVMe 512GB y pantalla IPS Full HD.', 3299.00, 12, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80', 1),
(1, 'Monitor Curvo 27" QHD 165Hz', 'monitor-curvo-27-qhd-165hz', 'Monitor IPS de alta tasa de refresco ideal para productividad, diseño y gaming competitivo.', 1149.00, 18, 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80', 1),
(1, 'Teclado Mecánico Inalámbrico 75%', 'teclado-mecanico-inalambrico-75', 'Switches táctiles silenciosos, retroiluminación RGB personalizable y conectividad Bluetooth/USB-C.', 349.00, 30, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80', 1),
(2, 'Audífonos Studio ANC Pro', 'audifonos-studio-anc-pro', 'Cancelación activa de ruido híbrida, 40 horas de batería y sonido de alta fidelidad.', 589.00, 22, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80', 1),
(2, 'Micrófono USB Condensador Podcast', 'microfono-usb-condensador-podcast', 'Captación cardioide profesional con filtro antipop integrado y control de ganancia directo.', 279.00, 15, 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=800&q=80', 1),
(3, 'Lámpara LED Inteligente RGBW', 'lampara-led-inteligente-rgbw', 'Controlable por Wi-Fi y asistentes de voz, 16 millones de colores y modos de lectura.', 129.00, 40, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80', 1),
(4, 'Mochila Antirrobo Tech 15.6"', 'mochila-antirrobo-tech-15-6', 'Material impermeable, puerto de carga USB externo y compartimento acolchado para laptop.', 189.00, 25, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80', 1),
(4, 'Hub USB-C 8 en 1 HDMI 4K', 'hub-usb-c-8-en-1-hdmi-4k', 'Expande tu laptop con HDMI 4K, Ethernet Gigabit, 3 puertos USB 3.0, lector SD y Power Delivery 100W.', 159.00, 35, 'https://images.unsplash.com/photo-1625723044792-44de16ccb4e9?auto=format&fit=crop&w=800&q=80', 1)
ON DUPLICATE KEY UPDATE `price` = VALUES(`price`), `stock` = VALUES(`stock`);
