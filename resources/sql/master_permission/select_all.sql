SELECT id, name, created_at, updated_at
FROM "TB_M_PERMISSION"
WHERE (:search IS NULL OR name ILIKE :search)
ORDER BY id DESC
