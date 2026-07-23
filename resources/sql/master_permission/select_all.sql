SELECT id, name, created_at, updated_at
FROM "TB_M_PERMISSION"
WHERE (:search::text IS NULL OR name ILIKE :search::text)
ORDER BY id DESC
