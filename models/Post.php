<?php
// Community posts with likes and comments.
class Post
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    // Newest first. $viewerId is used to tell if the viewer liked a post.
    public function feed(int $viewerId): array
    {
        $names = user_names($this->conn);
        $posts = db_all($this->conn, "SELECT id, user_id, body, created_at FROM community_posts ORDER BY id DESC");
        foreach ($posts as $i => $p) {
            $likes = db_all($this->conn, "SELECT user_id FROM community_likes WHERE post_id = ?", [$p["id"]]);
            $liked = 0;
            foreach ($likes as $like) {
                if ((int) $like["user_id"] === $viewerId) {
                    $liked = 1;
                }
            }
            $comments = db_all($this->conn, "SELECT user_id, body FROM post_comments WHERE post_id = ? ORDER BY id", [$p["id"]]);
            foreach ($comments as $j => $c) {
                $comments[$j]["author"] = $names[$c["user_id"]] ?? null;
            }
            $posts[$i]["author"] = $names[$p["user_id"]] ?? null;
            $posts[$i]["likes"] = count($likes);
            $posts[$i]["liked"] = $liked;
            $posts[$i]["comments"] = $comments;
        }
        return $posts;
    }

    public function find(int $id): ?array
    {
        return db_one($this->conn, "SELECT * FROM community_posts WHERE id = ?", [$id]);
    }

    public function create(int $userId, string $body): void
    {
        db_run($this->conn, "INSERT INTO community_posts (user_id, body) VALUES (?, ?)", [$userId, $body]);
    }

    public function delete(int $id): void
    {
        db_run($this->conn, "DELETE FROM community_posts WHERE id = ?", [$id]);
    }

    // Like, or take the like back
    public function toggleLike(int $postId, int $userId): void
    {
        $removed = db_run($this->conn, "DELETE FROM community_likes WHERE post_id = ? AND user_id = ?", [$postId, $userId]);
        if ($removed === 0) {
            db_run($this->conn, "INSERT INTO community_likes (post_id, user_id) VALUES (?, ?)", [$postId, $userId]);
        }
    }

    public function likeCount(int $postId): int
    {
        return count(db_all($this->conn, "SELECT user_id FROM community_likes WHERE post_id = ?", [$postId]));
    }

    public function addComment(int $postId, int $userId, string $body): void
    {
        db_run($this->conn, "INSERT INTO post_comments (post_id, user_id, body) VALUES (?, ?, ?)", [$postId, $userId, $body]);
    }
}
