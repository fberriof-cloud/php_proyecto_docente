<?php

namespace Domain\Entity;

class Docente
{
    private ?int $id;
    private string $nombre;
    private string $apellidos;
    private string $email;
    private string $telefono;
    private string $blog;
    private string $profesional;
    private string $escalafon;
    private string $idioma;
    private int $aniosExperiencia;
    private string $areaTrabajo;
    private ?string $password;
    private ?string $resetToken;
    private ?\DateTime $resetTokenExpiry;

    public function __construct(
        ?int $id,
        string $nombre,
        string $apellidos,
        string $email,
        string $telefono,
        string $blog,
        string $profesional,
        string $escalafon,
        string $idioma,
        int $aniosExperiencia,
        string $areaTrabajo,
        ?string $password = null,
        ?string $resetToken = null,
        ?\DateTime $resetTokenExpiry = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->blog = $blog;
        $this->profesional = $profesional;
        $this->escalafon = $escalafon;
        $this->idioma = $idioma;
        $this->aniosExperiencia = $aniosExperiencia;
        $this->areaTrabajo = $areaTrabajo;
        $this->password = $password;
        $this->resetToken = $resetToken;
        $this->resetTokenExpiry = $resetTokenExpiry;
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getApellidos(): string { return $this->apellidos; }
    public function getEmail(): string { return $this->email; }
    public function getTelefono(): string { return $this->telefono; }
    public function getBlog(): string { return $this->blog; }
    public function getProfesional(): string { return $this->profesional; }
    public function getEscalafon(): string { return $this->escalafon; }
    public function getIdioma(): string { return $this->idioma; }
    public function getAniosExperiencia(): int { return $this->aniosExperiencia; }
    public function getAreaTrabajo(): string { return $this->areaTrabajo; }
    public function getPassword(): ?string { return $this->password; }
    public function getResetToken(): ?string { return $this->resetToken; }
    public function getResetTokenExpiry(): ?\DateTime { return $this->resetTokenExpiry; }

    // Setters
    public function setId(int $id): void { $this->id = $id; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setApellidos(string $apellidos): void { $this->apellidos = $apellidos; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setTelefono(string $telefono): void { $this->telefono = $telefono; }
    public function setBlog(string $blog): void { $this->blog = $blog; }
    public function setProfesional(string $profesional): void { $this->profesional = $profesional; }
    public function setEscalafon(string $escalafon): void { $this->escalafon = $escalafon; }
    public function setIdioma(string $idioma): void { $this->idioma = $idioma; }
    public function setAniosExperiencia(int $aniosExperiencia): void { $this->aniosExperiencia = $aniosExperiencia; }
    public function setAreaTrabajo(string $areaTrabajo): void { $this->areaTrabajo = $areaTrabajo; }
    public function setPassword(string $password): void { $this->password = password_hash($password, PASSWORD_BCRYPT); }
    public function setResetToken(?string $token): void { $this->resetToken = $token; }
    public function setResetTokenExpiry(?\DateTime $expiry): void { $this->resetTokenExpiry = $expiry; }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'apellidos' => $this->apellidos,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'blog' => $this->blog,
            'profesional' => $this->profesional,
            'escalafon' => $this->escalafon,
            'idioma' => $this->idioma,
            'aniosExperiencia' => $this->aniosExperiencia,
            'areaTrabajo' => $this->areaTrabajo
        ];
    }
}