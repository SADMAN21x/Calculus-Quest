<?php
// Three small functions that run a prepared statement (? placeholders, like the Week 13 slide).
// Only the models call them.

// SELECT: every row as an array of associative arrays
function db_all(mysqli $conn, string $sql, array $params = []): array
{
    $stmt = $conn->prepare($sql);
    if (count($params) > 0) {
        $stmt->execute($params);
    } else {
        $stmt->execute();
    }
    $result = $stmt->get_result();

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

// SELECT: one row, or null when there is none
function db_one(mysqli $conn, string $sql, array $params = []): ?array
{
    $rows = db_all($conn, $sql, $params);
    return $rows[0] ?? null;
}

// INSERT / UPDATE / DELETE: returns how many rows changed
function db_run(mysqli $conn, string $sql, array $params = []): int
{
    $stmt = $conn->prepare($sql);
    if (count($params) > 0) {
        $stmt->execute($params);
    } else {
        $stmt->execute();
    }
    $changed = $stmt->affected_rows;
    $stmt->close();
    return $changed;
}

// id => name for every user (used instead of a JOIN)
function user_names(mysqli $conn): array
{
    $names = [];
    foreach (db_all($conn, "SELECT id, name FROM users") as $row) {
        $names[$row["id"]] = $row["name"];
    }
    return $names;
}
