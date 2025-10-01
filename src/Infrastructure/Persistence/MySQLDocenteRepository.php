<?php

namespace Infrastructure\Persistence;

use Domain\Entity\Docente;
use Domain\Repository\DocenteRepositoryInterface;
use PDO;

class MySQLDocenteRepository implements DocenteRepositoryInterface
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Docente $docente): Docente
    {
        $sql = "INSERT INTO docentes (nombre, apellidos, email, telefono, blog, profesional, 
                escalafon, idioma, aniosExperiencia, areaTrabajo, password) 
                VALUES (:nombre, :apellidos, :email, :telefono, :blog, :profesional, 
                :escalafon, :idioma, :aniosExperiencia, :areaTrabajo, :password)";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':nombre' => $docente->getNombre(),
            ':apellidos' => $docente->getApellidos(),
            ':email' => $docente->getEmail(),
            ':telefono' => $docente->getTelefono(),
            ':blog' => $docente->getBlog(),
            ':profesional' => $docente->getProfesional(),
            ':escalafon' => $docente->getEscalafon(),
            ':idioma' => $docente->getIdioma(),
            ':aniosExperiencia' => $docente->getAniosExperiencia(),
            ':areaTrabajo' => $docente->getAreaTrabajo(),
            ':password' => $docente->getPassword()
        ]);

        $docente->setId((int)$this->connection->lastInsertId());
        return $docente;
    }

    public function findById(int $id): ?Docente
    {
        $sql = "SELECT * FROM docentes WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->hydrateDocente($row) : null;
    }

    public function findByEmail(string $email): ?Docente
    {
        $sql = "SELECT * FROM docentes WHERE email = :email";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->hydrateDocente($row) : null;
    }

    public function findByResetToken(string $token): ?Docente
    {
        $sql = "SELECT * FROM docentes WHERE reset_token = :token AND reset_token_expiry > NOW()";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':token' => $token]);
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->hydrateDocente($row) : null;
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM docentes";
        $stmt = $this->connection->query($sql);
        
        $docentes = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $docentes[] = $this->hydrateDocente($row);
        }
        
        return $docentes;
    }

    public function update(Docente $docente): bool
    {
        $sql = "UPDATE docentes SET 
                nombre = :nombre, 
                apellidos = :apellidos, 
                email = :email, 
                telefono = :telefono, 
                blog = :blog, 
                profesional = :profesional, 
                escalafon = :escalafon, 
                idioma = :idioma, 
                aniosExperiencia = :aniosExperiencia, 
                areaTrabajo = :areaTrabajo,
                reset_token = :reset_token,
                reset_token_expiry = :reset_token_expiry
                WHERE id = :id";
        
        $params = [
            ':nombre' => $docente->getNombre(),
            ':apellidos' => $docente->getApellidos(),
            ':email' => $docente->getEmail(),
            ':telefono' => $docente->getTelefono(),
            ':blog' => $docente->getBlog(),
            ':profesional' => $docente->getProfesional(),
            ':escalafon' => $docente->getEscalafon(),
            ':idioma' => $docente->getIdioma(),
            ':aniosExperiencia' => $docente->getAniosExperiencia(),
            ':areaTrabajo' => $docente->getAreaTrabajo(),
            ':reset_token' => $docente->getResetToken(),
            ':reset_token_expiry' => $docente->getResetTokenExpiry() ? $docente->getResetTokenExpiry()->format('Y-m-d H:i:s') : null,
            ':id' => $docente->getId()
        ];

        if ($docente->getPassword()) {
            $sql = str_replace('areaTrabajo = :areaTrabajo', 'areaTrabajo = :areaTrabajo, password = :password', $sql);
            $params[':password'] = $docente->getPassword();
        }
        
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM docentes WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    private function hydrateDocente(array $row): Docente
    {
        return new Docente(
            (int)$row['id'],
            $row['nombre'],
            $row['apellidos'],
            $row['email'],
            $row['telefono'],
            $row['blog'],
            $row['profesional'],
            $row['escalafon'],
            $row['idioma'],
            (int)$row['aniosExperiencia'],
            $row['areaTrabajo'],
            $row['password'] ?? null,
            $row['reset_token'] ?? null,
            isset($row['reset_token_expiry']) ? new \DateTime($row['reset_token_expiry']) : null
        );
    }
}