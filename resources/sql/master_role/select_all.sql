SELECT r.id, r.name, r.created_at, r.updated_at,
       (SELECT COUNT(*) FROM "TB_T_MODEL_HAS_ROLE" mhr WHERE mhr.role_id = r.id) AS total_user
FROM "TB_M_ROLE" r
WHERE (:search::text IS NULL OR r.name ILIKE :search::text)
ORDER BY r.id DESC
