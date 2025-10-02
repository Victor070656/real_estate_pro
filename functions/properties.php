<?php
// Property Functions

// Get all properties with filters
function getAllProperties($filters = [], $limit = null, $offset = 0) {
    global $conn;

    $query = "SELECT p.*, c.name as category_name, u.name as agent_name, u.phone as agent_phone,
              (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
              FROM properties p
              LEFT JOIN categories c ON p.category_id = c.id
              LEFT JOIN users u ON p.agent_id = u.id
              WHERE 1=1";

    $params = [];
    $types = "";

    // Apply filters
    if (isset($filters['category_id']) && $filters['category_id']) {
        $query .= " AND p.category_id = ?";
        $params[] = $filters['category_id'];
        $types .= "i";
    }

    if (isset($filters['property_type']) && $filters['property_type']) {
        $query .= " AND p.property_type = ?";
        $params[] = $filters['property_type'];
        $types .= "s";
    }

    if (isset($filters['min_price']) && $filters['min_price']) {
        $query .= " AND p.price >= ?";
        $params[] = $filters['min_price'];
        $types .= "d";
    }

    if (isset($filters['max_price']) && $filters['max_price']) {
        $query .= " AND p.price <= ?";
        $params[] = $filters['max_price'];
        $types .= "d";
    }

    if (isset($filters['bedrooms']) && $filters['bedrooms']) {
        $query .= " AND p.bedrooms >= ?";
        $params[] = $filters['bedrooms'];
        $types .= "i";
    }

    if (isset($filters['bathrooms']) && $filters['bathrooms']) {
        $query .= " AND p.bathrooms >= ?";
        $params[] = $filters['bathrooms'];
        $types .= "i";
    }

    if (isset($filters['city']) && $filters['city']) {
        $query .= " AND p.city LIKE ?";
        $params[] = "%" . $filters['city'] . "%";
        $types .= "s";
    }

    if (isset($filters['status']) && $filters['status']) {
        $query .= " AND p.status = ?";
        $params[] = $filters['status'];
        $types .= "s";
    } else {
        $query .= " AND p.status = 'available'";
    }

    if (isset($filters['featured']) && $filters['featured']) {
        $query .= " AND p.featured = 1";
    }

    if (isset($filters['agent_id']) && $filters['agent_id']) {
        $query .= " AND p.agent_id = ?";
        $params[] = $filters['agent_id'];
        $types .= "i";
    }

    if (isset($filters['search']) && $filters['search']) {
        $query .= " AND (p.title LIKE ? OR p.description LIKE ? OR p.location LIKE ? OR p.city LIKE ?)";
        $search_term = "%" . $filters['search'] . "%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= "ssss";
    }

    // Sorting
    $sort = isset($filters['sort']) ? $filters['sort'] : 'newest';
    switch ($sort) {
        case 'price_low':
            $query .= " ORDER BY p.price ASC";
            break;
        case 'price_high':
            $query .= " ORDER BY p.price DESC";
            break;
        case 'oldest':
            $query .= " ORDER BY p.created_at ASC";
            break;
        default:
            $query .= " ORDER BY p.created_at DESC";
    }

    // Limit and offset
    if ($limit) {
        $query .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= "ii";
    }

    $stmt = mysqli_prepare($conn, $query);

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Count properties with filters
function countProperties($filters = []) {
    global $conn;

    $query = "SELECT COUNT(*) as total FROM properties p WHERE 1=1";

    $params = [];
    $types = "";

    // Apply same filters as getAllProperties
    if (isset($filters['category_id']) && $filters['category_id']) {
        $query .= " AND p.category_id = ?";
        $params[] = $filters['category_id'];
        $types .= "i";
    }

    if (isset($filters['property_type']) && $filters['property_type']) {
        $query .= " AND p.property_type = ?";
        $params[] = $filters['property_type'];
        $types .= "s";
    }

    if (isset($filters['min_price']) && $filters['min_price']) {
        $query .= " AND p.price >= ?";
        $params[] = $filters['min_price'];
        $types .= "d";
    }

    if (isset($filters['max_price']) && $filters['max_price']) {
        $query .= " AND p.price <= ?";
        $params[] = $filters['max_price'];
        $types .= "d";
    }

    if (isset($filters['bedrooms']) && $filters['bedrooms']) {
        $query .= " AND p.bedrooms >= ?";
        $params[] = $filters['bedrooms'];
        $types .= "i";
    }

    if (isset($filters['bathrooms']) && $filters['bathrooms']) {
        $query .= " AND p.bathrooms >= ?";
        $params[] = $filters['bathrooms'];
        $types .= "i";
    }

    if (isset($filters['city']) && $filters['city']) {
        $query .= " AND p.city LIKE ?";
        $params[] = "%" . $filters['city'] . "%";
        $types .= "s";
    }

    if (isset($filters['status']) && $filters['status']) {
        $query .= " AND p.status = ?";
        $params[] = $filters['status'];
        $types .= "s";
    } else {
        $query .= " AND p.status = 'available'";
    }

    if (isset($filters['featured']) && $filters['featured']) {
        $query .= " AND p.featured = 1";
    }

    if (isset($filters['agent_id']) && $filters['agent_id']) {
        $query .= " AND p.agent_id = ?";
        $params[] = $filters['agent_id'];
        $types .= "i";
    }

    if (isset($filters['search']) && $filters['search']) {
        $query .= " AND (p.title LIKE ? OR p.description LIKE ? OR p.location LIKE ? OR p.city LIKE ?)";
        $search_term = "%" . $filters['search'] . "%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= "ssss";
    }

    $stmt = mysqli_prepare($conn, $query);

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    return $row['total'];
}

// Get property by ID
function getPropertyById($id) {
    global $conn;

    $query = "SELECT p.*, c.name as category_name, u.name as agent_name, u.email as agent_email, u.phone as agent_phone
              FROM properties p
              LEFT JOIN categories c ON p.category_id = c.id
              LEFT JOIN users u ON p.agent_id = u.id
              WHERE p.id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $property = mysqli_fetch_assoc($result);

    // Increment views
    if ($property) {
        $update_stmt = mysqli_prepare($conn, "UPDATE properties SET views = views + 1 WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "i", $id);
        mysqli_stmt_execute($update_stmt);
    }

    return $property;
}

// Get property images
function getPropertyImages($property_id) {
    global $conn;

    $stmt = mysqli_prepare($conn, "SELECT * FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, display_order ASC");
    mysqli_stmt_bind_param($stmt, "i", $property_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Create property
function createProperty($data) {
    global $conn;

    $query = "INSERT INTO properties (agent_id, category_id, title, description, property_type, price, bedrooms, bathrooms, sqft, location, address, city, state, zip, year_built, parking_spaces, amenities, featured, status)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iisssdiiiissssiiisi",
        $data['agent_id'],
        $data['category_id'],
        $data['title'],
        $data['description'],
        $data['property_type'],
        $data['price'],
        $data['bedrooms'],
        $data['bathrooms'],
        $data['sqft'],
        $data['location'],
        $data['address'],
        $data['city'],
        $data['state'],
        $data['zip'],
        $data['year_built'],
        $data['parking_spaces'],
        $data['amenities'],
        $data['featured'],
        $data['status']
    );

    if (mysqli_stmt_execute($stmt)) {
        return mysqli_insert_id($conn);
    }

    return false;
}

// Update property
function updateProperty($id, $data) {
    global $conn;

    $query = "UPDATE properties SET category_id = ?, title = ?, description = ?, property_type = ?, price = ?, bedrooms = ?, bathrooms = ?, sqft = ?, location = ?, address = ?, city = ?, state = ?, zip = ?, year_built = ?, parking_spaces = ?, amenities = ?, featured = ?, status = ?
              WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "isssdiiisssssiiisii",
        $data['category_id'],
        $data['title'],
        $data['description'],
        $data['property_type'],
        $data['price'],
        $data['bedrooms'],
        $data['bathrooms'],
        $data['sqft'],
        $data['location'],
        $data['address'],
        $data['city'],
        $data['state'],
        $data['zip'],
        $data['year_built'],
        $data['parking_spaces'],
        $data['amenities'],
        $data['featured'],
        $data['status'],
        $id
    );

    return mysqli_stmt_execute($stmt);
}

// Delete property
function deleteProperty($id) {
    global $conn;

    // Delete property images from filesystem
    $images = getPropertyImages($id);
    foreach ($images as $image) {
        deleteFile(BASE_PATH . '/' . $image['image_path']);
    }

    // Delete property (cascade will delete images from DB)
    $stmt = mysqli_prepare($conn, "DELETE FROM properties WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    return mysqli_stmt_execute($stmt);
}

// Add property image
function addPropertyImage($property_id, $image_path, $is_primary = false, $display_order = 0) {
    global $conn;

    // If setting as primary, unset other primary images
    if ($is_primary) {
        $stmt = mysqli_prepare($conn, "UPDATE property_images SET is_primary = 0 WHERE property_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $property_id);
        mysqli_stmt_execute($stmt);
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO property_images (property_id, image_path, is_primary, display_order) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isii", $property_id, $image_path, $is_primary, $display_order);

    return mysqli_stmt_execute($stmt);
}

// Get all categories
function getAllCategories() {
    global $conn;

    $result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Get statistics
function getPropertyStats() {
    global $conn;

    $stats = [];

    // Total properties
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties");
    $stats['total_properties'] = mysqli_fetch_assoc($result)['total'];

    // Properties for sale
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties WHERE property_type = 'sale' AND status = 'available'");
    $stats['for_sale'] = mysqli_fetch_assoc($result)['total'];

    // Properties for rent
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM properties WHERE property_type = 'rent' AND status = 'available'");
    $stats['for_rent'] = mysqli_fetch_assoc($result)['total'];

    // Total agents
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'agent'");
    $stats['total_agents'] = mysqli_fetch_assoc($result)['total'];

    return $stats;
}
?>
