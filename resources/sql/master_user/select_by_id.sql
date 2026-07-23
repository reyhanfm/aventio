-- resources/sql/master_user/select_by_id.sql
SELECT id, name, username, is_active, created_at, updated_at
FROM "TB_M_USER"
WHERE id = :id
  AND deleted_at IS NULL
LIMIT 1
