<?php
namespace Src\Controllers;

class UserController {
    public function index() {
        $data = [
            ['id' => 1, 'name' => 'Admin'],
            ['id' => 2, 'name' => 'Teresia']
        ];
        echo json_encode(['success' => true, 'data' => $data]);
    }

    public function show($id) {
        $data = ['id' => $id, 'name' => 'User ' . $id];
        echo json_encode(['success' => true, 'data' => $data]);
    }
}