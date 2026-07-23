UPDATE "TB_M_MENU_SIDEBAR"
SET parent_id = :parent_id,
    name = :name,
    route = :route,
    icon = :icon,
    permission_name = :permission_name,
    sort_order = :sort_order,
    is_active = :is_active,
    updated_at = NOW()
WHERE id = :id
