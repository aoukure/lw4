<?php

namespace User;

class UserManager
{
    private array $users = [];
    
    public function addUser(string $email, string $name): void
    {
        if (!preg_match('/@(.+)\.ru$/', $email)) {
            throw new \InvalidArgumentException('Домен email должен быть .ru.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Неверный формат email.');
        }
        if (isset($this->users[$email])) {
            throw new \RuntimeException('Пользователь с таким email уже существует.');
        }
        $this->users[$email] = ['name' => $name, 'email' => $email];
    }
    public function removeUser(string $email): void
    {
        if (!isset($this->users[$email])) {
            throw new \RuntimeException('Пользователь не найден.');
        }
        unset($this->users[$email]);
    }
    public function getUser(string $email): ?array
    {
        return isset($this->users[$email]) ? $this->users[$email] : null;
    }
}
