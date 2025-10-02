<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    public function index() {
        // retourne tous les utilisateurs
        return User::all();
    }

    public function show($id) {
        // retourne un utilisateur par son ID
        return User::find($id);
    }

    public function create($data) {
        $user = new User();
        $user->name = $data["name"];
        $user->save();
        return ["status" => "User created", "user" => $user->toArray()];
    }

    public function update($id, $data) {
        $user = User::find($id);
        if (!$user) {
            return ["error" => "User not found"];
        }
        $user->name = $data["name"];
        $user->save();
        return ["status" => "User updated", "user" => $user];
    }

    public function delete($id) {
        $user = User::find($id);
        if (!$user) {
            return ["error" => "User not found"];
        }
        $user->delete();
        return ["status" => "User deleted"];
    }
}
