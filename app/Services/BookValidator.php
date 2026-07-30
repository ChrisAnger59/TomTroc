<?php 

declare(strict_types=1);

namespace App\Services;

class BookValidator
{
    private array $errors = [];

    public function validateUpdate(?string $title, ?string $author, ?string $description, ?int $availability): bool 
    {
        return $this->validateBook(
            $title,
            $author,
            $description,
            $availability,
            false
        );
    }

    public function validateCreateBook(?string $title, ?string $author, ?string $description, ?int $availability): bool 
    {
        return $this->validateBook(
            $title,
            $author,
            $description,
            $availability,
            true
        );
    }

    private function validateBook(?string $title, ?string $author, ?string $description, ?int $availability, bool $required): bool 
    {
        $this->errors = [];

        if (($required || !empty($title)) && strlen((string) $title) < 3) {
            $this->errors[] = "Le titre n'est pas valide";
        }

        if (($required || !empty($author)) && strlen((string) $author) < 3) {
            $this->errors[] = "L'auteur n'est pas valide";
        }

        if (($required || !empty($description)) && strlen((string) $description) < 10) {
            $this->errors[] = "La description n'est pas valide";
        }

        if ($availability !== 0 && $availability !== 1) {
            $this->errors[] = "La disponibilité n'est pas valide";
        }

        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}