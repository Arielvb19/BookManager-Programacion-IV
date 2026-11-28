<?php
declare(strict_types=1);

class Tienda
{
    private PDO $db;
    private ?string $id_tienda = null;
    private ?string $nombre_tienda = null;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tiendas ORDER BY nombre_tienda ASC"
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tiendas WHERE id_tienda = :id"
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    private function validar(array $datos, bool $incluirId): array
    {
        $campos = [
            'nombre_tienda' => 40,
            'direcc_tienda' => 40,
            'ciudad' => 15,
            'estado' => 2,
            'pais' => 3,
            'cod_postal' => 5,
            'terminos' => 6
        ];

        if ($incluirId) {
            $campos = ['id_tienda' => 4] + $campos;
        }

        $limpios = [];

        foreach ($campos as $campo => $maximo) {
            $valor = trim((string)($datos[$campo] ?? ''));

            if ($valor === '') {
                throw new InvalidArgumentException(
                    "El campo $campo es obligatorio."
                );
            }

            if (strlen($valor) > $maximo) {
                throw new InvalidArgumentException(
                    "El campo $campo supera $maximo caracteres."
                );
            }

            $limpios[$campo] = $valor;
        }

        return $limpios;
    }

    public function create(array $datos): bool
    {
        $datos = $this->validar($datos, true);

        $stmt = $this->db->prepare(
            "INSERT INTO tiendas (
                id_tienda, nombre_tienda, direcc_tienda,
                ciudad, estado, pais, cod_postal, terminos
            ) VALUES (
                :id_tienda, :nombre_tienda, :direcc_tienda,
                :ciudad, :estado, :pais, :cod_postal, :terminos
            )"
        );

        return $stmt->execute($datos);
    }

    public function update(string $id, array $datos): bool
    {
        $datos = $this->validar($datos, false);

        $stmt = $this->db->prepare(
            "UPDATE tiendas SET
                nombre_tienda = :nombre_tienda,
                direcc_tienda = :direcc_tienda,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :cod_postal,
                terminos = :terminos
             WHERE id_tienda = :id_tienda"
        );

        $datos['id_tienda'] = $id;

        return $stmt->execute($datos);
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM tiendas WHERE id_tienda = :id"
        );

        return $stmt->execute(['id' => $id]);
    }
}