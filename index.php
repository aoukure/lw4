<?php

require 'vendor/autoload.php';

$account = new \Bank\BankAccount();
$account->deposit(1000);
$account->withdraw(200);

echo "Баланс: " . $account->getBalance() . " руб.\n";
print_r($account->getStatement());

$userManager = new \User\UserManager();
$userManager->addUser('test@example.ru', 'Иван Иванов');
$user = $userManager->getUser('test@example.ru');
print_r($user);

$userManager->removeUser('test@example.ru');