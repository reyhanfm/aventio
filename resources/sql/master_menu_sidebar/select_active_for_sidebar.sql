-- dipakai untuk render sidebar (hanya menu aktif)
SELECT id, parent_id, name, route, icon, permission_name, sort_order
FROM "TB_M_MENU_SIDEBAR"
WHERE deleted_at IS NULL AND is_active = true
ORDER BY parent_id ASC NULLS FIRST, sort_order ASC
