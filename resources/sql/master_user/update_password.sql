-- resources/sql/master_user/update_password.sql
UPDATE "TB_M_USER"
SET password = :password,
    updated_at = NOW()
WHERE id = :id
