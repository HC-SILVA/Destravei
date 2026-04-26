<?php
class Config {
    private static $siteName = "Destravei";
    private static $versao = "2.0";

    public static function getSiteName() {
        return self::$siteName;
    }

    public static function getVersao() {
        return self::$versao;
    }
}
?>