<?

// Function to generate auto-incrementing ID (A-0001, A-0002, ...)
function generateAutoID($table, $column, $prefix, $connection) {
    // Get last inserted ID
    $query = "SELECT $column FROM $table ORDER BY $column DESC LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($result)) {   
        $lastID = $row[$column]; // Get last ID
        $num = intval(substr($lastID, 2)) + 1; // Extract number part and increment
    } else {
        $num = 1; // Start from 1 if no records exist
    }

    return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT); // Format to A-0001
}

?>