<?php

namespace App;

enum Unit: string
{
    case PIECE = 'ks';
    case KILOGRAM = 'kg';
    case GRAM = 'g';
    case MILLIGRAM = 'mg';
    case LITER = 'l';
    case DECILITER = 'dl';
    case MILLILITER = 'ml';
    case TABLESPOON = 'lžíce';
    case TEASPOON = 'lžička';
    case CUP = 'hrnek';
    case PINCH = 'špetka';
    case BUNCH = 'svazek';
    case SLICE = 'plátek';
    case CLOVE = 'stroužek';
    case PACKAGE = 'balíček';
    case CAN = 'plechovka';
    case BOTTLE = 'láhev';
    case BAG = 'sáček';
    case GLASS = 'sklenice';
    case HANDFUL = 'hrst';

    public function label(): string
    {
        return match($this) {
            self::PIECE => 'kus',
            self::KILOGRAM => 'kilogram',
            self::GRAM => 'gram',
            self::MILLIGRAM => 'miligram',
            self::LITER => 'litr',
            self::DECILITER => 'decilitr',
            self::MILLILITER => 'mililitr',
            self::TABLESPOON => 'polévková lžíce',
            self::TEASPOON => 'čajová lžička',
            self::CUP => 'hrnek',
            self::PINCH => 'špetka',
            self::BUNCH => 'svazek',
            self::SLICE => 'plátek',
            self::CLOVE => 'stroužek',
            self::PACKAGE => 'balíček',
            self::CAN => 'plechovka',
            self::BOTTLE => 'láhev',
            self::BAG => 'sáček',
            self::GLASS => 'sklenice',
            self::HANDFUL => 'hrst',
        };
    }
}
