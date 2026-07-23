INSERT INTO "TB_M_MENU_SIDEBAR"
    (parent_id, name, route, icon, permission_name, sort_order, is_active, created_at, updated_at)
VALUES
    (:parent_id, :name, :route, :icon, :permission_name, :sort_order, :is_active, NOW(), NOW())
RETURNING id
