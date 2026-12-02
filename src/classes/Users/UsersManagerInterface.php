<?php

namespace Users;

interface UsersManagerInterface {
    public function getUserById(int $id): ?User;
}
