<?php

namespace Lucinda\OAuth2;

final class UserInfo
{
    private string|int $id;
    private string $name;
    private string $email;

    public function __construct(string|int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function getId(): string|int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}