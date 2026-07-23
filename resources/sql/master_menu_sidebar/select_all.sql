SELECT id, parent_id, name, route, icon, permission_name, sort_order, is_active
FROM "TB_M_MENU_SIDEBAR"
WHERE deleted_at IS NULL
  AND (:search::text IS NULL OR name ILIKE :search::text)
ORDER BY parent_id ASC NULLS FIRST, sort_order ASC
