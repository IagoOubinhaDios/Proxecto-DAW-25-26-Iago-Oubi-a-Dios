<?php
namespace model\vo;

class AdopcionVo implements Vo
{
    private ?int $idAdopcion;
    private ?string $fechaAdopcion;
    private ?string $observaciones;
    private ?int $idUsuario;
    private ?int $idAnimal;
    private ?int $idRefugio;
    private ?int $idSolicitud;

    public function __construct(?int $idAdopcion, ?string $fechaAdopcion, ?string $observaciones, ?int $idUsuario, ?int $idAnimal, ?int $idRefugio, ?int $idSolicitud)
    {
        $this->idAdopcion = $idAdopcion; $this->fechaAdopcion = $fechaAdopcion;
        $this->observaciones = $observaciones; $this->idUsuario = $idUsuario;
        $this->idAnimal = $idAnimal; $this->idRefugio = $idRefugio; $this->idSolicitud = $idSolicitud;
    }

    public function toArray(): array {
        return ['id_adopcion' => $this->idAdopcion, 'fecha_adopcion' => $this->fechaAdopcion, 'observaciones' => $this->observaciones, 'id_usuario' => $this->idUsuario, 'id_animal' => $this->idAnimal, 'id_refugio' => $this->idRefugio, 'id_solicitud' => $this->idSolicitud];
    }

    public static function fromArray(array $data): AdopcionVo {
        return new AdopcionVo(isset($data['id_adopcion']) ? (int)$data['id_adopcion'] : null, $data['fecha_adopcion'], $data['observaciones'] ?? null, (int)$data['id_usuario'], (int)$data['id_animal'], (int)$data['id_refugio'], (int)$data['id_solicitud']);
    }

    public function updateVoParams(Vo $vo): void {
        if (!$vo instanceof AdopcionVo) return;
        $this->observaciones = $vo->observaciones;
    }

    public function getIdAdopcion(): ?int { return $this->idAdopcion; }
    public function setIdAdopcion(?int $id): self { $this->idAdopcion = $id; return $this; }
    public function getFechaAdopcion(): string { return $this->fechaAdopcion; }
    public function setFechaAdopcion(string $f): self { $this->fechaAdopcion = $f; return $this; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function setObservaciones(?string $o): self { $this->observaciones = $o; return $this; }
    public function getIdUsuario(): int { return $this->idUsuario; }
    public function setIdUsuario(int $id): self { $this->idUsuario = $id; return $this; }
    public function getIdAnimal(): int { return $this->idAnimal; }
    public function setIdAnimal(int $id): self { $this->idAnimal = $id; return $this; }
    public function getIdRefugio(): int { return $this->idRefugio; }
    public function setIdRefugio(int $id): self { $this->idRefugio = $id; return $this; }
    public function getIdSolicitud(): int { return $this->idSolicitud; }
    public function setIdSolicitud(int $id): self { $this->idSolicitud = $id; return $this; }
}