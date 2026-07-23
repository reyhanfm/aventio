SELECT id, name, created_at, updated_at
FROM "TB_M_PERMISSION"
WHERE id = :id
LIMIT 1
