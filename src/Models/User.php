<?php

namespace App\Models;

use App\Models\Database;
use Exception;
use Moises\QueryBiulder\InsertQuery;
use Moises\QueryBiulder\SelectQuery;
use Moises\QueryBiulder\UpdateQuery;

class User extends Database {

    public static function save(array $data) 
    {
        $pdo = self::connection();
        

        $select = new SelectQuery();
        $select->select(['*'])
               ->from('app_user')
               ->where(['email' => $data['email']], "=");
        $stmt = $select->execute($pdo);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user) {
            throw new Exception ("Email already registered in the database!");
        }

        $insert = new InsertQuery();
        $insert->insert('app_user', ["name", "email", "hash_password"])
               ->values([$data['name'], $data['email'], $data['password']]);
        $insert->execute($pdo);

        return $pdo->lastInsertId() > 0 ? true : false;
    }

    public static function authentication(array $data)
    {

        $pdo = self::connection();
        $select = new SelectQuery();
        $select->select(['*'])->from('app_user')
               ->where(['email' => $data['email']], "=");
        $stmt = $select->execute($pdo);
        
        if($stmt->rowCount() > 1) {
            
            return false;
        }
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if(!password_verify($data['password'], $user['hash_password'])) {
            return false;
        }
        return [
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email']
        ];  
    }

    public static function find(int|string $id)
    {
        $pdo = self::connection();
        $select = new SelectQuery();
        $select->select(['*'])->from('app_user')
               ->where(['id' => $id], "=");
        $stmt = $select->execute($pdo);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function update(int|string $id, array $data)
    {
        $pdo = self::connection();
        $update = new UpdateQuery();
        $update->update('app_user')->set(['name' => $data['name']], ['id' => $id], ["="]);
       $stmt = $update->execute($pdo);

        return $stmt->rowCount() > 0 ? true : false;
    }

    public static function delete(int|string $id)
    {
        $pdo = self::connection();
        $pdo->beginTransaction();
        try{
        //verifica se o usuario existe
        $select = new SelectQuery();
        $select->select(['*'])->from('app_user')
               ->where(['id' => $id], "=");
        $stmt = $select->execute($pdo);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        $update = new UpdateQuery();
        $update->update('app_user')
        ->set(['deleted_at' => date('Y-m-d H:i:s'), 'is_active' => false ], ['id' => $id], ["="]);
        $stmt = $update->execute($pdo);

        $pdo->commit();

        return ['message' => 'User deleted successfully!'];
        } catch(Exception $e){
            $pdo->rollBack();
            return ['error' => $e->getMessage()];
        }
       
    }
}