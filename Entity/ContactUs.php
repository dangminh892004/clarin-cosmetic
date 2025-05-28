<?php

namespace Src\Entity;

use DateTime;

class ContactUs
{
    private int $id;
    private string $name;
    private string $email;
    private string $subject;
    private string $message;
    private DateTime $create_at;

    /**
     * @param int $id
     * @param string $name
     * @param string $email
     * @param string $subject
     * @param string $message
     * @param DateTime $create_at
     */
    public function __construct(
        int $id,
        string $name,
        string $email,
        string $subject,
        string $message,
        DateTime $create_at
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->subject = $subject;
        $this->message = $message;
        $this->create_at = $create_at;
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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): void
    {
        $this->subject = $subject;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getCreateAt(): DateTime
    {
        return $this->create_at;
    }

    public function setCreateAt(DateTime $create_at): void
    {
        $this->create_at = $create_at;
    }

    public function json_serialize()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'create_at' => $this->create_at->format('Y-m-d H:i:s')
        ];
    }
}