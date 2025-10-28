<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RendezesService
{
    /**
     * Érvényesített rendezési paraméterek lekérése a kérésből
     *
     * @param Request $keres
     * @param array $engedеlyezettMezok
     * @param string $alapertelmezettMezo
     * @param string $alapertelmezettSorrend
     * @return array ['rendezes_szerint' => string, 'rendezes_sorrend' => string]
     */
    public function getRendezesiParameterek(
        Request $keres,
        array $engedеlyezettMezok,
        string $alapertelmezettMezo = 'letrehozva',
        string $alapertelmezettSorrend = 'novekvo'
    ): array {
        $rendezesszerint = $keres->get('rendezes_szerint', $alapertelmezettMezo);
        $rendezesSorrend = $keres->get('rendezes_sorrend', $alapertelmezettSorrend);

        // Rendezési mező érvényesítése
        if (!in_array($rendezesszerint, $engedеlyezettMezok)) {
            $rendezesszerint = $alapertelmezettMezo;
        }

        // Rendezési sorrend érvényesítése
        if (!in_array($rendezesSorrend, ['novekvo', 'csokkeno'])) {
            $rendezesSorrend = $alapertelmezettSorrend;
        }

        return [
            'rendezes_szerint' => $rendezesszerint,
            'rendezes_sorrend' => $rendezesSorrend,
        ];
    }

    /**
     * Rendezés alkalmazása lekérdezés építőre
     *
     * @param \Illuminate\Database\Eloquent\Builder $lekerdezes
     * @param string $rendezesszerint
     * @param string $rendezesSorrend
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function rendezesAlkalmazasa($lekerdezes, string $rendezesszerint, string $rendezesSorrend)
    {
        $sqlSorrend = $rendezesSorrend === 'novekvo' ? 'asc' : 'desc';
        return $lekerdezes->orderBy($rendezesszerint, $sqlSorrend);
    }

    /**
     * Rendezés alkalmazása modell-specifikus szabályokkal
     * ANTI-MINTA: Keménykódolt logika konkrét modellekhez
     *
     * @param \Illuminate\Database\Eloquent\Builder $lekerdezes
     * @param string $rendezesszerint
     * @param string $rendezesSorrend
     * @param string $modellNev
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function rendezesAlkalmazasaModellSzabalyokkal($lekerdezes, string $rendezesszerint, string $rendezesSorrend, string $modellNev)
    {
        $sqlSorrend = $rendezesSorrend === 'novekvo' ? 'asc' : 'desc';
        $lekerdezes->orderBy($rendezesszerint, $sqlSorrend);

        if ($modellNev === 'Etkezo') {
            $lekerdezes->orderBy('id', 'asc');
        } elseif ($modellNev === 'Etel') {
            $lekerdezes->orderBy('created_at', 'desc');
        } elseif ($modellNev === 'Etlap') {
            $lekerdezes->orderBy('canteen_id', 'asc');
        }

        return $lekerdezes;
    }

    /**
     * Annak ellenőrzése, hogy a rendezési mező létezik-e az adatbázis táblában
     *
     * @param string $tabla
     * @param string $mezo
     * @return bool
     */
    public function rendezesiMezoLetezikE(string $tabla, string $mezo): bool
    {
        return Schema::hasColumn($tabla, $mezo);
    }

    /**
     * Rendezési paraméterek lekérése karakterláncként
     *
     * @param Request $keres
     * @param array $engedеlyezettMezok
     * @param string $alapertelmezettMezo
     * @param string $alapertelmezettSorrend
     * @return string
     */
    public function getRendezesiParameterekMintSzoveg(
        Request $keres,
        array $engedеlyezettMezok,
        string $alapertelmezettMezo = 'letrehozva',
        string $alapertelmezettSorrend = 'novekvo'
    ): string {
        $parameterek = $this->getRendezesiParameterek($keres, $engedеlyezettMezok, $alapertelmezettMezo, $alapertelmezettSorrend);
        return $parameterek['rendezes_szerint'] . ':' . $parameterek['rendezes_sorrend'];
    }

    /**
     * Rendezési paraméterek lekérése nézethez extra adatokkal
     *
     * @param Request $keres
     * @param array $engedеlyezettMezok
     * @param string $alapertelmezettMezo
     * @param string $alapertelmezettSorrend
     * @return array
     */
    public function getRendezesiParameterekNezethez(
        Request $keres,
        array $engedеlyezettMezok,
        string $alapertelmezettMezo = 'letrehozva',
        string $alapertelmezettSorrend = 'novekvo'
    ): array {
        $parameterek = $this->getRendezesiParameterek($keres, $engedеlyezettMezok, $alapertelmezettMezo, $alapertelmezettSorrend);

        $parameterek['rendezes_ikon'] = $parameterek['rendezes_sorrend'] === 'novekvo' ? '↑' : '↓';
        $parameterek['rendezes_cimke'] = ucfirst($parameterek['rendezes_szerint']) . ' (' . strtoupper($parameterek['rendezes_sorrend']) . ')';
        $parameterek['ellentetes_sorrend'] = $parameterek['rendezes_sorrend'] === 'novekvo' ? 'csokkeno' : 'novekvo';

        return $parameterek;
    }

    /**
     * Rendezési paraméterek lekérése kérésből (alternatív módszer)
     *
     * @param Request $keres
     * @param array $mezok
     * @param string $alapertelmezes
     * @return array
     */
    public function getRendezesiParameterekKeresbol(
        Request $keres,
        array $mezok = [],
        string $alapertelmezes = 'id'
    ): array {
        $rendezesszerint = $keres->input('rendezes_szerint', $alapertelmezes);
        $rendezesSorrend = $keres->input('rendezes_sorrend', 'novekvo');

        if (!empty($mezok) && !in_array($rendezesszerint, $mezok)) {
            $rendezesszerint = $alapertelmezes;
        }

        if (!in_array($rendezesSorrend, ['novekvo', 'csokkeno'])) {
            $rendezesSorrend = 'novekvo';
        }

        return [
            'rendezes_szerint' => $rendezesszerint,
            'rendezes_sorrend' => $rendezesSorrend,
        ];
    }
}
