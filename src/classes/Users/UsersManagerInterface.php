<?php

namespace Users;

interface UsersManagerInterface {
    public function getUserById(int $id): ?User;
    public function usernameExists(string $username): bool;
    public function emailExists(string $email): bool;
    public function addUser(User $user, string $password): int;
    public function authenticate(string $username, string $password): ?User;
}
