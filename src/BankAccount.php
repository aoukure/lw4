<?php

namespace Bank;

class BankAccount
{
    private float $balance = 0.0;
    private array $transactions = [];
    
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Сумма пополнения должна быть положительной.');
        }
        $this->balance += $amount;
        $this->transactions[] = [
            'name' => 'Пополнение',
            'time' => time(),
            'message' => "Пополнено: $amount руб."
        ];
    }
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Сумма снятия должна быть положительной.');
        }
        if ($amount > $this->balance) {
            throw new \RuntimeException('Недостаточно средств на счёте.');
        }
        $this->balance -= $amount;
        $this->transactions[] = [
            'name' => 'Снятие',
            'time' => time(),
            'message' => "Снято: $amount руб."
        ];
    }
    public function getStatement(): array
    {
        return $this->transactions;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}
