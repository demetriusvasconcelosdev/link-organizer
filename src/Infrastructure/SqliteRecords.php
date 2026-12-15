<?php
declare(strict_types=1);

final readonly class SqliteRecords implements Records
{
    public function __construct(private PDO $db)
    {
        $db->exec('CREATE TABLE IF NOT EXISTS links(id INTEGER PRIMARY KEY, owner TEXT, body TEXT)');
    }

    public function find(string $owner, ?int $id, string $query): array
    {
        $stmt = $this->db->prepare('SELECT id,body FROM links WHERE owner=? AND (? IS NULL OR id=?) ORDER BY id DESC');
        $stmt->execute([$owner,$id,$id]);
        $rows = [];
        foreach ($stmt as $row) {
            $item = ['id'=>$row['id']] + decodeRecord($row['body']);
            if ($id || stripos(implode(' ', $item), $query) !== false) $rows[] = $item;
        }
        return $rows;
    }

    public function save(string $owner, ?int $id, array $data): int
    {
        $value = encodeRecord($data);
        if ($id !== null) {
            $this->db->prepare('UPDATE links SET body=? WHERE id=? AND owner=?')->execute([$value,$id,$owner]);
            return $id;
        }
        $this->db->prepare('INSERT INTO links(owner,body) VALUES(?,?)')->execute([$owner,$value]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(string $owner, int $id): void
    {
        $this->db->prepare('DELETE FROM links WHERE id=? AND owner=?')->execute([$id,$owner]);
    }
}
