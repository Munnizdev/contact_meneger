<?php

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/../Models/Contact.php';

class ContactController {

    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->model = new Contact($db);
    }

    // LISTAR
    public function index() {
        $search = $_GET['search'] ?? '';
        $order  = $_GET['order'] ?? 'name';
        $page   = $_GET['page'] ?? 1;

        $limit  = 5;
        $offset = ($page - 1) * $limit;

        $data  = $this->model->getAll($search, $order, $limit, $offset);
        $total = $this->model->count($search);

        return [
            'data'  => $data,
            'total' => $total
        ];
    }

    // CRIAR
    public function store($post, $files) {

        if (empty($post['name']) || empty($post['email']) || empty($post['phone'])) {
            return ['error' => 'Campos obrigatórios'];
        }

        if (!filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'Email inválido'];
        }

        $photo = null;

        if (!empty($files['photo']['name'])) {
            $photoName = time() . '_' . basename($files['photo']['name']);
            $uploadDir = __DIR__ . '/../../public/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            if(move_uploaded_file($files['photo']['tmp_name'], $uploadDir . $photoName)){
                $photo = $photoName;
            }
        }

        $data = [
            'name'       => htmlspecialchars($post['name']),
            'email'      => htmlspecialchars($post['email']),
            'phone'      => htmlspecialchars($post['phone']),
            'birth_date' => $post['birth_date'] ?? null,
            'photo'      => $photo
        ];

        $this->model->create($data);

        return ['success' => true];
    }

    // ATUALIZAR
    public function update($post, $files) {

        if (empty($post['id'])) {
            return ['error' => 'ID inválido'];
        }

        $photo = $post['existing_photo'] ?? null;

        if (!empty($files['photo']['name'])) {
            $photoName = time() . '_' . basename($files['photo']['name']);
            $uploadDir = __DIR__ . '/../../public/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            if(move_uploaded_file($files['photo']['tmp_name'], $uploadDir . $photoName)){
                $photo = $photoName;
            }
        }

        $data = [
            'name'       => htmlspecialchars($post['name']),
            'email'      => htmlspecialchars($post['email']),
            'phone'      => htmlspecialchars($post['phone']),
            'birth_date' => $post['birth_date'] ?? null,
            'photo'      => $photo
        ];

        $this->model->update($data, $post['id']);

        return ['success' => true];
    }

    // DELETAR
    public function delete($id) {

        if (!$id) {
            return ['error' => 'ID inválido'];
        }

        $this->model->delete($id);

        return ['success' => true];
    }
}