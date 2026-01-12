<?php

namespace Helpers;

class Message
{
    private string $message;
    private string $color;
    private string $title;

    // Constantes pour les couleurs
    const MESSAGE_COLOR_SUCCESS = "success";
    const MESSAGE_COLOR_ERROR = "error";
    const MESSAGE_COLOR_INFO = "info";

    public function __construct(string $message, string $color = self::MESSAGE_COLOR_INFO, string $title = "Message")
    {
        $this->message = $message;
        $this->color = $color;
        $this->title = $title;
    }

    // Getters
    public function getMessage(): string
    {
        return $this->message;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    // Setters
    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
}