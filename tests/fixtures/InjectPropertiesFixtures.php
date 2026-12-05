<?php

declare(strict_types=1);

namespace TestFixtures\InjectProperties;

final class ConfigBean
{
    private string $name;
    private string $config;

    public function __construct(string $data = 'none')
    {
        $this->setConfig($data);
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setConfig(string $config): void
    {
        $this->config = $config;
    }

    public function getConfig(): string
    {
        return $this->config;
    }
}

final class Person
{
    private string $firstName = '';
    private string $lastName = '';

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }
}

final class UserBean
{
    private int $userid;
    private string $username;

    public function __construct(int $userid = 0, string $username = 'defaultuser')
    {
        $this->userid = $userid;
        $this->username = $username;
    }

    public function setUserid(int $userid): void
    {
        $this->userid = $userid;
    }

    public function getUserid(): int
    {
        return $this->userid;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getUsername(): string
    {
        return $this->username;
    }
}
