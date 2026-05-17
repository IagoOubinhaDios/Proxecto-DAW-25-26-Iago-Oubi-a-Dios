<?php
namespace model\vo;

class NotificacionVo implements Vo
{
    private ?int $idNotificacion;
    private ?string $tipo;
    private ?string $mensaje;
    private ?bool $leida;
    private ?string $fecha;
    private ?int $idUsuario;

    public function __construct(?int $idNotificacion = null, ?string $tipo = null, ?string $mensaje = null, 
        ?bool $leida = null, ?string $fecha = null, ?int $idUsuario = null)
    {
        $this->idNotificacion = $idNotificacion; $this->tipo = $tipo; $this->mensaje = $mensaje;
        $this->leida = $leida; $this->fecha = $fecha; $this->idUsuario = $idUsuario;
    }

    public function toArray(): array {
        return ['id_notificacion' => $this->idNotificacion, 'tipo' => $this->tipo, 'mensaje' => $this->mensaje, 'leida' => $this->leida, 'fecha' => $this->fecha, 'id_usuario' => $this->idUsuario];
    }

    public static function fromArray(array $data): NotificacionVo {
        return new NotificacionVo(isset($data['id_notificacion']) ? (int)$data['id_notificacion'] : null, $data['tipo'], $data['mensaje'], (bool)$data['leida'], $data['fecha'], (int)$data['id_usuario']);
    }

    public function updateVoParams(Vo $vo): void {
        if (!$vo instanceof NotificacionVo) return;
        $this->leida = $vo->leida;
    }

    public function getIdNotificacion(): ?int { return $this->idNotificacion; }
    public function setIdNotificacion(?int $id): self { $this->idNotificacion = $id; return $this; }
    public function getTipo(): string { return $this->tipo; }
    public function setTipo(string $t): self { $this->tipo = $t; return $this; }
    public function getMensaje(): string { return $this->mensaje; }
    public function setMensaje(string $m): self { $this->mensaje = $m; return $this; }
    public function isLeida(): bool { return $this->leida; }
    public function setLeida(bool $l): self { $this->leida = $l; return $this; }
    public function getFecha(): string { return $this->fecha; }
    public function setFecha(string $f): self { $this->fecha = $f; return $this; }
    public function getIdUsuario(): int { return $this->idUsuario; }
    public function setIdUsuario(int $id): self { $this->idUsuario = $id; return $this; }
}