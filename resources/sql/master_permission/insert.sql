INSERT INTO "TB_M_PERMISSION" (name, guard_name, created_at, updated_at)
VALUES (:name, 'web', NOW(), NOW())
RETURNING id
