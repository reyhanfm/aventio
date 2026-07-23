UPDATE "TB_M_PERMISSION"
SET name = :name, updated_at = NOW()
WHERE id = :id
