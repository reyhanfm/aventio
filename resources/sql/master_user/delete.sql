-- resources/sql/master_user/delete.sql (soft delete)
UPDATE "TB_M_USER"
SET deleted_at = NOW()
WHERE id = :id
