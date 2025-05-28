<?php

namespace Src\Entity;

use DateTime;
use JsonSerializable;

class User implements JsonSerializable
{
    private int $id;
    private string $name;
    private ?DateTime $dob;
    private bool $gender;
    private string $email;
    private ?string $phone;
    private int $role; // 0 = admin, 1 = user
    private int $status; // 0 = disabled, 1 = active, 2 = pending
    private ?string $password;
    private DateTime $create_at;
    private DateTime $update_at;
    private DateTime $logged_in;

    /**
     * @param int $id
     * @param string $name
     * @param ?DateTime $dob;
     * @param bool $gender
     * @param string $email
     * @param ?string $phone
     * @param int $role
     * @param int $status
     * @param ?string $password
     * @param DateTime $create_at
     * @param DateTime $update_at
     * @param DateTime $logged_in
     */
    public function __construct(
        int $id,
        string $name,
        ?DateTime $dob,
        bool $gender,
        string $email,
        ?string $phone,
        int $role,
        int $status,
        ?string $password,
        DateTime $create_at,
        DateTime $update_at,
        DateTime $logged_in
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->dob = $dob;
        $this->gender = $gender;
        $this->email = $email;
        $this->phone = $phone;
        $this->role = $role;
        $this->status = $status;
        $this->password = $password;
        $this->create_at = $create_at;
        $this->update_at = $update_at;
        $this->logged_in = $logged_in;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getDob(): DateTime
    {
        return $this->dob;
    }

    public function setDob(DateTime $dob): void
    {
        $this->dob = $dob;
    }

    public function getGender(): bool
    {
        return $this->gender;
    }

    public function setGender(bool $gender): void
    {
        $this->gender = $gender;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function getRole(): int
    {
        return $this->role;
    }

    public function setRole(int $role): void
    {
        $this->role = $role;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): void
    {
        $this->status = $status;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getCreateAt(): DateTime
    {
        return $this->create_at;
    }

    public function setCreateAt(DateTime $create_at): void
    {
        $this->create_at = $create_at;
    }

    public function getUpdateAt(): DateTime
    {
        return $this->update_at;
    }

    public function setUpdatedAt(DateTime $update_at): void
    {
        $this->update_at = $update_at;
    }

    public function getLoggedIn(): DateTime
    {
        return $this->logged_in;
    }

    public function setLoggedIn(DateTime $logged_in): void
    {
        $this->logged_in = $logged_in;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'dob' => $this->dob->format('Y-m-d'),
            'gender' => $this->gender,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'status' => $this->status,
            'password' => $this->password,
            'create_at' => $this->create_at->format('Y-m-d H:i:s'),
            'update_at' => $this->update_at->format('Y-m-d H:i:s'),
            'logged_in' => $this->logged_in->format('Y-m-d H:i:s'),
        ];
    }
}
