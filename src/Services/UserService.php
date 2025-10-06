<?php

namespace App\Services;

use App\Http\JWT;
use App\Utils\Validator;
use App\Models\User;

class UserService {
    public static function create(array $data) 
    {

        try {
            $fields = Validator::validate([
                'name'     =>   $data['name']      ?? '', 
                'email'    =>   $data['email']     ?? '',
                'password' =>   $data['password']  ?? ''
            ]);

            $fields['password'] = password_hash($fields['password'],PASSWORD_ARGON2ID,[
                'memory_cost' => 1<<16, // posso mudar depois
                'time_cost' => 4,
                'threads' => 2
            ]);

            $user = User::save($fields);

            if(!$user) 
                return ['error' => 'Sorry, we could not create your account.'];

            return 'User created succeessfully';
        } catch(\PDOException $e) {
            // verificar a possibilidade de criar uma classe para pegar os erros
            //esses tratamentos são melhores de fazer numa classe separada por conta dos ifs que vao aumentar
            if($e->errorInfo[0] === '08006') return ['error' => "Sorry, we could not connect to the database"];

            return ['error' => $e->errorInfo];
        } catch(\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public static function auth(array $data){

        try {
            $fields = Validator::validate([
                'email'   =>   $data['email']     ?? '',
                'password' =>   $data['password']  ?? ''
            ]);

            $user = User::authentication($fields);

            if(!$user)
                return ['auth error' => 'Sorry, we could not authenticate you.'];
            return JWT::generate($user);
        }catch(\PDOException $e){
            //depois criar uma classe para pegar os erros
            if($e->errorInfo[0] === '08006') return ['error' => "Sorry, we could not connect to the database"];

            return ['error' => $e->errorInfo];
        }catch(\Exception $e){
            return ['error' => $e->getMessage()];
        }
    }

    public static function fetch(mixed $authorization)
    {
        try{
            if(isset($authorization['error'])) 
            {
                return ['unauthorized' => $authorization['error']];
            }
            $userFromJWT = JWT::verify($authorization);
            if(!$userFromJWT)
            {
                return ['unauthorized' => "Please, login to acess this resource."];
            }
            $user = User::find($userFromJWT['id']);
            if(!$user)
            {
                return ['error' => "Sorry, we could not find your account."];
            }
            return $user;
            }catch(\PDOException $e){
                //depois criar uma classe para pegar os erros
                if($e->errorInfo[0] === '08006') return ['error' => "Sorry, we could not connect to the database"];

                return ['error' => $e->errorInfo];
            }catch(\Exception $e){
                return ['error' => $e->getMessage()];
            }
    }

    public static function update(mixed $authorization, array $data)
    {
        try {
            if(isset($authorization['error']))
            {
                return ['error' => $authorization['error']];
            }

            $userFromJWT = JWT::verify($authorization);

            if(!$userFromJWT) 
            {
                return ['error' => "Please, login to access this resource."];
            }

            $fields = Validator::validate([
                'name' => $data['name'] ?? '',
            ]);

            $user = User::update($userFromJWT['id'], $fields);

            if(!$user) 
            {
                return ['error' => "Sorry, we could not update your account."];
            }

            return 'User updated successfully';
        }catch(\PDOException $e){
            if($e->errorInfo[0] === '08006') return ['error' => "Sorry, we could not connect to the database"];

            return ['error' => $e->errorInfo];
        }catch(\Exception $e){
            return ['error' => $e->getMessage()];
        }
    }

    public static function delete(mixed $authorization)
    {
        try {
            if(isset($authorization['error']))
            {
                return ['error' => $authorization['error']];
            }
            $userFromJWT = JWT::verify($authorization);

            if(!$userFromJWT) 
            {
                return ['error' => "Please, login to access this resource."];
            }

            $user = User::delete($userFromJWT['id']);

            if(!$user)
            {
                return ['error' => 'Sorry, we could not delete your account.'];
            }
            return 'User deleted successfully';
        } catch(\PDOException $e){
            if($e->errorInfo[0] === '08006') return ['error' => "Sorry, we could not connect to the database"];

            return ['error' => $e->errorInfo];
        } catch(\Exception $e){
            return ['error' => $e->getMessage()];
        }
    }
}