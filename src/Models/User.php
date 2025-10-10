<?php

namespace App\Models;

use App\Exceptions\AlreadyExistsException;
use App\Models\Database;
use App\Utils\HashPassword;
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
            throw new AlreadyExistsException("Email already registered in the database!");
        }

        $insert = new InsertQuery();
        $insert->insert('app_user', ["name", "email", "hash_password"])
               ->values([$data['name'], $data['email'], $data['password']]);
        $insert->execute($pdo);
        $id = $pdo->lastInsertId();
        
        $update = new UpdateQuery();
        $update->update('app_user')->set(['is_active'=> true],['id' => $id], ["="]);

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

        if(!HashPassword::verifyHash($data['password'], $user['hash_password'])) {
            return false;
        }
        return [
            //o nome vindo do banco é o mesmo do que esta em $user[]
            "id" => $user['id'],
            "name" => $user['name'],
            "email" => $user['email'],
            "is_admin" => $user['is_admin'],
        ];  
    }

    public static function findAdmin(int|string $id)
    {
        $pdo = self::connection();
        $select = new SelectQuery();
        $select->select(['name','email','is_admin'])->from('app_user')
               ->where(['id' => $id,'is_active' => true, 'is_admin' => true], ["AND","AND"]);
        $stmt = $select->execute($pdo);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function find(int|string $id)
    {
        
        $pdo = self::connection();
        $select = new SelectQuery();
        $select->select(['name','email'])->from('app_user')
               ->where(['id' => $id,'is_active' => true], "=", ["AND"]);
        $stmt = $select->execute($pdo);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function findAll()
    {
        $pdo = self::connection();
        $select = new SelectQuery();
        $select->select(['*'])->from('app_user')
               ->where(['is_active' => true], "=");

        $stmt = $select->execute($pdo);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function update(int|string $id, array $data)
    {
        $pdo = self::connection();
        $update = new UpdateQuery();

        $fieldsToUpdate = [];
        
        foreach ($data as $key => $value) {
            if ($value !== '' && $value !== null) {
                $fieldsToUpdate[$key] = $value;
            }
        }
        
        $update->update('app_user')->set($fieldsToUpdate, ['id' => $id], ["="]);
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
        ->set(['cancelled_at' => date('Y-m-d H:i:s'), 'is_active' => false ], ['id' => $id], ["="]);
        $stmt = $update->execute($pdo);
        
        
        $pdo->commit();

        return ['message' => 'User deleted successfully!'];
        } catch(Exception $e){
            $pdo->rollBack();
            return ['error' => $e->getMessage()];
        }
       
    }
}