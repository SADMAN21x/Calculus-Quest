<?php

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

function db_one(mysqli $conn, string $sql, array $params = []): ?array
{
    $rows = db_all($conn, $sql, $params);
    return $rows[0] ?? null;
}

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

function user_names(mysqli $conn): array
{
    $names = [];
    foreach (db_all($conn, "SELECT id, name FROM users") as $row) {
        $names[$row["id"]] = $row["name"];
    }
    return $names;
}
