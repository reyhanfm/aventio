-- resources/sql/master_user/select_all.sql
-- :search dipakai untuk filter LIKE pada name/username (opsional)
SELECT id, name, username, is_active, created_at, updated_at
FROM "TB_M_USER"
WHERE deleted_at IS NULL
  AND (:search::text IS NULL OR name ILIKE :search::text OR username ILIKE :search::text)
ORDER BY id DESC
