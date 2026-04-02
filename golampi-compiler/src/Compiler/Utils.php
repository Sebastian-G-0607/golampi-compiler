<?php


class Utils
{
    public static function stringTo1ByteArray(string $str): array
    {
        $resultado = [];
        $elementIndex = 0;

        while ($elementIndex < strlen($str)) {
            $resultado[] = ord($str[$elementIndex]);
            $elementIndex++;
        }

        $resultado[] = 0; // Null terminator o finalizador

        return $resultado;
    }
}
