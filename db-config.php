<?php
/**
 * Database Configuration
 * 
 * This file contains the database configuration for the AB Studio website.
 * It uses PDO for secure database connections with prepared statements.
 * 
 * For production, use environment variables instead of hardcoded values.
 * Example: $_ENV['DB_HOST'], $_ENV['DB_NAME'], etc.
 */

// Prevent direct access to this file
if (!defined('AB_STUDIO')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

// Database Configuration
// Replace these values with your actual database credentials
define('DB_HOST', 'sql308.infinityfree.com');
define('DB_NAME', 'if0_41562584_abstudio2');
define('DB_USER', 'if0_41562584');
define('DB_PASS', 'dnKsNHQ35rYI');
define('DB_CHARSET', 'utf8mb4');

// PDO Options for secure connections
$DB_OPTIONS = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false, // Disable emulation for true prepared statements
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET . " COLLATE utf8mb4_unicode_ci",
    PDO::ATTR_STRINGIFY_FETCHES => false,
];

/**
 * Get a PDO database connection
 * 
 * @return PDO Database connection object
 * @throws PDOException If connection fails
 */
function getDBConnection(): PDO {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $GLOBALS['DB_OPTIONS']);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new PDOException("Database connection failed. Please try again later.");
        }
    }
    
    return $pdo;
}

/**
 * Check if database connection is available
 * 
 * @return bool True if connection is successful
 */
function isDBConnected(): bool {
    try {
        getDBConnection();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Execute a prepared statement with parameter binding
 * 
 * @param string $sql SQL query with named or positional placeholders
 * @param array $params Parameters to bind (associative array for named, indexed for positional)
 * @return PDOStatement Executed statement
 * @throws PDOException If execution fails
 */
function executeQuery(string $sql, array $params = []): PDOStatement {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fetch a single row from the database
 * 
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return array|null Single row or null if not found
 */
function fetchOne(string $sql, array $params = []): ?array {
    $stmt = executeQuery($sql, $params);
    $result = $stmt->fetch();
    return $result ?: null;
}

/**
 * Fetch all rows from the database
 * 
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return array Array of rows
 */
function fetchAll(string $sql, array $params = []): array {
    $stmt = executeQuery($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Insert data into a table
 * 
 * @param string $table Table name
 * @param array $data Associative array of column => value pairs
 * @return string Last inserted ID
 * @throws PDOException If insertion fails
 */
function insert(string $table, array $data): string {
    $columns = array_keys($data);
    $placeholders = array_map(function($col) { return ":$col"; }, $columns);
    
    $sql = "INSERT INTO " . $table . " (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare($sql);
    
    foreach ($data as $column => $value) {
        $stmt->bindValue(":$column", $value);
    }
    
    $stmt->execute();
    return $pdo->lastInsertId();
}

/**
 * Update data in a table
 * 
 * @param string $table Table name
 * @param array $data Associative array of column => value pairs to update
 * @param string $whereColumn Column name for WHERE clause
 * @param mixed $whereValue Value for WHERE clause
 * @return int Number of affected rows
 * @throws PDOException If update fails
 */
function update(string $table, array $data, string $whereColumn, $whereValue): int {
    $setClauses = array_map(function($col) { return "$col = :$col"; }, array_keys($data));
    
    $sql = "UPDATE " . $table . " SET " . implode(', ', $setClauses) . " WHERE $whereColumn = :where_value";
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare($sql);
    
    foreach ($data as $column => $value) {
        $stmt->bindValue(":$column", $value);
    }
    $stmt->bindValue(":where_value", $whereValue);
    
    $stmt->execute();
    return $stmt->rowCount();
}

/**
 * Delete data from a table
 * 
 * @param string $table Table name
 * @param string $whereColumn Column name for WHERE clause
 * @param mixed $whereValue Value for WHERE clause
 * @return int Number of affected rows
 * @throws PDOException If deletion fails
 */
function delete(string $table, string $whereColumn, $whereValue): int {
    $sql = "DELETE FROM " . $table . " WHERE $whereColumn = :where_value";
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":where_value", $whereValue);
    $stmt->execute();
    
    return $stmt->rowCount();
}

/**
 * Get the last inserted ID
 * 
 * @return string Last inserted ID
 */
function getLastInsertId(): string {
    return getDBConnection()->lastInsertId();
}

/**
 * Begin a database transaction
 * 
 * @return bool True on success
 */
function beginTransaction(): bool {
    return getDBConnection()->beginTransaction();
}

/**
 * Commit a database transaction
 * 
 * @return bool True on success
 */
function commitTransaction(): bool {
    return getDBConnection()->commit();
}

/**
 * Rollback a database transaction
 * 
 * @return bool True on success
 */
function rollbackTransaction(): bool {
    return getDBConnection()->rollBack();
}
