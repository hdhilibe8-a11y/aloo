-- Matériel d’Emballage - PostgreSQL schema + sample data

BEGIN;

-- Needed to generate a bcrypt hash in SQL for the demo admin.
CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TABLE IF NOT EXISTS users (
  id            BIGSERIAL PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(255) NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  role          VARCHAR(20) NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  CONSTRAINT users_role_check CHECK (role IN ('admin', 'customer'))
);

CREATE TABLE IF NOT EXISTS products (
  id          BIGSERIAL PRIMARY KEY,
  name        VARCHAR(160) NOT NULL,
  description TEXT NOT NULL DEFAULT '',
  price       NUMERIC(12,2) NOT NULL,
  stock       INTEGER NOT NULL DEFAULT 0,
  image_url   TEXT NOT NULL DEFAULT '',
  created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  CONSTRAINT products_price_check CHECK (price >= 0),
  CONSTRAINT products_stock_check CHECK (stock >= 0)
);

CREATE TABLE IF NOT EXISTS orders (
  id          BIGSERIAL PRIMARY KEY,
  user_id     BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
  total_price NUMERIC(12,2) NOT NULL,
  created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
  CONSTRAINT orders_total_check CHECK (total_price >= 0)
);

CREATE TABLE IF NOT EXISTS order_items (
  id         BIGSERIAL PRIMARY KEY,
  order_id   BIGINT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  product_id BIGINT NOT NULL REFERENCES products(id) ON DELETE RESTRICT,
  quantity   INTEGER NOT NULL,
  unit_price NUMERIC(12,2) NOT NULL,
  CONSTRAINT order_items_qty_check CHECK (quantity > 0),
  CONSTRAINT order_items_unit_check CHECK (unit_price >= 0)
);

CREATE INDEX IF NOT EXISTS idx_orders_user_id ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_order_items_order_id ON order_items(order_id);
CREATE INDEX IF NOT EXISTS idx_products_name ON products(name);

-- Sample products
INSERT INTO products (name, description, price, stock, image_url)
VALUES
  ('Boîte carton S', 'Boîte en carton simple cannelure, petite taille.', 2.90, 200, ''),
  ('Boîte carton M', 'Boîte en carton double cannelure, taille moyenne.', 4.50, 150, ''),
  ('Ruban adhésif 48mm', 'Ruban d’emballage transparent, 48mm x 66m.', 1.60, 500, ''),
  ('Film étirable', 'Film plastique étirable pour palettes.', 9.90, 80, ''),
  ('Carton renforcé', 'Carton renforcé pour charges lourdes.', 6.75, 120, '')
ON CONFLICT DO NOTHING;

-- Admin user (password: Admin@12345)
INSERT INTO users (name, email, password_hash, role)
VALUES (
  'Admin',
  'admin@demo.local',
  crypt('Admin@12345', gen_salt('bf', 10)),
  'admin'
)
ON CONFLICT (email) DO NOTHING;

COMMIT;

