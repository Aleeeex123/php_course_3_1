<?php
class User
{
    public int $id = 0;
    public string $login = '';
    public string $password = '';
    public string $email = '';
    public string $created = '';

    public function __construct(string $login = '', string $password = '', string $email = '')
    {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
    }
}
