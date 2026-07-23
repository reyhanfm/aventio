-- resources/sql/master_user/update.sql
UPDATE "TB_M_USER"
SET name = :name,
    username = :username,
    is_active = :is_active,
    updated_at = NOW()
WHERE id = :id
