<?php

namespace App\Model\Project;

class TrayFromPim
{
    public function __construct(
        public readonly string $referencia,
        public readonly string $denominacion_en,
        public readonly string $denominacion_es,
        public readonly string $denominacion_fr,
        public readonly string $denominacion_pt,
        public readonly string $descripcion_nuevo_en,
        public readonly string $descripcion_nuevo_es,
        public readonly string $descripcion_nuevo_fr,
        public readonly string $descripcion_nuevo_pt,
        /** @var string[] */
        public readonly array $sistema,
        public readonly string $ala_alto,
        public readonly string $ancho,
        public readonly string $carga_10m,
        public readonly string $carga_15m,
        public readonly string $carga_20m,
        public readonly string $seccion_bandeja,
        public readonly string $metro_peso_neto,
        public readonly string $imagen_url,
        public readonly string $url_pagina_de_producto_en,
        public readonly string $url_pagina_de_producto_es,
        public readonly string $url_pagina_de_producto_fr,
        public readonly string $url_pagina_de_producto_pt,
        public readonly string $archivo_rvt,
        public readonly string $url_bc3,
        public readonly string $url_acae,
        public readonly string $url_excel_acae,
        /** @var string[] */
        public readonly array $sistema_pemsapro,
        /** @var array<string,string> */
        public readonly array $catalogos_por_url_pemsapro
    ) {
    }

    public function getNormalizedRvt(): string | null
    {
        return $this->archivo_rvt === '' ? null : $this->archivo_rvt;
    }

    public function getNormalizedAcae(): string | null
    {
        return $this->url_acae === '' ? null : $this->url_acae;
    }

    public function getNormalizedBc3(): string | null
    {
        return $this->url_bc3 === '' ? null : $this->url_bc3;
    }

    public function getNormalizedXls(): string | null
    {
        return $this->url_excel_acae === '' ? null : $this->url_excel_acae;
    }
}
