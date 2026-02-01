<?php
// Database configuration (InfinityFree)
define('DB_HOST', 'sql100.infinityfree.com'); // ✅ correct host
define('DB_USER', 'if0_40960040');            // ✅ your InfinityFree DB user
define('DB_PASS', 'sAjh8QpoxKFlTcl');        // ⚠️ set this
define('DB_NAME', 'if0_40960040_gpg_it_dept'); // ⚠️ exact DB name

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}

// Function to get active notices
function getActiveNotices($limit = null, $priority_filter = null) {
    $conn = getDBConnection();

    $sql = "SELECT * FROM notices WHERE is_active = 1";

    if ($priority_filter) {
        $sql .= " AND priority = '" . $conn->real_escape_string($priority_filter) . "'";
    }

    $sql .= " ORDER BY 
        CASE priority 
            WHEN 'urgent' THEN 1 
            WHEN 'high' THEN 2 
            WHEN 'medium' THEN 3 
            WHEN 'low' THEN 4 
        END,
        notice_date DESC";

    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }

    $result = $conn->query($sql);
    $notices = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $notices[] = $row;
        }
    }

    $conn->close();
    return $notices;
}

// Function to get single notice by ID
function getNoticeById($id) {
    $conn = getDBConnection();
    $id = intval($id);

    $sql = "SELECT * FROM notices WHERE id = $id AND is_active = 1";
    $result = $conn->query($sql);

    $notice = null;
    if ($result && $result->num_rows > 0) {
        $notice = $result->fetch_assoc();
    }

    $conn->close();
    return $notice;
}

// Function to format date
function formatNoticeDate($date) {
    return date('d M Y', strtotime($date));
}

// Function to get priority badge
function getPriorityBadge($priority) {
    $badges = [
        'urgent' => '<span style="background:#dc3545;color:#fff;padding:4px 10px;border-radius:12px;font-size:0.85rem;">Urgent</span>',
        'high'   => '<span style="background:#ff6b35;color:#fff;padding:4px 10px;border-radius:12px;font-size:0.85rem;">High</span>',
        'medium' => '<span style="background:#ffc107;color:#000;padding:4px 10px;border-radius:12px;font-size:0.85rem;">Medium</span>',
        'low'    => '<span style="background:#6c757d;color:#fff;padding:4px 10px;border-radius:12px;font-size:0.85rem;">Low</span>'
    ];

    return $badges[$priority] ?? '';
}
?>
