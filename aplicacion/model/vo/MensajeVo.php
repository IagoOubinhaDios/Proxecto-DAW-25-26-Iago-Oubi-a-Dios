<?php
namespace model\vo;

class MensajeVo implements Vo
{
    private ?int $idMensaje;
    private ?string $contenido;
    private ?string $fechaEnvio;
    private ?int $idUsuario;
    private ?int $idRefugio;

    public function __construct(?int $idMensaje = null, ?string $contenido = null, ?string $fechaEnvio = null, ?int $idUsuario = null, ?int $idRefugio = null)
    {
        $this->idMensaje = $idMensaje; $this->contenido = $contenido;
        $this->fechaEnvio = $fechaEnvio; $this->idUsuario = $idUsuario; $this->idRefugio = $idRefugio;
    }

    public function toArray(): array {
        return ['id_mensaje' => $this->idMensaje, 'contenido' => $this->contenido, 'fecha_envio' => $this->fechaEnvio, 'id_usuario' => $this->idUsuario, 'id_refugio' => $this->idRefugio];
    }

    public static function fromArray(array $data): MensajeVo {
        return new MensajeVo(isset($data['id_mensaje']) ? (int)$data['id_mensaje'] : null, $data['contenido'], $data['fecha_envio'], (int)$data['id_usuario'], (int)$data['id_refugio']);
    }

    public function updateVoParams(Vo $vo): void {}

    public function getIdMensaje(): ?int { return $this->idMensaje; }
    public function setIdMensaje(?int $id): self { $this->idMensaje = $id; return $this; }
    public function getContenido(): string { return $this->contenido; }
    public function setContenido(string $c): self { $this->contenido = $c; return $this; }
    public function getFechaEnvio(): string { return $this->fechaEnvio; }
    public function setFechaEnvio(string $f): self { $this->fechaEnvio = $f; return $this; }
    public function getIdUsuario(): int { return $this->idUsuario; }
    public function setIdUsuario(int $id): self { $this->idUsuario = $id; return $this; }
    public function getIdRefugio(): int { return $this->idRefugio; }
    public function setIdRefugio(int $id): self { $this->idRefugio = $id; return $this; }
}