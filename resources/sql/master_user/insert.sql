-- resources/sql/master_user/insert.sql
INSERT INTO "TB_M_USER" (name, username, password, is_active, created_at, updated_at)
VALUES (:name, :username, :password, :is_active, NOW(), NOW())
RETURNING id
