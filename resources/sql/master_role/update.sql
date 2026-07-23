UPDATE "TB_M_ROLE"
SET name = :name, updated_at = NOW()
WHERE id = :id
