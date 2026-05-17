<?php
namespace model\vo;

class HistorialEstadoVo implements Vo
{
    private ?int $idHistorial;
    private ?string $estado;
    private ?string $fechaCambio;
    private ?int $idAnimal;

    public function __construct(?int $idHistorial, string $estado, string $fechaCambio, int $idAnimal)
    {
        $this->idHistorial = $idHistorial; $this->estado = $estado;
        $this->fechaCambio = $fechaCambio; $this->idAnimal = $idAnimal;
    }

    public function toArray(): array {
        return ['id_historial' => $this->idHistorial, 'estado' => $this->estado, 'fecha_cambio' => $this->fechaCambio, 'id_animal' => $this->idAnimal];
    }

    public static function fromArray(array $data): HistorialEstadoVo {
        return new HistorialEstadoVo(isset($data['id_historial']) ? (int)$data['id_historial'] : null, $data['estado'], $data['fecha_cambio'], (int)$data['id_animal']);
    }

    public function updateVoParams(Vo $vo): void {}

    public function getIdHistorial(): ?int { return $this->idHistorial; }
    public function setIdHistorial(?int $id): self { $this->idHistorial = $id; return $this; }
    public function getEstado(): string { return $this->estado; }
    public function setEstado(string $e): self { $this->estado = $e; return $this; }
    public function getFechaCambio(): string { return $this->fechaCambio; }
    public function setFechaCambio(string $f): self { $this->fechaCambio = $f; return $this; }
    public function getIdAnimal(): int { return $this->idAnimal; }
    public function setIdAnimal(int $id): self { $this->idAnimal = $id; return $this; }
}