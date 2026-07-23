SELECT id, parent_id, name, route, icon, permission_name, sort_order, is_active
FROM "TB_M_MENU_SIDEBAR"
WHERE id = :id AND deleted_at IS NULL
LIMIT 1
