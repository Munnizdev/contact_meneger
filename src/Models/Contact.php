<?php

class Contact {

    private $conn;
    private $table = "contacts";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {

        $sql = "INSERT INTO {$this->table}
                (name,email,phone,birth_date,photo)
                VALUES (:name,:email,:phone,:birth_date,:photo)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($data,$id) {

        $sql = "UPDATE {$this->table}
                SET name=:name,
                    email=:email,
                    phone=:phone,
                    birth_date=:birth_date,
                    photo=:photo
                WHERE id=:id";

        $data['id'] = $id;
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        return $this->conn
            ->prepare("DELETE FROM {$this->table} WHERE id=?")
            ->execute([$id]);
    }

    public function getAll($search,$order,$limit,$offset) {

        $allowed = ['name','created_at'];
        $order = in_array($order,$allowed) ? $order : 'name';

        $sql = "SELECT * FROM {$this->table}
                WHERE name LIKE :search OR email LIKE :search
                ORDER BY $order ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);

        // Bind manual para LIMIT/OFFSET (PDO exige tipo explícito)
        $stmt->bindValue(':search',"%$search%");
        $stmt->bindValue(':limit',(int)$limit,PDO::PARAM_INT);
        $stmt->bindValue(':offset',(int)$offset,PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count($search){

        // Uso de Prepared Statement para evitar SQL Injection
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM {$this->table}
             WHERE name LIKE ? OR email LIKE ?"
        );

        $stmt->execute(["%$search%","%$search%"]);
        return $stmt->fetchColumn();
    }
}