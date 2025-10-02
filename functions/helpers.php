<?php
// Helper Functions

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Format price
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Format date
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Time ago function
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';

    return date('M d, Y', $timestamp);
}

// Generate slug
function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Validate phone
function isValidPhone($phone) {
    return preg_match('/^[0-9+\-\(\)\s]{10,20}$/', $phone);
}

// Upload image
function uploadImage($file, $directory, $prefix = '') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error.'];
    }

    // Validate file type
    if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG and GIF allowed.'];
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit.'];
    }

    // Create directory if doesn't exist
    if (!file_exists($directory)) {
        mkdir($directory, 0777, true);
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $prefix . uniqid() . '_' . time() . '.' . $extension;
    $filepath = $directory . '/' . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'filepath' => $filepath];
    }

    return ['success' => false, 'message' => 'Failed to move uploaded file.'];
}

// Delete file
function deleteFile($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

// Pagination function
function paginate($total_records, $current_page, $items_per_page = ITEMS_PER_PAGE) {
    $total_pages = ceil($total_records / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages));
    $offset = ($current_page - 1) * $items_per_page;

    return [
        'total_records' => $total_records,
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'items_per_page' => $items_per_page,
        'offset' => $offset
    ];
}

// Generate pagination HTML
function generatePaginationHTML($total_pages, $current_page, $url) {
    if ($total_pages <= 1) return '';

    $html = '<div class="flex justify-center items-center space-x-2 mt-8">';

    // Previous button
    if ($current_page > 1) {
        $prev_url = $url . ($current_page - 1);
        $html .= '<a href="' . $prev_url . '" class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Previous</a>';
    }

    // Page numbers
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);

    if ($start > 1) {
        $html .= '<a href="' . $url . '1" class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">1</a>';
        if ($start > 2) {
            $html .= '<span class="px-2">...</span>';
        }
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = $i == $current_page ? 'bg-blue-600 text-white' : 'bg-white hover:bg-gray-50';
        $html .= '<a href="' . $url . $i . '" class="px-4 py-2 border border-gray-300 rounded-lg ' . $active . '">' . $i . '</a>';
    }

    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            $html .= '<span class="px-2">...</span>';
        }
        $html .= '<a href="' . $url . $total_pages . '" class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">' . $total_pages . '</a>';
    }

    // Next button
    if ($current_page < $total_pages) {
        $next_url = $url . ($current_page + 1);
        $html .= '<a href="' . $next_url . '" class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Next</a>';
    }

    $html .= '</div>';
    return $html;
}

// Get user role badge color
function getRoleBadgeColor($role) {
    switch ($role) {
        case 'admin':
            return 'bg-red-100 text-red-800';
        case 'agent':
            return 'bg-blue-100 text-blue-800';
        case 'buyer':
            return 'bg-green-100 text-green-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}

// Get status badge color
function getStatusBadgeColor($status) {
    switch ($status) {
        case 'available':
        case 'active':
        case 'approved':
            return 'bg-green-100 text-green-800';
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'sold':
        case 'rented':
        case 'inactive':
            return 'bg-gray-100 text-gray-800';
        case 'rejected':
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-blue-100 text-blue-800';
    }
}

// Truncate text
function truncateText($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

// Redirect helper
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

// Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
